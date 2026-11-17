
@extends('layouts.super-admin')

@section('title', 'Data Guru & Tenaga Kependidikan — SITAKA')

@section('content')

<link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css">

<style>
    /* DATA GURU TABLE */
    .sitaka-guru-table {
        min-width: 1150px;
        white-space: nowrap;
    }
    .sitaka-guru-table thead th {
        font-size: .72rem;
        font-weight: 700;
        letter-spacing: .3px;
        padding: 14px 12px;
        vertical-align: middle;
        border-bottom: 1px solid #e8efeb;
    }
    .sitaka-guru-table tbody td {
        padding: 14px 12px;
        vertical-align: middle;
        border-color: #f0f3f1;
    }
    .sitaka-guru-table tbody tr:hover {
        background-color: #f8fcf9;
    }

    /* FOTO GURU */
    .guru-avatar {
        width: 42px;
        height: 42px;
        object-fit: cover;
        border-radius: 50%;
        flex-shrink: 0;
        border: 2px solid #e8f3ec;
    }
    .guru-avatar-placeholder {
        width: 42px;
        height: 42px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 13px;
        font-weight: 700;
        flex-shrink: 0;
        margin: auto;
    }

    /* AKSI */
    .guru-actions {
        display: flex;
        justify-content: center;
        gap: 5px;
    }
    .guru-actions .btn {
        width: 32px;
        height: 32px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 8px;
        transition: all .2s ease;
    }
    .guru-actions .btn:hover {
        transform: translateY(-2px);
    }

    /* DATATABLES - SHOW ENTRIES */
    .dataTables_wrapper .dataTables_length label {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        color: #52665b;
        font-size: 14px;
        font-weight: 600;
    }
    .dataTables_wrapper .dataTables_length select {
        min-width: 70px;
        height: 38px;
        padding: 6px 28px 6px 12px;
        border: 1px solid #dce9e0;
        border-radius: 9px;
        background-color: #f8fbf9;
        color: #2e7d5b;
        font-weight: 700;
        outline: none;
        box-shadow: none;
    }
    .dataTables_wrapper .dataTables_length select:focus {
        border-color: #2e7d5b;
        box-shadow: 0 0 0 3px rgba(46, 125, 91, .10);
    }

    /* DATATABLES - SEARCH */
    .dataTables_wrapper .dataTables_filter label {
        display: inline-flex;
        align-items: center;
        gap: 9px;
        color: #52665b;
        font-size: 14px;
        font-weight: 600;
    }
    .dataTables_wrapper .dataTables_filter input {
        width: 220px;
        height: 38px;
        margin-left: 0 !important;
        padding: 8px 12px;
        border: 1px solid #dce9e0;
        border-radius: 9px;
        background-color: #f8fbf9;
        color: #344b40;
        font-size: 13px;
        outline: none;
        box-shadow: none;
        transition: all .2s ease;
    }
    .dataTables_wrapper .dataTables_filter input:focus {
        background-color: #fff;
        border-color: #2e7d5b;
        box-shadow: 0 0 0 3px rgba(46, 125, 91, .10);
    }
    .dataTables_wrapper .dataTables_filter input::placeholder {
        color: #a0ada5;
    }

    /* DATATABLES - INFO */
    .dataTables_wrapper .dataTables_info {
        padding-top: 0 !important;
        color: #84938a;
        font-size: 13px;
        font-weight: 500;
    }

    /* DATATABLES - PAGINATION */
    #guruTable_wrapper .dataTables_paginate {
        display: flex !important;
        justify-content: flex-end !important;
        align-items: center !important;
        padding-top: 0 !important;
        width: 100%;
    }
    #guruTable_wrapper .dataTables_paginate ul.pagination {
        display: inline-flex !important;
        flex-direction: row !important;
        align-items: center !important;
        justify-content: flex-end !important;
        flex-wrap: nowrap !important;
        gap: 5px !important;
        width: auto !important;
        margin: 0 !important;
        padding: 0 !important;
        background: transparent !important;
        border: 0 !important;
    }
    #guruTable_wrapper .dataTables_paginate ul.pagination li.paginate_button {
        display: inline-flex !important;
        flex: 0 0 auto !important;
        width: auto !important;
        margin: 0 !important;
        padding: 0 !important;
        background: transparent !important;
        border: 0 !important;
    }
    #guruTable_wrapper .dataTables_paginate ul.pagination li.paginate_button .page-link {
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        min-width: 36px !important;
        width: auto !important;
        height: 36px !important;
        padding: 0 12px !important;
        margin: 0 !important;
        border: 1px solid #e2ebe5 !important;
        border-radius: 8px !important;
        background: #ffffff !important;
        color: #52665b !important;
        font-size: 13px !important;
        font-weight: 600 !important;
        line-height: 1 !important;
        box-shadow: none !important;
        transition: all .2s ease;
    }

    /* HOVER */
    #guruTable_wrapper .dataTables_paginate ul.pagination li.paginate_button .page-link:hover {
        background: #eaf5ee !important;
        border-color: #c9e2d1 !important;
        color: #2e7d5b !important;
    }

    /* ACTIVE PAGE */
    #guruTable_wrapper .dataTables_paginate ul.pagination li.paginate_button.active .page-link,
    #guruTable_wrapper .dataTables_paginate ul.pagination li.paginate_button.active .page-link:hover {
        background: #2e7d5b !important;
        border-color: #2e7d5b !important;
        color: #ffffff !important;
        box-shadow: 0 2px 6px rgba(46, 125, 91, .15) !important;
    }

    /* PREVIOUS & NEXT */
    #guruTable_wrapper .dataTables_paginate ul.pagination li.paginate_button.previous .page-link,
    #guruTable_wrapper .dataTables_paginate ul.pagination li.paginate_button.next .page-link {
        min-width: auto !important;
        padding: 0 14px !important;
        background: #f8fbf9 !important;
        color: #52665b !important;
    }

    /* DISABLED */
    #guruTable_wrapper .dataTables_paginate ul.pagination li.paginate_button.disabled .page-link,
    #guruTable_wrapper .dataTables_paginate ul.pagination li.paginate_button.disabled .page-link:hover {
        background: #f5f7f5 !important;
        border-color: #edf1ed !important;
        color: #b5c0b8 !important;
        cursor: not-allowed !important;
        opacity: 1 !important;
    }

    /* HILANGKAN STYLE BAWAAN */
    #guruTable_wrapper .dataTables_paginate ul.pagination li.paginate_button .page-link:focus {
        outline: none !important;
        box-shadow: none !important;
    }

    /* RESPONSIVE */
    @media (max-width: 768px) {
        .sitaka-guru-table {
            min-width: 1150px;
        }
        .guru-avatar,
        .guru-avatar-placeholder {
            width: 36px;
            height: 36px;
        }
        .dataTables_wrapper .dataTables_filter input {
            width: 160px;
        }
        #guruTable_wrapper .dataTables_paginate {
            justify-content: flex-start !important;
        }
        #guruTable_wrapper .dataTables_paginate ul.pagination {
            justify-content: flex-start !important;
            flex-wrap: wrap !important;
        }
    }
