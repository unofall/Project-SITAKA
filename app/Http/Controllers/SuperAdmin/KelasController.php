<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Guru;
use App\Models\Kelas;
use App\Models\TahunAjaran;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class KelasController extends Controller
{
    private function checkAccess(): void
    {
        $user = request()->user();
        abort_unless($user && $user->role === 'super_admin' && (int) $user->status === 1, 403);
    }

    public function index(Request $request)
    {
        $this->checkAccess();

        $request->validate([
            'periode' => 'nullable|integer|exists:tahun_ajaran,id',
        ]);

        $periodes = TahunAjaran::orderByDesc('tahun_ajaran')
            ->orderByRaw("CASE WHEN semester = 'genap' THEN 0 ELSE 1 END")
            ->get();
        $aktif = $periodes->where('is_active', true);
        $periodeAktif = $aktif->count() === 1 ? $aktif->first() : null;
        $periode = $request->filled('periode')
            ? $periodes->firstWhere('id', $request->input('periode'))
            : $periodeAktif;

        // Jangan memilih periode lain diam-diam bila belum ada periode aktif.
        $kelas = collect();
        if ($periode) {
            $kelas = Kelas::with(['waliGuru', 'tahunAjaran'])
                ->withCount([
                    'siswa',
                    'siswa as siswa_aktif_count' => fn ($q) => $q->where('status', 'aktif'),
                    'absensiSiswa',
                    'rapor',
                ])
                ->where('thn_ajaran_id', $periode->id)
                ->orderBy('tingkat')->orderBy('nama_kelas')->get();
        }

        $gurus = Guru::query()
            ->join('users', 'users.id', '=', 'guru.user_id')
            ->where('guru.status', 'aktif')
            ->where('users.status', 1)
            ->where('users.role', 'guru')
            ->select('guru.id', 'guru.nama_lengkap')
            ->orderBy('guru.nama_lengkap')->get();

        $periodeGanda = $aktif->count() > 1;

        return view('super-admin.kelas.index', compact(
            'kelas', 'gurus', 'periodes', 'periode', 'periodeAktif', 'periodeGanda'
        ));
    }

    private function validateKelas(Request $request): array
    {
        return $request->validate([
            'nama_kelas' => 'required|string|max:150',
            'tingkat' => 'required|in:A,B',
            'wali_guru_id' => 'required|integer|exists:guru,id',
            'kapasitas' => 'required|integer|min:1|max:15',
        ], [
            'nama_kelas.required' => 'Nama kelas wajib diisi.',
            'wali_guru_id.required' => 'Wali kelas wajib dipilih.',
            'kapasitas.max' => 'Kapasitas maksimal 15 siswa per kelas.',
            'kapasitas.min' => 'Kapasitas minimal 1 siswa.',
        ]);
    }

    private function cekWaliGuru($id, ?Kelas $kelas = null): void
    {
        // Tetap boleh menyimpan wali lama yang nonaktif ketika mengedit data lainnya.
        if ($kelas && (int) $kelas->wali_guru_id === (int) $id) {
            return;
        }

        $aktif = DB::table('guru')
            ->join('users', 'users.id', '=', 'guru.user_id')
            ->where('guru.id', $id)
            ->where('guru.status', 'aktif')
            ->where('users.status', 1)
            ->where('users.role', 'guru')->exists();

        if (!$aktif) {
            throw ValidationException::withMessages([
                'wali_guru_id' => 'Pilih guru dengan akun dan status yang aktif.',
            ]);
        }
    }

    private function cekNama($periodeId, string $nama, ?Kelas $kelas = null): void
    {
        $query = Kelas::where('thn_ajaran_id', $periodeId)->where('nama_kelas', $nama);
        if ($kelas) {
            $query->where('id', '!=', $kelas->id);
        }

        // Pemanggil telah mengunci periode: penambahan/edit nama saling diserialkan.
        if ($query->pluck('id')->isNotEmpty()) {
            throw ValidationException::withMessages([
                'nama_kelas' => 'Nama kelas tersebut sudah dipakai pada periode ini.',
            ]);
        }
    }

    private function digunakan(Kelas $kelas): bool
    {
        return $kelas->siswa()->exists()
            || $kelas->absensiSiswa()->exists()
            || $kelas->rapor()->exists();
    }

    private function kembali($periodeId, string $pesan)
    {
        return redirect('/super-admin/data-kelas?periode=' . $periodeId)
            ->with('success', $pesan);
    }

    public function add(Request $request)
    {
        $this->checkAccess();
        $data = $this->validateKelas($request);
        $periodeId = $request->validate([
            'thn_ajaran_id' => 'required|integer|exists:tahun_ajaran,id',
        ])['thn_ajaran_id'];

        DB::transaction(function () use ($data, $periodeId) {
            $periode = TahunAjaran::lockForUpdate()->findOrFail($periodeId);
            $this->cekWaliGuru($data['wali_guru_id']);
            $this->cekNama($periode->id, $data['nama_kelas']);

            $kelas = new Kelas();
            $kelas->thn_ajaran_id = $periode->id;
            $kelas->nama_kelas = $data['nama_kelas'];
            $kelas->tingkat = $data['tingkat'];
            $kelas->wali_guru_id = $data['wali_guru_id'];
            $kelas->kapasitas = $data['kapasitas'];
            if (!$kelas->save()) {
                throw ValidationException::withMessages(['kelas' => 'Data kelas gagal disimpan.']);
            }
        }, 3);

        return $this->kembali($periodeId, 'Data kelas berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $this->checkAccess();
        $data = $this->validateKelas($request);

        $periodeId = DB::transaction(function () use ($id, $data) {
            // Urutan lock sama seperti proses penerimaan PPDB: kelas kemudian periode.
            $kelas = Kelas::lockForUpdate()->findOrFail($id);
            TahunAjaran::lockForUpdate()->findOrFail($kelas->thn_ajaran_id);

            $this->cekWaliGuru($data['wali_guru_id'], $kelas);
            $this->cekNama($kelas->thn_ajaran_id, $data['nama_kelas'], $kelas);

            if ($kelas->tingkat !== $data['tingkat'] && $this->digunakan($kelas)) {
                throw ValidationException::withMessages([
                    'tingkat' => 'Tingkat kelas yang telah digunakan tidak dapat diubah.',
                ]);
            }

            $jumlahAktif = $kelas->siswa()->where('status', 'aktif')
                ->lockForUpdate()->pluck('id')->count();

            if ($data['kapasitas'] < $jumlahAktif) {
                throw ValidationException::withMessages([
                    'kapasitas' => 'Kapasitas tidak boleh kurang dari jumlah siswa aktif (' . $jumlahAktif . ').',
                ]);
            }

            // Atribut diberikan langsung agar tidak terbuang oleh fillable model lama.
            $kelas->nama_kelas = $data['nama_kelas'];
            $kelas->tingkat = $data['tingkat'];
            $kelas->wali_guru_id = $data['wali_guru_id'];
            $kelas->kapasitas = $data['kapasitas'];

            if (!$kelas->isDirty()) {
                return [$kelas->thn_ajaran_id, false];
            }

            if (!$kelas->save()) {
                throw ValidationException::withMessages(['kelas' => 'Data kelas gagal disimpan.']);
            }
            return [$kelas->thn_ajaran_id, true];
        }, 3);

        return $this->kembali($periodeId[0], $periodeId[1]
            ? 'Data kelas berhasil diperbarui.' : 'Tidak ada perubahan data kelas.');
    }

    public function detail($id)
    {
        $this->checkAccess();
        $kelas = Kelas::with(['waliGuru', 'tahunAjaran'])->findOrFail($id);
        $siswas = $kelas->siswa()->orderBy('nama')->get();
        return view('super-admin.kelas.detail', compact('kelas', 'siswas'));
    }

    public function delete($id)
    {
        $this->checkAccess();

        try {
            $periodeId = DB::transaction(function () use ($id) {
                $kelas = Kelas::lockForUpdate()->findOrFail($id);

                if ($this->digunakan($kelas)) {
                    throw ValidationException::withMessages([
                        'kelas' => 'Kelas yang sudah memiliki data siswa, absensi, atau rapor tidak dapat dihapus.',
                    ]);
                }

                $periodeId = $kelas->thn_ajaran_id;
                if (!$kelas->delete()) {
                    throw ValidationException::withMessages(['kelas' => 'Data kelas gagal dihapus.']);
                }
                return $periodeId;
            }, 3);
        } catch (QueryException $e) {
            if ((int) ($e->errorInfo[1] ?? 0) === 1451) {
                return back()->with('error', 'Kelas masih digunakan oleh data lain.');
            }
            throw $e;
        }

        return $this->kembali($periodeId, 'Data kelas berhasil dihapus.');
    }
}
