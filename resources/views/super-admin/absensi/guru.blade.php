
@extends('layouts.super-admin')

@section('title', 'Absensi Dewan Guru — SITAKA')

@section('content')
<style>
    .sitaka-attendance-table { min-width: 1050px; white-space: nowrap; }
    .sitaka-attendance-table thead th { font-size: .75rem; font-weight: 700; letter-spacing: .3px; padding: 14px 12px; vertical-align: middle; }
    .sitaka-attendance-table tbody td { padding: 14px 12px; vertical-align: middle; border-color: #f0f3f1; }
    .sitaka-attendance-table tbody tr:hover { background: #f8fcf9; }
    .sitaka-attendance-table .teacher-name { font-weight: 700; color: var(--sitaka-dark, #244b3a); }
    .sitaka-attendance-table .teacher-nip { font-size: .75rem; color: #84918a; font-family: monospace; }
    .attendance-time { font-weight: 700; color: var(--sitaka-primary, #198754); }
    @media (max-width: 768px) {
        .sitaka-attendance-table { min-width: 1050px; }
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
                <li class="breadcrumb-item active text-muted" aria-current="page">Absensi Guru</li>
            </ol>
        </nav>
        <h1 class="font-heading fs-3 fw-black text-sitaka-dark mb-0">Presensi Dewan Guru & Staf</h1>
        <small class="text-muted">Pantau kehadiran harian, ketepatan waktu jam masuk, dan kepulangan pendidik.</small>
    </div>
    <div class="d-flex gap-2">
        <input type="date" class="form-control rounded-xl border-0 bg-white shadow-sm" value="{{ date('Y-m-d') }}">
        <button type="button" class="btn btn-sm btn-outline-success rounded-xl px-3">
            <i class="bi bi-file-earmark-excel me-1"></i> Rekap
        </button>
    </div>
</div>

{{-- DATA TABLE --}}
<div class="card-sitaka bg-white border-0 shadow-sm rounded-3xl overflow-hidden mb-4">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 text-sitaka-dark small sitaka-attendance-table">
            <thead class="bg-sitaka-mint text-sitaka-dark text-uppercase font-heading">
                <tr>
                    <th class="ps-4">No</th>
                    <th>Nama Guru & NIP</th>
                    <th>Jabatan / Tugas</th>
                    <th>Jam Masuk</th>
                    <th>Status Masuk</th>
                    {{-- <th>Jam Pulang</th> --}}
                    <th class="pe-4">Keterangan</th>
                </tr>
            </thead>
            <tbody>
                {{-- GURU 1 --}}
                <tr>
                    <td class="ps-4 fw-bold">1</td>
                    <td>
                        <span class="teacher-name d-block">Hj. Siti Rahmawati, S.Pd.</span>
                        <small class="teacher-nip">198204152008012001</small>
                    </td>
                    <td>Kepala Sekolah</td>
                    <td><span class="attendance-time">07.12 WIB</span></td>
                    <td>
                        <span class="badge bg-success bg-opacity-15 text-light rounded-pill px-3 py-2">Tepat Waktu</span>
                    </td>
                    {{-- <td>14.05 WIB</td> --}}
                    <td class="pe-4 text-muted">Hadir penuh</td>
                </tr>

                {{-- GURU 2 --}}
                <tr>
                    <td class="ps-4 fw-bold">2</td>
                    <td>
                        <span class="teacher-name d-block">Dewi Anggraeni, S.Pd.</span>
                        <small class="teacher-nip">198906202014022003</small>
                    </td>
                    <td>Wali Kelas TK A-1</td>
                    <td><span class="attendance-time">07.15 WIB</span></td>
                    <td>
                        <span class="badge bg-success bg-opacity-15 text-light rounded-pill px-3 py-2">Tepat Waktu</span>
                    </td>
                    {{-- <td>14.00 WIB</td> --}}
                    <td class="pe-4 text-muted">Hadir penuh</td>
                </tr>

                {{-- GURU 3 --}}
                <tr>
                    <td class="ps-4 fw-bold">3</td>
                    <td>
                        <span class="teacher-name d-block">Nur Hasanah, S.Psi.</span>
                        <small class="teacher-nip">199103112016042005</small>
                    </td>
                    <td>Wali Kelas TK B-1</td>
                    <td><span class="attendance-time">07.18 WIB</span></td>
                    <td>
                        <span class="badge bg-success bg-opacity-15 text-light rounded-pill px-3 py-2">Tepat Waktu</span>
                    </td>
                    {{-- <td>-</td> --}}
                    <td class="pe-4 text-muted">Sedang mengajar</td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
@endsection
