@extends('layouts.super-admin')

@section('title', 'Data Siswa — SITAKA TK Ade Irma')

@push('styles')
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css">
    <style>
        /* STATISTIK DATA SISWA */
        .ds-stat {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 18px;
            height: 100%;
        }

        .ds-stat-icon {
            width: 46px;
            height: 46px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            border-radius: 14px;
            font-size: 1.25rem;
        }

        .ds-stat-label {
            font-size: .78rem;
            color: #64756b;
            margin-bottom: 4px;
        }

        /* RESPONSIVE */
        @media (max-width: 767px) {
            .ds-stat {
                padding: 13px;
                gap: 10px;
            }

            .ds-stat-icon {
                width: 38px;
                height: 38px;
                font-size: 1rem;
                border-radius: 10px;
            }
        }

        #studentFilters .ds-control {
            border: 1px solid #e8efeb;
            min-height: 42px;
            border-radius: 10px;
            font-size: .85rem;
        }

        #studentFilters .ds-control:focus {
            border-color: #2e7d5b;
            box-shadow: 0 0 0 3px rgba(46, 125, 91, .1);
        }

        #studentFilters .input-group-text {
            border-radius: 10px 0 0 10px;
        }

        #studentFilters #studentSearch {
            border-radius: 0 10px 10px 0;
        }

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
            <h1 class="font-heading fs-3 fw-black text-sitaka-dark mb-1">Data Siswa</h1>
            <small class="text-muted">Kelola biodata peserta didik dan status akun SITAKA.</small>
        </div>
        <a href="{{ url('/register') }}" class="btn btn-sitaka-primary">
            <i class="bi bi-person-plus-fill me-1"></i>
            Registrasi Siswa Baru

        </a>
    </div>


    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show border-0 rounded-xl mb-4" role="alert">

            <i class="bi bi-check-circle-fill me-2"></i>

            {{ session('success') }}

            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup">
            </button>

        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif
    @if ($errors->any())
        <div class="alert alert-danger">{{ $errors->first() }}</div>
    @endif

    @php
        $stats = [
            [
                'label' => 'Total Siswa',
                'value' => $siswas->count(),
                'icon' => 'bi-people',
                'class' => 'bg-success bg-opacity-10 text-success',
            ],
            [
                'label' => 'Aktif',
                'value' => $siswas->where('status', 'aktif')->count(),
                'icon' => 'bi-person-check',
                'class' => 'bg-primary bg-opacity-10 text-primary',
            ],
            [
                'label' => 'Nonaktif',
                'value' => $siswas->where('status', 'nonaktif')->count(),
                'icon' => 'bi-person-dash',
                'class' => 'bg-secondary bg-opacity-10 text-secondary',
            ],
            [
                'label' => 'Lulus',
                'value' => $siswas->where('status', 'lulus')->count(),
                'icon' => 'bi-mortarboard',
                'class' => 'bg-info bg-opacity-10 text-info',
            ],
            [
                'label' => 'Pindah',
                'value' => $siswas->where('status', 'pindah')->count(),
                'icon' => 'bi-arrow-left-right',
                'class' => 'bg-warning bg-opacity-10 text-warning',
            ],
        ];
    @endphp

    <div class="row g-3 mb-4">
        @foreach ($stats as $stat)
            <div class="col-6 col-md-4 col-xl">
                <div class="card-sitaka ds-stat bg-white border-0 shadow-sm rounded-3xl">
                    {{-- Icon --}}
                    <div class="ds-stat-icon {{ $stat['class'] }}">
                        <i class="bi {{ $stat['icon'] }}" aria-hidden="true"></i>
                    </div>

                    {{-- Informasi Statistik --}}
                    <div>
                        <div class="ds-stat-label">
                            {{ $stat['label'] }}
                        </div>

                        <div class="fs-4 fw-bold text-sitaka-dark lh-sm">
                            {{ $stat['value'] }}
                        </div>
                    </div>

                </div>
            </div>
        @endforeach
    </div>

    {{-- Pencarian & Filter --}}
    <div id="studentFilters" class="card-sitaka p-3 bg-white border-0 shadow-sm rounded-3xl mb-4">
        <div class="row g-3 align-items-center">
            <div class="col-12 col-lg-4">
                <div class="input-group">
                    <span class="input-group-text bg-light border-0">
                        <i class="bi bi-search text-muted" aria-hidden="true"></i>
                    </span>
                    <input type="search" id="studentSearch" class="form-control ds-control"
                        placeholder="Cari nama, NIK, atau alamat..." aria-label="Cari siswa">
                </div>
            </div>
            <div class="col-12 col-sm-6 col-lg-3">
                <select id="filterRombel" class="form-select ds-control" aria-label="Filter kelas">
                    <option value="">Semua Rombel Kelas</option>
                    @foreach ($kelas as $k)
                        <option value="{{ $k->id }}">{{ $k->nama_kelas }} ·
                            {{ $k->tahunAjaran?->tahun_ajaran ?? '-' }} ({{ $k->tahunAjaran?->semester ?? '-' }})</option>
                    @endforeach
                </select>
            </div>
            <div class="col-12 col-sm-6 col-lg-3">
                <select id="filterGender" class="form-select ds-control" aria-label="Filter jenis kelamin">
                    <option value="">Semua Jenis Kelamin</option>
                    <option value="Laki-laki">Laki-laki</option>
                    <option value="Perempuan">Perempuan</option>
                </select>
            </div>
            <div class="col-12 col-sm-6 col-lg-2">
                <select id="filterStatus" class="form-select ds-control" aria-label="Filter status siswa">
                    <option value="">Semua Status</option>
                    @foreach (['aktif' => 'Aktif', 'nonaktif' => 'Nonaktif', 'lulus' => 'Lulus', 'pindah' => 'Pindah'] as $key => $label)
                        <option value="{{ $label }}">{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-12 col-sm-6 col-lg-5">
                <select id="filterUsia" class="form-select ds-control" aria-label="Filter usia siswa">
                    <option value="">Semua Usia</option>
                    <option value="under4">Di bawah 4 tahun</option>
                    <option value="4">4 tahun</option>
                    <option value="5">5 tahun</option>
                    <option value="6">6 tahun</option>
                    <option value="7plus">7 tahun ke atas</option>
                </select>
            </div>
            <div class="col-12 col-sm-10 col-lg-6">
                <select id="sortUsia" class="form-select ds-control" aria-label="Urutkan siswa">
                    <option value="nama">Urutkan: Nama A–Z</option>
                    <option value="termuda">Usia Termuda</option>
                    <option value="tertua">Usia Tertua</option>
                    <option value="manual" disabled>Urutan kolom lainnya</option>
                </select>
            </div>
            <div class="col-12 col-sm-2 col-lg-1">
                <button type="button" id="resetStudentFilter" class="btn btn-light w-100 ds-control" title="Reset filter"
                    aria-label="Reset filter">
                    <i class="bi bi-arrow-counterclockwise" aria-hidden="true"></i>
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
                    @php $hariIni = now()->startOfDay(); @endphp
                    @foreach ($siswas as $siswa)
                        @php
                            $lahir = $siswa->tanggal_lahir
                                ? \Carbon\Carbon::parse($siswa->tanggal_lahir)->startOfDay()
                                : null;
                            $usia = $lahir && $lahir->lte($hariIni) ? $lahir->diff($hariIni) : null;
                            $usiaHari = $usia ? (int) $usia->days : -1;
                            $initial = collect(explode(' ', trim($siswa->nama)))
                                ->filter()
                                ->take(2)
                                ->map(fn($n) => mb_strtoupper(mb_substr($n, 0, 1)))
                                ->implode('');
                            $color =
                                [
                                    'aktif' => 'success',
                                    'nonaktif' => 'secondary',
                                    'lulus' => 'info',
                                    'pindah' => 'warning',
                                ][$siswa->status] ?? 'secondary';
                        @endphp
                        <tr class="text-center" data-usia-tahun="{{ $usia ? $usia->y : -1 }}">
                            <td>{{ $loop->iteration }}</td>
                            <td>
                                <div
                                    class="student-avatar bg-sitaka-light text-sitaka-dark position-relative overflow-hidden">
                                    <span>{{ $initial }}</span>
                                    <img src="{{ url('/super-admin/data-siswa/' . $siswa->id . '/foto') }}"
                                        loading="lazy" alt="" class="position-absolute w-100 h-100"
                                        style="object-fit:cover" onerror="this.remove()">
                                </div>
                            </td>
                            <td class="text-start"><strong>{{ $siswa->nama }}</strong><small
                                    class="d-block text-muted">{{ $siswa->tahunAjaran?->tahun_ajaran ?? '-' }} ·
                                    {{ $siswa->tahunAjaran?->semester ?? '-' }}</small></td>
                            <td data-order="{{ $lahir?->format('Y-m-d') }}"><strong
                                    class="d-block">{{ $siswa->tempat_lahir }}</strong><small
                                    class="text-muted">{{ $lahir?->translatedFormat('d F Y') ?? '-' }}</small></td>
                            <td class="student-address text-start">{{ $siswa->alamat }}</td>
                            <td><span class="font-monospace text-sitaka-primary">{{ $siswa->nik_anak }}</span></td>
                            <td data-search="{{ $siswa->kelas_id }}"><span
                                    class="badge bg-sitaka-light text-sitaka-dark">{{ $siswa->kelas?->nama_kelas ?? '-' }}</span>
                            </td>
                            <td data-search="{{ $siswa->jenis_kelamin }}">{{ $siswa->jenis_kelamin }}</td>
                            <td data-order="{{ $usiaHari }}">
                                {{ $usia ? $usia->y . ' Tahun ' . $usia->m . ' Bulan' : '-' }}
                            </td>
                            <td>{{ $siswa->no_hp_orang_tua }}</td>
                            <td data-search="{{ ucfirst($siswa->status) }}"><span
                                    class="badge bg-{{ $color }} bg-opacity-10 text-{{ $color }} rounded-pill px-3 py-2">{{ ucfirst($siswa->status) }}</span><small
                                    class="d-block mt-1 text-muted">Akun:
                                    {{ (int) ($siswa->user?->status ?? 0) === 1 ? 'Aktif' : 'Nonaktif' }}</small></td>
                            <td>
                                <div class="student-actions">
                                    <a href="/super-admin/detail-siswa/{{ $siswa->id }}"
                                        class="btn btn-light text-info" title="Detail siswa" aria-label="Detail siswa"><i
                                            class="bi bi-eye"></i></a>
                                    <a href="/super-admin/edit-siswa/{{ $siswa->id }}"
                                        class="btn btn-light text-primary" title="Edit siswa" aria-label="Edit siswa"><i
                                            class="bi bi-pencil-square"></i></a>
                                    @if (in_array($siswa->status, ['aktif', 'nonaktif'], true))
                                        <form method="POST" action="/super-admin/status-siswa/{{ $siswa->id }}"
                                            onsubmit="return confirm('Ubah status siswa dan akun login?')">
                                            @csrf @method('PATCH')
                                            <input type="hidden" name="status"
                                                value="{{ $siswa->status === 'aktif' ? 'nonaktif' : 'aktif' }}">
                                            <button type="submit"
                                                class="btn btn-light {{ $siswa->status === 'aktif' ? 'text-danger' : 'text-success' }}"
                                                title="{{ $siswa->status === 'aktif' ? 'Nonaktifkan' : 'Aktifkan' }}"
                                                aria-label="Ubah status siswa"><i
                                                    class="bi {{ $siswa->status === 'aktif' ? 'bi-person-x' : 'bi-person-check' }}"></i></button>
                                        </form>
                                    @endif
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
        $(document).ready(function() {
            // Urutan berdasarkan jumlah hari, bukan teks "4 Tahun 2 Bulan".
            // Usia yang tidak tersedia selalu berada di bagian bawah.
            function compareAge(a, b, direction) {
                const x = Number(a),
                    y = Number(b);
                if (x < 0 || y < 0) return x < 0 ? (y < 0 ? 0 : 1) : -1;
                return (x - y) * direction;
            }
            $.fn.dataTable.ext.type.order['usia-hari-asc'] = (a, b) => compareAge(a, b, 1);
            $.fn.dataTable.ext.type.order['usia-hari-desc'] = (a, b) => compareAge(a, b, -1);

            // Filter khusus tabel siswa agar tidak memengaruhi DataTable lain.
            const ageFilter = function(settings, data, dataIndex) {
                if (settings.nTable.id !== 'studentTable') return true;
                const selected = $('#filterUsia').val();
                if (!selected) return true;
                const row = new $.fn.dataTable.Api(settings).row(dataIndex).node();
                const years = Number(row?.dataset.usiaTahun ?? -1);
                if (years < 0 || !Number.isFinite(years)) return false;
                if (selected === 'under4') return years < 4;
                if (selected === '7plus') return years >= 7;
                return years === Number(selected);
            };
            $.fn.dataTable.ext.search.push(ageFilter);

            const table = $('#studentTable').DataTable({
                order: [
                    [2, 'asc']
                ],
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
                        targets: 8,
                        type: 'usia-hari'
                    }, {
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

            $('#filterUsia').on('change', function() {
                table.draw();
            });

            $('#sortUsia').on('change', function() {
                if (this.value === 'termuda') table.order([
                    [8, 'asc'],
                    [2, 'asc']
                ]).draw();
                else if (this.value === 'tertua') table.order([
                    [8, 'desc'],
                    [2, 'asc']
                ]).draw();
                else if (this.value === 'nama') table.order([
                    [2, 'asc']
                ]).draw();
            });

            table.on('order.dt', function() {
                const [column, direction] = table.order()[0] || [];
                const value = column === 8 ? (direction === 'asc' ? 'termuda' : 'tertua') :
                    column === 2 && direction === 'asc' ? 'nama' : 'manual';
                $('#sortUsia').val(value);
            });

            $('#resetStudentFilter').on('click', function() {
                $('#studentSearch, #filterRombel, #filterGender, #filterStatus, #filterUsia').val('');
                $('#sortUsia').val('nama');
                table.search('');
                table.columns().search('');
                table.order([
                    [2, 'asc']
                ]).draw();
            });

            table.on('destroy.dt', function() {
                const index = $.fn.dataTable.ext.search.indexOf(ageFilter);
                if (index !== -1) $.fn.dataTable.ext.search.splice(index, 1);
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

            $('#filterStatus').on('change', function() {
                table.column(10).search(this.value ? '^' + $.fn.dataTable.util.escapeRegex(this.value) +
                    '$' : '', true, false).draw();
            });

            // FILTER JENIS KELAMIN
            $('#filterGender').on('change', function() {
                const value = this.value;
                table.column(7).search(value ? '^' + $.fn.dataTable.util.escapeRegex(value) + '$' : '',
                    true, false).draw();
            });
        });
    </script>
@endpush
