<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Guru;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class GuruController extends Controller
{
    public function index()
    {
        $gurus = Guru::all();

        return view('super-admin.guru.index', compact('gurus'));
    }

    public function create()
    {
        return view('super-admin.guru.create');
    }

    public function add(Request $req)
    {
        $validated = $req->validate([
            'nama' => ['required', 'string', 'max:150'],
            'nip' => ['nullable', 'string', 'max:30', 'unique:gurus,nip'],
            'tempat_lahir' => ['nullable', 'string', 'max:100'],
            'tanggal_lahir' => ['nullable', 'date'],
            'jenis_kelamin' => ['required', 'in:Laki-laki,Perempuan'],
            'pendidikan' => ['nullable', 'string', 'max:100'],
            'jabatan' => ['required', 'string', 'max:100'],
            'no_hp' => ['nullable', 'string', 'max:20'],
            'alamat' => ['nullable', 'string'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
            'status' => ['required', 'in:aktif,nonaktif'],
        ]);

        $filename = '';

        $filename = null;

        if ($req->hasFile('foto')) {
            $file = $req->file('foto');

            $filename = 'guru-' . time() . '.' . $file->getClientOriginalExtension();

            $file->storeAs('fotoguru', $filename, 'public');
        }

        Guru::create([
            'nama' => $validated['nama'],
            'nip' => $validated['nip'],
            'tempat_lahir' => $validated['tempat_lahir'],
            'tanggal_lahir' => $validated['tanggal_lahir'],
            'jenis_kelamin' => $validated['jenis_kelamin'],
            'pendidikan' => $validated['pendidikan'],
            'jabatan' => $validated['jabatan'],
            'no_hp' => $validated['no_hp'],
            'alamat' => $validated['alamat'],
            'foto' => $filename,
        ]);

        return redirect('/super-admin/data-guru')->with('success', 'Data Guru berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $guru = Guru::findOrFail($id);

        return view('super-admin.guru.edit', compact('guru'));
    }

    public function update(Request $request, $id)
    {
        $guru = Guru::findOrFail($id);

        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:150'],
            'nip' => ['nullable', 'string', 'max:30', 'unique:gurus,nip,' . $guru->id],
            'tempat_lahir' => ['nullable', 'string', 'max:100'],
            'tanggal_lahir' => ['nullable', 'date'],
            'jenis_kelamin' => ['required', 'in:Laki-laki,Perempuan'],
            'pendidikan' => ['nullable', 'string', 'max:100'],
            'jabatan' => ['required', 'string', 'max:100'],
            'no_hp' => ['nullable', 'string', 'max:20'],
            'alamat' => ['nullable', 'string'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
            'status' => ['required', 'in:aktif,nonaktif'],
        ]);

        $filename = $guru->foto;

        if ($request->hasFile('foto')) {
            if ($guru->foto) {
                Storage::disk('public')->delete('fotoguru/' . $guru->foto);
            }

            $file = $request->file('foto');
            $filename = 'guru-' . time() . '.' . $file->getClientOriginalExtension();

            $file->storeAs('fotoguru', $filename, 'public');
        }

        $guru->update([
            'nama' => $validated['nama'],
            'nip' => $validated['nip'] ?? null,
            'tempat_lahir' => $validated['tempat_lahir'] ?? null,
            'tanggal_lahir' => $validated['tanggal_lahir'] ?? null,
            'jenis_kelamin' => $validated['jenis_kelamin'],
            'pendidikan' => $validated['pendidikan'] ?? null,
            'jabatan' => $validated['jabatan'],
            'no_hp' => $validated['no_hp'] ?? null,
            'alamat' => $validated['alamat'] ?? null,
            'foto' => $filename,
            'status' => $validated['status'],
        ]);

        return redirect('/super-admin/data-guru')->with('success', 'Data Guru berhasil diperbarui.');
    }

    public function delete($id)
    {
        $guru = Guru::findOrFail($id);

        if ($guru->foto) {
            Storage::disk('public')->delete('fotoguru/' . $guru->foto);
        }

        $guru->delete();

        return redirect('/super-admin/data-guru')->with('success', 'Data Guru berhasil dihapus.');
    }
}
