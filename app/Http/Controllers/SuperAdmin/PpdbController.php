<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Ppdb;
use App\Support\PpdbForm;
use App\Models\DokumenPpdb;
use App\Models\Siswa;
use App\Models\User;
use App\Models\Kelas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Illuminate\Database\QueryException;

class PpdbController extends Controller
{
    private function checkAccess(): void
    {
        abort_unless(auth()->check() && auth()->user()->role === 'super_admin'
            && (int) auth()->user()->status === 1, 403);
    }

    public function index()
    {
        $this->checkAccess();
        $ppdbs = Ppdb::with('dokumen:id,ppdb_id,jenis_dokumen,status_verifikasi')
            ->latest('tgl_daftar')->get();
        return view('super-admin.ppdb.index', compact('ppdbs'));
    }

    public function detail($id)
    {
        $this->checkAccess();
        $ppdb = Ppdb::with(['dokumen', 'user', 'siswa.kelas'])->findOrFail($id);
        $kelas = Kelas::whereIn('thn_ajaran_id', DB::table('tahun_ajaran')
            ->where('is_active', true)->select('id'))->orderBy('nama_kelas')->get();
        $emailLogin = $ppdb->user?->email ?? $this->emailLogin($ppdb);
        return view('super-admin.ppdb.detail', compact('ppdb', 'kelas', 'emailLogin'));
    }

    private function pastikanTerbuka(Ppdb $ppdb): void
    {
        if (!in_array($ppdb->status_daftar, ['pending', 'diproses'], true) || $ppdb->user_id !== null) {
            throw ValidationException::withMessages(['ppdb' => 'Pendaftaran sudah selesai atau sudah memiliki akun.']);
        }
    }

    // Folder baru dan folder privat dari versi sebelumnya.
    private function pathDokumenValid(?string $path): bool
    {
        return $path !== null
            && (str_starts_with($path, 'berkas_ppdb/')
                || str_starts_with($path, 'ppdb-private/'))
            && !in_array('..', explode('/', $path), true)
            && !str_contains($path, '\\');
    }

