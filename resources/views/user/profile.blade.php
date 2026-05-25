@extends('layouts.app')

@section('title', 'Profil Saya')
@section('subtitle', 'Koleksi pribadi dan riwayat peminjaman')

@php
    $user = auth()->user();
    $avatar = $user->avatar ? asset('storage/'.$user->avatar) : 'https://ui-avatars.com/api/?background=f2ead9&color=5b0303&name='.urlencode($user->name);
    $borrowings = $user->borrowings()->with(['book', 'returnRecord'])->latest()->take(6)->get();
    $coverFor = fn ($book) => $book->cover ? asset('storage/'.$book->cover) : ($book->isbn ? 'https://covers.openlibrary.org/b/isbn/'.$book->isbn.'-M.jpg' : 'https://placehold.co/140x210/5b0303/f2ead9?text='.urlencode($book->title));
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
    <section class="profile-hero" style="display:grid;grid-template-columns:170px 1fr;gap:34px;align-items:center">
        <div style="text-align:center">
            <img src="{{ $avatar }}" alt="Foto {{ $user->name }}" style="width:96px;height:96px;border-radius:50%;object-fit:cover">
            <strong style="display:block;margin-top:12px">{{ $user->username }}</strong>
            <small>{{ $user->email }}</small>
        </div>
        <form method="POST" action="{{ route('user.profile.update') }}" enctype="multipart/form-data">
            @csrf
            @method('PATCH')
            <div class="form-grid">
                <label>Nama <input name="name" value="{{ old('name', $user->name) }}" required></label>
                <label>Email <input value="{{ $user->email }}" disabled></label>
                <label>Username <input name="username" value="{{ old('username', $user->username) }}" required></label>
                <label>Nomor HP <input name="phone" value="{{ old('phone', $user->phone) }}"></label>
                <label style="grid-column:1/-1">Alamat <input name="address" value="{{ old('address', $user->address) }}"></label>
                <label style="grid-column:1/-1">Foto Profil <input type="file" name="avatar" accept="image/*"></label>
            </div>
            <button class="btn" type="submit" style="margin-top:18px">Simpan Profil</button>
        </form>
    </section>

    <section class="history-panel" style="margin-top:44px">
        <h2 style="margin:0 0 22px">KOLEKSI PRIBADI</h2>
        <div style="display:flex;gap:18px;flex-wrap:wrap;align-items:stretch">
            @forelse($borrowings->take(3) as $borrowing)
                <article style="display:grid;grid-template-columns:76px 1fr;gap:14px;min-width:260px;border-radius:8px;padding:16px;background:#5b0303;color:#d5aaa1">
                    <img src="{{ $coverFor($borrowing->book) }}" alt="Cover {{ $borrowing->book->title }}" style="width:76px;height:112px;object-fit:cover">
                    <div>
                        <strong style="display:block;color:#fff8ed">{{ $borrowing->book->title }}</strong>
                        <small>{{ $borrowing->book->author }}</small>
                        <div style="color:#d5aaa1;font-size:12px">Rating 5/5</div>
                        <a class="btn" href="{{ route('user.books.show', $borrowing->book) }}" style="min-height:22px;padding:4px 18px;margin-top:16px;font-size:11px">Detail</a>
                    </div>
                </article>
            @empty
                <div class="empty" style="flex:1">Koleksi pribadi masih kosong.</div>
            @endforelse
            <a class="btn" href="{{ route('user.catalog') }}" style="align-self:flex-end;margin-left:auto">+ Tambah Koleksi</a>
        </div>
    </section>

    <section class="history-panel" style="margin-top:44px">
        <h2 style="margin:0 0 22px">Riwayat Peminjaman</h2>
        <div class="grid">
            @forelse($borrowings as $borrowing)
                <article style="display:grid;grid-template-columns:92px 1fr auto;gap:18px;align-items:center;border-radius:8px;padding:18px;background:#5b0303;color:#d5aaa1">
                    <img src="{{ $coverFor($borrowing->book) }}" alt="Cover {{ $borrowing->book->title }}" style="width:92px;height:132px;object-fit:cover">
                    <div>
                        <strong style="display:block;color:#fff8ed;font-size:18px">{{ $borrowing->book->title }}</strong>
                        <small>{{ $borrowing->book->author }}</small>
                        <div style="margin-top:12px"><span class="badge {{ $statusClass($borrowing->status) }}">{{ $statusLabel($borrowing->status) }}</span></div>
                        <div style="display:flex;flex-wrap:wrap;gap:8px;margin-top:14px">
                            <a class="btn soft" href="{{ route('user.books.show', $borrowing->book) }}#ulasan" style="min-height:28px;padding:6px 11px;font-size:12px">Ulasan</a>
                            @if($borrowing->status === 'dipinjam' && $borrowing->return_status !== 'menunggu')
                                <form method="POST" action="{{ route('user.returns.store', $borrowing) }}">
                                    @csrf
                                    <button class="btn soft" type="submit" style="min-height:28px;padding:6px 11px;font-size:12px">Pengembalian</button>
                                </form>
                            @elseif($borrowing->return_status === 'menunggu')
                                <span class="badge warn" style="min-height:28px;align-items:center">Menunggu Persetujuan</span>
                            @endif
                            @if($borrowing->returnRecord)
                                <a class="btn soft" href="{{ route('user.returns.proof', $borrowing) }}" target="_blank" style="min-height:28px;padding:6px 11px;font-size:12px">Bukti Pengembalian</a>
                            @endif
                        </div>
                    </div>
                    <div style="font-size:12px;color:#efd9cf;text-align:right">
                        <strong>Tanggal Pinjam</strong><br>{{ optional($borrowing->borrowed_at)->format('d - m - Y') ?: '-' }}<br><br>
                        <strong>Tenggat Pengembalian</strong><br>{{ optional($borrowing->deadline_at)->format('d - m - Y') ?: '-' }}
                        @if($borrowing->status === 'menunggu')
                            <form method="POST" action="{{ route('borrowings.cancel', $borrowing) }}" style="margin-top:12px">
                                @csrf
                                @method('DELETE')
                                <button class="btn" type="submit" style="min-height:24px;padding:4px 14px;font-size:11px">Batalkan</button>
                            </form>
                        @elseif(in_array($borrowing->status, ['dipinjam', 'selesai'], true))
                            <a class="btn soft" href="{{ route('borrowings.proof', $borrowing) }}" target="_blank" style="min-height:24px;padding:4px 14px;margin-top:12px;font-size:11px">Cetak Bukti</a>
                        @endif
                    </div>
                </article>
            @empty
                <div class="empty">Belum ada riwayat peminjaman.</div>
            @endforelse
        </div>
    </section>
@endsection
