@extends('layouts.super-admin')
@section('title', 'Kelola PPDB — SITAKA')
@push('styles')
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css">
    <style>
        #kelolaPpdb {
            --pp-green: #2e7d5b;
            --pp-border: #e8efeb;
            --pp-muted: #64756b;
            min-width: 0;
        }

        #kelolaPpdb .pp-stat {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 18px;
            height: 100%;
        }

        #kelolaPpdb .pp-stat-icon,
        #kelolaPpdb .pp-avatar {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        #kelolaPpdb .pp-stat-icon {
            width: 46px;
            height: 46px;
            border-radius: 14px;
            font-size: 1.25rem;
        }

        #kelolaPpdb .pp-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            font-size: .78rem;
            font-weight: 700;
            background: #e8f4ed;
            color: #246649;
        }

        #kelolaPpdb .pp-stat-label {
            font-size: .78rem;
            color: var(--pp-muted);
        }

        #kelolaPpdb .pp-table {
            min-width: 1050px;
            white-space: nowrap;
        }

        #kelolaPpdb .pp-table th {
            font-size: .72rem;
            font-weight: 700;
            letter-spacing: .3px;
            padding: 14px 12px;
            border-bottom: 1px solid var(--pp-border);
        }

        #kelolaPpdb .pp-table td {
            padding: 14px 12px;
            border-color: #f0f3f1;
            vertical-align: middle;
        }

        #kelolaPpdb .pp-table tbody tr:hover {
            background: #f8fcf9;
        }

        #kelolaPpdb .pp-actions {
            display: flex;
            justify-content: center;
            gap: 6px;
        }

        #kelolaPpdb .pp-actions .btn {
            width: 34px;
            height: 34px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 8px;
        }

        #kelolaPpdb .pp-role {
            font-size: .73rem;
            font-weight: 600;
            padding: 7px 11px;
        }

        #kelolaPpdb .pp-control {
            border: 1px solid var(--pp-border);
            min-height: 42px;
            border-radius: 10px;
            font-size: .85rem;
        }

        #kelolaPpdb .pp-control:focus {
            border-color: var(--pp-green);
            box-shadow: 0 0 0 3px rgba(46, 125, 91, .1);
        }

        #kelolaPpdb #ppdbTable_wrapper {
            padding: 16px;
        }

        #kelolaPpdb #ppdbTable_wrapper .dataTables_length,
        #kelolaPpdb #ppdbTable_wrapper .dataTables_info {
            color: var(--pp-muted);
            font-size: 13px;
        }

        #kelolaPpdb #ppdbTable_wrapper .dataTables_length {
            margin-bottom: 14px;
        }

        #kelolaPpdb #ppdbTable_wrapper .dataTables_length select {
            border: 1px solid var(--pp-border);
            border-radius: 8px;
            padding: 6px 28px 6px 10px;
        }

        #kelolaPpdb #ppdbTable_wrapper .pagination {
            display: flex;
            flex-wrap: wrap;
            justify-content: flex-end;
            gap: 5px;
            margin: 10px 0 0;
        }

        #kelolaPpdb #ppdbTable_wrapper .pagination .page-item {
            width: auto;
            flex: 0 0 auto;
        }

        #kelolaPpdb #ppdbTable_wrapper .pagination .page-link {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 34px;
            height: 34px;
            padding: 0 10px;
            border: 1px solid var(--pp-border);
            border-radius: 8px;
            color: #52665b;
            background: #fff;
            font-size: 13px;
            box-shadow: none;
        }

        #kelolaPpdb #ppdbTable_wrapper .pagination .active .page-link {
            background: var(--pp-green);
            border-color: var(--pp-green);
            color: #fff;
        }

        #kelolaPpdb #ppdbTable_wrapper .pagination .disabled .page-link {
            color: #aab7ae;
            background: #f8faf9;
        }

        #kelolaPpdb .pp-avatar img {
            width: 100%;
            height: 100%;
            border-radius: 50%;
            object-fit: cover;
        }

        #kelolaPpdb .pp-address {
            min-width: 180px;
            max-width: 240px;
            white-space: normal;
            overflow-wrap: anywhere;
            line-height: 1.5;
        }

        #kelolaPpdb .pp-actions .btn:hover {
            transform: translateY(-2px);
        }

        #kelolaPpdb .pp-actions .btn:focus-visible,
        #kelolaPpdb #ppdbTable_wrapper .pagination .page-link:focus-visible {
            outline: 2px solid var(--pp-green);
            outline-offset: 2px;
        }

        #kelolaPpdb #ppdbTable_wrapper .pagination .page-item:not(.active):not(.disabled) .page-link:hover {
            background: #edf7f0;
            border-color: var(--pp-green);
            color: var(--pp-green);
        }

        @media (max-width: 767px) {
            #kelolaPpdb .pp-stat {
                padding: 13px;
                gap: 10px;
            }

            #kelolaPpdb .pp-stat-icon {
                width: 38px;
                height: 38px;
                font-size: 1rem;
            }

            #kelolaPpdb #ppdbTable_wrapper {
                padding: 12px;
            }

            #kelolaPpdb #ppdbTable_wrapper .dataTables_info {
                text-align: center;
            }

            #kelolaPpdb #ppdbTable_wrapper .pagination {
                justify-content: center;
            }
        }
    </style>
