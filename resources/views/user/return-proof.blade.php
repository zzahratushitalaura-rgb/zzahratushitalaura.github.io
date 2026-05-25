<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bukti Pengembalian - PustakaKita</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            min-height: 100vh;
            padding: 28px;
            color: #321613;
            background: #f5ead9;
            font-family: Poppins, system-ui, sans-serif;
        }
        .proof {
            width: min(820px, 100%);
            margin: 0 auto;
            overflow: hidden;
            border: 1px solid #dfcbb0;
            border-radius: 12px;
            background: #fffaf0;
            box-shadow: 0 22px 60px rgba(91, 3, 3, .12);
        }
        .proof-head {
            display: flex;
            justify-content: space-between;
            gap: 22px;
            padding: 24px 30px;
            color: #fffaf0;
            background: linear-gradient(135deg, #244236, #3f6f5b);
        }
        .brand { display: flex; align-items: center; gap: 11px; font-weight: 800; }
        .mark {
            width: 40px;
            height: 40px;
            display: grid;
            place-items: center;
            border-radius: 9px;
            color: #244236;
            background: #fff3d8;
        }
        .proof-code { text-align: right; font-size: 12px; color: #d9efe3; }
        .proof-code strong { display: block; margin-top: 4px; color: #fffaf0; font-size: 18px; }
        .proof-body { padding: 30px; }
        h1 { margin: 0 0 8px; font-size: 27px; line-height: 1.15; }
        .muted { margin: 0 0 22px; color: #80665d; line-height: 1.6; }
        .grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 13px; }
        .item {
            border: 1px solid #eadcc8;
            border-radius: 9px;
            padding: 13px 15px;
            background: #fffdf8;
        }
        .item span {
            display: block;
            color: #3f6f5b;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: .06em;
            text-transform: uppercase;
        }
        .item strong { display: block; margin-top: 6px; color: #321613; line-height: 1.35; }
        .status {
            display: inline-flex;
            margin-top: 20px;
            border-radius: 999px;
            padding: 7px 12px;
            color: #198754;
            background: rgba(25, 135, 84, .12);
            font-size: 12px;
            font-weight: 800;
        }
        .note {
            margin-top: 22px;
            border-left: 4px solid #3f6f5b;
            padding: 11px 14px;
            color: #5d524b;
            background: #edf5ed;
            line-height: 1.65;
        }
        .actions {
            display: flex;
            justify-content: flex-end;
            gap: 9px;
            width: min(820px, 100%);
            margin: 16px auto 0;
        }
        .btn {
            min-height: 36px;
            border: 0;
            border-radius: 9px;
            padding: 8px 13px;
            color: #fffaf0;
            background: #244236;
            font: inherit;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            text-decoration: none;
        }
        .btn.soft { color: #244236; background: #dcebdc; }
        @media print {
            body { padding: 0; background: #fff; }
            .proof { width: 100%; border-radius: 0; box-shadow: none; }
            .actions { display: none; }
        }
        @media (max-width: 640px) {
            body { padding: 16px; }
            .proof-head,
            .grid { grid-template-columns: 1fr; }
            .proof-head { display: grid; }
            .proof-code { text-align: left; }
            .proof-body { padding: 22px; }
        }
    </style>
</head>
<body>
    @php
        $code = 'RT-'.str_pad($returnRecord->id, 5, '0', STR_PAD_LEFT);
        $backRoute = route('user.profile');
    @endphp

    <main class="proof">
        <header class="proof-head">
            <div class="brand"><span class="mark">PK</span><span>PustakaKita</span></div>
            <div class="proof-code">
                Nomor Bukti Pengembalian
                <strong>{{ $code }}</strong>
            </div>
        </header>
        <section class="proof-body">
            <h1>Bukti Pengembalian Buku</h1>
            <p class="muted">Bukti ini menandakan buku sudah dicatat kembali ke koleksi PustakaKita.</p>

            <div class="grid">
                <div class="item"><span>Nama Peminjam</span><strong>{{ $borrowing->user->name }}</strong></div>
                <div class="item"><span>Email</span><strong>{{ $borrowing->user->email }}</strong></div>
                <div class="item"><span>Judul Buku</span><strong>{{ $borrowing->book->title }}</strong></div>
                <div class="item"><span>Penulis</span><strong>{{ $borrowing->book->author ?: '-' }}</strong></div>
                <div class="item"><span>Tanggal Pinjam</span><strong>{{ optional($borrowing->borrowed_at)->format('d M Y') ?: '-' }}</strong></div>
                <div class="item"><span>Tenggat</span><strong>{{ optional($borrowing->deadline_at)->format('d M Y') ?: '-' }}</strong></div>
                <div class="item"><span>Tanggal Kembali</span><strong>{{ optional($returnRecord->returned_at)->format('d M Y') ?: '-' }}</strong></div>
                <div class="item"><span>Denda</span><strong>Rp {{ number_format($returnRecord->fine, 0, ',', '.') }}</strong></div>
            </div>

            <div class="status">Pengembalian selesai</div>
            <div class="note">
                Keterlambatan: {{ $returnRecord->late_days }} hari.
                {{ $returnRecord->note ?: 'Terima kasih sudah mengembalikan buku.' }}
            </div>
        </section>
    </main>

    <div class="actions">
        <a class="btn soft" href="{{ $backRoute }}">Kembali</a>
        <button class="btn" type="button" onclick="window.print()">Cetak Bukti</button>
    </div>
</body>
</html>
