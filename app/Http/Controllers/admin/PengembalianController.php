<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Borrowing;
use App\Models\Book;
use App\Models\User;
use Illuminate\Http\Request;

class PengembalianController extends Controller
{
    public function index()
    {
        // Get statistics
        $totalBooks = Book::count();
        $totalUsers = User::count();
        $activeBorrowings = Borrowing::whereIn('status', ['borrowed', 'overdue'])->count();
        $pendingReturns = Borrowing::whereIn('status', ['borrowed', 'overdue'])
            ->where('due_date', '<', now())
            ->count();

        // Get data for table - borrowing data
        $data = Borrowing::whereIn('status', ['borrowed', 'overdue'])
            ->with('user', 'book')
            ->latest()
            ->paginate(5);

        return view('admin.pengembalian', compact('data', 'totalBooks', 'totalUsers', 'activeBorrowings', 'pendingReturns'));
    }

    public function update($id)
    {
        $borrowing = Borrowing::findOrFail($id);

        $borrowing->update([
            'status' => 'returned',
            'returned_date' => now()
        ]);

        return back()->with('success', 'Buku berhasil dikembalikan!');
    }
}
