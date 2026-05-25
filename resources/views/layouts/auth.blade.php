<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') - PustakaKita</title>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&family=Poppins:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; min-height: 100vh; display: grid; place-items: center; padding: 24px; color: #29241f; background: radial-gradient(circle at 15% 5%, #ead7bd, transparent 28rem), linear-gradient(135deg, #5b0303 0 34%, #f8f3ea 34% 100%); font-family: Poppins, system-ui, sans-serif; font-size: 14px; }
        a { color: inherit; text-decoration: none; }
        .auth { width: min(1160px, 100%); display: grid; grid-template-columns: 450px 1fr; overflow: hidden; border: 1px solid rgba(255, 250, 240, .42); border-radius: 22px; background: #fffdf8; box-shadow: 0 34px 90px rgba(47, 3, 3, .22); }
        .side { padding: 42px; color: #fff8ed; background: linear-gradient(145deg, #3f0808, #651414 58%, #9a5148); }
        .side h1 { margin: 62px 0 14px; font-size: 38px; line-height: 1.08; }
        .side p { color: rgba(255, 248, 237, .78); line-height: 1.75; font-size: 14px; }
        .brand { display: flex; align-items: center; gap: 12px; font-weight: 900; font-size: 20px; }
        .mark { width: 40px; height: 40px; display: grid; place-items: center; border-radius: 10px; background: #fff8ed; color: #171412; font-size: 13px; }
        .form { padding: 42px 50px; }
        label { display: grid; gap: 7px; margin-bottom: 13px; color: #76685b; font-size: 12px; font-weight: 800; }
        input, textarea, select { width: 100%; min-height: 44px; border: 1px solid #e7d8c2; border-radius: 10px; padding: 10px 13px; outline: 0; color: #29241f; background: #fff; font: inherit; font-size: 13px; }
        textarea { min-height: 76px; resize: vertical; }
        select { appearance: none; background-image: linear-gradient(45deg, transparent 50%, #651414 50%), linear-gradient(135deg, #651414 50%, transparent 50%); background-position: calc(100% - 18px) 19px, calc(100% - 12px) 19px; background-size: 6px 6px, 6px 6px; background-repeat: no-repeat; }
        input:focus, textarea:focus, select:focus { border-color: #651414; box-shadow: 0 0 0 4px rgba(101, 20, 20, .13); }
        .btn { width: 100%; min-height: 48px; border: 0; border-radius: 12px; color: #fffaf0; background: #651414; font-weight: 900; cursor: pointer; box-shadow: 0 14px 24px rgba(101, 20, 20, .18); }
        .links { display: flex; justify-content: space-between; gap: 12px; margin-top: 16px; color: #8a7a69; font-size: 14px; font-weight: 700; }
        .error { margin-bottom: 14px; border-radius: 14px; padding: 12px; color: #bd3131; background: rgba(189, 49, 49, .10); }
        .success { margin-bottom: 14px; border-radius: 14px; padding: 12px; color: #198754; background: rgba(25, 135, 84, .12); }
        .password-wrap { position: relative; }
        .password-wrap button { position: absolute; right: 7px; top: 7px; border: 0; border-radius: 8px; padding: 6px 10px; background: #f0e4d2; cursor: pointer; font-weight: 800; }
        .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 0 14px; }
        .span-2 { grid-column: 1 / -1; }
        .helper { margin-top: -6px; color: #9a8b7d; font-size: 12px; font-weight: 500; }
        .contact-row { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; }
        .login-role-lock { margin-bottom: 22px; border: 1px solid #eadcc8; border-radius: 18px; padding: 16px; background: linear-gradient(135deg, #fffaf0, #f4eadc); color: #651414; }
        .login-role-lock span { display: block; font-size: 18px; font-weight: 900; }
        .login-role-lock small { display: block; margin-top: 5px; color: #8a4540; line-height: 1.55; font-weight: 600; }
        body.auth-role-admin {
            color: #3a1714;
            background:
                radial-gradient(circle at 15% 12%, rgba(255, 250, 240, .5), transparent 20rem),
                radial-gradient(circle at 86% 18%, rgba(184, 117, 86, .26), transparent 22rem),
                linear-gradient(135deg, #5b0303 0 42%, #f8f0e1 42% 100%);
            font-family: Manrope, Poppins, system-ui, sans-serif;
        }
        .auth.admin-auth {
            border-color: rgba(255, 250, 240, .56);
            background: #fffaf0;
            box-shadow: 0 38px 100px rgba(67, 6, 6, .32);
        }
        .admin-auth .side {
            position: relative;
            overflow: hidden;
            background:
                linear-gradient(150deg, rgba(255, 250, 240, .14), transparent 34%),
                linear-gradient(145deg, #3b0202, #5b0303 56%, #8a4540);
        }
        .admin-auth .side::after {
            content: "ADMIN";
            position: absolute;
            right: -18px;
            bottom: 18px;
            color: rgba(255, 250, 240, .08);
            font-size: 84px;
            font-weight: 800;
            letter-spacing: .08em;
        }
        .admin-auth .mark {
            color: #5b0303;
            background: #fff3d8;
            box-shadow: 0 12px 24px rgba(0, 0, 0, .22);
        }
        .admin-auth .brand { font-weight: 800; letter-spacing: .01em; }
        .admin-auth .side h1 {
            color: #fffaf0;
            font-family: Manrope, Poppins, system-ui, sans-serif;
            font-weight: 800;
            letter-spacing: -.01em;
        }
        .admin-auth .side p { color: rgba(255, 250, 240, .78); }
        .admin-auth .form {
            background:
                linear-gradient(180deg, rgba(91, 3, 3, .06), transparent 14rem),
                #fffaf0;
        }
        .admin-auth .form h2 {
            color: #3a1714;
            font-family: Manrope, Poppins, system-ui, sans-serif;
            font-weight: 800;
            letter-spacing: -.01em;
        }
        .admin-auth .login-role-lock {
            border-color: #ead8bd;
            background: linear-gradient(135deg, #fff7e7, #f4e4ca);
            color: #5b0303;
        }
        .admin-auth .login-role-lock span { font-weight: 800; }
        .admin-auth .login-role-lock small { color: #8a4540; font-weight: 500; }
        .admin-auth label { color: #765246; font-weight: 700; }
        .admin-auth input {
            border-color: #e5d3b8;
            background: #fffdf8;
        }
        .admin-auth input:focus,
        .admin-auth textarea:focus,
        .admin-auth select:focus {
            border-color: #8a4540;
            box-shadow: 0 0 0 4px rgba(138, 69, 64, .14);
        }
        .admin-auth .btn {
            color: #fffaf0;
            background: linear-gradient(135deg, #5b0303, #8a4540);
            font-weight: 600;
            letter-spacing: .01em;
            box-shadow: 0 14px 26px rgba(91, 3, 3, .22);
        }
        .admin-auth .password-wrap button {
            color: #5b0303;
            background: #f2e3cb;
            font-weight: 600;
        }
        .admin-auth .links { color: #8a6a5f; font-weight: 600; }
        @media (max-width: 820px) { .auth { grid-template-columns: 1fr; } .side h1 { margin-top: 28px; } }
        @media (max-width: 620px) { body { padding: 0; } .auth { border-radius: 0; } .form, .side { padding: 28px 22px; } .form-grid, .contact-row { grid-template-columns: 1fr; } }
    </style>
</head>
<body class="auth-role-{{ $role ?? 'user' }}">
<main class="auth {{ ($role ?? 'user') === 'admin' ? 'admin-auth' : '' }}">
    @php
        $sideRole = $role ?? 'user';
        $brandRoute = match ($sideRole) {
            'admin' => route('admin.login'),
            'petugas' => route('petugas.login'),
            default => route('landing'),
        };
        $sideCopy = [
            'admin' => ['Ruang kendali PustakaKita.', 'Masuk sebagai admin untuk mengatur dashboard, laporan, data pengguna, petugas, kategori, dan ulasan.'],
            'petugas' => ['Layanan perpustakaan lebih tertata.', 'Masuk sebagai petugas untuk memvalidasi peminjaman, mencatat pengembalian, dan menjaga koleksi tetap rapi.'],
            'user' => ['Daftar anggota perpustakaan jadi lebih mudah.', 'Pilih wilayah Bogor, buat akun, lalu gunakan akun untuk meminjam buku dan memantau status peminjaman.'],
        ][$sideRole];
    @endphp
    <section class="side">
        <a class="brand" href="{{ $brandRoute }}"><span class="mark">PK</span>PustakaKita</a>
        <h1>{{ $sideCopy[0] }}</h1>
        <p>{{ $sideCopy[1] }}</p>
    </section>
    <section class="form">
        @yield('content')
    </section>
</main>
<script>
    document.querySelectorAll('[data-toggle-password]').forEach(function (button) {
        button.addEventListener('click', function () {
            const input = document.getElementById(button.dataset.togglePassword);
            input.type = input.type === 'password' ? 'text' : 'password';
        });
    });
</script>
</body>
</html>
