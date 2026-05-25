@extends('layouts.app')

@section('title', 'Peminjaman')
@section('subtitle', 'Setujui, tolak, dan pantau status peminjaman buku')

@php
    $statusLabel = fn ($status) => [
        'menunggu' => 'Menunggu',
        'dipinjam' => 'Disetujui',
        'ditolak' => 'Ditolak',
        'selesai' => 'Selesai',
    ][$status] ?? ucfirst($status);

    $statusClass = fn ($status) => match ($status) {
        'menunggu' => 'warn',
        'ditolak' => 'danger',
        default => 'success',
    };
@endphp

@section('content')
    <div class="card panel table-wrap">
        <table>
            <thead><tr><th>User</th><th>Buku</th><th>Status</th><th>Tanggal Pinjam</th><th>Deadline</th><th>Aksi</th></tr></thead>
            <tbody>
            @forelse($borrowings as $borrowing)
                <tr>
                    <td><strong>{{ $borrowing->user->name }}</strong><div class="muted">{{ $borrowing->user->email }}</div></td>
                    <td>{{ $borrowing->book->title }}</td>
                    <td><span class="badge {{ $statusClass($borrowing->status) }}">{{ $statusLabel($borrowing->status) }}</span></td>
                    <td>{{ optional($borrowing->borrowed_at)->format('d M Y') ?: '-' }}</td>
                    <td>{{ optional($borrowing->deadline_at)->format('d M Y') ?: '-' }}</td>
                    <td>
                        @if($borrowing->status === 'menunggu')
                            <form method="POST" action="{{ route('petugas.borrowings.approve', $borrowing) }}" style="display:flex;gap:8px;flex-wrap:wrap">@csrf @method('PATCH')
                                <input type="date" name="deadline_at" value="{{ optional($borrowing->deadline_at)->format('Y-m-d') }}" required style="width:auto">
                                <button class="btn" type="submit">Setujui</button>
                            </form>
                            <form method="POST" action="{{ route('petugas.borrowings.reject', $borrowing) }}" style="margin-top:8px">@csrf @method('PATCH')<button class="btn danger" type="submit">Tolak</button></form>
                        @elseif(in_array($borrowing->status, ['dipinjam', 'selesai'], true))
                            <a class="btn soft" href="{{ route('borrowings.proof', $borrowing) }}" target="_blank" style="min-height:24px;padding:4px 14px;font-size:11px">Cetak Bukti</a>
                        @else
                            <span class="muted">Tidak ada aksi</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="6"><div class="empty">Belum ada pengajuan peminjaman.</div></td></tr>
            @endforelse
            </tbody>
        </table>
        {{ $borrowings->links() }}
    </div>
@endsection
