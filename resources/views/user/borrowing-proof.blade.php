<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bukti Peminjaman - PustakaKita</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            min-height: 100vh;
            padding: 32px;
            color: #321613;
            background: #f5ead9;
            font-family: Poppins, system-ui, sans-serif;
        }
        .proof {
            width: min(820px, 100%);
            margin: 0 auto;
            border: 1px solid #dfcbb0;
            border-radius: 14px;
            overflow: hidden;
            background: #fffaf0;
            box-shadow: 0 24px 70px rgba(91, 3, 3, .14);
        }
        .proof-head {
            display: flex;
            justify-content: space-between;
            gap: 24px;
            padding: 28px 32px;
            color: #fffaf0;
            background: linear-gradient(135deg, #5b0303, #8a4540);
        }
        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            font-weight: 800;
        }
        .mark {
            width: 42px;
            height: 42px;
            display: grid;
            place-items: center;
            border-radius: 10px;
            color: #5b0303;
            background: #fff3d8;
        }
        .proof-code {
            text-align: right;
            font-size: 12px;
            color: #f1d8ca;
        }
        .proof-code strong {
            display: block;
            margin-top: 4px;
            color: #fffaf0;
            font-size: 18px;
        }
        .proof-body { padding: 32px; }
        h1 {
            margin: 0 0 8px;
            font-size: 28px;
            line-height: 1.15;
        }
        .muted {
            margin: 0 0 24px;
            color: #80665d;
            line-height: 1.6;
        }
        .grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 14px;
        }
        .item {
            border: 1px solid #eadcc8;
            border-radius: 10px;
            padding: 14px 16px;
            background: #fffdf8;
        }
        .item span {
            display: block;
            color: #8a4540;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: .06em;
            text-transform: uppercase;
        }
        .item strong {
            display: block;
            margin-top: 6px;
            color: #321613;
            line-height: 1.35;
        }
        .status {
            display: inline-flex;
            margin-top: 22px;
            border-radius: 999px;
            padding: 8px 13px;
            color: #198754;
            background: rgba(25, 135, 84, .12);
            font-size: 12px;
            font-weight: 800;
        }
        .note {
            margin-top: 24px;
            border-left: 4px solid #8a4540;
            padding: 12px 14px;
            color: #6c544b;
            background: #f6ead8;
            line-height: 1.65;
        }
        .actions {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            width: min(820px, 100%);
            margin: 18px auto 0;
        }
        .btn {
            min-height: 42px;
            border: 0;
            border-radius: 10px;
            padding: 10px 16px;
            color: #fffaf0;
            background: #5b0303;
            font: inherit;
            font-weight: 700;
            cursor: pointer;
            text-decoration: none;
        }
        .btn.soft {
            color: #5b0303;
            background: #eadcc8;
        }
        @media print {
            body { padding: 0; background: #fff; }
            .proof { width: 100%; border-radius: 0; box-shadow: none; }
            .actions { display: none; }
        }
        @media (max-width: 640px) {
            body { padding: 18px; }
            .proof-head,
            .grid { grid-template-columns: 1fr; }
            .proof-head { display: grid; }
            .proof-code { text-align: left; }
            .proof-body { padding: 24px; }
        }
    </style>
</head>
<body>
    @php
        $code = 'PK-'.str_pad($borrowing->id, 5, '0', STR_PAD_LEFT);
        $backRoute = match (auth()->user()?->role) {
            'admin' => route('borrowings.index'),
            'petugas' => route('petugas.borrowings.index'),
            default => route('user.profile'),
        };
    @endphp

    <main class="proof">
        <header class="proof-head">
            <div class="brand"><span class="mark">PK</span><span>PustakaKita</span></div>
            <div class="proof-code">
                Nomor Bukti
                <strong>{{ $code }}</strong>
            </div>
        </header>
        <section class="proof-body">
            <h1>Bukti Peminjaman Buku</h1>
            <p class="muted">Bukti ini menandakan pengajuan peminjaman sudah disetujui oleh pengelola PustakaKita.</p>

            <div class="grid">
                <div class="item"><span>Nama Peminjam</span><strong>{{ $borrowing->user->name }}</strong></div>
                <div class="item"><span>Email</span><strong>{{ $borrowing->user->email }}</strong></div>
                <div class="item"><span>Judul Buku</span><strong>{{ $borrowing->book->title }}</strong></div>
                <div class="item"><span>Penulis</span><strong>{{ $borrowing->book->author ?: '-' }}</strong></div>
                <div class="item"><span>Kategori</span><strong>{{ $borrowing->book->category->name ?? '-' }}</strong></div>
                <div class="item"><span>Status</span><strong>Disetujui</strong></div>
                <div class="item"><span>Tanggal Pinjam</span><strong>{{ optional($borrowing->borrowed_at)->format('d M Y') ?: '-' }}</strong></div>
                <div class="item"><span>Tenggat Pengembalian</span><strong>{{ optional($borrowing->deadline_at)->format('d M Y') ?: '-' }}</strong></div>
            </div>

            <div class="status">Peminjaman disetujui</div>
            <div class="note">Tunjukkan bukti ini kepada petugas saat mengambil buku. Kembalikan buku sebelum tanggal tenggat agar riwayat peminjaman tetap baik.</div>
        </section>
    </main>

    <div class="actions">
        <a class="btn soft" href="{{ $backRoute }}">Kembali</a>
        <button class="btn" type="button" onclick="window.print()">Cetak Bukti</button>
    </div>
</body>
</html>
