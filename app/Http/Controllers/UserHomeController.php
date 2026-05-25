<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Borrowing;
use App\Models\Category;
use Illuminate\Http\Request;

class UserHomeController extends Controller
{
    public function index(Request $request)
    {
        return view('user.home', [
            'bestBooks' => Book::with('category')->latest()->take(3)->get(),
            'bookCount' => Book::count(),
            'activeBorrowings' => Borrowing::where('user_id', auth()->id())->latest()->take(4)->get(),
            'borrowedCount' => Borrowing::where('user_id', auth()->id())->count(),
        ]);
    }

    public function catalog(Request $request)
    {
        $books = Book::with('category')
            ->when($request->search, fn ($query) => $query->where(function ($query) use ($request) {
                $query->where('title', 'like', '%'.$request->search.'%')
                    ->orWhere('author', 'like', '%'.$request->search.'%');
            }))
            ->when($request->category, fn ($query) => $query->where('category_id', $request->category))
            ->latest()
            ->paginate(9)
            ->withQueryString();

        return view('user.catalog', [
            'books' => $books,
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function showBook(Book $book)
    {
        return view('user.book-detail', [
            'book' => $book->load(['category', 'reviews.user']),
        ]);
    }

    public function borrowForm(Book $book)
    {
        return view('user.borrow-form', [
            'book' => $book->load('category'),
        ]);
    }

    public function profile()
    {
        return view('user.profile');
    }

    public function updateProfile(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'username' => ['required', 'string', 'max:60', 'unique:users,username,'.auth()->id()],
            'phone' => ['nullable', 'string', 'max:30'],
            'address' => ['nullable', 'string', 'max:500'],
            'avatar' => ['nullable', 'image', 'max:2048'],
        ]);

        if ($request->hasFile('avatar')) {
            $data['avatar'] = $request->file('avatar')->store('avatars', 'public');
        }

        auth()->user()->update($data);

        return back()->with('success', 'Profil berhasil diperbarui.');
    }
}
