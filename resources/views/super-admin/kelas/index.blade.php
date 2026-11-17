@extends('layouts.super-admin')

@section('title', 'Data Kelas & Rombel — SIATAKA')

@section('content')

<div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3 mb-4">
    <div>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb small mb-1">
                <li class="breadcrumb-item"><a href="{{ route('super-admin.dashboard') }}" class="text-decoration-none text-sitaka-primary">Dashboard</a></li>
                <li class="breadcrumb-item active text-muted" aria-current="page">Data Kelas & Rombel</li>
            </ol>
        </nav>
        <h1 class="font-heading fs-3 fw-black text-sitaka-dark mb-0">Data Kelas TK Ade Irma</h1>
        <small class="text-muted">Manajemen kelompok kelas TK A dan TK B dengan kuota ideal maksimal 15 siswa per kelas.</small>
    </div>
    <button class="btn btn-sitaka-primary" onclick="alert('Formulir tambah rombel kelas.');">
        <i class="bi bi-plus-circle-fill me-1"></i> Tambah Kelas Baru
    </button>
</div>

{{-- Grid Kelas Cards --}}
<div class="row g-4 mb-4">
    {{-- Kelas TK A-1 --}}
    <div class="col-lg-4 col-md-6">
        <div class="card-sitaka p-4 bg-white border-0 shadow-sm rounded-3xl h-100 d-flex flex-column justify-content-between">
            <div>
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <span class="badge bg-sitaka-light text-sitaka-dark fw-bold rounded-pill px-3 py-1">Usia 4–5 Tahun</span>
                    <span class="badge bg-danger bg-opacity-10 text-danger rounded-pill px-2.5 py-1 small">Penuh</span>
                </div>
                <h3 class="font-heading fs-4 fw-black text-sitaka-dark mb-1">Kelas TK A-1</h3>
                <p class="text-muted small mb-3">Sentra Bahan Alam & Sains</p>

                <div class="p-3 rounded-2xl bg-sitaka-mint mb-3 small">
                    <div class="d-flex justify-content-between mb-1">
                        <span class="text-muted">Wali Kelas:</span>
                        <strong class="text-sitaka-dark">Dewi Anggraeni, S.Pd.</strong>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span class="text-muted">Jumlah Siswa:</span>
                        <strong class="text-sitaka-primary">15 / 15 Anak (100%)</strong>
                    </div>
                </div>
            </div>
            <div class="d-flex gap-2 pt-2 border-top border-light">
                <button class="btn btn-sm btn-sitaka-outline w-100 rounded-xl">Lihat Siswa</button>
                <button class="btn btn-sm btn-light rounded-xl"><i class="bi bi-pencil"></i></button>
            </div>
        </div>
    </div>

    {{-- Kelas TK A-2 --}}
    <div class="col-lg-4 col-md-6">
        <div class="card-sitaka p-4 bg-white border-0 shadow-sm rounded-3xl h-100 d-flex flex-column justify-content-between">
            <div>
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <span class="badge bg-sitaka-light text-sitaka-dark fw-bold rounded-pill px-3 py-1">Usia 4–5 Tahun</span>
                    <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-2.5 py-1 small">Sisa 1 Kursi</span>
                </div>
                <h3 class="font-heading fs-4 fw-black text-sitaka-dark mb-1">Kelas TK A-2</h3>
                <p class="text-muted small mb-3">Sentra Balok & Konstruksi</p>

                <div class="p-3 rounded-2xl bg-sitaka-mint mb-3 small">
                    <div class="d-flex justify-content-between mb-1">
                        <span class="text-muted">Wali Kelas:</span>
                        <strong class="text-sitaka-dark">Anisa Fitriani, S.Pd.</strong>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span class="text-muted">Jumlah Siswa:</span>
                        <strong class="text-sitaka-primary">14 / 15 Anak (93%)</strong>
                    </div>
                </div>
            </div>
            <div class="d-flex gap-2 pt-2 border-top border-light">
                <button class="btn btn-sm btn-sitaka-outline w-100 rounded-xl">Lihat Siswa</button>
                <button class="btn btn-sm btn-light rounded-xl"><i class="bi bi-pencil"></i></button>
            </div>
        </div>
    </div>

    {{-- Kelas TK B-1 --}}
    <div class="col-lg-4 col-md-6">
        <div class="card-sitaka p-4 bg-white border-0 shadow-sm rounded-3xl h-100 d-flex flex-column justify-content-between">
            <div>
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <span class="badge bg-warning bg-opacity-25 text-dark fw-bold rounded-pill px-3 py-1">Usia 5–6 Tahun</span>
                    <span class="badge bg-danger bg-opacity-10 text-danger rounded-pill px-2.5 py-1 small">Penuh</span>
                </div>
                <h3 class="font-heading fs-4 fw-black text-sitaka-dark mb-1">Kelas TK B-1</h3>
                <p class="text-muted small mb-3">Sentra Persiapan Menuju SD</p>

                <div class="p-3 rounded-2xl bg-sitaka-mint mb-3 small">
                    <div class="d-flex justify-content-between mb-1">
                        <span class="text-muted">Wali Kelas:</span>
                        <strong class="text-sitaka-dark">Nur Hasanah, S.Psi.</strong>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span class="text-muted">Jumlah Siswa:</span>
                        <strong class="text-sitaka-primary">15 / 15 Anak (100%)</strong>
                    </div>
                </div>
            </div>
            <div class="d-flex gap-2 pt-2 border-top border-light">
                <button class="btn btn-sm btn-sitaka-outline w-100 rounded-xl">Lihat Siswa</button>
                <button class="btn btn-sm btn-light rounded-xl"><i class="bi bi-pencil"></i></button>
            </div>
        </div>
    </div>
</div>

@endsection
