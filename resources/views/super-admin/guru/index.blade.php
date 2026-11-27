@extends('layouts.super-admin')

@section('title', 'Data Guru & Tenaga Kependidikan — SITAKA')

@push('styles')
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css">
    <style>
        #dataGuru {
            --dg-green: #2e7d5b;
            --dg-border: #e8efeb;
            --dg-muted: #64756b;
            min-width: 0;
        }
        #dataGuru .dg-stat {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 18px;
            height: 100%;
        }
        #dataGuru .dg-stat-icon, #dataGuru .dg-avatar {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        #dataGuru .dg-stat-icon {
            width: 46px;
            height: 46px;
            border-radius: 14px;
            font-size: 1.25rem;
        }
        #dataGuru .dg-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            font-size: .78rem;
            font-weight: 700;
            background: #e8f4ed;
            color: #246649;
        }
        #dataGuru .dg-stat-label {
            font-size: .78rem;
            color: var(--dg-muted);
        }
        #dataGuru .dg-table {
            min-width: 1150px;
            white-space: nowrap;
        }
        #dataGuru .dg-table th {
            font-size: .72rem;
            font-weight: 700;
            letter-spacing: .3px;
            padding: 14px 12px;
            border-bottom: 1px solid var(--dg-border);
        }
        #dataGuru .dg-table td {
            padding: 14px 12px;
            border-color: #f0f3f1;
            vertical-align: middle;
        }
        #dataGuru .dg-table tbody tr:hover {
            background: #f8fcf9;
        }
        #dataGuru .dg-actions {
            display: flex;
            justify-content: center;
            gap: 6px;
        }
        #dataGuru .dg-actions .btn {
            width: 34px;
            height: 34px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 8px;
        }
        #dataGuru .dg-role {
            font-size: .73rem;
            font-weight: 600;
            padding: 7px 11px;
        }
        #dataGuru .dg-control {
            border: 1px solid var(--dg-border);
            min-height: 42px;
            border-radius: 10px;
            font-size: .85rem;
        }
        #dataGuru .dg-control:focus {
            border-color: var(--dg-green);
            box-shadow: 0 0 0 3px rgba(46,125,91,.1);
        }
        #dataGuru #guruTable_wrapper {
            padding: 16px;
        }
        #dataGuru #guruTable_wrapper .dataTables_length, #dataGuru #guruTable_wrapper .dataTables_info {
            color: var(--dg-muted);
            font-size: 13px;
        }
        #dataGuru #guruTable_wrapper .dataTables_length {
            margin-bottom: 14px;
        }
        #dataGuru #guruTable_wrapper .dataTables_length select {
            border: 1px solid var(--dg-border);
            border-radius: 8px;
            padding: 6px 28px 6px 10px;
        }
        #dataGuru #guruTable_wrapper .pagination {
            display: flex;
            flex-wrap: wrap;
            justify-content: flex-end;
            gap: 5px;
            margin: 10px 0 0;
        }
        #dataGuru #guruTable_wrapper .pagination .page-item {
            width: auto;
            flex: 0 0 auto;
        }
        #dataGuru #guruTable_wrapper .pagination .page-link {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 34px;
            height: 34px;
            padding: 0 10px;
            border: 1px solid var(--dg-border);
            border-radius: 8px;
            color: #52665b;
            background: #fff;
            font-size: 13px;
            box-shadow: none;
        }
        #dataGuru #guruTable_wrapper .pagination .active .page-link {
            background: var(--dg-green);
            border-color: var(--dg-green);
            color: #fff;
        }
        #dataGuru #guruTable_wrapper .pagination .disabled .page-link {
            color: #aab7ae;
            background: #f8faf9;
        }
        #dataGuru .dg-avatar img {
            width: 100%;
            height: 100%;
            border-radius: 50%;
            object-fit: cover;
        }
        #dataGuru .dg-address {
            min-width: 180px;
            max-width: 240px;
            white-space: normal;
            overflow-wrap: anywhere;
            line-height: 1.5;
        }
        #dataGuru .dg-actions .btn:hover {
            transform: translateY(-2px);
        }
        #dataGuru .dg-actions .btn:focus-visible,
        #dataGuru #guruTable_wrapper .pagination .page-link:focus-visible {
            outline: 2px solid var(--dg-green);
            outline-offset: 2px;
        }
        #dataGuru #guruTable_wrapper .pagination .page-item:not(.active):not(.disabled) .page-link:hover {
            background: #edf7f0;
            border-color: var(--dg-green);
            color: var(--dg-green);
        }
        @media (max-width: 767px) {
            #dataGuru .dg-stat {
                padding: 13px;
                gap: 10px;
            }
            #dataGuru .dg-stat-icon {
                width: 38px;
                height: 38px;
                font-size: 1rem;
            }
            #dataGuru #guruTable_wrapper {
                padding: 12px;
            }
            #dataGuru #guruTable_wrapper .dataTables_info {
                text-align: center;
            }
            #dataGuru #guruTable_wrapper .pagination {
                justify-content: center;
            }
        }
    </style>
