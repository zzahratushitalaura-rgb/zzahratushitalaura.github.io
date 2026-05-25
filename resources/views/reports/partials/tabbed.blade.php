@php
    $tabLabels = [
        'pengguna' => 'Pengguna',
        'kategori' => 'Kategori',
        'buku' => 'Manajemen Buku',
        'pinjam' => 'Pinjam Buku',
        'pengembalian' => 'Pengembalian Buku',
    ];

    $tabUrl = fn ($tab) => $reportRoute.'?'.http_build_query(array_filter([
        'tab' => $tab,
        'from' => optional($from)->toDateString(),
        'to' => optional($to)->toDateString(),
    ]));

    $bookCode = fn ($book) => $book->isbn ?: 'BK-'.str_pad($book->id, 3, '0', STR_PAD_LEFT);
    $borrowCode = fn ($borrowing) => 'LN-'.$borrowing->created_at->format('YmdHis').'-'.strtoupper(substr(md5($borrowing->id), 0, 4));
    $signatureRole = $roleLabel === 'petugas' ? 'Petugas' : 'Admin';
    $signatureName = auth()->user()?->name ?: $signatureRole;
@endphp

<style>
    .report-stats {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 18px;
        margin-bottom: 26px;
    }
    .report-stat {
        min-height: 118px;
        display: grid;
        place-items: center;
        border: 1px solid #eadcc8;
        border-radius: 18px;
        background: #fffdf8;
        box-shadow: none;
        text-align: center;
    }
    .report-stat strong {
        display: block;
        color: #171412;
        font-size: 38px;
        line-height: 1;
    }
    .report-stat span {
        display: block;
        margin-top: 14px;
        color: #4c4742;
        font-size: 16px;
    }
    .report-card {
        overflow: hidden;
        border: 1px solid #eadcc8;
        border-radius: 22px;
        background: #fffdf8;
        box-shadow: 0 20px 48px rgba(91, 3, 3, .08);
    }
    .report-heading {
        padding: 22px 24px;
        border-bottom: 1px solid #eadcc8;
        color: #6f6258;
        font-weight: 800;
    }
    .report-tabs,
    .report-tools,
    .report-category-form {
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
        align-items: center;
        padding: 18px 24px;
        border-bottom: 1px solid #eadcc8;
        background: #fff7f0;
    }
    .report-tab,
    .report-print {
        min-height: 38px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border: 0;
        border-radius: 999px;
        padding: 9px 16px;
        color: #3f322a;
        background: #efe4d4;
        font-size: 13px;
        font-weight: 900;
        cursor: pointer;
    }
    .report-tab.active {
        color: #fffaf0;
        background: #a97850;
    }
    .report-tools {
        background: #fffdf8;
    }
    .report-filter {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        margin-left: auto;
    }
    .report-filter input {
        width: 160px;
        min-height: 38px;
        border-radius: 999px;
    }
    .report-filter button,
    .report-filter a {
        min-height: 38px;
        border-radius: 999px;
        padding: 8px 14px;
        font-size: 12px;
    }
    .report-category-form {
        background: #fffdf8;
    }
    .report-category-form input {
        flex: 1 1 260px;
        min-height: 42px;
        border-radius: 12px;
    }
    .report-category-form .btn {
        border-radius: 999px;
    }
    .report-table {
        width: 100%;
        border-collapse: collapse;
    }
    .report-table th {
        padding: 16px 20px;
        color: #7c6757;
        background: #fff7f0;
        font-size: 12px;
        font-weight: 900;
        letter-spacing: 0;
    }
    .report-table td {
        padding: 16px 20px;
        color: #3d3833;
        background: #fffdf8;
    }
    .report-status {
        display: inline-flex;
        border-radius: 999px;
        padding: 7px 12px;
        color: #78573d;
        background: #f7e3d2;
        font-size: 12px;
        font-weight: 900;
        text-transform: capitalize;
    }
    .report-status.success { color: #198754; background: rgba(25, 135, 84, .12); }
    .report-status.warn { color: #b7791f; background: rgba(183, 121, 31, .14); }
    .report-status.danger { color: #bd3131; background: rgba(189, 49, 49, .12); }
    .report-signature {
        display: none;
    }
    @media print {
        @page {
            margin: 18mm 14mm;
        }
        .sidebar,
        .topbar,
        .report-stats,
        .report-heading,
        .report-tabs,
        .report-tools,
        .report-category-form,
        .loader,
        .toast {
            display: none !important;
        }
        .app { display: block; }
        .content { width: 100%; padding: 0; }
        .report-card {
            overflow: visible;
            border: 0;
            border-radius: 0;
            background: #fff;
            box-shadow: none;
        }
        .table-wrap {
            overflow: visible;
        }
        .report-table {
            color: #000;
            background: #fff;
            border-collapse: collapse;
            font-size: 12px;
        }
        .report-table th,
        .report-table td {
            border: 1px solid #222;
            padding: 8px 10px;
            color: #000;
            background: #fff;
        }
        .report-status {
            padding: 0;
            color: #000 !important;
            background: transparent !important;
            font-weight: 400;
        }
        .empty {
            color: #000;
        }
        .report-signature {
            display: flex;
            justify-content: flex-end;
            margin-top: 42px;
            color: #000;
            page-break-inside: avoid;
        }
        .report-signature-box {
            width: 220px;
            text-align: center;
        }
        .report-signature-title {
            margin-bottom: 72px;
            font-weight: 700;
        }
        .report-signature-name {
            border-top: 1px solid #000;
            padding-top: 8px;
            font-weight: 700;
        }
    }
    @media (max-width: 860px) {
        .report-stats { grid-template-columns: 1fr; }
        .report-filter { width: 100%; margin-left: 0; }
    }
</style>

<section class="report-stats">
    <article class="report-stat"><div><strong>{{ $books }}</strong><span>Total Buku</span></div></article>
    <article class="report-stat"><div><strong>{{ $users }}</strong><span>Total Anggota</span></div></article>
    <article class="report-stat"><div><strong>{{ $staff }}</strong><span>Total Petugas</span></div></article>
    <article class="report-stat"><div><strong>{{ $categories }}</strong><span>Total Kategori</span></div></article>
    <article class="report-stat"><div><strong>{{ $pending }}</strong><span>Pending</span></div></article>
    <article class="report-stat"><div><strong>{{ $returns }}</strong><span>Dikembalikan</span></div></article>
</section>

<section class="report-card">
    <div class="report-heading">Laporan {{ $roleLabel }}: klik kategori untuk menampilkan data.</div>
    <div class="report-tabs">
        @foreach($tabLabels as $key => $label)
            <a class="report-tab {{ $activeTab === $key ? 'active' : '' }}" href="{{ $tabUrl($key) }}">{{ $label }}</a>
        @endforeach
    </div>
    <div class="report-tools">
        <button class="report-print" type="button" onclick="window.print()">Cetak PDF</button>
        <a class="report-print" href="{{ $exportRoute }}">Export CSV</a>
        <form class="report-filter" method="GET" action="{{ $reportRoute }}">
            <input type="hidden" name="tab" value="{{ $activeTab }}">
            <input type="date" name="from" value="{{ optional($from)->toDateString() }}">
            <input type="date" name="to" value="{{ optional($to)->toDateString() }}">
            <button class="btn soft" type="submit">Filter</button>
        </form>
    </div>

    @if($activeTab === 'kategori' && isset($categoryStoreRoute))
        <form class="report-category-form" method="POST" action="{{ $categoryStoreRoute }}">
            @csrf
            <input name="name" placeholder="Nama kategori" required>
            <input name="description" placeholder="Deskripsi (opsional)">
            <button class="btn" type="submit">Tambah Kategori</button>
        </form>
    @endif

    <div class="table-wrap">
        @if($activeTab === 'pengguna')
            <table class="report-table">
                <thead><tr><th>Nama</th><th>Username</th><th>Email</th><th>Alamat</th><th>Status</th></tr></thead>
                <tbody>
                @forelse($userRows as $user)
                    <tr>
                        <td>{{ $user->name }}</td>
                        <td>{{ $user->username ?: '-' }}</td>
                        <td>{{ $user->email }}</td>
                        <td>{{ $user->address ?: '-' }}</td>
                        <td><span class="report-status success">{{ $user->status === 'menunggu' ? 'Menunggu' : 'Aktif' }}</span></td>
                    </tr>
                @empty
                    <tr><td colspan="5"><div class="empty">Belum ada data pengguna.</div></td></tr>
                @endforelse
                </tbody>
            </table>
        @elseif($activeTab === 'kategori')
            <table class="report-table">
                <thead><tr><th>Nama</th><th>Jumlah Buku</th><th>Deskripsi</th><th>Status</th></tr></thead>
                <tbody>
                @forelse($categoryRows as $category)
                    <tr>
                        <td>{{ $category->name }}</td>
                        <td>{{ $category->books_count }}</td>
                        <td>{{ $category->description ?: '-' }}</td>
                        <td><span class="report-status">{{ $category->books_count > 0 ? 'Digunakan' : 'Kosong' }}</span></td>
                    </tr>
                @empty
                    <tr><td colspan="4"><div class="empty">Belum ada kategori.</div></td></tr>
                @endforelse
                </tbody>
            </table>
        @elseif($activeTab === 'buku')
            <table class="report-table">
                <thead><tr><th>Kode</th><th>Judul</th><th>Kategori</th><th>Stok</th><th>Status</th></tr></thead>
                <tbody>
                @forelse($bookRows as $book)
                    <tr>
                        <td>{{ $bookCode($book) }}</td>
                        <td>{{ $book->title }}</td>
                        <td>{{ $book->category->name ?? '-' }}</td>
                        <td>{{ $book->stock }}</td>
                        <td><span class="report-status {{ $book->stock > 0 ? '' : 'warn' }}">{{ $book->stock > 0 ? 'Tersedia' : 'Dipinjam' }}</span></td>
                    </tr>
                @empty
                    <tr><td colspan="5"><div class="empty">Belum ada data buku.</div></td></tr>
                @endforelse
                </tbody>
            </table>
        @elseif($activeTab === 'pinjam')
            <table class="report-table">
                <thead><tr><th>Kode</th><th>User</th><th>Buku</th><th>Status</th><th>Tanggal</th></tr></thead>
                <tbody>
                @forelse($borrowingRows as $borrowing)
                    <tr>
                        <td>{{ $borrowCode($borrowing) }}</td>
                        <td>{{ $borrowing->user->name }}</td>
                        <td>{{ $borrowing->book->title }}</td>
                        <td><span class="report-status {{ $borrowing->status === 'menunggu' ? 'warn' : ($borrowing->status === 'ditolak' ? 'danger' : '') }}">{{ $borrowing->status === 'dipinjam' ? 'Kembali' : ucfirst($borrowing->status) }}</span></td>
                        <td>{{ optional($borrowing->borrowed_at ?: $borrowing->created_at)->format('d M Y') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5"><div class="empty">Belum ada data peminjaman pada filter ini.</div></td></tr>
                @endforelse
                </tbody>
            </table>
        @else
            <table class="report-table">
                <thead><tr><th>Kode</th><th>User</th><th>Buku</th><th>Status</th><th>Tgl Kembali</th></tr></thead>
                <tbody>
                @forelse($returnRows as $return)
                    <tr>
                        <td>{{ $borrowCode($return->borrowing) }}</td>
                        <td>{{ $return->borrowing->user->name }}</td>
                        <td>{{ $return->borrowing->book->title }}</td>
                        <td><span class="report-status">Kembali</span></td>
                        <td>{{ optional($return->returned_at)->format('d M Y') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5"><div class="empty">Belum ada data pengembalian pada filter ini.</div></td></tr>
                @endforelse
                </tbody>
            </table>
        @endif
    </div>
    <div class="report-signature">
        <div class="report-signature-box">
            <div class="report-signature-title">TTD {{ $signatureRole }}</div>
            <div class="report-signature-name">{{ $signatureName }}</div>
        </div>
    </div>
</section>
