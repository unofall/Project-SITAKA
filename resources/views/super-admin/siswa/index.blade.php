@extends('layouts.super-admin')

@section('title', 'Data Siswa Aktif — SITAKA TK Ade Irma')

@push('styles')
        <link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css">
        <style>
            /* DATA SISWA TABLE */
            .sitaka-student-table {
                min-width: 1450px;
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

            /* DATATABLES */
            #studentTable_wrapper {
                padding: 16px;
            }

            #studentTable_wrapper .dataTables_length,
            #studentTable_wrapper .dataTables_filter {
                margin-bottom: 16px;
                color: #64756b;
                font-size: 13px;
            }

            #studentTable_wrapper .dataTables_length select,
            #studentTable_wrapper .dataTables_filter input {
                border: 1px solid #e2ebe5;
                border-radius: 8px;
                padding: 7px 12px;
                color: #52665b;
                outline: none;
                box-shadow: none;
            }

            #studentTable_wrapper .dataTables_filter input:focus {
                border-color: #2e7d5b;
            }

            #studentTable_wrapper .dataTables_info {
                color: #7b8b81;
                font-size: 13px;
                padding-top: 12px;
            }

            #studentTable_wrapper .dataTables_paginate {
                display: flex !important;
                justify-content: flex-end !important;
                align-items: center !important;
                padding-top: 8px !important;
                width: 100%;
            }

            #studentTable_wrapper .dataTables_paginate ul.pagination {
                display: inline-flex !important;
                flex-direction: row !important;
                align-items: center !important;
                justify-content: flex-end !important;
                flex-wrap: wrap !important;
                gap: 5px !important;
                width: auto !important;
                margin: 0 !important;
                padding: 0 !important;
                background: transparent !important;
                border: 0 !important;
            }

            #studentTable_wrapper .dataTables_paginate ul.pagination li.paginate_button {
                display: inline-flex !important;
                flex: 0 0 auto !important;
                width: auto !important;
                margin: 0 !important;
                padding: 0 !important;
                background: transparent !important;
                border: 0 !important;
            }

            #studentTable_wrapper .dataTables_paginate ul.pagination li.paginate_button .page-link {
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
                background: #fff !important;
                color: #52665b !important;
                font-size: 13px !important;
                font-weight: 600 !important;
                line-height: 1 !important;
                box-shadow: none !important;
            }

            #studentTable_wrapper .dataTables_paginate ul.pagination li.page-item.active .page-link {
                background: #2e7d5b !important;
                border-color: #2e7d5b !important;
                color: #fff !important;
            }

            #studentTable_wrapper .dataTables_paginate ul.pagination li.paginate_button:not(.disabled) .page-link:hover {
                background: #edf7f0 !important;
                border-color: #2e7d5b !important;
                color: #2e7d5b !important;
            }

            #studentTable_wrapper .dataTables_paginate ul.pagination li.disabled .page-link {
                background: #f8faf9 !important;
                color: #b7c2bb !important;
                cursor: not-allowed;
            }

            /* RESPONSIVE */
            @media (max-width: 768px) {
                .sitaka-student-table {
                    min-width: 1450px;
                }

                .student-avatar {
                    width: 36px;
                    height: 36px;
                }

                #studentTable_wrapper .dataTables_paginate {
                    justify-content: center !important;
                }

                #studentTable_wrapper .dataTables_info {
                    text-align: center;
                }
            }
        </style>
@endpush

