@extends('layouts.app')

@section('title', $managedUser->exists ? 'Edit Akun' : 'Tambah Akun')
@section('subtitle', 'Kelola data user, petugas, dan admin')

@section('content')
    <form class="card panel" method="POST" action="{{ $managedUser->exists ? route('users.update', $managedUser) : route('users.store') }}">
        @csrf
        @if($managedUser->exists) @method('PUT') @endif
        <div class="form-grid">
            <label>Nama <input name="name" value="{{ old('name', $managedUser->name) }}" required></label>
            <label>Username <input name="username" value="{{ old('username', $managedUser->username) }}" required></label>
            <label>Email <input type="email" name="email" value="{{ old('email', $managedUser->email) }}" required></label>
            <label>Nomor HP <input name="phone" value="{{ old('phone', $managedUser->phone) }}"></label>
            <label>Password <input type="password" name="password" {{ $managedUser->exists ? '' : 'required' }}></label>
            <label>Konfirmasi Password <input type="password" name="password_confirmation" {{ $managedUser->exists ? '' : 'required' }}></label>
            <label>Role
                <select name="role" required>
                    @foreach(['admin', 'petugas', 'user'] as $role)
                        <option value="{{ $role }}" @selected(old('role', $managedUser->role) === $role)>{{ ucfirst($role) }}</option>
                    @endforeach
                </select>
            </label>
        </div>
        <label style="margin-top:16px">Alamat <textarea name="address">{{ old('address', $managedUser->address) }}</textarea></label>
        <div style="display:flex;gap:10px;margin-top:18px">
            <button class="btn" type="submit">Simpan Akun</button>
            <a class="btn soft" href="{{ route('users.index') }}">Batal</a>
        </div>
    </form>
@endsection
