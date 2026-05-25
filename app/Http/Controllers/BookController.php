<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Validation\Rule;

class BookController extends Controller
{
    public function index(Request $request)
    {
        $books = Book::with('category')
            ->when($request->search, fn ($query) => $query->where(function ($query) use ($request) {
                $query->where('title', 'like', '%'.$request->search.'%')
                    ->orWhere('author', 'like', '%'.$request->search.'%');
            }))
            ->when($request->category, fn ($query) => $query->where('category_id', $request->category))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view($this->roleView('books.index'), ['books' => $books, 'categories' => Category::orderBy('name')->get()]);
    }

    public function create()
    {
        return view($this->roleView('books.form'), ['book' => new Book(), 'categories' => Category::orderBy('name')->get()]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);

        if ($request->hasFile('cover')) {
            $data['cover'] = $request->file('cover')->store('covers', 'public');
        }

        Book::create($data);

        return redirect()->route($this->roleRoute('books.index'))->with('success', 'Buku berhasil ditambahkan.');
    }

    public function show(Book $book)
    {
        return view($this->roleView('books.show'), ['book' => $book->load(['category', 'reviews.user'])]);
    }

    public function edit(Book $book)
    {
        return view($this->roleView('books.form'), ['book' => $book, 'categories' => Category::orderBy('name')->get()]);
    }

    public function update(Request $request, Book $book)
    {
        $data = $this->validated($request, $book);

        if ($request->hasFile('cover')) {
            $data['cover'] = $request->file('cover')->store('covers', 'public');
        }

        $book->update($data);

        return redirect()->route($this->roleRoute('books.index'))->with('success', 'Buku berhasil diperbarui.');
    }

    public function destroy(Book $book)
    {
        $book->delete();

        return back()->with('success', 'Buku berhasil dihapus.');
    }

    private function validated(Request $request, ?Book $book = null): array
    {
        return $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'title' => ['required', 'string', 'max:180'],
            'author' => ['required', 'string', 'max:120'],
            'publisher' => ['nullable', 'string', 'max:120'],
            'published_year' => ['nullable', 'integer', 'min:1000', 'max:'.date('Y')],
            'isbn' => ['nullable', 'string', 'max:50', Rule::unique('books', 'isbn')->ignore($book)],
            'stock' => ['required', 'integer', 'min:0'],
            'description' => ['nullable', 'string'],
            'status' => ['required', Rule::in(['tersedia', 'dipinjam'])],
            'cover' => ['nullable', 'image', 'max:2048'],
        ]);
    }

    private function roleView(string $view): string
    {
        return auth()->user()?->role.'.'.$view;
    }

    private function roleRoute(string $route): string
    {
        $roleRoute = auth()->user()?->role.'.'.$route;

        return Route::has($roleRoute) ? $roleRoute : $route;
    }
}