    public function dokumen($id, $dokumenId)
    {
        $this->checkAccess();
        $dokumen = DokumenPpdb::where('ppdb_id', $id)->findOrFail($dokumenId);
        $disk = Storage::disk('local');
        abort_unless($this->pathDokumenValid($dokumen->file_path) && $disk->exists($dokumen->file_path), 404);
        return $disk->download($dokumen->file_path, null, [
            'Cache-Control' => 'private, no-store, max-age=0',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    // Tampilkan PDF atau gambar secara langsung tanpa membuka akses publik.
    public function lihatDokumen($id, $dokumenId)
    {
        $this->checkAccess();

        $dokumen = DokumenPpdb::where('ppdb_id', $id)
            ->findOrFail($dokumenId);

        $disk = Storage::disk('local');

        abort_unless(
            $this->pathDokumenValid($dokumen->file_path)
            && $disk->exists($dokumen->file_path),
            404,
            'Dokumen tidak ditemukan.'
        );

        $mime = $disk->mimeType($dokumen->file_path);

        // Hanya format berkas yang diizinkan saat registrasi PPDB.
        abort_unless(
            in_array($mime, ['application/pdf', 'image/jpeg', 'image/png'], true),
            415,
            'Format dokumen tidak dapat ditampilkan.'
        );

        return response()->file($disk->path($dokumen->file_path), [
            'Content-Type' => $mime,
            'Content-Disposition' => 'inline',
            'Cache-Control' => 'private, no-store, max-age=0',
            'X-Content-Type-Options' => 'nosniff',
            'Referrer-Policy' => 'no-referrer',
        ]);
    }

    public function verifikasiDokumen(Request $request, $id, $dokumenId)
    {
        $this->checkAccess();
        $data = $request->validate([
            'status_verifikasi' => 'required|in:pending,valid,revisi',
            'catatan_revisi' => 'nullable|required_if:status_verifikasi,revisi|string|max:2000',
        ]);
        DB::transaction(function () use ($id, $dokumenId, $data) {
            $ppdb = Ppdb::lockForUpdate()->findOrFail($id);
            $this->pastikanTerbuka($ppdb);
            $dokumen = $ppdb->dokumen()->findOrFail($dokumenId);
            $dokumen->status_verifikasi = $data['status_verifikasi'];
            $dokumen->catatan_revisi = $data['status_verifikasi'] === 'revisi' ? $data['catatan_revisi'] : null;
            $dokumen->save();
            $ppdb->status_daftar = 'diproses';
            $ppdb->save();
        });
        return back()->with('success', 'Verifikasi dokumen berhasil disimpan.');
    }

    // Email orang tua dipakai jika tersedia dan belum terdaftar.
    // Alamat .invalid hanya untuk identitas login, bukan untuk menerima email.
    private function emailLogin(Ppdb $ppdb): string
    {
        $email = trim((string) $ppdb->email_ortu);
        if (filter_var($email, FILTER_VALIDATE_EMAIL) && strlen($email) <= 150
            && !User::where('email', $email)->exists()) {
            return $email;
        }

        $suffix = 0;
        do {
            $email = 'siswa-' . $ppdb->id . ($suffix ? '-' . $suffix : '') . '@siswa.invalid';
            $suffix++;
        } while (User::where('email', $email)->exists());

        return $email;
    }

    // Simpan hasil verifikasi semua dokumen dalam satu transaksi.
    public function verifikasiSemua(Request $request, $id)
    {
        $this->checkAccess();
        $data = $request->validate([
            'dokumen' => 'required|array|min:1',
            'dokumen.*' => 'required|array:status_verifikasi,catatan_revisi',
            'dokumen.*.status_verifikasi' => 'required|in:pending,valid,revisi',
            'dokumen.*.catatan_revisi' => 'nullable|required_if:dokumen.*.status_verifikasi,revisi|string|max:2000',
        ]);

        DB::transaction(function () use ($id, $data) {
            $ppdb = Ppdb::lockForUpdate()->findOrFail($id);
            $this->pastikanTerbuka($ppdb);
            $dokumen = $ppdb->dokumen()->lockForUpdate()->get();
            $ids = $dokumen->pluck('id')->map(fn ($id) => (string) $id)->sort()->values()->all();
            $idsRequest = collect(array_keys($data['dokumen']))->map(fn ($id) => (string) $id)->sort()->values()->all();
            if ($ids !== $idsRequest) {
                throw ValidationException::withMessages(['dokumen' => 'Daftar dokumen berubah atau tidak sesuai. Muat ulang halaman.']);
            }

            foreach ($dokumen as $berkas) {
                $hasil = $data['dokumen'][$berkas->id];
                if ($hasil['status_verifikasi'] === 'valid'
                    && (!$this->pathDokumenValid($berkas->file_path)
                        || !Storage::disk('local')->exists($berkas->file_path))) {
                    throw ValidationException::withMessages(['dokumen' => 'Berkas ' . $berkas->jenis_dokumen . ' tidak ditemukan.']);
                }
                $berkas->status_verifikasi = $hasil['status_verifikasi'];
                $berkas->catatan_revisi = $hasil['status_verifikasi'] === 'revisi'
                    ? $hasil['catatan_revisi'] : null;
                $berkas->save();
            }

            $ppdb->status_daftar = 'diproses';
            $ppdb->save();
        });

        return back()->with('success', 'Seluruh hasil verifikasi berhasil disimpan.');
    }

    public function terima(Request $request, $id)
    {
        $this->checkAccess();
        $data = $request->validate([
            'kelas_id' => 'required|integer|exists:kelas,id',
            'tanggal_masuk_sekolah_asal' => 'nullable|date_format:Y-m-d|before_or_equal:today',
        ]);
        try {
            DB::transaction(function () use ($id, $data) {
                $ppdb = Ppdb::lockForUpdate()->findOrFail($id);
                $this->pastikanTerbuka($ppdb);
                $dokumen = $ppdb->dokumen()->get();
                if ($dokumen->count() !== count(PpdbForm::requiredDocs($ppdb))) {
                    throw ValidationException::withMessages(['ppdb'=>'Jumlah berkas tidak sesuai format pendaftaran.']);
                }
                foreach (PpdbForm::requiredDocs($ppdb) as $jenis) {
                    $berkas = $dokumen->where('jenis_dokumen', $jenis);
                    if ($berkas->count() !== 1 || $berkas->first()->status_verifikasi !== 'valid'
                        || !$this->pathDokumenValid($berkas->first()->file_path)
                        || !Storage::disk('local')->exists($berkas->first()->file_path)) {
                        throw ValidationException::withMessages(['ppdb' => 'Seluruh berkas wajib tersedia dan berstatus valid, termasuk bukti pembayaran.']);
                    }
                }
                if (($ppdb->format_berkas ?? null) === 'gabungan'
                    && Storage::disk('local')->mimeType($dokumen->first()->file_path) !== 'application/pdf') {
                    throw ValidationException::withMessages(['ppdb'=>'Berkas gabungan harus berformat PDF.']);
                }
                if ($dokumen->contains(fn ($d) => $d->status_verifikasi !== 'valid')) {
                    throw ValidationException::withMessages(['ppdb' => 'Masih ada dokumen yang belum valid.']);
                }
                foreach (['nama_calon_siswa', 'tempat_lahir', 'tanggal_lahir', 'jenis_kelamin', 'agama', 'no_whatsapp', 'alamat_domisili'] as $kolom) {
                    if (blank($ppdb->{$kolom})) {
                        throw ValidationException::withMessages(['ppdb' => 'Biodata pendaftaran belum lengkap: ' . $kolom]);
                    }
                }
                if (!$ppdb->pernyataan_ortu) {
                    throw ValidationException::withMessages(['ppdb' => 'Pernyataan orang tua belum disetujui.']);
                }
                if (blank($ppdb->nik_anak) && blank($ppdb->no_kitas)) {
                    throw ValidationException::withMessages(['ppdb'=>'Identitas NIK/KITAS belum lengkap.']);
                }
                if (($ppdb->nik_anak && Siswa::where('nik_anak', $ppdb->nik_anak)->exists()) || ($ppdb->no_kitas && Siswa::where('no_kitas', $ppdb->no_kitas)->exists())) {
                    throw ValidationException::withMessages(['ppdb' => 'NIK ini sudah terdapat pada data siswa.']);
                }
                $kelas = Kelas::lockForUpdate()->findOrFail($data['kelas_id']);
                $tahun = DB::table('tahun_ajaran')->where('id', $kelas->thn_ajaran_id)->lockForUpdate()->first();
                if (!$tahun || !$tahun->is_active) {
                    throw ValidationException::withMessages(['kelas_id' => 'Tahun ajaran kelas tidak aktif.']);
                }
                $jumlah = Siswa::where('kelas_id', $kelas->id)->where('status', 'aktif')->count();
                if ($jumlah >= $kelas->kapasitas) {
                    throw ValidationException::withMessages(['kelas_id' => 'Kapasitas kelas sudah penuh.']);
                }
                // Riwayat sekolah asal berbeda dari tanggal masuk TK Ade Irma.
                if ($ppdb->jenis_pendaftaran === 'pindahan') {
                    $tanggalAsal = $ppdb->tanggal_masuk_sekolah_asal ?: ($data['tanggal_masuk_sekolah_asal'] ?? null);
                    if (!$tanggalAsal || \Carbon\Carbon::parse($tanggalAsal)->lt(\Carbon\Carbon::parse($ppdb->tanggal_lahir)->startOfDay()) || \Carbon\Carbon::parse($tanggalAsal)->gt(now()->endOfDay())) {
                        throw ValidationException::withMessages(['tanggal_masuk_sekolah_asal' => 'Isi tanggal masuk sekolah asal yang valid (antara tanggal lahir dan hari ini).']);
                    }
                    $ppdb->tanggal_masuk_sekolah_asal = \Carbon\Carbon::parse($tanggalAsal)->toDateString();
                } else {
                    $ppdb->tanggal_masuk_sekolah_asal = null;
                }
                // Penugasan eksplisit, tidak bergantung pada konfigurasi fillable User.
                $user = new User();
                $user->name = $ppdb->nama_calon_siswa;
                $user->email = $this->emailLogin($ppdb);
                // Password awal sesuai permintaan (DDMMYYYY). Mudah ditebak;
                // ganti dengan aktivasi aman/password acak sebelum produksi.
                $user->password = Hash::make(\Carbon\Carbon::parse($ppdb->tanggal_lahir)->format('dmY'));
                $user->role = 'siswa';
                $user->phone = $ppdb->no_whatsapp;
                $user->status = 1;
                $user->save();

                $siswa = new Siswa();
                $siswa->user_id = $user->id;
                $siswa->nik_anak = $ppdb->nik_anak;
                $siswa->nama = $ppdb->nama_calon_siswa;
                foreach (['tempat_lahir', 'tanggal_lahir', 'jenis_kelamin', 'agama', 'ukuran_baju', 'anak_ke', 'jumlah_saudara', 'nama_ayah', 'nama_ibu', 'pekerjaan_ayah', 'pekerjaan_ibu', 'tinggi_badan', 'berat_badan', 'penghasilan_ayah', 'penghasilan_ibu'] as $kolom) {
                    $siswa->{$kolom} = $ppdb->{$kolom};
                }
                foreach (PpdbForm::newColumns() as $kolom) {
                    $siswa->{$kolom} = $ppdb->{$kolom};
                }
                $siswa->nis = null;
                $siswa->nisn = null;
                $siswa->no_hp_orang_tua = $ppdb->no_whatsapp;
                $siswa->email_orang_tua = $ppdb->email_ortu;
                $siswa->alamat = $ppdb->alamat_domisili;
                $siswa->kelas_id = $kelas->id;
                $siswa->tahun_ajaran_id = $tahun->id;
                $siswa->tanggal_masuk = now()->toDateString();
                // Foto tetap dalam penyimpanan privat PPDB, tidak dipublikasikan.
                $siswa->status = 'aktif';
                $siswa->save();

                $ppdb->user_id = $user->id;
                $ppdb->pilihan_program = 'TK ' . $kelas->tingkat;
                $ppdb->status_daftar = 'diterima';
                $ppdb->save();
            });
        } catch (QueryException $e) {
            if ((int) ($e->errorInfo[1] ?? 0) === 1062) {
                throw ValidationException::withMessages(['ppdb' => 'Email atau NIK sudah digunakan. Periksa kembali data.']);
            }
            throw $e;
        }
        return redirect('/super-admin/data-ppdb/' . $id)->with('success', 'Pendaftaran diterima. Akun dan profil siswa berhasil dibuat.');
    }

    public function tolak($id)
    {
        $this->checkAccess();
        DB::transaction(function () use ($id) {
            $ppdb = Ppdb::lockForUpdate()->findOrFail($id);
            $this->pastikanTerbuka($ppdb);
            $ppdb->status_daftar = 'ditolak';
            $ppdb->save();
        });
        return back()->with('success', 'Pendaftaran berhasil ditolak.');
    }

    public function delete($id)
    {
        $this->checkAccess();

        try {
            $hasil = DB::transaction(function () use ($id) {
                $ppdb = Ppdb::lockForUpdate()->findOrFail($id);

                // PPDB yang sudah diterima adalah arsip siswa.
                if ($ppdb->user_id !== null || !in_array($ppdb->status_daftar,
                    ['pending', 'diproses', 'ditolak'], true)) {
                    throw ValidationException::withMessages([
                        'ppdb' => 'Pendaftaran yang sudah diterima tidak boleh dihapus.',
                    ]);
                }

                $paths = $ppdb->dokumen()->lockForUpdate()
                    ->pluck('file_path')->unique()->values()->all();

                // Pastikan setiap file berada di folder pendaftaran ini.
                $nomor = (string) $ppdb->no_pendaftaran;
                if (!preg_match('/\A[A-Za-z0-9-]+\z/', $nomor)) {
                    throw ValidationException::withMessages([
                        'ppdb' => 'Nomor pendaftaran tidak valid.',
                    ]);
                }
                $folders = ['berkas_ppdb/' . $nomor, 'ppdb-private/' . $nomor];

                foreach ($paths as $path) {
                    if (!$this->pathDokumenValid($path)
                        || !in_array(dirname($path), $folders, true)
                        || !preg_match('/\A[A-Za-z0-9][A-Za-z0-9._-]*\z/', basename($path))) {
                        throw ValidationException::withMessages([
                            'ppdb' => 'Lokasi dokumen tidak sesuai. Periksa file_path sebelum menghapus.',
                        ]);
                    }
                }

                // Jangan menghapus file yang masih dirujuk data lain.
                if ($paths && (DokumenPpdb::where('ppdb_id', '!=', $ppdb->id)
                        ->whereIn('file_path', $paths)->exists()
                    || Siswa::whereIn('foto', $paths)->exists())) {
                    throw ValidationException::withMessages([
                        'ppdb' => 'Dokumen masih digunakan oleh data lain.',
                    ]);
                }

                $ppdb->dokumen()->delete();
                if (!$ppdb->delete()) {
                    throw new \RuntimeException('Penghapusan PPDB dibatalkan.');
                }

                return compact('paths', 'folders');
            });
        } catch (QueryException $e) {
            report($e);
            return back()->with('error', 'Pendaftaran gagal dihapus. Periksa relasi database.');
        }

        // Hapus file fisik hanya setelah transaksi database berhasil.
        $gagal = [];
        $disk = Storage::disk('local');

        foreach ($hasil['paths'] as $path) {
            try {
                if (!$disk->delete($path)) {
                    throw new \RuntimeException('Gagal menghapus file PPDB: ' . $path);
                }
            } catch (\Throwable $e) {
                report($e);
                $gagal[] = $path;
            }
        }

        // Hapus hanya folder pendaftaran yang sudah benar-benar kosong.
        // Jangan menghapus file yang tidak tercatat atau folder pendaftar lain.
        foreach ($hasil['folders'] as $folder) {
            try {
                if (!$disk->directoryExists($folder)) {
                    continue;
                }

                if ($disk->files($folder) || $disk->directories($folder)) {
                    $gagal[] = $folder;
                    continue;
                }

                if (!$disk->deleteDirectory($folder)) {
                    throw new \RuntimeException('Gagal menghapus folder PPDB: ' . $folder);
                }
            } catch (\Throwable $e) {
                report($e);
                $gagal[] = $folder;
            }
        }

        if ($gagal) {
            \Illuminate\Support\Facades\Log::warning('Pembersihan file atau folder PPDB perlu diulang.', [
                'ppdb_id' => $id,
                'paths' => $gagal,
            ]);

            return redirect('/super-admin/data-ppdb')->with('error',
                'Data pendaftaran sudah dihapus, tetapi sebagian file atau folder belum terhapus. Periksa log aplikasi.');
        }

        return redirect('/super-admin/data-ppdb')->with('success',
            'Data pendaftaran beserta dokumen dan foldernya berhasil dihapus.');
    }
}
