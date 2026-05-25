@extends('layouts.auth')

@section('title', 'Register')

@section('content')
    <h2 style="margin:0 0 8px;color:#651414;font-size:28px;line-height:1.15">Register User</h2>
    <p style="margin:0 0 22px;color:#8a7a69;font-size:13px;line-height:1.6">Akun baru otomatis terdaftar sebagai pengguna. Setelah registrasi berhasil, silakan login untuk masuk ke dashboard.</p>

    @if($errors->any()) <div class="error">{{ $errors->first() }}</div> @endif

    <form method="POST" action="{{ route('register.store') }}">
        @csrf
        <div class="form-grid">
            <label>Username
                <input name="username" value="{{ old('username') }}" required placeholder="contoh: nadia">
            </label>
            <label>Email
                <input type="email" name="email" value="{{ old('email') }}" required placeholder="nama@email.com">
            </label>
            <label class="span-2">Alamat Wilayah Bogor
                <select name="address" required>
                    <option value="" disabled {{ old('address') ? '' : 'selected' }}>Pilih kecamatan / wilayah</option>
                    @foreach([
                        'Bogor Tengah, Kota Bogor',
                        'Bogor Barat, Kota Bogor',
                        'Bogor Timur, Kota Bogor',
                        'Bogor Utara, Kota Bogor',
                        'Bogor Selatan, Kota Bogor',
                        'Tanah Sareal, Kota Bogor',
                        'Cibinong, Kabupaten Bogor',
                        'Cileungsi, Kabupaten Bogor',
                        'Gunung Putri, Kabupaten Bogor',
                        'Bojonggede, Kabupaten Bogor',
                        'Dramaga, Kabupaten Bogor',
                        'Ciawi, Kabupaten Bogor',
                        'Cisarua, Kabupaten Bogor',
                        'Leuwiliang, Kabupaten Bogor',
                        'Parung, Kabupaten Bogor',
                    ] as $area)
                        <option value="{{ $area }}" @selected(old('address') === $area)>{{ $area }}</option>
                    @endforeach
                </select>
                <span class="helper">Pilih alamat terdekat dengan domisili anggota.</span>
            </label>
            <label>Password
                <span class="password-wrap">
                    <input id="password" type="password" name="password" required placeholder="Minimal 8 karakter">
                    <button type="button" data-toggle-password="password">Lihat</button>
                </span>
            </label>
            <label>Konfirmasi Password
                <input type="password" name="password_confirmation" required placeholder="Ulangi password">
            </label>
        </div>
        <button class="btn" type="submit">Daftar Sekarang</button>
    </form>
    <div class="links">
        <a href="{{ route('login') }}">Sudah punya akun?</a>
        <a href="{{ route('landing') }}">Kembali</a>
    </div>
@endsection
