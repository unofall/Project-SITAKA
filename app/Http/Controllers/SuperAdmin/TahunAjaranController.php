<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\TahunAjaran;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class TahunAjaranController extends Controller
{
    private function checkAccess(): void
    {
        $user = request()->user();
        abort_unless($user && $user->role === 'super_admin' && (int) $user->status === 1, 403);
    }

    public function index()
    {
        $this->checkAccess();

        $tahunAjarans = TahunAjaran::withCount(['kelas', 'siswa', 'rapor'])
            ->orderByDesc('tahun_ajaran')
            ->orderByRaw("CASE WHEN semester = 'genap' THEN 0 ELSE 1 END")
            ->get();

        return view('super-admin.tahun-ajaran.index', compact('tahunAjarans'));
    }

    private function validatePeriode(Request $request, ?TahunAjaran $periode = null): array
    {
        $unique = Rule::unique('tahun_ajaran', 'tahun_ajaran')
            ->where('semester', is_string($request->input('semester')) ? $request->input('semester') : '');

        if ($periode) {
            $unique->ignore($periode->id);
        }

        $data = $request->validate([
            'tahun_ajaran' => ['bail', 'required', 'string', 'regex:/^\d{4}\/\d{4}$/', $unique],
            'semester' => ['required', 'in:ganjil,genap'],
            'tanggal_mulai' => ['required', 'date_format:Y-m-d'],
            'tanggal_selesai' => ['required', 'date_format:Y-m-d', 'after_or_equal:tanggal_mulai'],
        ], [
            'tahun_ajaran.regex' => 'Gunakan format tahun ajaran 2026/2027.',
            'tahun_ajaran.unique' => 'Tahun ajaran dan semester tersebut sudah tersedia.',
            'tanggal_selesai.after_or_equal' => 'Tanggal selesai tidak boleh sebelum tanggal mulai.',
        ]);

        [$awal, $akhir] = array_map('intval', explode('/', $data['tahun_ajaran']));

        if ($akhir !== $awal + 1) {
            throw ValidationException::withMessages([
                'tahun_ajaran' => 'Tahun kedua harus satu tahun setelah tahun pertama.',
            ]);
        }

        return $data;
    }

    private function dipakai(TahunAjaran $periode): bool
    {
        return $periode->kelas()->exists()
            || $periode->siswa()->exists()
            || $periode->rapor()->exists();
    }

    public function add(Request $request)
    {
        $this->checkAccess();

        $data = $this->validatePeriode($request);

        try {
            TahunAjaran::create($data + ['is_active' => false]);
        } catch (QueryException $e) {
            if ((int) ($e->errorInfo[1] ?? 0) === 1062) {
                throw ValidationException::withMessages([
                    'tahun_ajaran' => 'Tahun ajaran dan semester tersebut sudah tersedia.',
                ]);
            }
            throw $e;
        }

        return redirect('/super-admin/data-tahun-ajaran')
            ->with('success', 'Periode tahun ajaran berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $this->checkAccess();

        try {
            DB::transaction(function () use ($request, $id) {
                $periode = TahunAjaran::lockForUpdate()->findOrFail($id);
                $data = $this->validatePeriode($request, $periode);

                // Identitas periode yang aktif atau sudah digunakan tidak boleh berubah.
                if (($periode->is_active || $this->dipakai($periode))
                    && ($periode->tahun_ajaran !== $data['tahun_ajaran']
                        || $periode->semester !== $data['semester'])) {
                    throw ValidationException::withMessages([
                        'tahun_ajaran' => 'Identitas periode aktif atau yang telah digunakan tidak dapat diubah. Tanggal tetap dapat diperbarui.',
                    ]);
                }

                $periode->update($data);
            });
        } catch (QueryException $e) {
            if ((int) ($e->errorInfo[1] ?? 0) === 1062) {
                throw ValidationException::withMessages([
                    'tahun_ajaran' => 'Tahun ajaran dan semester tersebut sudah tersedia.',
                ]);
            }
            throw $e;
        }

        return redirect('/super-admin/data-tahun-ajaran')
            ->with('success', 'Periode tahun ajaran berhasil diperbarui.');
    }

    public function aktifkan($id)
    {
        $this->checkAccess();

        DB::transaction(function () use ($id) {
            // Kunci semua periode dengan urutan konsisten sebelum mengganti periode aktif.
            $periodes = TahunAjaran::orderBy('id')->lockForUpdate()->get();
            $periode = $periodes->firstWhere('id', $id);
            abort_unless($periode, 404);

            if (!$periode->tanggal_mulai || !$periode->tanggal_selesai) {
                throw ValidationException::withMessages([
                    'periode' => 'Lengkapi tanggal mulai dan selesai terlebih dahulu.',
                ]);
            }

            TahunAjaran::where('is_active', true)->update(['is_active' => false]);
            // Query langsung karena model yang dikunci mungkin sebelumnya sudah aktif.
            TahunAjaran::whereKey($periode->id)->update(['is_active' => true]);
        }, 3);

        return redirect('/super-admin/data-tahun-ajaran')
            ->with('success', 'Periode aktif berhasil diperbarui.');
    }

    public function delete($id)
    {
        $this->checkAccess();

        try {
            $dihapus = DB::transaction(function () use ($id) {
                $periode = TahunAjaran::lockForUpdate()->findOrFail($id);

                if ($periode->is_active || $this->dipakai($periode)) {
                    return false;
                }

                return $periode->delete();
            });
        } catch (QueryException $e) {
            if ((int) ($e->errorInfo[1] ?? 0) === 1451) {
                return back()->with('error', 'Periode masih digunakan oleh data lain.');
            }
            throw $e;
        }

        if (!$dihapus) {
            return back()->with('error', 'Periode aktif atau yang sudah digunakan tidak dapat dihapus.');
        }

        return redirect('/super-admin/data-tahun-ajaran')
            ->with('success', 'Periode tahun ajaran berhasil dihapus.');
    }
}