</style>

{{-- HEADER & BREADCRUMB --}}
<div class="d-flex flex-column flex-lg-row justify-content-between align-items-start align-items-lg-center gap-3 mb-4">
    <div>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb small mb-2">
                <li class="breadcrumb-item">
                    <a href="{{ route('super-admin.dashboard') }}" class="text-decoration-none text-sitaka-primary">Dashboard</a>
                </li>
                <li class="breadcrumb-item active text-muted" aria-current="page">Data Guru</li>
            </ol>
        </nav>
        <h1 class="font-heading fs-3 fw-black text-sitaka-dark mb-1">Data Guru & Tenaga Kependidikan</h1>
        <small class="text-muted">Kelola informasi guru dan seluruh tenaga kependidikan TK Ade Irma.</small>
    </div>
    <a href="/super-admin/create-guru" class="btn btn-sitaka-primary">
        <i class="bi bi-person-plus-fill me-1"></i> Tambah Guru Baru
    </a>
</div>

{{-- ALERT SUCCESS --}}
@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show border-0 rounded-xl mb-4" role="alert">
        <i class="bi bi-check-circle-fill me-2"></i>
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

{{-- ALERT ERROR --}}
@if (session('error'))
    <div class="alert alert-danger alert-dismissible fade show border-0 rounded-xl mb-4" role="alert">
        <i class="bi bi-exclamation-circle-fill me-2"></i>
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

