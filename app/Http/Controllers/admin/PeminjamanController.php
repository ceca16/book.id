<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Borrowing;
use App\Models\Reservation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PeminjamanController extends Controller
{
    public function index()
    {
        $data = Borrowing::whereIn('status', ['pending', 'borrowed', 'overdue'])
            ->with('user', 'book')
            ->latest()
            ->paginate(10);

        return view('admin.peminjaman', compact('data'));
    }

    public function confirm($id)
    {
        $borrowing = Borrowing::with('book')->findOrFail($id);

        if ($borrowing->status !== 'pending') {
            return back()->with('error', 'Peminjaman ini sudah diproses.');
        }

        $notesMeta = [];
        if (!empty($borrowing->notes)) {
            $decoded = json_decode($borrowing->notes, true);
            if (is_array($decoded)) {
                $notesMeta = $decoded;
            }
        }
        $duration = (int) ($notesMeta['requested_duration_days'] ?? 7);
        if (!in_array($duration, [7, 14, 30], true)) {
            $duration = 7;
        }

        try {
            DB::transaction(function () use ($borrowing, $duration, $notesMeta) {
                $book = Book::query()->whereKey($borrowing->book_id)->lockForUpdate()->firstOrFail();

                if ($book->available_copies <= 0) {
                    throw new \RuntimeException('Stok buku tidak tersedia untuk dikonfirmasi.');
                }

                $borrowedAt = now();
                $dueDate = $borrowedAt->copy()->addDays($duration);

                $borrowing->update([
                    'status' => 'borrowed',
                    'borrowed_date' => $borrowedAt,
                    'due_date' => $dueDate,
                ]);

                $reservation = null;
                if (!empty($notesMeta['reservation_id'])) {
                    $reservation = Reservation::find($notesMeta['reservation_id']);
                }
                if (!$reservation) {
                    $reservation = Reservation::query()
                        ->where('user_id', $borrowing->user_id)
                        ->where('book_id', $borrowing->book_id)
                        ->whereIn('status', ['pending', 'ready'])
                        ->latest()
                        ->first();
                }
                if ($reservation) {
                    $reservation->update([
                        'status' => 'completed',
                        'reservation_expires' => $dueDate,
                    ]);
                }

                $book->decrement('available_copies');
            });
        } catch (\Throwable $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', 'Peminjaman berhasil dikonfirmasi.');
    }
}