@endpush

@section('content')
    @php
        $statuses = [
            'pending' => ['Menunggu', 'warning'],
            'diproses' => ['Diproses', 'info'],
            'diterima' => ['Diterima', 'success'],
            'ditolak' => ['Ditolak', 'danger'],
        ];
        $docStatuses = [
            'pending' => ['Menunggu', 'warning'],
            'valid' => ['Valid', 'success'],
            'revisi' => ['Revisi', 'danger'],
            'missing' => ['Belum ada', 'secondary'],
            'duplicate' => ['Periksa ulang', 'danger'],
        ];
        $requiredDocs = ['Akta Kelahiran', 'Kartu Keluarga', 'Pas Foto Anak', 'Bukti Pembayaran'];
        $stats = [
            ['Total Pendaftar', $ppdbs->count(), 'bi-people', 'success'],
            ['Menunggu', $ppdbs->where('status_daftar', 'pending')->count(), 'bi-clock-history', 'warning'],
            ['Diproses', $ppdbs->where('status_daftar', 'diproses')->count(), 'bi-clipboard-check', 'info'],
            ['Diterima', $ppdbs->where('status_daftar', 'diterima')->count(), 'bi-person-check', 'success'],
            ['Ditolak', $ppdbs->where('status_daftar', 'ditolak')->count(), 'bi-person-x', 'danger'],
        ];
    @endphp
    <div id="kelolaPpdb">
        <div class="mb-4">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb small mb-2">
                    <li class="breadcrumb-item"><a href="{{ route('super-admin.dashboard') }}"
                            class="text-decoration-none text-sitaka-primary">Dashboard</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Kelola PPDB</li>
                </ol>
            </nav>
            <h1 class="font-heading fs-3 fw-black text-sitaka-dark mb-1">Kelola PPDB</h1>
            <p class="text-muted small mb-0">Kelola pendaftaran, verifikasi berkas dan pembayaran calon peserta didik TK Ade
                Irma.</p>
        </div>
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show border-0 rounded-xl" role="status"><i
                    class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}<button type="button"
                    class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button></div>
        @endif
        @if (session('error') || $errors->any())
            <div class="alert alert-danger" role="alert">{{ session('error') ?: $errors->first() }}</div>
        @endif
        <div class="row row-cols-1 row-cols-sm-2 row-cols-xl-5 g-3 mb-4">
            @foreach ($stats as [$label, $value, $icon, $color])
                <div class="col">
                    <div class="card-sitaka pp-stat bg-white border-0 shadow-sm rounded-3xl">
                        <div class="pp-stat-icon bg-{{ $color }} bg-opacity-10 text-{{ $color }}"><i
                                class="bi {{ $icon }}" aria-hidden="true"></i></div>
                        <div>
                            <div class="pp-stat-label">{{ $label }}</div>
                            <div class="fs-4 fw-bold text-sitaka-dark lh-sm">{{ $value }}</div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
        <div class="card-sitaka p-3 bg-white border-0 shadow-sm rounded-3xl mb-4">
            <div class="row g-3 align-items-center">
                <div class="col-12 col-lg-5">
                    <div class="input-group"><span class="input-group-text bg-light border-0"><i
                                class="bi bi-search text-muted"></i></span><input type="search" id="ppdbSearch"
                            class="form-control pp-control" placeholder="Cari nama atau nomor pendaftaran..."
                            aria-label="Cari pendaftar"></div>
                </div>
                <div class="col-6 col-lg-3"><select id="filterStatus" class="form-select pp-control"
                        aria-label="Filter status pendaftaran">
                        <option value="">Semua Status</option>
                        @foreach ($statuses as $key => [$label, $color])
                            <option value="{{ $key }}">{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-6 col-lg-3"><select id="filterBayar" class="form-select pp-control"
                        aria-label="Filter pembayaran">
                        <option value="">Semua Pembayaran</option>
                        @foreach ($docStatuses as $key => [$label, $color])
                            <option value="{{ $key }}">{{ $label }}</option>
                        @endforeach
                    </select></div>
                <div class="col-12 col-lg-1"><a href="#" id="resetFilter" class="btn btn-light w-100 pp-control"
                        title="Reset filter" aria-label="Reset filter"><i class="bi bi-arrow-counterclockwise"></i></a>
                </div>
            </div>
        </div>
        <div class="card-sitaka bg-white border-0 shadow-sm rounded-3xl overflow-hidden mb-4">
            <div class="p-3 border-bottom">
                <h2 class="fs-6 fw-bold text-sitaka-dark mb-1">Daftar Calon Peserta Didik</h2><small
                    class="text-muted">{{ $ppdbs->count() }} pendaftaran · Pilih detail untuk verifikasi</small>
            </div>
            <table id="ppdbTable" class="table table-hover align-middle mb-0 text-sitaka-dark small pp-table w-100">
                <thead class="bg-sitaka-mint text-sitaka-dark">
                    <tr class="text-center text-uppercase">
                        <th>No</th>
                        <th>No. Pendaftaran</th>
                        <th class="text-start">Nama Calon Siswa</th>
                        <th>Tgl. Daftar</th>
                        <th>WhatsApp Wali</th>
                        <th>Berkas Valid</th>
                        <th>Pembayaran</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($ppdbs as $ppdb)
                        @php
                            $docs = $ppdb->dokumen;
                            $validCount = collect($requiredDocs)
                                ->filter(
                                    fn($jenis) => $docs->where('jenis_dokumen', $jenis)->count() === 1 &&
                                        $docs->where('jenis_dokumen', $jenis)->first()->status_verifikasi === 'valid',
                                )
                                ->count();
                            $paymentDocs = $docs->where('jenis_dokumen', 'Bukti Pembayaran');
                            $payment = $paymentDocs->isEmpty()
                                ? 'missing'
                                : ($paymentDocs->count() > 1
                                    ? 'duplicate'
                                    : $paymentDocs->first()->status_verifikasi);
                            [$payLabel, $payColor] = $docStatuses[$payment] ?? ['Periksa', 'secondary'];
                            [$label, $color] = $statuses[$ppdb->status_daftar] ?? ['Tidak diketahui', 'secondary'];
                            $date = $ppdb->tgl_daftar ? \Carbon\Carbon::parse($ppdb->tgl_daftar) : null;
                        @endphp
                        <tr class="text-center">
                            <td class="fw-bold"></td>
                            <td><span class="font-monospace text-sitaka-primary">{{ $ppdb->no_pendaftaran }}</span></td>
                            <td class="text-start"><strong class="d-block">{{ $ppdb->nama_calon_siswa }}</strong><small
                                    class="text-muted">{{ $ppdb->jenis_kelamin ?? '-' }}</small></td>
                            <td data-order="{{ $date?->timestamp ?? 0 }}">{{ $date?->format('d M Y') ?? '-' }}</td>
                            <td>{{ $ppdb->no_whatsapp ?? '-' }}</td>
                            <td data-order="{{ $validCount }}">
                                <div class="fw-semibold">{{ $validCount }}/4</div>
                                <div class="progress mt-1 mx-auto" style="width:66px;height:5px" role="progressbar"
                                    aria-label="Dokumen valid" aria-valuenow="{{ $validCount }}" aria-valuemin="0"
                                    aria-valuemax="4">
                                    <div class="progress-bar bg-success" style="width:{{ $validCount * 25 }}%"></div>
                                </div>
                            </td>
                            <td data-search="{{ $payment }}"><span
                                    class="badge bg-{{ $payColor }} bg-opacity-10 text-{{ $payColor }} rounded-pill px-3 py-2">{{ $payLabel }}</span>
                            </td>
                            <td data-search="{{ $ppdb->status_daftar }}"><span
                                    class="badge bg-{{ $color }} bg-opacity-10 text-{{ $color }} rounded-pill px-3 py-2">{{ $label }}</span>
                            </td>
                            <td>
                                <div class="pp-actions"><a href="/super-admin/data-ppdb/{{ $ppdb->id }}"
                                        class="btn btn-light text-info" title="Detail dan Verifikasi"
                                        aria-label="Detail dan verifikasi {{ $ppdb->nama_calon_siswa }}"><i
                                            class="bi bi-eye"></i></a></div>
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
        $(function() {
            const table = $('#ppdbTable').DataTable({
                pageLength: 10,
                lengthMenu: [
                    [10, 25, 50, 100, -1],
                    [10, 25, 50, 100, 'Semua']
                ],
                order: [],
                scrollX: true,
                autoWidth: false,
                dom: 'lrtip',
                columnDefs: [{
                    targets: [0, 8],
                    orderable: false,
                    searchable: false
                }],
                language: {
                    lengthMenu: 'Tampilkan _MENU_ data',
                    info: 'Menampilkan _START_–_END_ dari _TOTAL_ data',
                    infoEmpty: 'Tidak ada data tersedia',
                    infoFiltered: '(difilter dari _MAX_ data)',
                    zeroRecords: 'Pendaftar tidak ditemukan',
                    emptyTable: 'Belum ada pendaftaran',
                    paginate: {
                        previous: 'Sebelumnya',
                        next: 'Berikutnya'
                    }
                },
                drawCallback: function() {
                    const api = this.api(),
                        start = api.page.info().start;
                    api.column(0, {
                        page: 'current'
                    }).nodes().each((cell, i) => cell.textContent = start + i + 1);
                }
            });
            const exact = value => value ? '^' + $.fn.dataTable.util.escapeRegex(value) + '$' : '';
            $('#ppdbSearch').on('input', function() {
                table.search(this.value).draw();
            });
            $('#filterStatus').on('change', function() {
                table.column(7).search(exact(this.value), true, false).draw();
            });
            $('#filterBayar').on('change', function() {
                table.column(6).search(exact(this.value), true, false).draw();
            });
            $('#resetFilter').on('click', function(e) {
                e.preventDefault();
                $('#ppdbSearch,#filterStatus,#filterBayar').val('');
                table.search('').columns().search('').draw();
            });
        });
    </script>
@endpush
