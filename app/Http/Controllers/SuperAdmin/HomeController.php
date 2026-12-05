<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Guru;
use App\Models\Siswa;
use App\Models\Kelas;
use Illuminate\Support\Facades\DB;

// Contoh controller. Jika Home sudah berisi method lain, salin hanya import
// dan method home() ke controller yang ada, bukan seluruh class ini.
class HomeController extends Controller
{
    public function dashboard()
    {
        $user = request()->user();
        abort_unless($user && $user->role === 'super_admin' && (int) $user->status === 1, 403);

        // Semua periode, kecuali yang secara eksplisit dibatasi tahun ajaran.
        $siswaStatus = Siswa::query()->selectRaw('status, COUNT(*) as jumlah')
            ->groupBy('status')->pluck('jumlah', 'status');
        $ppdbStatus = DB::table('ppdb')->selectRaw('status_daftar, COUNT(*) as jumlah')
            ->groupBy('status_daftar')->pluck('jumlah', 'status_daftar');

        $totalSiswa = (int) $siswaStatus->sum();
        $siswaAktif = (int) $siswaStatus->get('aktif', 0);
        $totalGuru = Guru::query()->count();
        $guruAktif = Guru::query()->where('status', 'aktif')->count();
        $totalPpdb = (int) $ppdbStatus->sum();
        $ppdbPending = (int) $ppdbStatus->get('pending', 0);
        $ppdbDiproses = (int) $ppdbStatus->get('diproses', 0);
        $ppdbMenunggu = $ppdbPending + $ppdbDiproses;
        $ppdbDiterima = (int) $ppdbStatus->get('diterima', 0);
        $ppdbDitolak = (int) $ppdbStatus->get('ditolak', 0);

        // Periode aktif: jangan memilih salah satu secara diam-diam jika ganda.
        $periodeAktif = DB::table('tahun_ajaran')->where('is_active', true)->get();
        $tahunAktif = $periodeAktif->count() === 1 ? $periodeAktif->first() : null;
        $periodeGanda = $periodeAktif->count() > 1;
        $kelasAktif = collect();
        if ($tahunAktif) {
            $jumlahPerKelas = DB::table('siswas')->where('status', 'aktif')
                ->selectRaw('kelas_id, COUNT(*) as jumlah_siswa')->groupBy('kelas_id');
            $kelasAktif = DB::table('kelas as k')
                ->leftJoinSub($jumlahPerKelas, 's', 's.kelas_id', '=', 'k.id')
                ->where('k.thn_ajaran_id', $tahunAktif->id)
                ->select('k.id', 'k.nama_kelas', 'k.tingkat', 'k.kapasitas')
                ->selectRaw('COALESCE(s.jumlah_siswa, 0) as jumlah_siswa')
                ->orderBy('k.nama_kelas')->get();
        }

        // NIS dan NISN hanya untuk siswa aktif, nilai NULL atau string kosong.
        $belumNis = Siswa::query()->where('status', 'aktif')
            ->where(fn ($q) => $q->whereNull('nis')->orWhere('nis', ''))->count();
        $belumNisn = Siswa::query()->where('status', 'aktif')
            ->where(fn ($q) => $q->whereNull('nisn')->orWhere('nisn', ''))->count();

        // Tren enam bulan kalender, termasuk bulan berjalan. Tidak menebak TK A/B.
        $now = now();
        $awal = $now->copy()->startOfMonth()->subMonthsNoOverflow(5);
        $akhir = $now->copy()->startOfMonth()->addMonthNoOverflow();
        $jumlahBulanan = DB::table('ppdb')
            ->where('tgl_daftar', '>=', $awal)->where('tgl_daftar', '<', $akhir)
            ->selectRaw("DATE_FORMAT(tgl_daftar, '%Y-%m') as bulan, COUNT(*) as jumlah")
            ->groupBy('bulan')->pluck('jumlah', 'bulan');
        $chartLabels = [];
        $chartData = [];
        for ($i = 0; $i < 6; $i++) {
            $bulan = $awal->copy()->addMonthsNoOverflow($i);
            $chartLabels[] = $bulan->locale('id')->translatedFormat('M Y');
            $chartData[] = (int) $jumlahBulanan->get($bulan->format('Y-m'), 0);
        }

        // Data minimum saja: tidak mengambil NIK lengkap, alamat, atau penghasilan.
        $ppdbTerbaru = DB::table('ppdb')->whereIn('status_daftar', ['pending', 'diproses'])
            ->select('id', 'no_pendaftaran', 'nama_calon_siswa', 'pilihan_program', 'tgl_daftar', 'status_daftar', 'jenis_pendaftaran')
            ->orderByDesc('tgl_daftar')->orderByDesc('id')->limit(5)->get();

        $data = compact('totalSiswa', 'siswaAktif', 'totalGuru', 'guruAktif', 'totalPpdb',
            'ppdbPending', 'ppdbDiproses', 'ppdbMenunggu', 'ppdbDiterima', 'ppdbDitolak',
            'tahunAktif', 'periodeGanda', 'kelasAktif', 'belumNis', 'belumNisn',
            'chartLabels', 'chartData', 'ppdbTerbaru');

        // Sesuaikan nama view dengan return view() lama jika berbeda.
        return response()->view('super-admin.dashboard', $data)
            ->header('Cache-Control', 'private, no-store, max-age=0');
    }
}
