<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\User;
use App\Models\Borrowing;

class DashboardController extends Controller
{
    public function index()
    {
        $totalBooks = Book::count();
        $totalUsers = User::where('role', 'user')->count();
        $totalBorrowings = Borrowing::count();
        $availableCopies = Book::sum('available_copies');
        $allBooks = Book::with([
            'borrowings' => function ($query) {
                $query->whereIn('status', ['borrowed', 'overdue'])
                    ->with('user')
                    ->orderBy('due_date');
            }
        ])->orderBy('created_at', 'desc')->get();

        return view('admin.dashboard', compact(
            'totalBooks',
            'totalUsers',
            'totalBorrowings',
            'availableCopies',
            'allBooks'
        ));
    }
}
