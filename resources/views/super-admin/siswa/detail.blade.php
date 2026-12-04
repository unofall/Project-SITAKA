@extends('layouts.super-admin')
@section('title', 'Detail Siswa — SITAKA')
@section('content')
    @include('super-admin.siswa._style')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <nav class="small mb-2"><a href="/super-admin/dashboard">Dashboard</a> / <a href="/super-admin/data-siswa">Data
                    Siswa</a> / Detail</nav>
            <h1 class="font-heading fs-3 fw-black text-sitaka-dark mb-1">Detail Siswa</h1><small class="text-muted">Biodata
                dan informasi akademik peserta didik.</small>
        </div>
        <div class="d-flex gap-2"><a href="/super-admin/data-siswa" class="btn btn-light border"><i
                    class="bi bi-arrow-left"></i> Kembali</a><a href="/super-admin/edit-siswa/{{ $siswa->id }}"
                class="btn btn-sitaka-primary"><i class="bi bi-pencil-square"></i> Edit Biodata</a></div>
    </div>
    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if ($errors->any())
        <div class="alert alert-danger">{{ $errors->first() }}</div>
    @endif
    <div class="siswa-form-card p-4 mb-4 d-flex flex-wrap align-items-center gap-3">
        <div class="siswa-photo-preview position-relative"><i class="bi bi-person-fill"></i><img
                src="{{ url('/super-admin/data-siswa/' . $siswa->id . '/foto') }}" alt="Foto siswa" class="position-absolute"
                onerror="this.remove()"></div>
        <div class="flex-grow-1">
            <h2 class="fs-5 fw-bold">{{ $siswa->nama }}</h2>
            <p class="text-muted small mb-1">{{ $siswa->kelas?->nama_kelas ?? '-' }} ·
                {{ $siswa->tahunAjaran?->tahun_ajaran ?? '-' }}</p><span
                class="badge bg-light text-dark">{{ ucfirst($siswa->status) }}</span>
        </div>
    </div>
    @php
        $lahir = $siswa->tanggal_lahir ? \Carbon\Carbon::parse($siswa->tanggal_lahir) : null;
        $masuk = $siswa->tanggal_masuk ? \Carbon\Carbon::parse($siswa->tanggal_masuk) : null;
        $sections = [
            'Identitas Siswa' => [
                'NIK Anak' => $siswa->nik_anak,
                'Nama Lengkap' => $siswa->nama,
                'Tempat Lahir' => $siswa->tempat_lahir,
                'Tanggal Lahir' => $lahir?->translatedFormat('d F Y'),
                'Jenis Kelamin' => $siswa->jenis_kelamin,
                'Agama' => $siswa->agama,
                'Ukuran Baju' => $siswa->ukuran_baju,
                'Tinggi Badan (cm)' =>
                    $siswa->tinggi_badan !== null
                        ? number_format((float) $siswa->tinggi_badan, 2, ',', '.') . ' cm'
                        : null,
                'Berat Badan (kg)' =>
                    $siswa->berat_badan !== null
                        ? number_format((float) $siswa->berat_badan, 2, ',', '.') . ' kg'
                        : null,
                'Anak Ke' => $siswa->anak_ke,
                'Jumlah Saudara' => $siswa->jumlah_saudara,
            ],
            'Data Orang Tua / Wali' => [
                'Nama Ayah' => $siswa->nama_ayah,
                'Pekerjaan Ayah' => $siswa->pekerjaan_ayah,
                'Penghasilan Ayah per Bulan (Rp)' =>
                    $siswa->penghasilan_ayah !== null
                        ? 'Rp ' . number_format((float) $siswa->penghasilan_ayah, 0, ',', '.')
                        : null,
                'Nama Ibu' => $siswa->nama_ibu,
                'Pekerjaan Ibu' => $siswa->pekerjaan_ibu,
                'Penghasilan Ibu per Bulan (Rp)' =>
                    $siswa->penghasilan_ibu !== null
                        ? 'Rp ' . number_format((float) $siswa->penghasilan_ibu, 0, ',', '.')
                        : null,
                'Nama Wali' => $siswa->nama_wali,
                'Nomor WhatsApp' => $siswa->no_hp_orang_tua,
                'Email Kontak' => $siswa->email_orang_tua,
                'Alamat' => $siswa->alamat,
            ],
            'Informasi Akademik' => [
                'Kelas' => $siswa->kelas?->nama_kelas,
                'Tahun Ajaran' => $siswa->tahunAjaran?->tahun_ajaran,
                'Semester' => $siswa->tahunAjaran?->semester,
                'Tanggal Masuk' => $masuk?->translatedFormat('d F Y'),
                'Status Siswa' => ucfirst($siswa->status),
            ],
            'Akun Login' => [
                'Email Login' => $siswa->user?->email,
                'Role' => $siswa->user?->role,
                'Status Akun' => (int) ($siswa->user?->status ?? 0) === 1 ? 'Aktif' : 'Nonaktif',
            ],
        ];
    @endphp
    <div class="row g-3 mb-4">
        @foreach ($sections as $title => $fields)
            <div class="col-lg-6">
                <div class="siswa-form-card p-4 h-100">
                    <h2 class="fs-6 fw-bold text-sitaka-dark border-bottom pb-3">{{ $title }}</h2>
                    @foreach ($fields as $label => $value)
                        <div class="row py-2 border-bottom small">
                            <div class="col-5 text-muted">{{ $label }}</div>
                            <div class="col-7 fw-semibold text-break">{{ $value ?? '-' }}</div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endforeach
    </div>
    @if ($ppdb)
        <div class="siswa-form-card p-4 mb-4">
            <h2 class="fs-6 fw-bold">Arsip PPDB</h2>
            <p class="small text-muted">{{ $ppdb->no_pendaftaran }}</p><a class="btn btn-outline-success"
                href="/super-admin/data-ppdb/{{ $ppdb->id }}"><i class="bi bi-folder2-open"></i> Lihat Berkas
                Pendaftaran</a>
        </div>
    @endif
@endsection
