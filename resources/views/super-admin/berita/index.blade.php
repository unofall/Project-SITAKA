
@extends('layouts.super-admin')

@section('title', 'Kelola Berita & Artikel — SITAKA')

@section('content')
<style>
    .sitaka-news-table {
        min-width: 1150px;
        white-space: nowrap;
    }
    .sitaka-news-table th,
    .sitaka-news-table td {
        padding: 14px 12px;
        vertical-align: middle;
    }
    .sitaka-news-table tbody tr:hover {
        background-color: #f8fcf9;
    }
    .news-cover {
        width: 60px;
        height: 45px;
        object-fit: cover;
        flex-shrink: 0;
    }
    .news-title {
        display: block;
        max-width: 420px;
        white-space: normal;
        line-height: 1.4;
        font-weight: 700;
        color: var(--sitaka-dark);
    }
    .news-slug {
        display: block;
        font-size: 0.75rem;
        color: #6c757d;
        margin-top: 3px;
    }
    .news-action .btn {
        width: 34px;
        height: 34px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }
</style>

{{-- Header --}}
<div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3 mb-4">
    <div>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb small mb-1">
                <li class="breadcrumb-item">
                    <a href="{{ route('super-admin.dashboard') }}" class="text-decoration-none text-sitaka-primary">Dashboard</a>
                </li>
                <li class="breadcrumb-item active text-muted" aria-current="page">Berita & Artikel</li>
            </ol>
        </nav>
        <h1 class="font-heading fs-3 fw-black text-sitaka-dark mb-0">Manajemen Berita & Artikel</h1>
        <small class="text-muted">Kelola warta sekolah, pengumuman resmi, dan tips parenting untuk website publik.</small>
    </div>

    <button type="button" class="btn btn-sitaka-primary rounded-xl px-3 py-2 shadow-sm" onclick="alert('Formulir tambah berita / artikel baru.');">
        <i class="bi bi-pencil-square me-1"></i>
        Tulis Berita Baru
    </button>
</div>

{{-- Data Table --}}
<div class="card-sitaka bg-white border-0 shadow-sm rounded-3xl overflow-hidden mb-4">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 text-sitaka-dark small sitaka-news-table">
            <thead class="bg-sitaka-mint text-sitaka-dark text-uppercase font-heading" style="font-size: 0.75rem;">
                <tr>
                    <th class="ps-4 py-3">No</th>
                    <th class="py-3">Cover & Judul Berita</th>
                    <th class="py-3">Kategori</th>
                    <th class="py-3">Tanggal Terbit</th>
                    <th class="py-3 text-center">Status</th>
                    <th class="py-3 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                {{-- BERITA 1 --}}
                <tr>
                    <td class="ps-4 fw-bold">1</td>
                    <td>
                        <div class="d-flex align-items-center gap-3">
                            <img src="https://images.unsplash.com/photo-1502086223501-7ea6ecd79368?auto=format&fit=crop&w=120&q=80" alt="Cover PPDB" class="news-cover rounded-xl shadow-sm">
                            <div>
                                <strong class="news-title">Penerimaan Peserta Didik Baru (PPDB) 2026/2027 Resmi Dibuka</strong>
                                <small class="news-slug">Slug: ppdb-2026-resmi-dibuka</small>
                            </div>
                        </div>
                    </td>
                    <td>
                        <span class="badge bg-sitaka-light text-sitaka-dark fw-bold py-2">Pengumuman</span>
                    </td>
                    <td>12 Okt 2026</td>
                    <td class="text-center">
                        <span class="badge bg-success bg-opacity-15 text-light rounded-pill px-3 py-2">Tayang</span>
                    </td>
                    <td class="text-center">
                        <div class="btn-group btn-group-sm news-action">
                            <a href="{{ route('berita.detail', ['slug' => 'ppdb-2026-resmi-dibuka']) }}" target="_blank" rel="noopener noreferrer" class="btn btn-light text-secondary" title="Lihat Berita">
                                <i class="bi bi-eye"></i>
                            </a>
                            <button type="button" class="btn btn-light text-primary" title="Edit Berita">
                                <i class="bi bi-pencil-square"></i>
                            </button>
                            <button type="button" class="btn btn-light text-danger" title="Hapus Berita">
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
