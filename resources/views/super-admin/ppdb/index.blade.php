
@extends('layouts.super-admin')

@section('title', 'Verifikasi Pendaftar PPDB — SITAKA')

@section('content')
<style>
    .sitaka-ppdb-table { min-width: 1250px; white-space: nowrap; }
    .sitaka-ppdb-table thead th { font-size: .75rem; font-weight: 700; letter-spacing: .3px; padding: 14px 12px; vertical-align: middle; }
    .sitaka-ppdb-table tbody td { padding: 14px 12px; vertical-align: middle; border-color: #f0f3f1; }
    .sitaka-ppdb-table tbody tr:hover { background: #f8fcf9; }
    .sitaka-ppdb-table .registration-number { font-weight: 700; color: var(--sitaka-primary, #198754); }
    .sitaka-ppdb-table .student-name { font-weight: 700; color: var(--sitaka-dark, #244b3a); }
    .sitaka-ppdb-table .document-badge { display: inline-flex; align-items: center; gap: 4px; padding: 6px 9px; }
    .sitaka-ppdb-table .action-btn { min-height: 32px; display: inline-flex; align-items: center; justify-content: center; }
    .ppdb-status-tabs { flex-wrap: wrap; gap: 8px; }
    .ppdb-status-tabs .btn { font-size: .8rem; font-weight: 600; padding: 8px 14px; }
    @media (max-width: 768px) {
        .sitaka-ppdb-table { min-width: 1250px; }
        .ppdb-status-tabs .btn { font-size: .75rem; }
    }
</style>

{{-- HEADER & BREADCRUMB --}}
<div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3 mb-4">
    <div>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb small mb-1">
                <li class="breadcrumb-item">
                    <a href="{{ route('super-admin.dashboard') }}" class="text-decoration-none text-sitaka-primary">Dashboard</a>
                </li>
                <li class="breadcrumb-item active text-muted" aria-current="page">Verifikasi PPDB</li>
            </ol>
        </nav>
        <h1 class="font-heading fs-3 fw-black text-sitaka-dark mb-0">Verifikasi Pendaftar PPDB 2026/2027</h1>
        <small class="text-muted">Periksa keabsahan berkas calon siswa untuk mengaktivasi akun login orang tua via NIK Anak.</small>
    </div>
    <a href="{{ route('ppdb.daftar') }}" target="_blank" rel="noopener noreferrer" class="btn btn-sitaka-primary">
        <i class="bi bi-pencil-square me-1"></i> Buka Form Pendaftaran
    </a>
</div>

{{-- FILTER STATUS TABS --}}
<div class="d-flex ppdb-status-tabs mb-4">
    <button type="button" class="btn btn-sm btn-sitaka-primary rounded-pill">Semua Pendaftar (38)</button>
</div>

{{-- DATA TABLE PPDB --}}
<div class="card-sitaka bg-white border-0 shadow-sm rounded-3xl overflow-hidden mb-4">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 text-sitaka-dark small sitaka-ppdb-table">
            <thead class="bg-sitaka-mint text-sitaka-dark text-uppercase font-heading">
                <tr class="text-center">
                    <th class="ps-4">No. Registrasi</th>
                    <th>Calon Siswa & NIK</th>
                    <th>Kelompok</th>
                    <th>Wali Murid & WA</th>
                    <th>Berkas Upload</th>
                    <th>Tanggal Daftar</th>
                    <th>Status</th>
                    <th class="text-end pe-4">Aksi Verifikasi</th>
                </tr>
            </thead>
            <tbody>
                {{-- PENDAFTAR 1 --}}
                <tr class="text-center">
                    <td class="ps-4">
                        <span class="registration-number font-heading">PPDB-2026-001</span>
                    </td>
                    <td>
                        <span class="student-name d-block">Aisyah Putri</span>
                        <small class="font-monospace text-muted">NIK: 3171012345670001</small>
                    </td>
                    <td>
                        <span class="badge bg-sitaka-light text-sitaka-dark fw-bold">TK A</span>
                    </td>
                    <td>
                        <strong class="d-block">Rahmat Hidayat</strong>
                        <a href="https://wa.me/6281234567890" target="_blank" rel="noopener noreferrer" class="text-success text-decoration-none">
                            <i class="bi bi-whatsapp me-1"></i>0812-3456-7890
                        </a>
                    </td>
                    <td>
                        <div class="d-flex gap-1">
                            <span class="badge bg-light text-primary border document-badge" title="Akta Kelahiran">
                                <i class="bi bi-file-earmark-pdf"></i> Akta
                            </span>
                            <span class="badge bg-light text-primary border document-badge" title="Kartu Keluarga">
                                <i class="bi bi-file-earmark-pdf"></i> KK
                            </span>
                            <span class="badge bg-light text-primary border document-badge" title="Foto Siswa">
                                <i class="bi bi-image"></i> Foto
                            </span>
                        </div>
                    </td>
                    <td>01 Nov 2026</td>
                    <td>
                        <span class="badge bg-warning text-dark fw-bold rounded-pill px-3 py-2">Menunggu Verifikasi</span>
                    </td>
                    <td class="text-end pe-4">
                        <button type="button" class="btn btn-sm btn-sitaka-primary rounded-xl px-3 action-btn" onclick="alert('Verifikasi berkas & aktivasi akun orang tua via NIK Anak.');">
                            <i class="bi bi-check2-circle me-1"></i> Verifikasi
                        </button>
                    </td>
                </tr>

                {{-- PENDAFTAR 2 --}}
                <tr class="text-center">
                    <td class="ps-4">
                        <span class="registration-number font-heading">PPDB-2026-002</span>
                    </td>
                    <td>
                        <span class="student-name d-block">Muhammad Al-Fatih</span>
                        <small class="font-monospace text-muted">NIK: 3171019876540002</small>
                    </td>
                    <td>
                        <span class="badge bg-warning bg-opacity-25 text-dark fw-bold">TK B</span>
                    </td>
                    <td>
                        <strong class="d-block">Budi Santoso</strong>
                        <a href="https://wa.me/6281398765432" target="_blank" rel="noopener noreferrer" class="text-success text-decoration-none">
                            <i class="bi bi-whatsapp me-1"></i>0813-9876-5432
                        </a>
                    </td>
                    <td>
                        <div class="d-flex gap-1">
                            <span class="badge bg-light text-primary border document-badge" title="Akta Kelahiran">
                                <i class="bi bi-file-earmark-pdf"></i> Akta
                            </span>
                            <span class="badge bg-light text-primary border document-badge" title="Kartu Keluarga">
                                <i class="bi bi-file-earmark-pdf"></i> KK
                            </span>
                            <span class="badge bg-light text-primary border document-badge" title="Foto Siswa">
                                <i class="bi bi-image"></i> Foto
                            </span>
                        </div>
                    </td>
                    <td>01 Nov 2026</td>
                    <td>
                        <span class="badge bg-success bg-opacity-10 text-success fw-bold rounded-pill px-3 py-2">Diterima (Akun Aktif)</span>
                    </td>
                    <td class="text-end pe-4">
                        <button type="button" class="btn btn-sm btn-light rounded-xl px-3 action-btn" title="Detail Pendaftar">
                            <i class="bi bi-eye"></i>
                        </button>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
@endsection
