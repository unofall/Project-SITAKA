@extends('layouts.super-admin')

@section('title', 'Tahun Ajaran & Semester — SITAKA')

@section('content')
    @php
        $aktif = $tahunAjarans->where('is_active', true);
        $periodeAktif = $aktif->count() === 1 ? $aktif->first() : null;
        $ringkasan = [
            [
                'label' => 'Total Periode',
                'value' => $tahunAjarans->count(),
                'icon' => 'bi-calendar3',
                'color' => 'primary',
            ],
            [
                'label' => 'Periode Aktif',
                'value' => $aktif->count(),
                'icon' => 'bi-calendar-check',
                'color' => 'success',
            ],
            [
                'label' => 'Periode Nonaktif',
                'value' => $tahunAjarans->count() - $aktif->count(),
                'icon' => 'bi-archive',
                'color' => 'secondary',
            ],
        ];
    @endphp

    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3 mb-4">
        <div>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb small mb-1">
                    <li class="breadcrumb-item"><a href="{{ route('super-admin.dashboard') }}"
                            class="text-decoration-none text-sitaka-primary">Dashboard</a></li>
                    <li class="breadcrumb-item active text-muted" aria-current="page">Tahun Ajaran</li>
                </ol>
            </nav>
            <h1 class="font-heading fs-3 fw-black text-sitaka-dark mb-0">Tahun Pelajaran & Semester</h1>
            <small class="text-muted">Kelola periode aktif kegiatan belajar mengajar dan pelaporan rapor sekolah.</small>
        </div>
        <a href="#modalTambahPeriode" class="btn btn-sitaka-primary" data-bs-toggle="modal">
            <i class="bi bi-calendar-plus-fill me-1"></i> Tambah Periode Baru
        </a>
    </div>

    @if (session('success'))
        <div class="alert alert-success" role="alert">{{ session('success') }}</div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger" role="alert">{{ session('error') }}</div>
    @endif
    @if ($errors->any())
        <div class="alert alert-danger" role="alert">
            <strong>Periksa kembali data berikut:</strong>
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="row g-3 mb-4">
        @foreach ($ringkasan as $item)
            <div class="col-6 col-md-4">
                <div class="card-sitaka bg-white shadow-sm rounded-3xl p-3 h-100 d-flex align-items-center gap-3">
                    <div class="rounded-3 bg-{{ $item['color'] }} bg-opacity-10 text-{{ $item['color'] }} p-3">
                        <i class="bi {{ $item['icon'] }} fs-4"></i>
                    </div>
                    <div>
                        <small class="text-muted">{{ $item['label'] }}</small>
                        <div class="fs-4 fw-bold text-sitaka-dark">{{ $item['value'] }}</div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    @if ($periodeAktif)
        <div class="alert alert-success d-flex align-items-center gap-2 mb-4">
            <i class="bi bi-calendar-check-fill fs-5"></i>
            <div>Periode aktif: <strong>{{ $periodeAktif->tahun_ajaran }} — Semester
                    {{ ucfirst($periodeAktif->semester) }}</strong>
                @if (!$periodeAktif->tanggal_mulai || !$periodeAktif->tanggal_selesai)
                    <div class="small">Lengkapi tanggal periode melalui menu edit.</div>
                @endif
            </div>
        </div>
    @elseif ($aktif->count() > 1)
        <div class="alert alert-warning">Terdapat lebih dari satu periode aktif. Pilih satu periode yang benar melalui aksi
            aktifkan.</div>
    @else
        <div class="alert alert-warning">Belum ada periode aktif. Tambahkan dan aktifkan satu periode terlebih dahulu.</div>
    @endif

    <div class="card-sitaka bg-white border-0 shadow-sm rounded-3xl overflow-hidden mb-4">
        <div class="p-3 border-bottom d-flex align-items-center justify-content-between">
            <h2 class="fs-6 fw-bold text-sitaka-dark mb-0"><i class="bi bi-calendar-range me-2"></i>Daftar Tahun Ajaran</h2>
            <small class="text-muted">{{ $tahunAjarans->count() }} periode</small>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 text-sitaka-dark small">
                <thead class="bg-sitaka-mint text-sitaka-dark text-uppercase font-heading" style="font-size: 0.75rem;">
                    <tr class="text-center">
                        <th class="ps-4 py-3">No</th>
                        <th class="py-3">Tahun Pelajaran</th>
                        <th class="py-3">Semester</th>
                        <th class="py-3">Periode Tanggal</th>
                        <th class="py-3">Status</th>
                        <th class="py-3">Aksi</th>
                    </tr>
                </thead>
                <tbody class="text-center">
                    @forelse ($tahunAjarans as $tahun)
                        @php
                            $digunakan = $tahun->kelas_count + $tahun->siswa_count + $tahun->rapor_count > 0;
                            $tanggalLengkap = $tahun->tanggal_mulai && $tahun->tanggal_selesai;
                            $selesai = $tahun->tanggal_selesai && $tahun->tanggal_selesai->lt(today());
                            $bisaAktifkan = (!$tahun->is_active || $aktif->count() > 1) && $tanggalLengkap;
                        @endphp
                        <tr @class(['table-success' => $tahun->is_active])>
                            <td class="ps-4 fw-bold">{{ $loop->iteration }}</td>
                            <td><strong class="fs-6">{{ str_replace('/', ' / ', $tahun->tahun_ajaran) }}</strong></td>
                            <td>
                                <span
                                    class="badge {{ $tahun->semester === 'ganjil' ? 'bg-sitaka-primary text-white' : 'bg-light text-dark' }}">
                                    Semester {{ ucfirst($tahun->semester) }}
                                </span>
                            </td>
                            <td class="text-nowrap">
                                @if ($tanggalLengkap)
                                    {{ $tahun->tanggal_mulai->locale('id')->translatedFormat('d F Y') }}
                                    –
                                    {{ $tahun->tanggal_selesai->locale('id')->translatedFormat('d F Y') }}
                                @else
                                    <span class="text-muted">Belum diatur</span>
                                @endif
                            </td>
                            <td>
                                @if ($tahun->is_active)
                                    <span class="badge bg-success rounded-pill px-3 py-2">
                                        <i class="bi bi-check-circle-fill me-1"></i> Aktif
                                    </span>
                                @elseif ($selesai)
                                    <span class="badge bg-secondary rounded-pill px-3 py-2">Selesai</span>
                                @else
                                    <span
                                        class="badge bg-light text-secondary border rounded-pill px-3 py-2">Nonaktif</span>
                                @endif
                            </td>
                            <td>
                                <div class="d-flex justify-content-center gap-1">
                                    <a href="#modalEditPeriode{{ $tahun->id }}" data-bs-toggle="modal"
                                        class="btn btn-light text-primary" title="Edit Periode" aria-label="Edit Periode">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>
                                    @if ($bisaAktifkan)
                                        <form id="aktif-periode-{{ $tahun->id }}"
                                            action="{{ url('/super-admin/aktifkan-tahun-ajaran/' . $tahun->id) }}"
                                            method="POST">
                                            @csrf
                                            @method('PATCH')
                                            <a href="#" class="btn btn-light text-success" title="Aktifkan Periode"
                                                aria-label="Aktifkan Periode"
                                                onclick="event.preventDefault(); if (confirm('Aktifkan periode ini? Periode lain akan dinonaktifkan. Data kelas dan siswa tidak otomatis dipindahkan.')) this.closest('form').requestSubmit();">
                                                <i class="bi bi-check-circle"></i>
                                            </a>
                                        </form>
                                    @elseif ($tahun->is_active)
                                        <span class="btn btn-light text-success disabled" title="Periode Aktif"><i
                                                class="bi bi-check-circle-fill"></i></span>
                                    @else
                                        <span class="btn btn-light text-muted disabled"
                                            title="Lengkapi tanggal terlebih dahulu"><i
                                                class="bi bi-check-circle"></i></span>
                                    @endif

                                    @if (!$tahun->is_active && !$digunakan)
                                        <form action="{{ url('/super-admin/delete-tahun-ajaran/' . $tahun->id) }}"
                                            method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <a href="#" class="btn btn-light text-danger" title="Hapus Periode"
                                                aria-label="Hapus Periode"
                                                onclick="event.preventDefault(); if (confirm('Yakin ingin menghapus periode ini?')) this.closest('form').requestSubmit();">
                                                <i class="bi bi-trash"></i>
                                            </a>
                                        </form>
                                    @else
                                        <span class="btn btn-light text-muted disabled"
                                            title="Periode aktif atau sudah digunakan"><i class="bi bi-lock"></i></span>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-5 text-muted">
                                <i class="bi bi-calendar-x fs-2 d-block mb-2"></i>
                                Belum ada data tahun ajaran.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Modal tambah dan edit memakai partial form yang sama --}}
    @include('super-admin.tahun-ajaran.form', ['periode' => null])

    @foreach ($tahunAjarans as $tahun)
        @include('super-admin.tahun-ajaran.form', ['periode' => $tahun])
    @endforeach

    @if ($errors->any() && old('form_id'))
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const formId = @json(old('form_id'));
                const modalId = formId === 'tambah' ? 'modalTambahPeriode' : 'modalEditPeriode' + formId;
                const modal = document.getElementById(modalId);
                if (modal && window.bootstrap) {
                    bootstrap.Modal.getOrCreateInstance(modal).show();
                }
            });
        </script>
    @endif
@endsection
