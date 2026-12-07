<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    public function handle(Request $request, Closure $next, string $role): Response
    {
        $guard = match ($role) {
            'admin' => 'admin',
            'pelanggan' => 'pelanggan',
            default => null,
        };
        $user = $guard ? Auth::guard($guard)->user() : null;

        if ($user && $user->role === $role) {
            return $next($request);
        }

        if (Auth::guard('admin')->check()) {
            return redirect()->route('admin.dashboard')
                ->with('error', 'Akses ditolak! Halaman tersebut khusus pelanggan.');
        }

        if (Auth::guard('pelanggan')->check()) {
            return redirect()->route('home')
                ->with('error', 'Akses ditolak! Halaman tersebut khusus admin.');
        }

        return redirect()->route('login')
            ->with('error', 'Silakan login dengan akun yang sesuai untuk melanjutkan.');
    }
}
