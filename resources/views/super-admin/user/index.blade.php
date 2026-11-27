@extends('layouts.super-admin')

@section('title', 'Kelola User — SITAKA TK Ade Irma')

@push('styles')
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css">
    <style>
        #kelolaUser {
            --ku-green: #2e7d5b;
            --ku-border: #e8efeb;
            --ku-muted: #64756b;
            min-width: 0;
        }

        #kelolaUser .ku-stat {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 18px;
            height: 100%;
        }

        #kelolaUser .ku-stat-icon,
        #kelolaUser .ku-avatar {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        #kelolaUser .ku-stat-icon {
            width: 46px;
            height: 46px;
            border-radius: 14px;
            font-size: 1.25rem;
        }

        #kelolaUser .ku-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            font-size: .78rem;
            font-weight: 700;
            background: #e8f4ed;
            color: #246649;
        }

        #kelolaUser .ku-stat-label {
            font-size: .78rem;
            color: var(--ku-muted);
        }

        #kelolaUser .ku-table {
            min-width: 850px;
            white-space: nowrap;
        }

        #kelolaUser .ku-table th {
            font-size: .72rem;
            font-weight: 700;
            letter-spacing: .3px;
            padding: 14px 12px;
            border-bottom: 1px solid var(--ku-border);
        }

        #kelolaUser .ku-table td {
            padding: 14px 12px;
            border-color: #f0f3f1;
            vertical-align: middle;
        }

        #kelolaUser .ku-table tbody tr:hover {
            background: #f8fcf9;
        }

        #kelolaUser .ku-actions {
            display: flex;
            justify-content: center;
            gap: 6px;
        }

        #kelolaUser .ku-actions .btn {
            width: 34px;
            height: 34px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 8px;
        }

        #kelolaUser .ku-role {
            font-size: .73rem;
            font-weight: 600;
            padding: 7px 11px;
        }

        #kelolaUser .ku-control {
            border: 1px solid var(--ku-border);
            min-height: 42px;
            border-radius: 10px;
            font-size: .85rem;
        }

        #kelolaUser .ku-control:focus {
            border-color: var(--ku-green);
            box-shadow: 0 0 0 3px rgba(46, 125, 91, .1);
        }

        #kelolaUser #userTable_wrapper {
            padding: 16px;
        }

        #kelolaUser #userTable_wrapper .dataTables_length,
        #kelolaUser #userTable_wrapper .dataTables_info {
            color: var(--ku-muted);
            font-size: 13px;
        }

        #kelolaUser #userTable_wrapper .dataTables_length {
            margin-bottom: 14px;
        }

        #kelolaUser #userTable_wrapper .dataTables_length select {
            border: 1px solid var(--ku-border);
            border-radius: 8px;
            padding: 6px 28px 6px 10px;
        }

        #kelolaUser #userTable_wrapper .pagination {
            display: flex;
            flex-wrap: wrap;
            justify-content: flex-end;
            gap: 5px;
            margin: 10px 0 0;
        }

        #kelolaUser #userTable_wrapper .pagination .page-item {
            width: auto;
            flex: 0 0 auto;
        }

        #kelolaUser #userTable_wrapper .pagination .page-link {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 34px;
            height: 34px;
            padding: 0 10px;
            border: 1px solid var(--ku-border);
            border-radius: 8px;
            color: #52665b;
            background: #fff;
            font-size: 13px;
            box-shadow: none;
        }

        #kelolaUser #userTable_wrapper .pagination .active .page-link {
            background: var(--ku-green);
            border-color: var(--ku-green);
            color: #fff;
        }

        #kelolaUser #userTable_wrapper .pagination .disabled .page-link {
            color: #aab7ae;
            background: #f8faf9;
        }

        @media (max-width: 767px) {
            #kelolaUser .ku-stat {
                padding: 13px;
                gap: 10px;
            }

            #kelolaUser .ku-stat-icon {
                width: 38px;
                height: 38px;
                font-size: 1rem;
            }

            #kelolaUser #userTable_wrapper {
                padding: 12px;
            }

            #kelolaUser #userTable_wrapper .dataTables_info {
                text-align: center;
            }

            #kelolaUser #userTable_wrapper .pagination {
                justify-content: center;
            }
        }
    </style>
@endpush

