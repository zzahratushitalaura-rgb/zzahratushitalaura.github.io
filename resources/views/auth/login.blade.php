@extends('layouts.auth')

@section('title', 'Login')

@section('content')
    @php
        $currentRole = $role ?? 'user';
        $roleText = [
            'admin' => ['Admin', 'Akses khusus pengelola untuk mengatur sistem dan memantau operasional perpustakaan.'],
            'petugas' => ['Petugas', 'Validasi peminjaman, pengembalian, dan koleksi buku.'],
            'user' => ['User', 'Masuk untuk melihat katalog dan mengelola peminjaman.'],
        ][$currentRole];
    @endphp

    <div class="login-role-lock">
        <span>{{ $roleText[0] }}</span>
        <small>{{ $roleText[1] }}</small>
    </div>

    <h2 style="margin:0 0 8px;font-size:32px">{{ $currentRole === 'admin' ? 'Masuk Panel Admin' : 'Masuk '.$roleText[0] }}</h2>
    <p style="margin:0 0 20px;color:#8a7a69">{{ $currentRole === 'admin' ? 'Gunakan akun admin resmi untuk membuka ruang kendali PustakaKita.' : 'Gunakan akun '.strtolower($roleText[0]).' yang sudah terdaftar.' }}</p>

    @if(session('success')) <div class="success">{{ session('success') }}</div> @endif
    @if($errors->any()) <div class="error">{{ $errors->first() }}</div> @endif

    <form method="POST" action="{{ route('login.store') }}">
        @csrf
        <input type="hidden" name="role" value="{{ $currentRole }}">
        <label>Email
            <input type="email" name="email" value="{{ old('email') }}" placeholder="{{ $currentRole }}@pustakakita.test" required>
        </label>
        <label>Password
            <span class="password-wrap">
                <input id="password" type="password" name="password" placeholder="password" required>
                <button type="button" data-toggle-password="password">Lihat</button>
            </span>
        </label>
        <label style="display:flex;align-items:center;gap:8px;grid-template-columns:auto 1fr">
            <input style="width:auto;min-height:auto" type="checkbox" name="remember" value="1"> Remember me
        </label>
        <button class="btn" type="submit">Masuk Dashboard</button>
    </form>
    <div class="links">
        @if(in_array($currentRole, ['admin', 'petugas'], true))
            <a href="{{ route('login.role', 'user') }}">Login user</a>
        @else
            <a href="{{ route('register') }}">Buat akun user</a>
            <a href="{{ route('landing') }}">Kembali</a>
        @endif
    </div>
@endsection
