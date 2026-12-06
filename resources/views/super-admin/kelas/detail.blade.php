@extends('layouts.super-admin')

@section('title', 'Detail Kelas — SITAKA')

@section('content')
    @php
        $kapasitasIdeal = \App\Support\KuotaSekolah::IDEAL_PER_KELAS;
        $jumlahAktifKelas = $siswas->where('status', 'aktif')->count();
    @endphp
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb small mb-1">
                    <li class="breadcrumb-item"><a href="{{ route('super-admin.dashboard') }}" class="text-decoration-none text-sitaka-primary">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="{{ url('/super-admin/data-kelas?periode=' . $kelas->thn_ajaran_id) }}" class="text-decoration-none text-sitaka-primary">Data Kelas & Rombel</a></li>
                    <li class="breadcrumb-item active">{{ $kelas->nama_kelas }}</li>
                </ol>
            </nav>
            <h1 class="font-heading fs-3 fw-black text-sitaka-dark mb-0">{{ $kelas->nama_kelas }}</h1>
            <small class="text-muted">{{ $kelas->tahunAjaran->tahun_ajaran }} — Semester {{ ucfirst($kelas->tahunAjaran->semester) }}</small>
        </div>
        <a href="{{ url('/super-admin/data-kelas?periode=' . $kelas->thn_ajaran_id) }}" class="btn btn-sitaka-outline"><i class="bi bi-arrow-left me-1"></i> Kembali</a>
    </div>
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card-sitaka bg-white shadow-sm rounded-3xl p-3 h-100">
                <small class="text-muted"><i class="bi bi-person-badge me-1"></i> Wali Kelas</small>
                <div class="fw-bold text-sitaka-dark">{{ $kelas->waliGuru->nama_lengkap ?? '-' }}</div>
            </div>
        </div>
        <div class="col-6 col-md-4">
            <div class="card-sitaka bg-white shadow-sm rounded-3xl p-3 h-100">
                <small class="text-muted"><i class="bi bi-people me-1"></i> Siswa Aktif Kelas</small>
                <div class="fs-4 fw-bold text-sitaka-dark">{{ $jumlahAktifKelas }} / {{ $kapasitasIdeal }}</div>
                <span class="badge {{ $jumlahAktifKelas >= $kapasitasIdeal ? 'bg-warning bg-opacity-25 text-dark' : 'bg-success bg-opacity-10 text-success' }}">
                    {{ \App\Support\KuotaSekolah::statusKelas($jumlahAktifKelas) }}
                </span>
            </div>
        </div>
        <div class="col-6 col-md-4">
            <div class="card-sitaka bg-white shadow-sm rounded-3xl p-3 h-100">
                <small class="text-muted"><i class="bi bi-person-plus me-1"></i> Sisa Kuota TK</small>
                <div class="fs-4 fw-bold text-sitaka-dark">{{ $sisaKuotaSekolah }}</div>
            </div>
        </div>
    </div>
    <div class="alert alert-info small">
        Kuota TK digunakan bersama: {{ $jumlahAktifSekolah }} / {{ $kuotaSekolah }} siswa aktif. Kapasitas ideal per kelas hanya indikator, bukan batas penerimaan.
    </div>
    <div class="card-sitaka bg-white border-0 shadow-sm rounded-3xl overflow-hidden">
        <div class="p-3 border-bottom">
            <h2 class="fs-6 fw-bold mb-1 text-sitaka-dark">Daftar Siswa</h2>
            <small class="text-muted">Seluruh siswa yang masih terhubung dengan kelas ini, termasuk yang nonaktif, lulus, atau pindah.</small>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 text-sitaka-dark small">
                <thead class="bg-sitaka-mint text-uppercase font-heading text-center">
                    <tr><th class="py-3">No</th><th>Nama Siswa</th><th>NIS</th><th>NISN</th><th>Jenis Kelamin</th><th>Status</th><th>Aksi</th></tr>
                </thead>
                <tbody class="text-center">
                    @forelse ($siswas as $siswa)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td class="text-start fw-bold">{{ $siswa->nama }}</td>
                            <td>{{ $siswa->nis ?: '-' }}</td>
                            <td>{{ $siswa->nisn ?: '-' }}</td>
                            <td>{{ $siswa->jenis_kelamin }}</td>
                            <td><span class="badge bg-{{ ['aktif' => 'success', 'nonaktif' => 'secondary', 'lulus' => 'primary', 'pindah' => 'warning'][$siswa->status] ?? 'secondary' }} rounded-pill">{{ ucfirst($siswa->status) }}</span></td>
                            <td><a href="{{ url('/super-admin/detail-siswa/' . $siswa->id) }}" class="btn btn-light text-info" title="Detail Siswa" aria-label="Detail Siswa"><i class="bi bi-eye"></i></a></td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-muted py-5">Belum ada siswa pada kelas ini.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
