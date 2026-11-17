
@extends('layouts.super-admin')

@section('title', 'Data Siswa Aktif — SITAKA TK Ade Irma')

@section('content')
<style>
    /* DATA SISWA TABLE */
    .sitaka-student-table {
        min-width: 1750px;
        white-space: nowrap;
    }
    .sitaka-student-table thead th {
        font-size: .72rem;
        font-weight: 700;
        vertical-align: middle;
        border-bottom: 1px solid #e8efeb;
        padding: 14px 12px;
        letter-spacing: .3px;
    }
    .sitaka-student-table tbody td {
        padding: 14px 12px;
        border-color: #f0f3f1;
        vertical-align: middle;
    }
    .sitaka-student-table tbody tr:hover {
        background-color: #f8fcf9;
    }
    /* FOTO SISWA */
    .student-avatar {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        font-size: 13px;
        margin: auto;
        flex-shrink: 0;
    }
    /* ALAMAT SISWA */
    .student-address {
        min-width: 220px;
        max-width: 250px;
        white-space: normal;
        line-height: 1.5;
    }
    /* TOMBOL AKSI */
    .student-actions {
        display: flex;
        justify-content: center;
        gap: 5px;
    }
    .student-actions .btn {
        width: 32px;
        height: 32px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 8px;
        transition: all .2s ease;
    }
    .student-actions .btn:hover {
        transform: translateY(-2px);
    }
    /* RESPONSIVE */
    @media (max-width: 768px) {
        .sitaka-student-table {
            min-width: 1750px;
        }
        .student-avatar {
            width: 36px;
            height: 36px;
        }
    }
</style>

{{-- HEADER & BREADCRUMB --}}
<div class="d-flex flex-column flex-lg-row justify-content-between align-items-start align-items-lg-center gap-3 mb-4">
    <div>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb small mb-2">
                <li class="breadcrumb-item">
                    <a href="/super-admin/dashboard" class="text-decoration-none text-sitaka-primary">Dashboard</a>
                </li>
                <li class="breadcrumb-item active text-muted" aria-current="page">Data Siswa</li>
            </ol>
        </nav>
        <h1 class="font-heading fs-3 fw-black text-sitaka-dark mb-1">Data Siswa Aktif</h1>
        <small class="text-muted">Total 150 peserta didik terdaftar pada Tahun Pelajaran 2026/2027.</small>
    </div>
    <a href="{{ route('ppdb.daftar') }}" target="_blank" class="btn btn-sitaka-primary">
        <i class="bi bi-person-plus-fill me-1"></i> Registrasi Siswa Baru
    </a>
</div>

{{-- FILTER & SEARCH --}}
<div class="card-sitaka p-3 bg-white border-0 shadow-sm rounded-3xl mb-4">
    <div class="row g-3 align-items-center">
        <div class="col-12 col-lg-5">
            <div class="input-group">
                <span class="input-group-text bg-light border-0">
                    <i class="bi bi-search text-muted"></i>
                </span>
                <input type="text" class="form-control bg-light border-0 shadow-none small" placeholder="Cari nama, NIK, atau orang tua...">
            </div>
        </div>
        <div class="col-12 col-sm-6 col-lg-3">
            <select class="form-select bg-light border-0 shadow-none small">
                <option value="">Semua Rombel Kelas</option>
                <option value="TKA1">Kelas TK A-1</option>
                <option value="TKA2">Kelas TK A-2</option>
                <option value="TKB1">Kelas TK B-1</option>
                <option value="TKB2">Kelas TK B-2</option>
            </select>
        </div>
        <div class="col-12 col-sm-6 col-lg-2">
            <select class="form-select bg-light border-0 shadow-none small">
                <option value="">Semua Jenis Kelamin</option>
                <option value="L">Laki-laki</option>
                <option value="P">Perempuan</option>
            </select>
        </div>
        <div class="col-12 col-lg-2">
            <button type="button" class="btn btn-outline-success w-100 rounded-xl py-2 small">
                <i class="bi bi-file-earmark-excel me-1"></i> Unduh Data
            </button>
        </div>
    </div>
</div>

