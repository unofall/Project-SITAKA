<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PpdbController;
use App\Http\Controllers\SuperAdmin\GuruController;
use App\Http\Controllers\SuperAdmin\HomeController as SuperAdminHomeController;
use App\Http\Controllers\SuperAdmin\UserController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes - SIATAKA (TK Ade Irma)
|--------------------------------------------------------------------------
|
| Alur PPDB & Autentikasi:
| - Formulir PPDB dapat diisi langsung oleh orang tua tanpa registrasi akun lebih dulu.
| - Akun orang tua diaktivasi/diinput oleh Super Admin/Admin setelah berkas diverifikasi.
| - Orang tua login ke sistem menggunakan NIK Anak.
|
*/

// ==========================================
// 1. COMPANY PROFILE / WEBSITE PUBLIK
// ==========================================
Route::get('/', [CompanyController::class, 'index']);
Route::get('/tentang', function () {
    return view('company-profile.tentang');
})->name('tentang');

Route::get('/program', function () {
    return view('company-profile.program');
})->name('program');

Route::get('/guru', function () {
    return view('company-profile.guru');
})->name('guru');

Route::get('/fasilitas', function () {
    return view('company-profile.fasilitas');
})->name('fasilitas');

Route::get('/galeri', function () {
    return view('company-profile.galeri');
})->name('galeri');

Route::get('/berita', function () {
    return view('company-profile.berita');
})->name('berita');

Route::get('/berita/{slug}', function ($slug) {
    return view('company-profile.detail-berita', compact('slug'));
})->name('berita.detail');

// Informasi PPDB
Route::get('/ppdb', function () {
    return view('company-profile.ppdb');
})->name('ppdb.info');

// Formulir Pendaftaran PPDB Langsung (Tanpa Buat Akun)
Route::get('/daftar-ppdb', function () {
    return view('company-profile.daftar-ppdb');
})->name('ppdb.daftar');

Route::post('/daftar-ppdb', function () {
    // TODO: Simpan ke tabel calon_siswa / pendaftaran_ppdb di controller
    return redirect()->back()->with('success', 'Pendaftaran PPDB berhasil dikirim.');
})->name('ppdb.store');

Route::get('/kontak', function () {
    return view('company-profile.kontak');
})->name('kontak');

// ==========================================
// 2. AUTHENTICATION
// ==========================================

Route::get('/login', [LoginController::class, 'login'])->name('login');
Route::post('/auth', [LoginController::class, 'auth']);
Route::get('/logout', [LoginController::class, 'logout'])->name('logout');


Route::get('/register', function () {
    return view('auth.register');
})->name('register');
Route::post('/ppdb/daftar', [PpdbController::class, 'store'])->middleware('throttle:10,1')->name('ppdb.store');
Route::get('/ppdb/hasil', [PpdbController::class, 'hasil'])
    ->name('ppdb.hasil');

// Download PDF pendaftaran
Route::get('/ppdb/hasil/pdf', [PpdbController::class, 'downloadPdf'])
    ->middleware('throttle:10,1')
    ->name('ppdb.pdf');

// Lupa Password
Route::get('/forgot-password', function () {
    return view('auth.forgot-password');
})->name('password.request');

// Reset Password
Route::get('/reset-password/{token}', function ($token) {
    return view('auth.reset-password', compact('token'));
})->name('password.reset');

Route::middleware(['auth', 'role:super_admin'])->prefix('super-admin')->name('super-admin.')->group(function () {
        Route::get('/dashboard',[SuperAdminHomeController::class, 'dashboard'])->name('dashboard');

        Route::get('/data-user',[UserController::class, 'index'])->name('data-user');
        Route::patch('/ubah-status-user/{id}', [UserController::class, 'ubahStatus'])->name('ubah-status');
        Route::delete('/delete-user/{id}',[UserController::class, 'delete']);


        Route::get('/data-guru',[GuruController::class, 'index']);
        Route::get('/create-guru',[GuruController::class, 'create']);
        Route::post('/add-guru',[GuruController::class, 'add']);
        Route::get('/edit-guru/{id}',[GuruController::class, 'edit']);
        Route::post('/update-guru/{id}',[GuruController::class, 'update']);
        Route::get('/delete-guru/{id}',[GuruController::class, 'delete']);


        Route::get('/data-siswa', function () {
            return view('super-admin.siswa.index');
        });

        Route::get('/data-orang-tua', function () {
            return view('super-admin.orang-tua.index');
        });

        Route::get('/data-kelas', function () {
            return view('super-admin.kelas.index');
        });

        Route::get('/data-tahun-ajaran', function () {
            return view('super-admin.tahun-ajaran.index');
        });

        Route::get('/data-ppdb', function () {
            return view('super-admin.ppdb.index');
        });

        Route::get('/absensi-guru', function () {
            return view('super-admin.absensi.guru');
        });

        Route::get('/absensi-siswa', function () {
            return view('super-admin.absensi.siswa');
        });

        Route::get('/berita', function () {
            return view('super-admin.berita.index');
        });

        Route::get('/galeri', function () {
            return view('super-admin.galeri.index');
        });

        Route::get('/profil-sekolah', function () {
            return view('super-admin.profil.index');
        });
    });


Route::middleware(['auth', 'role:guru'])->prefix('guru')->name('guru.')->group(function () {
    Route::get('/dashboard', function () {
            return view('admin-guru.dashboard');
        })->name('dashboard');
});

// Route::prefix('orang-tua')
//     ->name('orang-tua.')
//     ->group(function () {
//         Route::get('/dashboard', function () {
//             return view('orang-tua.dashboard');
//         })->name('dashboard');
//     });
