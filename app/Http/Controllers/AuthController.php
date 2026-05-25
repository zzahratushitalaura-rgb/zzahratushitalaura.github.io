<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class AuthController extends Controller
{
    public function showLogin(?string $role = null)
    {
        return view('auth.login', ['role' => $role]);
    }

    public function switchLogin(Request $request, string $role)
    {
        abort_unless(in_array($role, ['admin', 'petugas', 'user'], true), 404);

        if (Auth::check() && Auth::user()->role !== $role) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
        }

        return redirect()->route('login.role', $role);
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
            'role' => ['nullable', 'in:admin,petugas,user'],
        ]);

        $selectedRole = $credentials['role'] ?? null;
        unset($credentials['role']);

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()->withErrors(['email' => 'Email atau password tidak sesuai.'])->onlyInput('email');
        }

        $request->session()->regenerate();

        if ($selectedRole && Auth::user()->role !== $selectedRole) {
            $actualRole = Auth::user()->role;
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login.role', $selectedRole)
                ->withErrors(['email' => 'Akun ini terdaftar sebagai '.$actualRole.', bukan '.$selectedRole.'.'])
                ->onlyInput('email');
        }

        $request->session()->forget('url.intended');

        return redirect($this->redirectTo(Auth::user()->role))->with('success', 'Login berhasil. Selamat datang kembali.');
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'username' => ['required', 'string', 'max:60', 'unique:users,username'],
            'email' => ['required', 'email', 'max:120', 'unique:users,email'],
            'address' => ['nullable', 'string', 'max:500'],
            'password' => ['required', 'confirmed', Password::min(8)],
        ]);

        $data['name'] = $data['username'];
        $data['password'] = Hash::make($data['password']);
        $data['role'] = 'user';

        User::create($data);

        return redirect()->route('user.login')->with('success', 'Registrasi berhasil. Silakan login terlebih dahulu.');
    }

    public function logout(Request $request)
    {
        $role = Auth::user()?->role;

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        $route = match ($role) {
            'admin' => 'admin.login',
            'petugas' => 'petugas.login',
            default => 'landing',
        };

        return redirect()->route($route)->with('success', 'Kamu sudah logout.');
    }

    private function redirectTo(string $role): string
    {
        return match ($role) {
            'admin' => route('admin.dashboard'),
            'petugas' => route('petugas.dashboard'),
            default => route('user.home'),
        };
    }
}
