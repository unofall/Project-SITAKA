<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Guru;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use RuntimeException;
use Throwable;

class GuruController extends Controller
{
    private function checkAccess(): void
    {
        abort_unless(auth()->check() && auth()->user()->role === 'super_admin'
            && (int) auth()->user()->status === 1, 403);
    }

    private function namaColumn(): string
    {
        return Schema::hasColumn((new Guru)->getTable(), 'nama_lengkap')
            ? 'nama_lengkap' : 'nama';
    }

    private function rules(?Guru $guru = null): array
    {
        $nip = Rule::unique((new Guru)->getTable(), 'nip');
        if ($guru) {
            $nip->ignore($guru->getKey(), $guru->getKeyName());
        }

        return [
            'nama' => ['required', 'string', 'max:150'],
            'nip' => ['nullable', 'string', 'max:30', $nip],
            'tempat_lahir' => ['nullable', 'string', 'max:100'],
            'tanggal_lahir' => ['nullable', 'date', 'before_or_equal:today'],
            'jenis_kelamin' => ['required', 'in:Laki-laki,Perempuan'],
            'pendidikan' => ['nullable', 'string', 'max:100'],
            'jabatan' => ['required', 'string', 'max:100'],
            'no_hp' => ['nullable', 'string', 'max:20'],
            'alamat' => ['nullable', 'string'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
            'status' => ['required', 'in:aktif,nonaktif'],
        ];
    }

    private function biodata(array $data): array
    {
        return [
            $this->namaColumn() => $data['nama'],
            'nip' => $data['nip'] ?? null,
            'tempat_lahir' => $data['tempat_lahir'] ?? null,
            'tanggal_lahir' => $data['tanggal_lahir'] ?? null,
            'jenis_kelamin' => $data['jenis_kelamin'],
            'pendidikan' => $data['pendidikan'] ?? null,
            'jabatan' => $data['jabatan'],
            'no_hp' => $data['no_hp'] ?? null,
            'alamat' => $data['alamat'] ?? null,
            'status' => $data['status'],
        ];
    }

    private function uploadFoto(Request $request): ?string
    {
        if (!$request->hasFile('foto')) {
            return null;
        }

        $path = $request->file('foto')->store('fotoguru', 'public');
        if (!$path) {
            throw new RuntimeException('Foto guru gagal disimpan.');
        }

        // Database menyimpan nama file, sesuai Blade yang sudah tersedia.
        return basename($path);
    }

    private function hapusFoto(?string $filename): void
    {
        if (!$filename || basename($filename) !== $filename || str_contains($filename, '\\')) {
            return;
        }

        try {
            if (!Storage::disk('public')->delete('fotoguru/' . $filename)) {
                report(new RuntimeException('Foto guru gagal dihapus.'));
            }
        } catch (Throwable $e) {
            report($e);
        }
    }

    public function index()
    {
        $this->checkAccess();
        $gurus = Guru::latest('id')->get();

        return view('super-admin.guru.index', compact('gurus'));
    }

    public function create(Request $request)
    {
        $this->checkAccess();

        if (!$request->session()->has('guru_create_draft_version')) {
            $request->session()->put('guru_create_draft_version', (string) Str::uuid());
        }

        return response()->view('super-admin.guru.create', [
            'draftVersion' => $request->session()->get('guru_create_draft_version'),
        ])->header('Cache-Control', 'private, no-store, max-age=0');
    }

    public function add(Request $req)
    {
        $this->checkAccess();

        $validated = $req->validate(array_merge($this->rules(), [
            'email' => ['required', 'email', 'max:150', Rule::unique('users', 'email')],
            'password' => ['required', 'string', 'min:8', 'max:72', 'confirmed'],
        ]));

        $filename = null;

        try {
            $filename = $this->uploadFoto($req);

            DB::transaction(function () use ($validated, $filename) {
                $user = new User;
                $user->forceFill([
                    'name' => $validated['nama'],
                    'email' => $validated['email'],
                    'password' => Hash::make($validated['password']),
                    'role' => 'guru',
                    'phone' => $validated['no_hp'] ?? null,
                    'status' => $validated['status'] === 'aktif' ? 1 : 0,
                ])->save();

                $guru = new Guru;
                $guru->forceFill(array_merge($this->biodata($validated), [
                    'user_id' => $user->id,
                    'foto' => $filename,
                ]))->save();
            });
        } catch (Throwable $e) {
            $this->hapusFoto($filename);
            report($e);

            return back()->withInput($req->except(['password', 'password_confirmation', 'foto']))
                ->with('error', 'Data guru gagal ditambahkan. Periksa data atau log Laravel.');
        }

        // Hanya reset draft setelah transaksi berhasil.
        $req->session()->forget('guru_create_draft_version');

        return redirect('/super-admin/data-guru')
            ->with('success', 'Data guru dan akun login berhasil ditambahkan.');
    }

    private function editVersion(Guru $guru, ?User $user): string
    {
        $attributes = $guru->getAttributes();
        ksort($attributes);

        return hash('sha256', json_encode([
            session()->getId(),
            session()->get('guru_edit_version.' . $guru->id),
            $attributes,
            $user?->status,
        ], JSON_THROW_ON_ERROR));
    }

    public function edit($id)
    {
        $this->checkAccess();
        $guru = Guru::with('user')->findOrFail($id);
        $key = 'guru_edit_version.' . $guru->id;
        if (!session()->has($key)) {
            session()->put($key, (string) Str::uuid());
        }
        $draftVersion = $this->editVersion($guru, $guru->user);

        return response()->view('super-admin.guru.edit', compact('guru', 'draftVersion'))
            ->header('Cache-Control', 'private, no-store, max-age=0');
    }

    public function update(Request $request, $id)
    {
        $this->checkAccess();
        $guru = Guru::with('user')->findOrFail($id);
        $submittedVersion = $request->input('draft_version');
        if (!is_string($submittedVersion) || !hash_equals($this->editVersion($guru, $guru->user), $submittedVersion)) {
            return redirect('/super-admin/edit-guru/' . $id)
                ->with('error', 'Data guru telah berubah atau formulir kedaluwarsa. Periksa data terbaru.');
        }
        $validated = $request->validate(array_merge($this->rules($guru), [
            'draft_version' => ['required', 'string', 'size:64'],
        ]));
        $filename = null;
        $fotoLama = null;

        try {
            $filename = $this->uploadFoto($request);

            DB::transaction(function () use ($guru, $id, $validated, $filename, &$fotoLama) {
                // Urutan lock sama dengan Kelola User: user dahulu, lalu guru.
                $user = User::whereKey($guru->user_id)->lockForUpdate()->first();
                $guru = Guru::lockForUpdate()->findOrFail($id);
                if (!hash_equals($this->editVersion($guru, $user), $validated['draft_version'])) {
                    throw new \Illuminate\Http\Exceptions\HttpResponseException(
                        redirect('/super-admin/edit-guru/' . $id)->with('error',
                            'Data guru telah berubah. Periksa data terbaru sebelum menyimpan kembali.')
                    );
                }
                $fotoLama = $guru->foto;
                $guru->forceFill(array_merge($this->biodata($validated), [
                    'foto' => $filename ?? $fotoLama,
                ]))->save();

                // Jangan mengubah role atau akses akun Super Admin dari halaman guru.
                if ($user && $user->role === 'guru') {
                    $user->name = $validated['nama'];
                    $user->phone = $validated['no_hp'] ?? null;
                    $user->status = $validated['status'] === 'aktif' ? 1 : 0;
                    $user->save();
                }
            });
        } catch (Throwable $e) {
            $this->hapusFoto($filename);
            if ($e instanceof \Illuminate\Http\Exceptions\HttpResponseException) {
                throw $e;
            }
            report($e);
            return back()->withInput($request->except('foto'))
                ->with('error', 'Data guru gagal diperbarui.');
        }

        if ($filename && $fotoLama !== $filename) {
            $this->hapusFoto($fotoLama);
        }

        $request->session()->forget('guru_edit_version.' . $id);

        return redirect('/super-admin/data-guru')->with('success', 'Data Guru berhasil diperbarui.');
    }


public function delete($id)
{
    $this->checkAccess();

    try {
        $foto = DB::transaction(function () use ($id) {

            $guru = Guru::findOrFail($id);

            $user = User::lockForUpdate()
                ->findOrFail($guru->user_id);

            $guru = Guru::lockForUpdate()
                ->findOrFail($id);

            abort_unless(
                $user->role === 'guru'
                && $user->id == $guru->user_id
                && $user->id != auth()->id(),
                403
            );

            $foto = $guru->foto;

            // Hapus profil guru terlebih dahulu
            $guru->delete();

            // Hapus akun login guru
            $user->delete();

            return $foto;
        });

    } catch (QueryException $e) {

        report($e);

        if ((int) ($e->errorInfo[1] ?? 0) === 1451) {
            return back()->with(
                'error',
                'Guru tidak dapat dihapus karena masih memiliki riwayat data. Silakan nonaktifkan guru.'
            );
        }

        return back()->with(
            'error',
            'Terjadi kesalahan saat menghapus guru.'
        );
    }

    // Hapus foto setelah transaksi database berhasil
    if ($foto) {
        try {
            Storage::disk('public')
                ->delete('fotoguru/' . $foto);
        } catch (\Throwable $e) {
            report($e);
        }
    }

    return redirect('/super-admin/data-guru')
        ->with(
            'success',
            'Data guru beserta akun berhasil dihapus.'
        );
}
}
