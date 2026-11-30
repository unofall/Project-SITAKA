<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

class LoginController extends Controller
{
    public function login()
    {
        return view('auth.login');
    }

    public function auth(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'password.required' => 'Password wajib diisi.',
        ]);

        // Hanya akun aktif yang boleh diautentikasi.
        $credentials['status'] = 1;

        if (!Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()->withErrors([
                'email' => 'Email atau password salah, atau akun Anda nonaktif.',
            ])->onlyInput('email');
        }

        $request->session()->regenerate();
        $user = Auth::user();

        // Role tetap siswa; nama route lama orang-tua.dashboard boleh dipakai.
        $dashboard = match ($user->role) {
            'super_admin' => 'super-admin.dashboard',
            'guru' => 'guru.dashboard',
            'siswa' => Route::has('siswa.dashboard') ? 'siswa.dashboard' : 'orang-tua.dashboard',
            default => null,
        };

        if ($dashboard && Route::has($dashboard)) {
            return redirect()->route($dashboard);
        }

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return back()->withErrors([
            'email' => 'Role akun tidak memiliki akses atau dashboard belum tersedia.',
        ])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Anda berhasil logout.');
    }
}