{{-- DATA TABLE --}}
<div class="card-sitaka bg-white border-0 shadow-sm rounded-3xl overflow-hidden mb-4">
    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center gap-2 p-3 border-bottom">
        <div>
            <h6 class="font-heading fw-bold text-sitaka-dark mb-1">Daftar Peserta Didik</h6>
            <small class="text-muted">Data siswa yang terdaftar dan berstatus aktif.</small>
        </div>
        <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-3 py-2">
            <i class="bi bi-check-circle-fill me-1"></i> 150 Siswa
        </span>
    </div>

    {{-- TABLE CONTENT --}}
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 text-sitaka-dark small sitaka-student-table">
            <thead class="bg-sitaka-mint text-sitaka-dark">
                <tr class="text-center text-uppercase">
                    <th>No</th>
                    <th>Foto</th>
                    <th class="text-start">Nama Siswa</th>
                    <th>Tempat, Tanggal Lahir</th>
                    <th>Alamat</th>
                    <th>NIK Anak</th>
                    <th>Kelas</th>
                    <th>Jenis Kelamin</th>
                    <th>Usia</th>
                    <th>Kontak WA</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                {{-- SISWA 1 --}}
                <tr class="text-center">
                    <td class="fw-bold">1</td>
                    <td>
                        <div class="student-avatar bg-warning text-dark">AP</div>
                    </td>
                    <td class="text-start">
                        <strong class="d-block text-sitaka-dark">Aisyah Putri</strong>
                        <small class="text-muted">Panggilan: Aisyah</small>
                    </td>
                    <td>
                        <strong class="d-block">Tasikmalaya</strong>
                        <small class="text-muted">12 Januari 2022</small>
                    </td>
                    <td class="student-address text-start">Jl. Harapan Mulia No. 12, Kecamatan Cihideung, Tasikmalaya</td>
                    <td>
                        <span class="font-monospace text-sitaka-primary">3171012345670001</span>
                    </td>
                    <td>
                        <span class="badge bg-sitaka-light text-sitaka-dark">TK A-1</span>
                    </td>
                    <td>
                        <i class="bi bi-gender-female text-danger me-1"></i>Perempuan
                    </td>
                    <td>4 Tahun 5 Bulan</td>
                    <td>
                        <a href="https://wa.me/6281234567890" target="_blank" rel="noopener noreferrer" class="text-success text-decoration-none">
                            <i class="bi bi-whatsapp me-1"></i>0812-3456-7890
                        </a>
                    </td>
                    <td>
                        <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-3 py-2">Aktif</span>
                    </td>
                    <td>
                        <div class="student-actions">
                            <button type="button" class="btn btn-light text-info" title="Detail Siswa">
                                <i class="bi bi-eye"></i>
                            </button>
                            <button type="button" class="btn btn-light text-primary" title="Edit Siswa">
                                <i class="bi bi-pencil-square"></i>
                            </button>
                            <button type="button" class="btn btn-light text-danger" title="Nonaktifkan Siswa">
                                <i class="bi bi-person-x"></i>
                            </button>
                        </div>
                    </td>
                </tr>

                {{-- SISWA 2 --}}
                <tr class="text-center">
                    <td class="fw-bold">2</td>
                    <td>
                        <div class="student-avatar bg-info text-white">MF</div>
                    </td>
                    <td class="text-start">
                        <strong class="d-block text-sitaka-dark">Muhammad Farhan</strong>
                        <small class="text-muted">Panggilan: Farhan</small>
                    </td>
                    <td>
                        <strong class="d-block">Tasikmalaya</strong>
                        <small class="text-muted">25 April 2021</small>
                    </td>
                    <td class="student-address text-start">Jl. Cempaka Putih No. 45, Kecamatan Tawang, Tasikmalaya</td>
                    <td>
                        <span class="font-monospace text-sitaka-primary">3271012345670002</span>
                    </td>
                    <td>
                        <span class="badge bg-sitaka-light text-sitaka-dark">TK B-1</span>
                    </td>
                    <td>
                        <i class="bi bi-gender-male text-primary me-1"></i>Laki-laki
                    </td>
                    <td>5 Tahun 2 Bulan</td>
                    <td>
                        <a href="https://wa.me/6289876543210" target="_blank" rel="noopener noreferrer" class="text-success text-decoration-none">
                            <i class="bi bi-whatsapp me-1"></i>0898-7654-3210
                        </a>
                    </td>
                    <td>
                        <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-3 py-2">Aktif</span>
                    </td>
                    <td>
                        <div class="student-actions">
                            <button type="button" class="btn btn-light text-info" title="Detail Siswa">
                                <i class="bi bi-eye"></i>
                            </button>
                            <button type="button" class="btn btn-light text-primary" title="Edit Siswa">
                                <i class="bi bi-pencil-square"></i>
                            </button>
                            <button type="button" class="btn btn-light text-danger" title="Nonaktifkan Siswa">
                                <i class="bi bi-person-x"></i>
                            </button>
                        </div>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

    {{-- PAGINATION --}}
    <div class="p-3 border-top d-flex flex-column flex-md-row justify-content-between align-items-center gap-3">
        <small class="text-muted">Menampilkan 1–2 dari 150 peserta didik</small>
        <nav aria-label="Navigasi halaman">
            <ul class="pagination pagination-sm mb-0">
                <li class="page-item disabled">
                    <span class="page-link">Prev</span>
                </li>
                <li class="page-item active">
                    <span class="page-link bg-sitaka-primary border-0">1</span>
                </li>
                <li class="page-item">
                    <a class="page-link text-sitaka-dark" href="#">2</a>
                </li>
                <li class="page-item">
                    <a class="page-link text-sitaka-dark" href="#">3</a>
                </li>
                <li class="page-item">
                    <a class="page-link text-sitaka-dark" href="#">Next</a>
                </li>
            </ul>
        </nav>
    </div>
</div>
@endsection