{{-- DATA TABLE --}}
<div class="card-sitaka bg-white border-0 shadow-sm rounded-3xl overflow-hidden mb-4">
    <div class="table-responsive p-3">
        <table id="guruTable" class="table table-hover align-middle mb-0 text-sitaka-dark small sitaka-guru-table w-100">
            <thead class="bg-sitaka-mint text-sitaka-dark">
                <tr class="text-center text-uppercase">
                    <th>No</th>
                    <th>Foto</th>
                    <th class="text-start">Nama Lengkap</th>
                    <th>NIP</th>
                    <th>Tempat Tanggal Lahir</th>
                    <th>Jenis Kelamin</th>
                    <th>Pendidikan Terakhir</th>
                    <th>Jabatan</th>
                    <th>No. HP</th>
                    <th>Alamat</th>
                    <th>Status</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($gurus as $guru)
                    <tr class="text-center">
                        <td class="fw-bold"></td>
                        <td>
                            @if ($guru->foto)
                                <img src="{{ asset('storage/fotoguru/' . $guru->foto) }}"
                                    alt="Foto {{ $guru->nama }}" class="guru-avatar">
                            @else
                                <div class="guru-avatar-placeholder bg-sitaka-light text-sitaka-primary">
                                    {{ strtoupper(substr($guru->nama, 0, 1)) }}
                                </div>
                            @endif
                        </td>
                        <td class="text-start">
                            <strong class="d-block text-sitaka-dark">{{ $guru->nama }}</strong>
                            <small class="text-muted">{{ $guru->jabatan }}</small>
                        </td>
                        <td>
                            <span class="font-monospace text-sitaka-primary">
                                {{ $guru->nip ?: '-' }}
                            </span>
                        </td>
                        <td>
                            {{ $guru->tempat_lahir ?: '-' }},
                            {{ $guru->tanggal_lahir ? \Carbon\Carbon::parse($guru->tanggal_lahir)->translatedFormat('d M Y') : '-' }}
                        </td>
                        <td>
                            <span class="badge bg-sitaka-light text-sitaka-dark fw-bold">
                                {{ $guru->jenis_kelamin }}
                            </span>
                        </td>
                        <td>
                            <span class="badge bg-sitaka-light text-sitaka-dark fw-bold">
                                {{ $guru->pendidikan ?: '-' }}
                            </span>
                        </td>
                        <td>
                            <span class="fw-small text-dark">
                                {{ $guru->jabatan }}
                            </span>
                        </td>
                        <td>
                            @if ($guru->no_hp)
                                <span class="text-dark text-small">
                                    {{ $guru->no_hp }}
                                </span>
                            @else
                                -
                            @endif
                        </td>
                        <td>{{ $guru->alamat ?: '-' }}</td>
                        <td>
                            @if ($guru->status == 'aktif')
                                <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-3 py-2">
                                    Aktif
                                </span>
                            @else
                                <span class="badge bg-danger bg-opacity-10 text-danger rounded-pill px-3 py-2">
                                    Nonaktif
                                </span>
                            @endif
                        </td>
                        <td>
                            <div class="guru-actions">
                                <a href="/super-admin/guru/{{ $guru->id }}" class="btn btn-light text-info" title="Detail Guru">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="/super-admin/edit-guru/{{ $guru->id }}" class="btn btn-light text-primary" title="Edit Guru">
                                    <i class="bi bi-pencil-square"></i>
                                </a>
                                <a href="/super-admin/delete-guru/{{ $guru->id }}" class="btn btn-light text-danger" title="Hapus Guru" onclick="return confirm('Yakin ingin menghapus data guru ini?')">
                                    <i class="bi bi-trash"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>

<script>
    $(document).ready(function () {
        $('#guruTable').DataTable({
            pageLength: 10,
            lengthMenu: [
                [10, 25, 50, 100, -1],
                [10, 25, 50, 100, 'Semua']
            ],
            ordering: true,
            searching: true,
            info: true,
            paging: true,
            scrollX: true,
            autoWidth: false,
            columnDefs: [
                {
                    targets: [0, 1, 11],
                    orderable: false
                },
                {
                    targets: [0, 1, 5, 6, 7, 10, 11],
                    searchable: false
                }
            ],
            language: {
                search: 'Cari:',
                searchPlaceholder: 'Cari data guru...',
                lengthMenu: 'Tampilkan _MENU_ data',
                info: 'Menampilkan _START_ sampai _END_ dari _TOTAL_ data',
                infoEmpty: 'Tidak ada data tersedia',
                infoFiltered: '(difilter dari _MAX_ total data)',
                zeroRecords: 'Data guru tidak ditemukan',
                emptyTable: 'Belum ada data guru',
                paginate: {
                    first: 'Pertama',
                    last: 'Terakhir',
                    next: 'Berikutnya',
                    previous: 'Sebelumnya'
                }
            },
            drawCallback: function () {
                const api = this.api();
                const start = api.page.info().start;

                api.column(0, {
                    page: 'current'
                }).nodes().each(function (cell, i) {
                    cell.innerHTML = start + i + 1;
                });
            }
        });
    });
</script>

@endsection
