<?php

namespace App\Http\Controllers;

use App\Support\PpdbForm;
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
        $rules = PpdbForm::rules();
        $rules['tanggal_masuk_sekolah_asal'] = 'exclude_unless:jenis_pendaftaran,pindahan|required|date_format:Y-m-d|after_or_equal:tanggal_lahir|before_or_equal:today';
        $rules['sekolah_asal'] = 'exclude_unless:jenis_pendaftaran,pindahan|required|string|max:150';
        $rules['nik_anak'] = ['nullable', 'required_if:kewarganegaraan,WNI', 'digits:16', 'unique:ppdb,nik_anak', 'unique:siswas,nik_anak'];
        $rules['no_kitas'] = ['nullable', 'required_if:kewarganegaraan,WNA', 'string', 'max:40', 'unique:ppdb,no_kitas', 'unique:siswas,no_kitas'];
        $rules['berkas_gabungan'] = 'required|file|mimes:pdf|mimetypes:application/pdf|max:10240';
        $rules['pernyataan_ortu'] = 'accepted';
        $data = $request->validate($rules, [
            'tanggal_masuk_sekolah_asal.required' => 'Tanggal masuk sekolah asal wajib diisi untuk siswa pindahan.',
            'tanggal_masuk_sekolah_asal.after_or_equal' => 'Tanggal masuk sekolah asal tidak boleh sebelum tanggal lahir.',
            'tanggal_masuk_sekolah_asal.before_or_equal' => 'Tanggal masuk sekolah asal tidak boleh melebihi hari ini.',
            'sekolah_asal.required' => 'Sekolah asal wajib diisi untuk siswa pindahan.',
            'berkas_gabungan.required' => 'Unggah satu PDF berisi keempat dokumen wajib.',
            'berkas_gabungan.max' => 'Ukuran PDF maksimal 10 MB.',
        ]);
        if (!empty($data['tahun_mulai_beasiswa']) && !empty($data['tahun_selesai_beasiswa']) && $data['tahun_selesai_beasiswa'] < $data['tahun_mulai_beasiswa']) {
            throw ValidationException::withMessages(['tahun_selesai_beasiswa' => 'Tahun selesai tidak boleh sebelum tahun mulai.']);
        }
        if ($data['jenis_pendaftaran'] !== 'pindahan') {
            $data['sekolah_asal'] = null;
            $data['tanggal_masuk_sekolah_asal'] = null;
        }
        if ($data['kewarganegaraan'] === 'WNI') {
            $data['no_kitas'] = null;
        }
        $nomor = 'PPDB-' . now()->format('Ymd') . '-' . Str::ulid();
        $folder = 'berkas_ppdb/' . $nomor;
        try {
            $ppdbId = DB::transaction(function () use ($request, $data, $nomor, $folder) {
                $row = [
                    'user_id' => null,
                    'no_pendaftaran' => $nomor,
                    'nama_calon_siswa' => $data['nama_lengkap_anak'],
                    'pilihan_program' => 'Belum ditentukan',
                    'status_daftar' => 'pending',
                    'tgl_daftar' => now(),
                    'pernyataan_ortu' => true,
                    'format_berkas' => 'gabungan',
                ];
                foreach (PpdbForm::fields() as $key => $field) {
                    if ($key !== 'nama_lengkap_anak') {
                        $row[$key] = $data[$key] ?? null;
                    }
                }
                $id = DB::table('ppdb')->insertGetId($row);
                $path = $request->file('berkas_gabungan')->storeAs($folder, 'berkas-gabungan.pdf', 'local');
                if (!$path) {
                    throw new RuntimeException('Berkas gagal disimpan.');
                }
                DB::table('dokumen_ppdb')->insert([
                    'ppdb_id' => $id,
                    'jenis_dokumen' => PpdbForm::BUNDLE,
                    'file_path' => $path,
                    'status_verifikasi' => 'pending',
                    'catatan_revisi' => null,
                ]);
                return $id;
            });
        } catch (Throwable $e) {
            try {
                Storage::disk('local')->deleteDirectory($folder);
            } catch (Throwable $cleanupError) {
                report($cleanupError);
            }
            if ($e instanceof QueryException && (int) ($e->errorInfo[1] ?? 0) === 1062) {
                throw ValidationException::withMessages(['nik_anak' => 'Identitas pendaftar sudah terdaftar.']);
            }
            report($e);
            return back()->withInput()->with('error', 'Pendaftaran gagal disimpan. Silakan coba kembali.');
        }

        $user = $request->user();

        // Jika pendaftaran dilakukan oleh Super Admin
        if ($user && $user->role === 'super_admin' && (int) $user->status === 1) {
            return redirect('/super-admin/data-siswa')->with('success', 'Pendaftaran siswa baru berhasil ditambahkan dengan nomor ' . $nomor . '. Silakan lakukan verifikasi pada menu Kelola PPDB.');
        }
        // Jika pendaftaran dilakukan oleh orang tua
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

        $dokumen = DB::table('dokumen_ppdb')->where('ppdb_id', $id)->select('jenis_dokumen', 'status_verifikasi')->orderBy('id')->get();

        $siswa = $ppdb->user_id ? DB::table('siswas')->where('user_id', $ppdb->user_id)->first() : null;
        return compact('ppdb', 'dokumen', 'siswa');
    }

    public function hasil(Request $request)
    {
        return response()->view('auth.hasil', $this->dataHasil($request))->header('Cache-Control', 'private, no-store, max-age=0')->header('Referrer-Policy', 'no-referrer');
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
