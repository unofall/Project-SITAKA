<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PpdbController;
use App\Http\Controllers\SuperAdmin\GuruController;
use App\Http\Controllers\SuperAdmin\HomeController as SuperAdminHomeController;
use App\Http\Controllers\SuperAdmin\PpdbController as SuperAdminPpdbController;
use App\Http\Controllers\SuperAdmin\SiswaController;
use App\Http\Controllers\SuperAdmin\UserController;
use App\Http\Controllers\SuperAdmin\TahunAjaranController;
use App\Http\Controllers\SuperAdmin\KelasController;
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
Route::post('/ppdb/daftar', [PpdbController::class, 'store'])
    ->middleware('throttle:10,1')
    ->name('ppdb.store');
Route::get('/ppdb/hasil', [PpdbController::class, 'hasil'])->name('ppdb.hasil');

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

Route::middleware(['auth', 'active', 'role:super_admin'])
    ->prefix('super-admin')
    ->name('super-admin.')
    ->group(function () {
        Route::get('/dashboard', [SuperAdminHomeController::class, 'dashboard'])->name('dashboard');

        Route::get('/data-user', [UserController::class, 'index'])->name('data-user');
        Route::patch('/ubah-status-user/{id}', [UserController::class, 'ubahStatus'])->name('ubah-status');
        Route::delete('/delete-user/{id}', [UserController::class, 'delete']);

        Route::get('/data-guru', [GuruController::class, 'index']);
        Route::get('/create-guru', [GuruController::class, 'create']);
        Route::post('/add-guru', [GuruController::class, 'add']);
        Route::get('/edit-guru/{id}', [GuruController::class, 'edit']);
        Route::put('/update-guru/{id}', [GuruController::class, 'update']);
        Route::delete('/delete-guru/{id}', [GuruController::class, 'delete']);

        Route::get('/data-siswa', [SiswaController::class, 'index'])->name('super-admin.data-siswa');
        // Detail siswa
        Route::get('/detail-siswa/{id}', [SiswaController::class, 'detail']);
        // Edit siswa
        Route::get('/edit-siswa/{id}', [SiswaController::class, 'edit']);
        // Update siswa
        Route::put('/update-siswa/{id}', [SiswaController::class, 'update']);
        // Ubah status siswa
        Route::patch('/status-siswa/{id}', [SiswaController::class, 'ubahStatus']);
        // Lihat foto siswa
        Route::get('/data-siswa/{id}/foto', [SiswaController::class, 'foto']);

        Route::get('/data-orang-tua', function () {
            return view('super-admin.orang-tua.index');
        });

        Route::get('/data-kelas', function () {
            return view('super-admin.kelas.index');
        });
        // Kelola Kelas & Rombel
        Route::get('/data-kelas', [KelasController::class, 'index']);
        Route::post('/add-kelas', [KelasController::class, 'add']);
        Route::get('/detail-kelas/{id}', [KelasController::class, 'detail']);
        Route::put('/update-kelas/{id}', [KelasController::class, 'update']);
        Route::delete('/delete-kelas/{id}', [KelasController::class, 'delete']);

        Route::get('/data-tahun-ajaran', [TahunAjaranController::class, 'index']);
        Route::post('/add-tahun-ajaran', [TahunAjaranController::class, 'add']);
        Route::put('/update-tahun-ajaran/{id}', [TahunAjaranController::class, 'update']);
        Route::patch('/aktifkan-tahun-ajaran/{id}', [TahunAjaranController::class, 'aktifkan']);
        Route::delete('/delete-tahun-ajaran/{id}', [TahunAjaranController::class, 'delete']);

        Route::get('/data-ppdb', [SuperAdminPpdbController::class, 'index']);
        Route::get('/data-ppdb/{id}', [SuperAdminPpdbController::class, 'detail']);

        // Unduh dokumen
        Route::get('/data-ppdb/{id}/dokumen/{dokumenId}', [SuperAdminPpdbController::class, 'dokumen']);
        // Lihat dokumen
        Route::get('/data-ppdb/{id}/dokumen/{dokumenId}/lihat', [SuperAdminPpdbController::class, 'lihatDokumen']);
        // Verifikasi dokumen
        Route::patch('/data-ppdb/{id}/dokumen/{dokumenId}', [SuperAdminPpdbController::class, 'verifikasiDokumen']);
        // Simpan seluruh verifikasi dokumen PPDB
        Route::patch('/data-ppdb/{id}/verifikasi', [SuperAdminPpdbController::class, 'verifikasiSemua']);
        // Terima calon siswa
        Route::post('/data-ppdb/{id}/terima', [SuperAdminPpdbController::class, 'terima']);
        // Tolak calon siswa
        Route::patch('/data-ppdb/{id}/tolak', [SuperAdminPpdbController::class, 'tolak']);
        Route::delete('/delete-ppdb/{id}', [SuperAdminPpdbController::class, 'delete']);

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

Route::middleware(['auth', 'active', 'role:guru'])
    ->prefix('guru')
    ->name('guru.')
    ->group(function () {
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
