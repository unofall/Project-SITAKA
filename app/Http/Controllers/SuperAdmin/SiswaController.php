<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Siswa;
use App\Support\PpdbForm;
use App\Models\User;
use App\Models\Kelas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class SiswaController extends Controller
{
    private function checkAccess(): void
    {
        $user = request()->user();
        abort_unless($user && $user->role === 'super_admin' && (int) $user->status === 1, 403);
    }

    public function index()
    {
        $this->checkAccess();
        $siswas = Siswa::with(['user', 'kelas', 'tahunAjaran'])->orderBy('nama')->get();
        $kelas = Kelas::with('tahunAjaran')->orderBy('nama_kelas')->get();
        return view('super-admin.siswa.index', compact('siswas', 'kelas'));
    }

    public function detail($id)
    {
        $this->checkAccess();
        $siswa = Siswa::with(['user', 'kelas', 'tahunAjaran'])->findOrFail($id);
        $ppdb = DB::table('ppdb')->where('user_id', $siswa->user_id)
            ->where('status_daftar', 'diterima')->latest('id')->first();
        return view('super-admin.siswa.detail', compact('siswa', 'ppdb'));
    }

    public function edit($id)
    {
        $this->checkAccess();
        $siswa = Siswa::with(['user', 'kelas', 'tahunAjaran'])->findOrFail($id);
        return view('super-admin.siswa.edit', compact('siswa'));
    }

    public function update(Request $request, $id)
    {
        $this->checkAccess();
        $siswa = Siswa::findOrFail($id);
        $rules = [
            'nik_anak' => ['nullable', 'digits:16', Rule::unique($siswa->getTable(), 'nik_anak')->ignore($siswa->id)],
            'nama' => 'required|string|max:150',
            'tempat_lahir' => 'required|string|max:100',
            'tanggal_lahir' => 'required|date|before_or_equal:today',
            'jenis_kelamin' => 'required|in:Laki-laki,Perempuan',
            'agama' => 'required|string|max:30',
            'ukuran_baju' => 'nullable|in:S,M,L,XL,Jumbo',
            'tinggi_badan' => 'nullable|numeric|decimal:0,2|min:30|max:250',
            'berat_badan' => 'nullable|numeric|decimal:0,2|min:1|max:300',
            'penghasilan_ayah' => 'nullable|integer|min:0|max:999999999999',
            'penghasilan_ibu' => 'nullable|integer|min:0|max:999999999999',
            'anak_ke' => 'nullable|integer|min:1|max:30',
            'jumlah_saudara' => 'nullable|integer|min:0|max:30',
            'nama_ayah' => 'nullable|string|max:150',
            'nama_ibu' => 'nullable|string|max:150',
            'nama_wali' => 'nullable|string|max:150',
            'pekerjaan_ayah' => 'nullable|string|max:100',
            'pekerjaan_ibu' => 'nullable|string|max:100',
            'no_hp_orang_tua' => ['required', 'string', 'max:20', 'regex:/^\+?[0-9]{8,19}$/'],
            'email_orang_tua' => 'nullable|email|max:150',
            'alamat' => 'required|string|max:2000',
        ];
        // Hanya Super Admin yang dapat menetapkan NIS/NISN.
        $rules['nis'] = ['nullable','string','max:30', Rule::unique('siswas','nis')->ignore($siswa->id)];
        $rules['nisn'] = ['nullable','digits:10', Rule::unique('siswas','nisn')->ignore($siswa->id)];
        foreach (PpdbForm::newColumns() as $key) {
            if ($key === 'nama_wali') continue;
            $rules[$key] = str_replace('required|', 'nullable|', PpdbForm::fields()[$key]['rules']);
        }
        $rules['tanggal_masuk_sekolah_asal'] = 'nullable|date_format:Y-m-d|after_or_equal:tanggal_lahir|before_or_equal:today';
        $rules['no_kitas'] = ['nullable','string','max:40',Rule::unique('siswas','no_kitas')->ignore($siswa->id)];
        $data = $request->validate($rules);
        if (blank($data['nik_anak'] ?? null) && blank($data['no_kitas'] ?? null)) {
            throw ValidationException::withMessages(['nik_anak'=>'Isi NIK atau nomor KITAS.']);
        }
        if (($data['kewarganegaraan'] ?? null) === 'WNI' && blank($data['nik_anak'] ?? null)) {
            throw ValidationException::withMessages(['nik_anak'=>'NIK wajib untuk WNI.']);
        }
        if (($data['jenis_pendaftaran'] ?? $siswa->jenis_pendaftaran) !== 'pindahan') {
            $data['sekolah_asal'] = null;
            $data['tanggal_masuk_sekolah_asal'] = null;
        }
        if (!empty($data['tahun_mulai_beasiswa']) && !empty($data['tahun_selesai_beasiswa']) && $data['tahun_selesai_beasiswa'] < $data['tahun_mulai_beasiswa']) {
            throw ValidationException::withMessages(['tahun_selesai_beasiswa'=>'Tahun selesai tidak boleh sebelum tahun mulai.']);
        }
        DB::transaction(function () use ($siswa, $data) {
            $user = User::lockForUpdate()->findOrFail($siswa->user_id);
            $row = Siswa::lockForUpdate()->findOrFail($siswa->id);
            abort_unless($user->role === 'siswa' && $row->user_id == $user->id, 403);
            // Arsip PPDB tidak diubah; data login email/password juga tidak diubah.
            $row->forceFill($data)->save();
            $user->name = $row->nama;
            $user->phone = $row->no_hp_orang_tua;
            $user->save();
        }, 3);
        return redirect('/super-admin/data-siswa')->with('success', 'Biodata siswa berhasil diperbarui.');
    }

    public function ubahStatus(Request $request, $id)
    {
        $this->checkAccess();
        $data = $request->validate(['status' => 'required|in:aktif,nonaktif']);
        $awal = Siswa::findOrFail($id);
        DB::transaction(function () use ($awal, $data) {
            $user = User::lockForUpdate()->findOrFail($awal->user_id);
            $kelas = Kelas::lockForUpdate()->findOrFail($awal->kelas_id);
            $siswa = Siswa::lockForUpdate()->findOrFail($awal->id);
            abort_unless($user->role === 'siswa' && $siswa->user_id == $user->id, 403);
            if ($siswa->kelas_id != $kelas->id || !in_array($siswa->status, ['aktif', 'nonaktif'], true)) {
                throw ValidationException::withMessages(['status' => 'Status atau kelas siswa berubah. Muat ulang halaman. Siswa lulus/pindah tidak dapat diaktifkan dari sini.']);
            }
            if ($data['status'] === 'aktif') {
                $tahun = DB::table('tahun_ajaran')->where('id', $kelas->thn_ajaran_id)->lockForUpdate()->first();
                if (!$tahun || !$tahun->is_active || $siswa->tahun_ajaran_id != $tahun->id) {
                    throw ValidationException::withMessages(['status' => 'Kelas siswa tidak berada pada tahun ajaran aktif.']);
                }
                // Locking read agar jumlah terbaru dipakai setelah lock kelas diperoleh.
                $jumlah = Siswa::where('kelas_id', $kelas->id)->where('status', 'aktif')
                    ->where('id', '!=', $siswa->id)->lockForUpdate()->pluck('id')->count();
                if ($jumlah >= $kelas->kapasitas) {
                    throw ValidationException::withMessages(['status' => 'Kapasitas kelas sudah penuh.']);
                }
            }
            $siswa->status = $data['status'];
            $siswa->save();
            $user->status = $data['status'] === 'aktif' ? 1 : 0;
            $user->save();
        }, 3);
        return back()->with('success', 'Status siswa dan akun berhasil diperbarui.');
    }

    public function foto($id)
    {
        $this->checkAccess();
        $siswa = Siswa::findOrFail($id);
        // Foto profil privat, atau pas foto dari PPDB yang sudah diterima.
        $path = $siswa->foto;
        if (!$path || !str_starts_with($path, 'fotosiswa/')) {
            $path = DB::table('dokumen_ppdb as d')->join('ppdb as p', 'p.id', '=', 'd.ppdb_id')
                ->where('p.user_id', $siswa->user_id)->where('p.status_daftar', 'diterima')
                ->where('d.jenis_dokumen', 'Pas Foto Anak')->where('d.status_verifikasi', 'valid')
                ->orderByDesc('p.id')->value('d.file_path');
        }
        abort_unless(is_string($path) && preg_match('~^(fotosiswa|berkas_ppdb|ppdb-private)/[A-Za-z0-9_./-]+$~D', $path)
            && !in_array('..', explode('/', $path), true), 404);
        $disk = Storage::disk('local');
        abort_unless($disk->exists($path), 404);
        $mime = $disk->mimeType($path);
        abort_unless(in_array($mime, ['image/jpeg', 'image/png'], true), 415);
        return response()->file($disk->path($path), [
            'Content-Type' => $mime,
            'Content-Disposition' => 'inline',
            'Cache-Control' => 'private, no-store, max-age=0',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }
}
