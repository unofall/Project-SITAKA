
@extends('layouts.super-admin')

@section('title', 'Kelola Galeri Foto — SITAKA')

@section('content')
<style>
    .sitaka-gallery-card {
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .sitaka-gallery-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.08) !important;
    }
    .sitaka-gallery-image {
        width: 100%;
        height: 190px;
        object-fit: cover;
    }
    .sitaka-gallery-description {
        font-size: 0.75rem;
        line-height: 1.5;
    }
    .sitaka-gallery-date {
        font-size: 0.75rem;
    }
    .sitaka-gallery-delete {
        width: 32px;
        height: 32px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }
</style>

<div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3 mb-4">
    <div>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb small mb-1">
                <li class="breadcrumb-item">
                    <a href="{{ route('super-admin.dashboard') }}" class="text-decoration-none text-sitaka-primary">Dashboard</a>
                </li>
                <li class="breadcrumb-item active text-muted" aria-current="page">Galeri Sekolah</li>
            </ol>
        </nav>
        <h1 class="font-heading fs-3 fw-black text-sitaka-dark mb-0">Galeri Dokumentasi Foto</h1>
        <small class="text-muted">Kelola koleksi foto keceriaan kegiatan belajar mengajar dan pentas seni TK Ade Irma.</small>
    </div>

    <button type="button" class="btn btn-sitaka-primary rounded-xl px-3 py-2 shadow-sm" onclick="alert('Formulir unggah dokumentasi foto kegiatan.');">
        <i class="bi bi-cloud-arrow-up-fill me-1"></i>
        Unggah Foto Baru
    </button>
</div>

{{-- Grid Foto Galeri Admin --}}
<div class="row g-4 mb-4">
    {{-- Foto 1 --}}
    <div class="col-xl-3 col-lg-4 col-md-4 col-6">
        <div class="card-sitaka sitaka-gallery-card overflow-hidden bg-white border-0 shadow-sm rounded-3xl h-100 d-flex flex-column">
            <img src="https://images.unsplash.com/photo-1503454537195-1dcabb73ffb9?auto=format&fit=crop&w=600&q=80" alt="Melukis Bebas" class="sitaka-gallery-image">

            <div class="p-3 d-flex flex-column flex-grow-1">
                <span class="badge bg-sitaka-light text-sitaka-dark fw-bold mb-2 align-self-start" style="font-size: 0.65rem;">Sentra Seni</span>
                <strong class="text-sitaka-dark small mb-1">Melukis Bebas Warna</strong>
                <small class="text-muted sitaka-gallery-description mb-3 flex-grow-1">Kegiatan melukis air ramah anak di sentra.</small>

                <div class="d-flex justify-content-between align-items-center pt-2 border-top border-light">
                    <small class="text-muted sitaka-gallery-date">01 Nov 2026</small>
                    <button type="button" class="btn btn-sm btn-light text-danger rounded-lg sitaka-gallery-delete" title="Hapus Foto" onclick="alert('Konfirmasi hapus foto.');">
                        <i class="bi bi-trash"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- Foto 2 --}}
    <div class="col-xl-3 col-lg-4 col-md-4 col-6">
        <div class="card-sitaka sitaka-gallery-card overflow-hidden bg-white border-0 shadow-sm rounded-3xl h-100 d-flex flex-column">
            <img src="https://images.unsplash.com/photo-1577896851231-70ef18881754?auto=format&fit=crop&w=600&q=80" alt="Mendongeng" class="sitaka-gallery-image">

            <div class="p-3 d-flex flex-column flex-grow-1">
                <span class="badge bg-warning bg-opacity-25 text-dark fw-bold mb-2 align-self-start" style="font-size: 0.65rem;">Literasi</span>
                <strong class="text-sitaka-dark small mb-1">Mendongeng Fabel Ceria</strong>
                <small class="text-muted sitaka-gallery-description mb-3 flex-grow-1">Sesi membaca dongeng interaktif.</small>

                <div class="d-flex justify-content-between align-items-center pt-2 border-top border-light">
                    <small class="text-muted sitaka-gallery-date">28 Okt 2026</small>
                    <button type="button" class="btn btn-sm btn-light text-danger rounded-lg sitaka-gallery-delete" title="Hapus Foto" onclick="alert('Konfirmasi hapus foto.');">
                        <i class="bi bi-trash"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
