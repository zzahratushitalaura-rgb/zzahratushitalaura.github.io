<?php

namespace App\Http\Controllers;

use App\Models\BookReturn;
use App\Models\Borrowing;
use Carbon\Carbon;
use Illuminate\Http\Request;

class ReturnController extends Controller
{
    public function index()
    {
        return view($this->roleView('returns.index'), [
            'borrowings' => Borrowing::with(['user', 'book', 'returnRecord'])->where('status', 'dipinjam')->latest()->paginate(12),
            'returns' => BookReturn::with('borrowing.user', 'borrowing.book')->latest()->take(10)->get(),
        ]);
    }

    public function store(Request $request, Borrowing $borrowing)
    {
        abort_unless($borrowing->status === 'dipinjam', 403, 'Buku ini tidak sedang dalam status dipinjam.');
        abort_if($borrowing->returnRecord()->exists(), 403, 'Pengembalian untuk peminjaman ini sudah pernah dicatat.');

        $data = $request->validate([
            'returned_at' => ['required', 'date'],
            'note' => ['nullable', 'string'],
        ]);

        $this->completeReturn($borrowing, Carbon::parse($data['returned_at']), $data['note'] ?? null);

        return back()->with('success', 'Pengembalian dicatat. Denda dihitung otomatis.');
    }

    public function userStore(Request $request, Borrowing $borrowing)
    {
        abort_unless($borrowing->user_id === auth()->id(), 403);
        abort_unless($borrowing->status === 'dipinjam', 403, 'Buku ini tidak sedang dalam status dipinjam.');
        abort_if($borrowing->returnRecord()->exists(), 403, 'Pengembalian untuk peminjaman ini sudah pernah dicatat.');
        abort_if($borrowing->return_status === 'menunggu', 403, 'Pengajuan pengembalian masih menunggu persetujuan.');

        $borrowing->update([
            'return_status' => 'menunggu',
            'return_requested_at' => now(),
        ]);

        return back()->with('success', 'Pengajuan pengembalian dikirim. Tunggu persetujuan admin atau petugas.');
    }

    public function approveRequest(Borrowing $borrowing)
    {
        abort_unless(in_array(auth()->user()?->role, ['admin', 'petugas'], true), 403);
        abort_unless($borrowing->status === 'dipinjam', 403, 'Buku ini tidak sedang dalam status dipinjam.');
        abort_unless($borrowing->return_status === 'menunggu', 403, 'Tidak ada pengajuan pengembalian yang menunggu.');
        abort_if($borrowing->returnRecord()->exists(), 403, 'Pengembalian untuk peminjaman ini sudah pernah dicatat.');

        $this->completeReturn($borrowing, now(), 'Disetujui oleh '.auth()->user()->role.'.');

        return back()->with('success', 'Pengajuan pengembalian disetujui. Bukti pengembalian sudah tersedia untuk user.');
    }

    private function completeReturn(Borrowing $borrowing, Carbon $returnedAt, ?string $note): BookReturn
    {
        $deadline = Carbon::parse($borrowing->deadline_at);
        $lateDays = $returnedAt->greaterThan($deadline) ? $deadline->diffInDays($returnedAt) : 0;

        $return = BookReturn::create([
            'borrowing_id' => $borrowing->id,
            'returned_at' => $returnedAt,
            'is_late' => $lateDays > 0,
            'late_days' => $lateDays,
            'fine' => $lateDays * 2000,
            'note' => $note,
        ]);

        $borrowing->update([
            'status' => 'selesai',
            'return_status' => 'disetujui',
        ]);
        $borrowing->book->increment('stock');
        $borrowing->book->update(['status' => 'tersedia']);

        return $return;
    }

    public function proof(Borrowing $borrowing)
    {
        $borrowing->load(['user', 'book.category', 'returnRecord']);

        abort_unless($borrowing->returnRecord, 404);
        abort_unless(
            $borrowing->user_id === auth()->id() || in_array(auth()->user()?->role, ['admin', 'petugas'], true),
            403
        );

        return view('user.return-proof', [
            'borrowing' => $borrowing,
            'returnRecord' => $borrowing->returnRecord,
        ]);
    }

    private function roleView(string $view): string
    {
        return auth()->user()?->role.'.'.$view;
    }
}