@endpush

@section('content')
    @php
        $stats = [
            ['label' => 'Total Guru', 'value' => $gurus->count(), 'icon' => 'bi-people', 'class' => 'bg-success bg-opacity-10 text-success'],
            ['label' => 'Guru Aktif', 'value' => $gurus->where('status', 'aktif')->count(), 'icon' => 'bi-person-check', 'class' => 'bg-primary bg-opacity-10 text-primary'],
            ['label' => 'Guru Nonaktif', 'value' => $gurus->where('status', 'nonaktif')->count(), 'icon' => 'bi-person-dash', 'class' => 'bg-secondary bg-opacity-10 text-secondary'],
        ];
    @endphp

    <div id="dataGuru">
        {{-- Header & Breadcrumb --}}
        <div class="d-flex flex-column flex-lg-row justify-content-between align-items-start align-items-lg-center gap-3 mb-4">
            <div>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb small mb-2">
                        <li class="breadcrumb-item">
                            <a href="{{ route('super-admin.dashboard') }}" class="text-decoration-none text-sitaka-primary">Dashboard</a>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page">Data Guru</li>
                    </ol>
                </nav>
                <h1 class="font-heading fs-3 fw-black text-sitaka-dark mb-1">Data Guru & Tenaga Kependidikan</h1>
                <p class="text-muted small mb-0">Kelola informasi guru dan seluruh tenaga kependidikan TK Ade Irma.</p>
            </div>
            <a href="/super-admin/create-guru" class="btn btn-sitaka-primary">
                <i class="bi bi-person-plus-fill me-1" aria-hidden="true"></i> Tambah Guru Baru
            </a>
        </div>

        {{-- Notifikasi --}}
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show border-0 rounded-xl mb-4" role="status">
                <i class="bi bi-check-circle-fill me-2" aria-hidden="true"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
            </div>
        @endif
        @if (session('error') || $errors->any())
            <div class="alert alert-danger alert-dismissible fade show border-0 rounded-xl mb-4" role="alert">
                <i class="bi bi-exclamation-circle-fill me-2" aria-hidden="true"></i>{{ session('error') ?: $errors->first() }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
            </div>
        @endif

        {{-- Statistik --}}
        <div class="row g-3 mb-4">
            @foreach ($stats as $stat)
                <div class="col-12 col-sm-4">
                    <div class="card-sitaka dg-stat bg-white border-0 shadow-sm rounded-3xl">
                        <div class="dg-stat-icon {{ $stat['class'] }}">
                            <i class="bi {{ $stat['icon'] }}" aria-hidden="true"></i>
                        </div>
                        <div>
                            <div class="dg-stat-label">{{ $stat['label'] }}</div>
                            <div class="fs-4 fw-bold text-sitaka-dark lh-sm">{{ $stat['value'] }}</div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        {{-- Pencarian & Filter --}}
        <div class="card-sitaka p-3 bg-white border-0 shadow-sm rounded-3xl mb-4">
            <div class="row g-3 align-items-center">
                <div class="col-12 col-lg-5">
                    <div class="input-group">
                        <span class="input-group-text bg-light border-0"><i class="bi bi-search text-muted" aria-hidden="true"></i></span>
                        <input type="search" id="guruSearch" class="form-control dg-control" placeholder="Cari nama, NIP, atau nomor HP..." aria-label="Cari guru">
                    </div>
                </div>
                <div class="col-6 col-lg-3">
                    <select id="filterGender" class="form-select dg-control" aria-label="Filter jenis kelamin">
                        <option value="">Semua Jenis Kelamin</option>
                        <option value="Laki-laki">Laki-laki</option>
                        <option value="Perempuan">Perempuan</option>
                    </select>
                </div>
                <div class="col-6 col-lg-3">
                    <select id="filterStatus" class="form-select dg-control" aria-label="Filter status guru">
                        <option value="">Semua Status</option>
                        <option value="aktif">Aktif</option>
                        <option value="nonaktif">Nonaktif</option>
                    </select>
                </div>
                <div class="col-12 col-lg-1">
                    <button type="button" id="resetFilter" class="btn btn-light w-100 dg-control" title="Reset filter" aria-label="Reset filter">
                        <i class="bi bi-arrow-counterclockwise" aria-hidden="true"></i>
                    </button>
                </div>
            </div>
        </div>

        {{-- Data Table --}}
        <div class="card-sitaka bg-white border-0 shadow-sm rounded-3xl overflow-hidden mb-4">
            <div class="p-3 border-bottom">
                <h2 class="fs-6 fw-bold text-sitaka-dark mb-1">Daftar Guru & Tenaga Kependidikan</h2>
                <small class="text-muted">{{ $gurus->where('status', 'aktif')->count() }} aktif · {{ $gurus->where('status', 'nonaktif')->count() }} nonaktif</small>
            </div>
            <table id="guruTable" class="table table-hover align-middle mb-0 text-sitaka-dark small dg-table w-100">
                <thead class="bg-sitaka-mint text-sitaka-dark">
                    <tr class="text-center text-uppercase">
                        <th scope="col">No</th>
                        <th scope="col">Foto</th>
                        <th scope="col" class="text-start">Nama Lengkap</th>
                        <th scope="col">NIP</th>
                        <th scope="col">Tempat, Tanggal Lahir</th>
                        <th scope="col">Jenis Kelamin</th>
                        <th scope="col">Pendidikan Terakhir</th>
                        <th scope="col">Jabatan</th>
                        <th scope="col">No. HP</th>
                        <th scope="col">Alamat</th>
                        <th scope="col">Status</th>
                        <th scope="col">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($gurus as $guru)
                        @php
                            $nama = $guru->nama_lengkap ?? $guru->nama ?? '-';
                            $initials = collect(preg_split('/\s+/', trim($nama)))->take(2)->map(fn ($part) => mb_strtoupper(mb_substr($part, 0, 1)))->implode('');
                            $aktif = $guru->status === 'aktif';
                        @endphp
                        <tr class="text-center">
                            <td class="fw-semibold">{{ $loop->iteration }}</td>
                            <td>
                                <span class="dg-avatar">
                                    @if ($guru->foto)
                                        <img src="{{ asset('storage/fotoguru/' . $guru->foto) }}" alt="Foto {{ $nama }}" loading="lazy">
                                    @else
                                        <span aria-hidden="true">{{ $initials }}</span>
                                    @endif
                                </span>
                            </td>
                            <td class="text-start"><strong class="text-sitaka-dark">{{ $nama }}</strong></td>
                            <td><span class="font-monospace text-sitaka-primary">{{ $guru->nip ?: '-' }}</span></td>
                            <td>
                                <strong class="d-block">{{ $guru->tempat_lahir ?: '-' }}</strong>
                                <small class="text-muted">{{ $guru->tanggal_lahir ? \Carbon\Carbon::parse($guru->tanggal_lahir)->locale('id')->translatedFormat('d F Y') : '-' }}</small>
                            </td>
                            <td data-search="{{ $guru->jenis_kelamin }}">
                                <span class="badge bg-sitaka-light text-sitaka-dark dg-role">{{ $guru->jenis_kelamin ?: '-' }}</span>
                            </td>
                            <td>{{ $guru->pendidikan ?: '-' }}</td>
                            <td>{{ $guru->jabatan ?: '-' }}</td>
                            <td>{{ $guru->no_hp ?: '-' }}</td>
                            <td class="dg-address text-start">{{ $guru->alamat ?: '-' }}</td>
                            <td data-search="{{ $guru->status }}">
                                <span class="badge rounded-pill dg-role {{ $aktif ? 'bg-success bg-opacity-10 text-success' : 'bg-secondary bg-opacity-10 text-secondary' }}">
                                    <i class="bi bi-circle-fill me-1" style="font-size: .45rem" aria-hidden="true"></i>{{ $aktif ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                            <td>
                                <div class="dg-actions">
                                    <a href="/super-admin/guru/{{ $guru->id }}" class="btn btn-light text-info" title="Detail Guru" aria-label="Detail {{ $nama }}">
                                        <i class="bi bi-eye" aria-hidden="true"></i>
                                    </a>
                                    <a href="/super-admin/edit-guru/{{ $guru->id }}" class="btn btn-light text-primary" title="Edit Guru" aria-label="Edit {{ $nama }}">
                                        <i class="bi bi-pencil-square" aria-hidden="true"></i>
                                    </a>
                                    <form action="/super-admin/delete-guru/{{ $guru->id }}" method="POST" class="m-0">
                                        @csrf
                                        @method('DELETE')
                                        <a href="/super-admin/delete-guru/{{ $guru->id }}" class="btn btn-light text-danger" title="Hapus Guru" aria-label="Hapus {{ $nama }}"
                                            onclick="event.preventDefault(); if (confirm('Yakin ingin menghapus data guru ini?')) this.closest('form').requestSubmit();">
                                            <i class="bi bi-trash" aria-hidden="true"></i>
                                        </a>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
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
        $(function () {
            const table = $('#guruTable').DataTable({
                pageLength: 10,
                lengthMenu: [[10, 25, 50, 100, -1], [10, 25, 50, 100, 'Semua']],
                order: [],
                scrollX: true,
                autoWidth: false,
                dom: 'lrtip',
                columnDefs: [{ targets: [0, 1, 11], orderable: false, searchable: false }],
                language: {
                    lengthMenu: 'Tampilkan _MENU_ data',
                    info: 'Menampilkan _START_–_END_ dari _TOTAL_ data',
                    infoEmpty: 'Tidak ada data tersedia',
                    infoFiltered: '(difilter dari _MAX_ data)',
                    zeroRecords: 'Data guru tidak ditemukan',
                    emptyTable: 'Belum ada data guru',
                    paginate: { previous: 'Sebelumnya', next: 'Berikutnya' }
                },
                drawCallback: function () {
                    const api = this.api();
                    const start = api.page.info().start;
                    api.column(0, { page: 'current' }).nodes().each((cell, index) => {
                        cell.textContent = start + index + 1;
                    });
                }
            });

            const exactSearch = value => value ? '^' + $.fn.dataTable.util.escapeRegex(value) + '$' : '';
            $('#guruSearch').on('input', function () {
                table.search(this.value).draw();
            });
            $('#filterGender').on('change', function () {
                table.column(5).search(exactSearch(this.value), true, false).draw();
            });
            $('#filterStatus').on('change', function () {
                table.column(10).search(exactSearch(this.value), true, false).draw();
            });
            $('#resetFilter').on('click', function () {
                $('#guruSearch, #filterGender, #filterStatus').val('');
                table.search('').columns().search('').draw();
            });
        });
    </script>
@endpush
