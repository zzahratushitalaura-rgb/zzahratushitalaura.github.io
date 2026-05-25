@extends('layouts.app')

@php
    $roleTitle = match(request('role')) {
        'user' => 'Data Pengguna',
        'petugas' => 'Data Petugas',
        'admin' => 'Data Admin',
        default => 'Data Akun',
    };
@endphp

@section('title', $roleTitle)
@section('subtitle', 'Kelola akun, kontak, dan hak akses PustakaKita')

@section('content')
    <div class="toolbar">
        <form class="searchbar" method="GET">
            <input name="search" value="{{ request('search') }}" placeholder="Cari nama atau email">
            <select name="role">
                <option value="">Semua role</option>
                @foreach(['admin', 'petugas', 'user'] as $role)
                    <option value="{{ $role }}" @selected(request('role') === $role)>{{ ucfirst($role) }}</option>
                @endforeach
            </select>
            <button class="btn soft" type="submit">Filter</button>
        </form>
        <a class="btn" href="{{ route('users.create') }}">Tambah Akun</a>
    </div>
    <div class="card panel table-wrap">
        <table>
            <thead><tr><th>Nama</th><th>Kontak</th><th>Role</th><th>Aksi</th></tr></thead>
            <tbody>
            @foreach($users as $user)
                <tr>
                    <td><strong>{{ $user->name }}</strong><div class="muted">{{ $user->username }}</div></td>
                    <td>{{ $user->email }}<div class="muted">{{ $user->phone }}</div></td>
                    <td><span class="badge">{{ $user->role }}</span></td>
                    <td style="display:flex;gap:8px;flex-wrap:wrap">
                        <a class="btn soft" href="{{ route('users.edit', $user) }}">Edit</a>
                        @if($user->id !== auth()->id())
                            <form method="POST" action="{{ route('users.destroy', $user) }}" onsubmit="return confirm('Hapus akun ini?')">@csrf @method('DELETE')<button class="btn danger" type="submit">Hapus</button></form>
                        @endif
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
        {{ $users->links() }}
    </div>
@endsection
