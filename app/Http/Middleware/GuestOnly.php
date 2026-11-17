<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class GuestOnly
{
     public function handle(Request $request, Closure $next): Response
    {
        if (Auth::check()) {
            return match (Auth::user()->role) {
                'super_admin' => redirect()->route('super-admin.dashboard'),
                'guru' => redirect()->route('guru.dashboard'),
                'orang_tua' => redirect()->route('orang-tua.dashboard'),
                default => $this->logoutInvalidRole($request),
            };
        }

        return $next($request);
    }

    private function logoutInvalidRole(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
