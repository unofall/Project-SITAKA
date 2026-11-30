<?php

namespace App\Http\Controllers;

use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use RuntimeException;
use Throwable;

class PpdbController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            // Data calon siswa
            'nik_anak' => ['required', 'digits:16', 'unique:ppdb,nik_anak'],
            'nama_lengkap_anak' => 'required|string|max:150',
            'tempat_lahir' => 'required|string|max:100',
            'tanggal_lahir' => 'required|date|before_or_equal:today',
            'jenis_kelamin' => 'required|in:Laki-laki,Perempuan',
            'agama' => 'required|in:Islam,Kristen Protestan,Katolik,Hindu,Buddha,Konghucu',
            'ukuran_baju' => 'required|in:S,M,L,XL,Jumbo',
            'anak_ke' => 'required|integer|min:1|max:15',
            'jumlah_saudara' => 'nullable|integer|min:0|max:15',

            // Data orang tua
            'nama_ayah' => 'required|string|max:150',
            'pekerjaan_ayah' => 'required|string|max:100',
            'nama_ibu' => 'required|string|max:150',
            'pekerjaan_ibu' => 'required|string|max:100',
            'no_whatsapp' => ['required', 'string', 'max:20', 'regex:/^\+?[0-9]{8,19}$/'],
            'email_ortu' => 'nullable|email|max:150',
            'alamat_domisili' => 'required|string|max:2000',

            // Berkas dan pernyataan
            'berkas_akta' => 'required|file|mimes:jpg,jpeg,png,pdf|max:2048',
            'berkas_kk' => 'required|file|mimes:jpg,jpeg,png,pdf|max:2048',
            'berkas_foto' => 'required|image|mimes:jpg,jpeg,png|max:2048',
            'bukti_pembayaran' => 'required|file|mimes:jpg,jpeg,png,pdf|max:2048',
            'pernyataan_ortu' => 'accepted',
        ], [
            'nik_anak.digits' => 'NIK anak harus terdiri dari 16 digit.',
            'nik_anak.unique' => 'NIK anak sudah terdaftar pada PPDB.',
            'no_whatsapp.regex' => 'Masukkan nomor WhatsApp yang valid tanpa spasi.',
            'pernyataan_ortu.accepted' => 'Pernyataan orang tua wajib disetujui.',
            '*.max' => 'Ukuran atau panjang data :attribute melebihi batas yang diizinkan.',
        ]);

        $nomor = 'PPDB-' . now()->format('Ymd') . '-' . Str::ulid();
        $folder = 'berkas_ppdb/' . $nomor;

        try {
            $ppdbId = DB::transaction(function () use ($request, $data, $nomor, $folder) {
                $ppdbId = DB::table('ppdb')->insertGetId([
                    'user_id' => null,
                    'no_pendaftaran' => $nomor,
                    'nama_calon_siswa' => $data['nama_lengkap_anak'],
                    'pilihan_program' => 'Belum ditentukan',
                    'status_daftar' => 'pending',
                    'tgl_daftar' => now(),

                    'nik_anak' => $data['nik_anak'],
                    'tempat_lahir' => $data['tempat_lahir'],
                    'tanggal_lahir' => $data['tanggal_lahir'],
                    'jenis_kelamin' => $data['jenis_kelamin'],
                    'agama' => $data['agama'],
                    'ukuran_baju' => $data['ukuran_baju'],
                    'anak_ke' => $data['anak_ke'],
                    'jumlah_saudara' => $data['jumlah_saudara'] ?? null,
                    'nama_ayah' => $data['nama_ayah'],
                    'pekerjaan_ayah' => $data['pekerjaan_ayah'],
                    'nama_ibu' => $data['nama_ibu'],
                    'pekerjaan_ibu' => $data['pekerjaan_ibu'],
                    'no_whatsapp' => $data['no_whatsapp'],
                    'email_ortu' => $data['email_ortu'] ?? null,
                    'alamat_domisili' => $data['alamat_domisili'],
                    'pernyataan_ortu' => true,
                ]);

                $berkas = [
                    'berkas_akta' => 'Akta Kelahiran',
                    'berkas_kk' => 'Kartu Keluarga',
                    'berkas_foto' => 'Pas Foto Anak',
                    'bukti_pembayaran' => 'Bukti Pembayaran',
                ];

                foreach ($berkas as $input => $jenis) {
                    // Simpan pada disk lokal privat, bukan public.
                    $path = $request->file($input)->store($folder, 'local');

                    if (!$path) {
                        throw new RuntimeException('Berkas gagal disimpan.');
                    }

                    DB::table('dokumen_ppdb')->insert([
                        'ppdb_id' => $ppdbId,
                        'jenis_dokumen' => $jenis,
                        'file_path' => $path,
                        'status_verifikasi' => 'pending',
                        'catatan_revisi' => null,
                    ]);
                }

                return $ppdbId;
            });
        } catch (Throwable $e) {
            // Transaksi membatalkan data; hapus pula berkas yang telanjur tersimpan.
            try {
                if (!Storage::disk('local')->deleteDirectory($folder)) {
                    report(new RuntimeException('Pembersihan folder PPDB gagal.'));
                }
            } catch (Throwable $cleanupError) {
                report($cleanupError);
            }

            if ($e instanceof QueryException && (int) ($e->errorInfo[1] ?? 0) === 1062
                && DB::table('ppdb')->where('nik_anak', $data['nik_anak'])->exists()) {
                throw ValidationException::withMessages([
                    'nik_anak' => 'NIK anak sudah terdaftar pada PPDB.',
                ]);
            }

            report($e);

            return back()->withInput()->with('error', 'Pendaftaran gagal disimpan. Silakan coba kembali.');
        }

        // Simpan hak akses hasil hanya pada sesi browser pendaftar.
        $request->session()->put('ppdb_hasil_id', $ppdbId);

        return redirect()->route('ppdb.hasil');
    }

    // Hanya pendaftaran yang baru dikirim melalui sesi ini yang dapat diakses.
    private function dataHasil(Request $request): array
    {
        $id = $request->session()->get('ppdb_hasil_id');
        abort_unless($id, 403, 'Sesi pendaftaran tidak tersedia. Hubungi sekolah.');

        $ppdb = DB::table('ppdb')->where('id', $id)->first();
        abort_unless($ppdb, 404);

        $dokumen = DB::table('dokumen_ppdb')
            ->where('ppdb_id', $id)
            ->select('jenis_dokumen', 'status_verifikasi')
            ->orderBy('id')->get();

        return compact('ppdb', 'dokumen');
    }

    public function hasil(Request $request)
    {
        return response()->view('auth.hasil', $this->dataHasil($request))
            ->header('Cache-Control', 'private, no-store, max-age=0')
            ->header('Referrer-Policy', 'no-referrer');
    }

    public function downloadPdf(Request $request)
    {
        $data = $this->dataHasil($request);

        $response = Pdf::loadView('auth.pdf', $data)
            ->setPaper('a4', 'portrait')
            ->download('Bukti-Pendaftaran-' . $data['ppdb']->no_pendaftaran . '.pdf');

        $response->headers->set('Cache-Control', 'private, no-store, max-age=0');
        $response->headers->set('Referrer-Policy', 'no-referrer');

        return $response;
    }
}
