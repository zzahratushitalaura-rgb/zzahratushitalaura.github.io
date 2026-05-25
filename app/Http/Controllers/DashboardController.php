<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\BookReturn;
use App\Models\Borrowing;
use App\Models\Category;
use App\Models\Review;
use App\Models\User;

class DashboardController extends Controller
{
    public function admin()
    {
        return view('admin.dashboard', $this->stats('admin'));
    }

    public function petugas()
    {
        return view('petugas.dashboard', $this->stats('petugas'));
    }

    private function stats(string $role): array
    {
        return [
            'role' => $role,
            'totalBooks' => Book::count(),
            'totalUsers' => User::where('role', 'user')->count(),
            'totalStaff' => User::whereIn('role', ['admin', 'petugas'])->count(),
            'totalCategories' => Category::count(),
            'totalBorrowings' => Borrowing::count(),
            'totalReturns' => BookReturn::count(),
            'availableBooks' => Book::where('stock', '>', 0)->count(),
            'borrowedBooks' => Borrowing::where('status', 'dipinjam')->count(),
            'pendingBorrowings' => Borrowing::where('status', 'menunggu')->count(),
            'reviews' => Review::latest()->with(['user', 'book'])->take(4)->get(),
            'activities' => Borrowing::latest()->with(['user', 'book'])->take(6)->get(),
        ];
    }
}
