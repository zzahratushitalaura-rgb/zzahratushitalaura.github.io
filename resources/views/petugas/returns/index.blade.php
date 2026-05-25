@extends('layouts.app')

@section('title', 'Pengembalian')
@section('subtitle', 'Catat pengembalian, keterlambatan, dan denda otomatis')

@section('content')
    <div class="card panel table-wrap">
        <table>
            <thead><tr><th>User</th><th>Buku</th><th>Deadline</th><th>Status</th><th>Pengembalian</th></tr></thead>
            <tbody>
            @forelse($borrowings as $borrowing)
                <tr>
                    <td>{{ $borrowing->user->name }}</td>
                    <td>{{ $borrowing->book->title }}</td>
                    <td>{{ optional($borrowing->deadline_at)->format('d M Y') }}</td>
                    <td>
                        @if($borrowing->return_status === 'menunggu')
                            <span class="badge warn">Menunggu Persetujuan</span>
                        @else
                            <span class="badge">Dipinjam</span>
                        @endif
                    </td>
                    <td>
                        @if($borrowing->return_status === 'menunggu')
                            <form method="POST" action="{{ route('petugas.returns.approve', $borrowing) }}">
                                @csrf
                                @method('PATCH')
                                <button class="btn" type="submit">Setujui</button>
                            </form>
                        @else
                            <form method="POST" action="{{ route('petugas.returns.store', $borrowing) }}" style="display:flex;gap:8px;flex-wrap:wrap">@csrf
                                <input type="date" name="returned_at" value="{{ now()->toDateString() }}" required style="width:auto">
                                <input name="note" placeholder="Catatan" style="width:auto">
                                <button class="btn" type="submit">Catat</button>
                            </form>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="5"><div class="empty">Tidak ada buku yang sedang dipinjam.</div></td></tr>
            @endforelse
            </tbody>
        </table>
        {{ $borrowings->links() }}
    </div>
    <div class="card panel table-wrap" style="margin-top:18px">
        <h2 style="margin-top:0">Riwayat Terbaru</h2>
        <table>
            <thead><tr><th>Buku</th><th>User</th><th>Terlambat</th><th>Denda</th></tr></thead>
            <tbody>
            @foreach($returns as $return)
                <tr><td>{{ $return->borrowing->book->title }}</td><td>{{ $return->borrowing->user->name }}</td><td>{{ $return->late_days }} hari</td><td>Rp {{ number_format($return->fine, 0, ',', '.') }}</td></tr>
            @endforeach
            </tbody>
        </table>
    </div>
@endsection
