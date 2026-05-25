<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, ...$roles)
    {
        if (! auth()->check()) {
            return redirect()->route('login');
        }

        if (! in_array(auth()->user()->role, $roles, true)) {
            $targetRole = $this->loginRoleFor($roles);

            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login.role', $targetRole)
                ->with('success', 'Silakan login ulang sebagai '.$targetRole.' untuk membuka halaman tersebut.');
        }

        return $next($request);
    }

    private function loginRoleFor(array $roles): string
    {
        return in_array('user', $roles, true) ? 'user' : $roles[0];
    }
}
