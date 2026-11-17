@extends('layouts.super-admin')

@section('title', 'Tahun Ajaran & Semester — SIATAKA')

@section('content')

<div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3 mb-4">
    <div>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb small mb-1">
                <li class="breadcrumb-item"><a href="{{ route('super-admin.dashboard') }}" class="text-decoration-none text-sitaka-primary">Dashboard</a></li>
                <li class="breadcrumb-item active text-muted" aria-current="page">Tahun Ajaran</li>
            </ol>
        </nav>
        <h1 class="font-heading fs-3 fw-black text-sitaka-dark mb-0">Tahun Pelajaran & Semester</h1>
        <small class="text-muted">Kelola periode aktif kegiatan belajar mengajar dan pelaporan rapor sekolah.</small>
    </div>
    <button class="btn btn-sitaka-primary" onclick="alert('Formulir tambah periode tahun ajaran baru.');">
        <i class="bi bi-calendar-plus-fill me-1"></i> Tambah Periode Baru
    </button>
</div>

<div class="card-sitaka bg-white border-0 shadow-sm rounded-3xl overflow-hidden mb-4">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 text-sitaka-dark small">
            <thead class="bg-sitaka-mint text-sitaka-dark text-uppercase font-heading" style="font-size: 0.75rem;">
                <tr class="text-center">
                    <th class="ps-4 py-3">No</th>
                    <th class="py-3">Tahun Pelajaran</th>
                    <th class="py-3">Semester</th>
                    <th class="py-3">Periode Tanggal</th>
                    <th class="py-3">Status</th>
                    <th class="py-3">Aksi</th>
                </tr>
            </thead>
            <tbody class="text-center">
                <tr class="table-success bg-opacity-10">
                    <td class="ps-4 fw-bold">1</td>
                    <td><strong class="text-sitaka-dark fs-6">2026 / 2027</strong></td>
                    <td><span class="badge bg-sitaka-primary text-white fw-bold">Semester Ganjil</span></td>
                    <td>13 Juli 2026 – 18 Desember 2026</td>
                    <td>
                        <span class="badge bg-success rounded-pill px-3 py-2 fw-bold">
                            <i class="bi bi-check-circle-fill me-1"></i> Sedang Berjalan (Aktif)
                        </span>
                    </td>
                    <td>
                        <button class="btn btn-sm btn-light text-muted" disabled>Aktif</button>
                    </td>
                </tr>
                <tr>
                    <td class="ps-4 fw-bold">2</td>
                    <td><strong class="text-sitaka-dark fs-6">2025 / 2026</strong></td>
                    <td><span class="badge bg-light text-dark fw-bold">Semester Genap</span></td>
                    <td>05 Januari 2026 – 20 Juni 2026</td>
                    <td><span class="badge bg-secondary bg-opacity-15 text-light rounded-pill px-3 py-2">Selesai</span></td>
                    <td>
                        <button class="btn btn-sm btn-light" title="Arsip Data"><i class="bi bi-archive"></i></button>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

@endsection
