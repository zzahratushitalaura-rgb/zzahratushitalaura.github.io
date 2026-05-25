<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Borrowing;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BorrowingController extends Controller
{
    public function index()
    {
        return view($this->roleView('borrowings.index'), [
            'borrowings' => Borrowing::with(['user', 'book'])
                ->orderByRaw("status = 'menunggu' desc")
                ->latest()
                ->paginate(12),
        ]);
    }

    public function store(Request $request, Book $book)
    {
        abort_if($book->stock < 1, 422, 'Stok buku habis.');

        $data = $request->validate([
            'borrowed_at' => ['nullable', 'date', 'after_or_equal:today'],
            'deadline_at' => ['nullable', 'date', 'after_or_equal:borrowed_at'],
            'agree' => ['accepted'],
        ]);

        Borrowing::create([
            'user_id' => auth()->id(),
            'book_id' => $book->id,
            'borrowed_at' => $data['borrowed_at'] ?? null,
            'deadline_at' => $data['deadline_at'] ?? null,
            'status' => 'menunggu',
        ]);

        return redirect()
            ->route('user.profile')
            ->with('success', 'Pengajuan peminjaman berhasil dikirim dan sedang menunggu persetujuan pengelola.');
    }

    public function approve(Request $request, Borrowing $borrowing)
    {
        $data = $request->validate(['deadline_at' => ['required', 'date', 'after_or_equal:today']]);
        abort_unless($borrowing->status === 'menunggu', 403, 'Pengajuan ini sudah diproses.');

        DB::transaction(function () use ($borrowing, $data) {
            $book = $borrowing->book()->lockForUpdate()->firstOrFail();

            abort_if($book->stock < 1, 422, 'Stok buku tidak tersedia.');

            $borrowing->update([
                'status' => 'dipinjam',
                'borrowed_at' => $borrowing->borrowed_at ?: now(),
                'deadline_at' => $data['deadline_at'],
                'approved_at' => now(),
            ]);

            $book->decrement('stock');
            $book->refresh();
            $book->update(['status' => $book->stock > 0 ? 'tersedia' : 'dipinjam']);
        });

        return back()->with('success', 'Peminjaman disetujui.');
    }

    public function reject(Borrowing $borrowing)
    {
        abort_unless($borrowing->status === 'menunggu', 403, 'Pengajuan ini sudah diproses.');

        $borrowing->update(['status' => 'ditolak']);

        return back()->with('success', 'Peminjaman ditolak.');
    }

    public function cancel(Borrowing $borrowing)
    {
        abort_unless($borrowing->user_id === auth()->id() && $borrowing->status === 'menunggu', 403);
        $borrowing->delete();

        return back()->with('success', 'Pengajuan berhasil dibatalkan.');
    }

    public function proof(Borrowing $borrowing)
    {
        abort_unless(
            $borrowing->user_id === auth()->id() || in_array(auth()->user()?->role, ['admin', 'petugas'], true),
            403
        );
        abort_unless(in_array($borrowing->status, ['dipinjam', 'selesai'], true), 403);

        return view('user.borrowing-proof', [
            'borrowing' => $borrowing->load(['user', 'book.category']),
        ]);
    }

    private function roleView(string $view): string
    {
        return auth()->user()?->role.'.'.$view;
    }
}
