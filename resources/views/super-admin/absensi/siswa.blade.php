
@extends('layouts.super-admin')

@section('title', 'Absensi Seluruh Siswa — SITAKA')

@section('content')
<style>
    .sitaka-student-attendance-table {
        min-width: 1150px;
        white-space: nowrap;
    }
    .sitaka-student-attendance-table th,
    .sitaka-student-attendance-table td {
        padding: 14px 12px;
        vertical-align: middle;
    }
    .sitaka-student-attendance-table tbody tr:hover {
        background-color: #f8fcf9;
    }
    .student-name {
        font-weight: 700;
        color: var(--sitaka-dark);
    }
    .student-nik {
        font-family: monospace;
        color: #6c757d;
    }
    .attendance-filter {
        display: flex;
        flex-direction: column;
        gap: 8px;
        width: 100%;
    }
    .attendance-action .btn {
        width: 34px;
        height: 34px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }
    @media (min-width: 768px) {
        .attendance-filter {
            flex-direction: row;
            align-items: center;
            width: auto;
        }
        .attendance-filter select {
            width: 150px;
        }
        .attendance-filter input {
            width: 155px;
        }
        .attendance-filter button {
            white-space: nowrap;
        }
    }
</style>

{{-- Header dan Filter --}}
<div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3 mb-4">
    <div>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb small mb-1">
                <li class="breadcrumb-item">
                    <a href="{{ route('super-admin.dashboard') }}" class="text-decoration-none text-sitaka-primary">Dashboard</a>
                </li>
                <li class="breadcrumb-item active text-muted" aria-current="page">Absensi Siswa</li>
            </ol>
        </nav>
        <h1 class="font-heading fs-3 fw-black text-sitaka-dark mb-0">Presensi Seluruh Siswa</h1>
        <small class="text-muted">Pantau rekapitulasi kehadiran peserta didik dari semua rombongan belajar.</small>
    </div>

    {{-- Filter Kelas, Tanggal, dan Rekap --}}
    <div class="attendance-filter">
        <select class="form-select form-select-sm bg-white border-0 shadow-sm rounded-xl">
            <option value="">Semua Kelas</option>
            <option value="TKA1" selected>Kelas TK A-1</option>
            <option value="TKA2">Kelas TK A-2</option>
            <option value="TKB1">Kelas TK B-1</option>
        </select>

        <input type="date" class="form-control form-control-sm rounded-xl border-0 bg-white shadow-sm" value="{{ date('Y-m-d') }}">

        <button type="button" class="btn btn-sitaka-primary btn-sm rounded-xl px-3 shadow-sm d-flex align-items-center justify-content-center gap-2">
            <i class="bi bi-file-earmark-bar-graph"></i>
            <span>Rekap</span>
        </button>
    </div>
</div>

{{-- Data Table --}}
<div class="card-sitaka bg-white border-0 shadow-sm rounded-3xl overflow-hidden mb-4">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 text-sitaka-dark small sitaka-student-attendance-table">
            <thead class="bg-sitaka-mint text-sitaka-dark text-uppercase font-heading" style="font-size: 0.75rem;">
                <tr>
                    <th class="ps-4 py-3">No</th>
                    <th class="py-3">Nama Siswa</th>
                    <th class="py-3">NIK Anak</th>
                    <th class="py-3">Kelas</th>
                    <th class="py-3">Wali Kelas</th>
                    <th class="py-3 text-center">Status Kehadiran</th>
                    <th class="py-3 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                {{-- Data Siswa 1 --}}
                <tr>
                    <td class="ps-4 fw-bold">1</td>
                    <td>
                        <strong class="student-name">Aisyah Putri</strong>
                    </td>
                    <td class="student-nik">3171012345670001</td>
                    <td>
                        <span class="badge bg-sitaka-light text-sitaka-dark">TK A-1</span>
                    </td>
                    <td>Dewi Anggraeni, S.Pd.</td>
                    <td class="text-center">
                        <span class="badge bg-success bg-opacity-15 text-light rounded-pill px-3 py-2">Hadir</span>
                    </td>
                    <td class="text-center">
                        <div class="btn-group btn-group-sm attendance-action">
                            <button type="button" class="btn btn-light text-secondary" title="Detail Presensi" onclick="alert('Detail presensi Aisyah Putri.');">
                                <i class="bi bi-eye"></i>
                            </button>
                            <button type="button" class="btn btn-light text-primary" title="Edit Presensi" onclick="alert('Edit presensi Aisyah Putri.');">
                                <i class="bi bi-pencil-square"></i>
                            </button>
                            <button type="button" class="btn btn-light text-danger" title="Hapus Presensi" onclick="alert('Hapus presensi Aisyah Putri.');">
                                <i class="bi bi-trash"></i>
                            </button>
                        </div>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
@endsection