@section('content')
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
            <small class="text-muted">Contoh data peserta didik — Tahun Pelajaran 2026/2027.</small>
        </div>
        <a href="{{ route('ppdb.daftar') }}" target="_blank" rel="noopener noreferrer" class="btn btn-sitaka-primary">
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
                    <input type="text" id="studentSearch" aria-label="Cari siswa" class="form-control bg-light border-0 shadow-none small"
                        placeholder="Cari nama, NIK, atau alamat...">
                </div>
            </div>
            <div class="col-12 col-sm-6 col-lg-3">
                <select id="filterRombel" aria-label="Filter kelas" class="form-select bg-light border-0 shadow-none small">
                    <option value="">Semua Rombel Kelas</option>
                    <option value="TK A-1">Kelas TK A-1</option>
                    <option value="TK A-2">Kelas TK A-2</option>
                    <option value="TK B-1">Kelas TK B-1</option>
                    <option value="TK B-2">Kelas TK B-2</option>
                </select>
            </div>
            <div class="col-12 col-sm-6 col-lg-2">
                <select id="filterGender" aria-label="Filter jenis kelamin" class="form-select bg-light border-0 shadow-none small">
                    <option value="">Semua Jenis Kelamin</option>
                    <option value="Laki-laki">Laki-laki</option>
                    <option value="Perempuan">Perempuan</option>
                </select>
            </div>
            <div class="col-12 col-lg-2">
                <button type="button" class="btn btn-outline-success w-100 rounded-xl py-2 small" disabled>
                    <i class="bi bi-file-earmark-excel me-1"></i> Unduh Data
                </button>
            </div>
        </div>
    </div>

    {{-- DATA TABLE --}}
    <div class="card-sitaka bg-white border-0 shadow-sm rounded-3xl overflow-hidden mb-4">
        {{-- TABLE CONTENT --}}
        <div class="px-0">
            <table id="studentTable"
                class="table table-hover align-middle mb-0 text-sitaka-dark small sitaka-student-table">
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
                        <td class="student-address text-start">Jl. Harapan Mulia No. 12, Kecamatan Cihideung, Tasikmalaya
                        </td>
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
                            <a href="https://wa.me/6281234567890" target="_blank" rel="noopener noreferrer"
                                class="text-success text-decoration-none">
                                <i class="bi bi-whatsapp me-1"></i>0812-3456-7890
                            </a>
                        </td>
                        <td>
                            <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-3 py-2">Aktif</span>
                        </td>
                        <td>
                            <div class="student-actions">
                                <button type="button" class="btn btn-light text-info" title="Detail Siswa" aria-label="Detail siswa" disabled>
                                    <i class="bi bi-eye"></i>
                                </button>
                                <button type="button" class="btn btn-light text-primary" title="Edit Siswa" aria-label="Edit siswa" disabled>
                                    <i class="bi bi-pencil-square"></i>
                                </button>
                                <button type="button" class="btn btn-light text-danger" title="Nonaktifkan Siswa" aria-label="Nonaktifkan siswa" disabled>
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
                            <a href="https://wa.me/6289876543210" target="_blank" rel="noopener noreferrer"
                                class="text-success text-decoration-none">
                                <i class="bi bi-whatsapp me-1"></i>0898-7654-3210
                            </a>
                        </td>
                        <td>
                            <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-3 py-2">Aktif</span>
                        </td>
                        <td>
                            <div class="student-actions">
                                <button type="button" class="btn btn-light text-info" title="Detail Siswa" aria-label="Detail siswa" disabled>
                                    <i class="bi bi-eye"></i>
                                </button>
                                <button type="button" class="btn btn-light text-primary" title="Edit Siswa" aria-label="Edit siswa" disabled>
                                    <i class="bi bi-pencil-square"></i>
                                </button>
                                <button type="button" class="btn btn-light text-danger" title="Nonaktifkan Siswa" aria-label="Nonaktifkan siswa" disabled>
                                    <i class="bi bi-person-x"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

@endsection

@push('scripts')
        <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
        <script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
        <script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>

        <script>
            $(document).ready(function() {
                const table = $('#studentTable').DataTable({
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
                    dom: 'lrtip',
                    columnDefs: [{
                            targets: [0, 1, 11],
                            orderable: false
                        },
                        {
                            targets: [0, 1, 11],
                            searchable: false
                        }
                    ],
                    language: {
                        lengthMenu: 'Tampilkan _MENU_ data',
                        info: 'Menampilkan _START_ sampai _END_ dari _TOTAL_ data',
                        infoEmpty: 'Tidak ada data tersedia',
                        infoFiltered: '(difilter dari _MAX_ total data)',
                        zeroRecords: 'Data siswa tidak ditemukan',
                        emptyTable: 'Belum ada data siswa',
                        paginate: {
                            first: 'Pertama',
                            last: 'Terakhir',
                            next: 'Berikutnya',
                            previous: 'Sebelumnya'
                        }
                    },
                    drawCallback: function() {
                        const api = this.api();
                        const start = api.page.info().start;

                        api.column(0, {
                            page: 'current'
                        }).nodes().each(function(cell, i) {
                            cell.innerHTML = start + i + 1;
                        });
                    }
                });

                // PENCARIAN DATA
                $('#studentSearch').on('input', function() {
                    table.search(this.value).draw();
                });

                // FILTER ROMBEL
                $('#filterRombel').on('change', function() {
                    const value = this.value;
                    table.column(6).search(value ? '^' + $.fn.dataTable.util.escapeRegex(value) + '$' : '',
                        true, false).draw();
                });

                // FILTER JENIS KELAMIN
                $('#filterGender').on('change', function() {
                    const value = this.value;
                    table.column(7).search(value ? '^' + $.fn.dataTable.util.escapeRegex(value) + '$' : '', true, false).draw();
                });
            });
        </script>
@endpush
