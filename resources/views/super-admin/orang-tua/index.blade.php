
@extends('layouts.super-admin')

@section('title', 'Data Orang Tua & Wali Murid — SITAKA')

@section('content')
<style>
    .sitaka-parent-table { min-width: 1200px; white-space: nowrap; }
    .sitaka-parent-table thead th { font-size: .75rem; letter-spacing: .3px; }
    .sitaka-parent-table tbody tr:hover { background: #f8fdf9; }
    .sitaka-parent-table .parent-name { font-weight: 700; color: var(--sitaka-dark, #244b3a); }
    .sitaka-parent-table .parent-detail { font-size: .75rem; color: #84918a; }
    .sitaka-parent-table .nik-number { font-family: monospace; font-weight: 700; color: var(--sitaka-primary, #198754); }
    .sitaka-parent-table .action-btn { width: 32px; height: 32px; display: inline-flex; align-items: center; justify-content: center; }
</style>

{{-- Header & Breadcrumbs --}}
<div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3 mb-4">
    <div>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb small mb-1">
                <li class="breadcrumb-item"><a href="{{ route('super-admin.dashboard') }}" class="text-decoration-none text-sitaka-primary">Dashboard</a></li>
                <li class="breadcrumb-item active text-muted" aria-current="page">Data Orang Tua</li>
            </ol>
        </nav>
        <h1 class="font-heading fs-3 fw-black text-sitaka-dark mb-0">Data Orang Tua & Wali Murid</h1>
        <small class="text-muted">Daftar akun wali murid yang login ke portal SITAKA menggunakan NIK Anak.</small>
    </div>
</div>

{{-- Filter Card --}}
<div class="card-sitaka p-3 bg-white border-0 shadow-sm rounded-3xl mb-4">
    <div class="row g-2 align-items-center">
        <div class="col-md-6">
            <div class="input-group">
                <span class="input-group-text bg-light border-0"><i class="bi bi-search text-muted"></i></span>
                <input type="text" class="form-control bg-light border-0 shadow-none small" placeholder="Cari nama orang tua, NIK anak, atau nomor WhatsApp...">
            </div>
        </div>
        <div class="col-md-3">
            <select class="form-select bg-light border-0 shadow-none small">
                <option value="">Status Akun: Semua</option>
                <option value="aktif" selected>Aktif (Diverifikasi)</option>
                <option value="pending">Menunggu Aktivasi</option>
            </select>
        </div>
        <div class="col-md-3">
            <button type="button" class="btn btn-sm btn-outline-success w-100 rounded-xl py-2 small">
                <i class="bi bi-whatsapp me-1"></i> Broadcast WA Informasi
            </button>
        </div>
    </div>
</div>

{{-- Data Table Card --}}
<div class="card-sitaka bg-white border-0 shadow-sm rounded-3xl overflow-hidden mb-4">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 text-sitaka-dark small sitaka-parent-table">
            <thead class="bg-sitaka-mint text-sitaka-dark text-uppercase font-heading">
                <tr class="text-center">
                    <th class="ps-4 py-3">No</th>
                    <th class="py-3">Nama Orang Tua (Ayah / Ibu)</th>
                    <th class="py-3">Anak Terkait</th>
                    <th class="py-3">NIK Anak</th>
                    <th class="py-3">No. WhatsApp</th>
                    <th class="py-3">Alamat Domisili</th>
                    <th class="py-3">Status Akun</th>
                    <th class="py-3">Aksi</th>
                </tr>
            </thead>
            <tbody>
                {{-- Row 1 --}}
                <tr class="text-center">
                    <td class="ps-4 fw-bold">1</td>
                    <td>
                        <span class="parent-name d-block">Rahmat Hidayat (Ayah)</span>
                        <small class="parent-detail">Ibu: Siti Nurhaliza</small>
                    </td>
                    <td>
                        <span class="badge bg-sitaka-light text-sitaka-dark fw-bold">Aisyah Putri</span>
                        <small class="parent-detail d-block mt-1">Kelas TK A-1</small>
                    </td>
                    <td><span class="nik-number">3171012345670001</span></td>
                    <td>
                        <a href="https://wa.me/6281234567890" target="_blank" rel="noopener noreferrer" class="text-success text-decoration-none fw-semibold">
                            <i class="bi bi-whatsapp me-1"></i>0812-3456-7890
                        </a>
                    </td>
                    <td class="text-truncate" style="max-width:180px;" title="Jl. Harapan Mulia No. 12, Jakarta">Jl. Harapan Mulia No. 12, Jakarta</td>
                     <td>
                        <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-3 py-2">Aktif</span>
                    </td>
                    <td>
                        <div class="btn-group btn-group-sm">
                            <button type="button" class="btn btn-light action-btn" title="Detail"><i class="bi bi-eye"></i></button>
                            <button type="button" class="btn btn-light text-warning action-btn" title="Reset Kata Sandi"><i class="bi bi-key"></i></button>
                        </div>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
@endsection
