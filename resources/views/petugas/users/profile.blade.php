@extends('layouts.app')

@section('title', 'Profile')
@section('subtitle', 'Perbarui identitas akun dan keamanan login')

@section('content')
    <section class="admin-profile">
        <div class="profile-summary card panel">
            <span class="profile-avatar">{{ strtoupper(substr($user->name, 0, 2)) }}</span>
            <h2>{{ $user->name }}</h2>
            <p>{{ ucfirst($user->role) }} PustakaKita</p>
            <div class="profile-meta">
                <span>{{ $user->email }}</span>
                <span>{{ $user->phone ?: 'Nomor belum diisi' }}</span>
            </div>
        </div>

        <form class="card panel profile-form" method="POST" action="{{ route('petugas.profile.update') }}">
            @csrf
            @method('PATCH')
            <div class="form-grid">
                <label>Nama
                    <input name="name" value="{{ old('name', $user->name) }}" required>
                </label>
                <label>Username
                    <input name="username" value="{{ old('username', $user->username) }}" required>
                </label>
                <label>Email
                    <input type="email" name="email" value="{{ old('email', $user->email) }}" required>
                </label>
                <label>Nomor HP
                    <input name="phone" value="{{ old('phone', $user->phone) }}">
                </label>
                <label class="span-2">Alamat
                    <input name="address" value="{{ old('address', $user->address) }}">
                </label>
                <label>Password Baru
                    <input type="password" name="password" placeholder="Kosongkan jika tidak diganti">
                </label>
                <label>Konfirmasi Password
                    <input type="password" name="password_confirmation" placeholder="Ulangi password baru">
                </label>
            </div>
            <button class="btn" type="submit">Simpan Profile</button>
        </form>
    </section>
@endsection