@section('content')
    @php
        $roles = [
            'super_admin' => [
                'key' => 'super_admin',
                'label' => 'Super Admin',
                'class' => 'bg-warning bg-opacity-10 text-dark',
            ],
            'guru' => ['key' => 'guru', 'label' => 'Guru', 'class' => 'bg-primary bg-opacity-10 text-primary'],
            'siswa' => [
                'key' => 'siswa',
                'label' => 'Siswa / Orang Tua',
                'class' => 'bg-success bg-opacity-10 text-success',
            ],
        ];
        $stats = [
            [
                'key' => 'total',
                'label' => 'Total User',
                'value' => $users->count(),
                'icon' => 'bi-people',
                'class' => 'bg-success bg-opacity-10 text-success',
            ],
            [
                'key' => 'super_admin',
                'label' => 'Super Admin',
                'value' => $users->where('role', 'super_admin')->count(),
                'icon' => 'bi-shield-check',
                'class' => 'bg-warning bg-opacity-10 text-dark',
            ],
            [
                'key' => 'guru',
                'label' => 'Guru',
                'value' => $users->where('role', 'guru')->count(),
                'icon' => 'bi-person-workspace',
                'class' => 'bg-primary bg-opacity-10 text-primary',
            ],
            [
                'key' => 'siswa',
                'label' => 'Siswa / Orang Tua',
                'value' => $users->where('role', 'siswa')->count(),
                'icon' => 'bi-person-badge',
                'class' => 'bg-info bg-opacity-10 text-info',
            ],
        ];
    @endphp

    <div id="kelolaUser">
        {{-- Header --}}
        <div
            class="d-flex flex-column flex-lg-row justify-content-between align-items-start align-items-lg-center gap-3 mb-4">
            <div>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb small mb-2">
                        <li class="breadcrumb-item"><a href="{{ url('/super-admin/dashboard') }}"
                                class="text-decoration-none text-sitaka-primary">Dashboard</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Kelola User</li>
                    </ol>
                </nav>
                <h1 class="font-heading fs-3 fw-black text-sitaka-dark mb-1">Kelola User</h1>
                <p class="text-muted small mb-0">Pantau akun pengguna, kelola status, dan hapus akun SITAKA.</p>
            </div>
        </div>

        @if (session('success'))
            <div class="alert alert-success" role="status">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger" role="alert">{{ session('error') }}</div>
        @endif
        @if ($errors->any())
            <div class="alert alert-danger" role="alert">{{ $errors->first() }}</div>
        @endif

        {{-- Statistik --}}
        <div class="row g-3 mb-4">
            @foreach ($stats as $stat)
                <div class="col-6 col-xl-3">
                    <div class="card-sitaka ku-stat bg-white border-0 shadow-sm rounded-3xl">
                        <div class="ku-stat-icon {{ $stat['class'] }}"><i class="bi {{ $stat['icon'] }}"
                                aria-hidden="true"></i></div>
                        <div class="min-w-0">
                            <div class="ku-stat-label">{{ $stat['label'] }}</div>
                            <div class="fs-4 fw-bold text-sitaka-dark lh-sm" data-stat="{{ $stat['key'] }}">
                                {{ $stat['value'] }}</div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        {{-- Pencarian dan filter --}}
        <div class="card-sitaka p-3 bg-white border-0 shadow-sm rounded-3xl mb-4">
            <div class="row g-3 align-items-center">
                <div class="col-12 col-lg-5">
                    <div class="input-group">
                        <span class="input-group-text bg-light border-0"><i class="bi bi-search text-muted"
                                aria-hidden="true"></i></span>
                        <input type="search" id="userSearch" class="form-control ku-control"
                            placeholder="Cari nama, email, atau nomor HP..." aria-label="Cari user">
                    </div>
                </div>
                <div class="col-6 col-lg-3">
                    <select id="filterRole" class="form-select ku-control" aria-label="Filter role">
                        <option value="">Semua Role</option>
                        @foreach ($roles as $key => $role)
                            <option value="{{ $key }}">{{ $role['label'] }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-6 col-lg-3">
                    <select id="filterStatus" class="form-select ku-control" aria-label="Filter status">
                        <option value="">Semua Status</option>
                        <option value="1">Aktif</option>
                        <option value="0">Nonaktif</option>
                    </select>
                </div>
                <div class="col-12 col-lg-1">
                    <button type="button" class="btn btn-light w-100 ku-control" id="resetFilter" title="Reset filter"
                        aria-label="Reset filter"><i class="bi bi-arrow-counterclockwise" aria-hidden="true"></i></button>
                </div>
            </div>
        </div>

        {{-- Daftar akun --}}
        <div class="card-sitaka bg-white border-0 shadow-sm rounded-3xl overflow-hidden mb-4">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 p-3 border-bottom">
                <div>
                    <h2 class="fs-6 fw-bold text-sitaka-dark mb-1">Daftar User</h2>
                    <small class="text-muted" id="userStatusSummary">{{ $users->where('status', 1)->count() }} aktif ·
                        {{ $users->where('status', 0)->count() }} nonaktif</small>
                </div>

            </div>
            <table id="userTable" class="table table-hover align-middle mb-0 text-sitaka-dark small ku-table w-100">
                <thead class="bg-sitaka-mint text-sitaka-dark text-uppercase">
                    <tr>
                        <th class="text-center" scope="col">No</th>
                        <th scope="col">Nama User</th>
                        <th scope="col">Email</th>
                        <th scope="col">Nomor HP</th>
                        <th class="text-center" scope="col">Role</th>
                        <th class="text-center" scope="col">Status</th>
                        <th class="text-center" scope="col">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($users as $user)
                        @php
                            $initials = collect(preg_split('/\s+/', trim($user['name'])))
                                ->take(2)
                                ->map(fn($part) => mb_strtoupper(mb_substr($part, 0, 1)))
                                ->implode('');
                        @endphp

                        <tr data-role="{{ $user['role'] }}" data-status="{{ (int) $user['status'] }}"
                            data-name="{{ $user['name'] }}">
                            <td class="text-center fw-semibold">{{ $loop->iteration }}</td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <span class="ku-avatar" aria-hidden="true">{{ $initials }}</span>
                                    <span class="fw-semibold">{{ $user['name'] }}</span>
                                </div>
                            </td>
                            <td>{{ $user['email'] ?? '—' }}</td>
                            <td>{{ $user['phone'] ?? '—' }}</td>
                            <td class="text-center" data-search="{{ $user['role'] }}">
                                <span
                                    class="badge rounded-pill ku-role {{ $roles[$user['role']]['class'] }}">{{ $roles[$user['role']]['label'] }}</span>
                            </td>
                            <td class="text-center" data-search="{{ (int) $user['status'] }}">
                                <span
                                    class="badge rounded-pill ku-role {{ $user['status'] ? 'bg-success bg-opacity-10 text-success' : 'bg-secondary bg-opacity-10 text-secondary' }}">
                                    <i class="bi bi-circle-fill me-1" style="font-size: .45rem"
                                        aria-hidden="true"></i>{{ $user['status'] ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                            <td>
                                <div class="ku-actions">
                                    @if ((string) $user->id === (string) auth()->id())
                                        <span class="text-muted small">Akun sendiri</span>
                                    @else
                                        <form action="/super-admin/ubah-status-user/{{ $user->id }}" method="POST"
                                            class="m-0">

                                            @csrf
                                            @method('PATCH')

                                            <input type="hidden" name="status"
                                                value="{{ $user->status == 1 ? 0 : 1 }}">

                                            <a href="/super-admin/ubah-status-user/{{ $user->id }}"
                                                class="btn btn-light {{ $user->status == 1 ? 'text-warning' : 'text-success' }}"
                                                title="{{ $user->status == 1 ? 'Nonaktifkan User' : 'Aktifkan User' }}"
                                                onclick="event.preventDefault(); if(confirm('Yakin ingin mengubah status user ini?')) this.closest('form').requestSubmit();">

                                                <i
                                                    class="bi {{ $user->status == 1 ? 'bi-person-dash' : 'bi-person-check' }}"></i>
                                            </a>
                                        </form>
                                        <form action="/super-admin/delete-user/{{ $user->id }}" method="POST"
                                            class="m-0">
                                            @csrf
                                            @method('DELETE')
                                            <a href="/super-admin/delete-user/{{ $user->id }}"
                                                class="btn btn-light text-danger" title="Hapus User"
                                                aria-label="Hapus {{ $user->name }}"
                                                onclick="event.preventDefault(); if (confirm('Yakin ingin menghapus user ini?')) this.closest('form').requestSubmit();">
                                                <i class="bi bi-trash" aria-hidden="true"></i>
                                            </a>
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
        $(function() {
            const table = $('#userTable').DataTable({
                pageLength: 10,
                lengthMenu: [
                    [10, 25, 50, -1],
                    [10, 25, 50, 'Semua']
                ],
                order: [],
                scrollX: true,
                autoWidth: false,
                dom: 'lrtip',
                columnDefs: [{
                    targets: [0, 6],
                    orderable: false,
                    searchable: false
                }],
                language: {
                    lengthMenu: 'Tampilkan _MENU_ data',
                    info: 'Menampilkan _START_–_END_ dari _TOTAL_ data',
                    infoEmpty: 'Tidak ada data tersedia',
                    infoFiltered: '(difilter dari _MAX_ data)',
                    zeroRecords: 'User tidak ditemukan',
                    emptyTable: 'Belum ada user',
                    paginate: {
                        previous: 'Sebelumnya',
                        next: 'Berikutnya'
                    }
                },
                drawCallback: function() {
                    const api = this.api();
                    const start = api.page.info().start;
                    api.column(0, {
                        page: 'current'
                    }).nodes().each((cell, index) => {
                        cell.textContent = start + index + 1;
                    });
                }
            });

            const exactSearch = value => value ? '^' + $.fn.dataTable.util.escapeRegex(value) + '$' : '';
            $('#userSearch').on('input', function() {
                table.search(this.value).draw();
            });
            $('#filterRole').on('change', function() {
                table.column(4).search(exactSearch(this.value), true, false).draw();
            });
            $('#filterStatus').on('change', function() {
                table.column(5).search(exactSearch(this.value), true, false).draw();
            });
            $('#resetFilter').on('click', function() {
                $('#userSearch, #filterRole, #filterStatus').val('');
                table.search('').columns().search('').draw();
            });

        });
    </script>
@endpush
