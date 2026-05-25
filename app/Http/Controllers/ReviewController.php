<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function index(Request $request)
    {
        $reviews = Review::with(['user', 'book.category'])
            ->when($request->search, fn ($query) => $query->where(function ($query) use ($request) {
                $query->where('comment', 'like', '%'.$request->search.'%')
                    ->orWhereHas('book', fn ($book) => $book->where('title', 'like', '%'.$request->search.'%'))
                    ->orWhereHas('user', fn ($user) => $user->where('name', 'like', '%'.$request->search.'%'));
            }))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view($this->roleView('reviews.index'), compact('reviews'));
    }

    public function store(Request $request, Book $book)
    {
        $data = $request->validate([
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'comment' => ['nullable', 'string', 'max:1000'],
        ]);

        Review::updateOrCreate(
            ['user_id' => auth()->id(), 'book_id' => $book->id],
            $data
        );

        return back()->with('success', 'Ulasan berhasil disimpan.');
    }

    public function destroy(Review $review)
    {
        $review->delete();

        return back()->with('success', 'Ulasan berhasil dihapus.');
    }

    private function roleView(string $view): string
    {
        return auth()->user()?->role.'.'.$view;
    }
}
