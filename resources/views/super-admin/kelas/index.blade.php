@extends('layouts.super-admin')

@section('title', 'Data Kelas & Rombel — SITAKA')

@section('content')
    @php
        $totalSiswa = $kelas->sum('siswa_aktif_count');
        $kapasitasIdeal = \App\Support\KuotaSekolah::IDEAL_PER_KELAS;
        $statistik = [
            ['label' => 'Total Kelas', 'nilai' => $kelas->count(), 'icon' => 'bi-door-open-fill', 'warna' => 'primary'],
            ['label' => 'Siswa Aktif Periode', 'nilai' => $totalSiswa, 'icon' => 'bi-people-fill', 'warna' => 'success'],
            ['label' => 'Kuota TK Terisi', 'nilai' => $jumlahAktifSekolah . ' / ' . $kuotaSekolah, 'icon' => 'bi-grid-3x3-gap-fill', 'warna' => 'info'],
            ['label' => 'Sisa Kuota TK', 'nilai' => $sisaKuotaSekolah, 'icon' => 'bi-person-plus-fill', 'warna' => 'warning'],
        ];
    @endphp
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3 mb-4">
        <div>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb small mb-1">
                    <li class="breadcrumb-item"><a href="{{ route('super-admin.dashboard') }}" class="text-decoration-none text-sitaka-primary">Dashboard</a></li>
                    <li class="breadcrumb-item active text-muted" aria-current="page">Data Kelas & Rombel</li>
                </ol>
            </nav>
            <h1 class="font-heading fs-3 fw-black text-sitaka-dark mb-0">Data Kelas TK Ade Irma</h1>
            <small class="text-muted">Kapasitas ideal {{ $kapasitasIdeal }} siswa per kelas. Kuota maksimal {{ $kuotaSekolah }} siswa aktif untuk seluruh TK.</small>
        </div>
        @if ($periode && $gurus->isNotEmpty())
            <a href="#modalKelasTambah" data-bs-toggle="modal" class="btn btn-sitaka-primary">
                <i class="bi bi-plus-circle-fill me-1"></i> Tambah Kelas Baru
            </a>
        @else
            <span class="btn btn-sitaka-primary disabled" aria-disabled="true">
                <i class="bi bi-plus-circle-fill me-1"></i> Tambah Kelas Baru
            </span>
        @endif
    </div>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="row g-3 mb-4">
        @foreach ($statistik as $item)
            <div class="col-6 col-lg-3">
                <div class="card-sitaka bg-white shadow-sm rounded-3xl p-3 h-100 d-flex align-items-center gap-3">
                    <div class="rounded-3 p-3 bg-{{ $item['warna'] }} bg-opacity-10 text-{{ $item['warna'] }}">
                        <i class="bi {{ $item['icon'] }} fs-4"></i>
                    </div>
                    <div><small class="text-muted">{{ $item['label'] }}</small>
                        <div class="fs-4 fw-bold text-sitaka-dark">{{ $item['nilai'] }}</div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="alert {{ $sisaKuotaSekolah === 0 ? 'alert-warning' : 'alert-success' }} mb-4">
        <i class="bi bi-info-circle me-1"></i>
        <strong>{{ $jumlahAktifSekolah }} / {{ $kuotaSekolah }} siswa aktif.</strong>
        @if ($sisaKuotaSekolah === 0)
            Kuota sekolah penuh. Penerimaan dan pengaktifan siswa baru dibatasi.
        @else
            Tersisa {{ $sisaKuotaSekolah }} tempat yang dapat digunakan bersama oleh semua kelas.
        @endif
        <div class="small mt-1">Kapasitas ideal {{ $kapasitasIdeal }} siswa per kelas boleh dilampaui. Kuota TK mencakup seluruh siswa aktif, termasuk yang masih tercatat pada semester sebelumnya.</div>
    </div>

    <div class="card-sitaka bg-white shadow-sm rounded-3xl p-3 mb-4">
        <form method="GET" action="{{ url('/super-admin/data-kelas') }}" class="row g-3 align-items-end">
            <div class="col-12 col-md-5">
                <label for="periode-filter" class="form-label small fw-bold">Tahun Ajaran & Semester</label>
                <select id="periode-filter" name="periode" class="form-select" onchange="this.form.submit()">
                    <option value="">Pilih periode aktif</option>
                    @foreach ($periodes as $item)
                        <option value="{{ $item->id }}" @selected($periode && $periode->id == $item->id)>
                            {{ $item->tahun_ajaran }} — {{ ucfirst($item->semester) }}{{ $item->is_active ? ' (Aktif)' : '' }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-6 col-md-3">
                <label for="tingkat-filter" class="form-label small fw-bold">Tingkat</label>
                <select id="tingkat-filter" class="form-select">
                    <option value="">Semua Tingkat</option>
                    <option value="A">TK A</option>
                    <option value="B">TK B</option>
                </select>
            </div>
            <div class="col-6 col-md-4">
                <label for="cari-kelas" class="form-label small fw-bold">Cari Kelas / Wali Kelas</label>
                <input id="cari-kelas" class="form-control" type="search" placeholder="Cari kelas...">
            </div>
        </form>
    </div>

    @if ($periodeGanda)
        <div class="alert alert-warning">Terdapat beberapa periode aktif. Perbaiki status di menu Tahun Ajaran. Saat ini kelas hanya ditampilkan berdasarkan periode yang kamu pilih.</div>
    @elseif (!$periodeAktif)
        <div class="alert alert-warning">
            Belum ada periode aktif. <a href="{{ url('/super-admin/tahun-ajaran') }}" class="alert-link">Kelola Tahun Ajaran</a> atau pilih periode untuk menyiapkan kelas.
        </div>
    @endif
    @if ($periode && !$periode->is_active)
        <div class="alert alert-info small">
            <i class="bi bi-info-circle me-1"></i> Periode ini nonaktif. Kelas dapat disiapkan atau dilihat, tetapi tidak dapat digunakan untuk penerimaan PPDB sebelum periode diaktifkan.
        </div>
    @endif
    @if ($gurus->isEmpty())
        <div class="alert alert-warning">Belum ada guru dengan status dan akun aktif. Tambahkan atau aktifkan guru untuk membuat kelas baru.</div>
    @endif

    <div class="row g-4 mb-4" id="grid-kelas">
        @forelse ($kelas as $rombel)
            @php
                $jumlah = (int) $rombel->siswa_aktif_count;
                $persenIdeal = min(100, round($jumlah / $kapasitasIdeal * 100));
                $statusIdeal = \App\Support\KuotaSekolah::statusKelas($jumlah);
                $digunakan = $rombel->siswa_count + $rombel->absensi_siswa_count + $rombel->rapor_count > 0;
                $waliAktif = $gurus->contains('id', $rombel->wali_guru_id);
            @endphp
            <div class="col-lg-4 col-md-6 kelas-item" data-tingkat="{{ $rombel->tingkat }}"
                data-cari="{{ $rombel->nama_kelas }} {{ $rombel->waliGuru->nama_lengkap ?? '' }}">
                <div class="card-sitaka p-4 bg-white border-0 shadow-sm rounded-3xl h-100 d-flex flex-column justify-content-between">
                    <div>
                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                            <span class="badge {{ $rombel->tingkat === 'A' ? 'bg-sitaka-light text-sitaka-dark' : 'bg-warning bg-opacity-25 text-dark' }} fw-bold rounded-pill px-3 py-2">
                                TK {{ $rombel->tingkat }} · Usia {{ $rombel->tingkat === 'A' ? '4–5' : '5–6' }} Tahun
                            </span>
                            @if (!$rombel->tahunAjaran->is_active)
                                <span class="badge bg-secondary bg-opacity-10 text-secondary rounded-pill px-2 py-2">Periode Nonaktif</span>
                            @elseif ($periodeGanda)
                                <span class="badge bg-warning bg-opacity-25 text-dark rounded-pill px-2 py-2">Periksa Periode</span>
                            @elseif ($sisaKuotaSekolah === 0)
                                <span class="badge bg-danger bg-opacity-10 text-danger rounded-pill px-2 py-2">Kuota TK Penuh</span>
                            @else
                                <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-2 py-2">Kuota TK Tersedia</span>
                            @endif
                        </div>
                        <h3 class="font-heading fs-4 fw-black text-sitaka-dark mb-1">{{ $rombel->nama_kelas }}</h3>
                        <p class="text-muted small mb-3">{{ $rombel->tahunAjaran->tahun_ajaran }} · Semester {{ ucfirst($rombel->tahunAjaran->semester) }}</p>
                        <div class="p-3 rounded-2xl bg-sitaka-mint mb-3 small">
                            <div class="d-flex justify-content-between gap-2 mb-2">
                                <span class="text-muted">Wali Kelas:</span>
                                <strong class="text-sitaka-dark text-end">
                                    {{ $rombel->waliGuru->nama_lengkap ?? 'Belum ditentukan' }}
                                    @unless ($waliAktif)
                                        <span class="d-block small text-danger">Nonaktif / tidak tersedia</span>
                                    @endunless
                                </strong>
                            </div>
                            <div class="d-flex justify-content-between gap-2 mb-2">
                                <span class="text-muted">Siswa Aktif:</span>
                                <strong class="{{ $jumlah >= $kapasitasIdeal ? 'text-dark' : 'text-sitaka-primary' }}">{{ $jumlah }} / {{ $kapasitasIdeal }} Anak</strong>
                            </div>
                            <div class="progress mb-2" style="height: 7px;" role="progressbar" aria-label="Keterisian kapasitas ideal" aria-valuenow="{{ $persenIdeal }}" aria-valuemin="0" aria-valuemax="100">
                                <div class="progress-bar bg-{{ $jumlah >= $kapasitasIdeal ? 'warning' : 'success' }}" style="width: {{ $persenIdeal }}%"></div>
                            </div>
                            <span class="badge {{ $jumlah >= $kapasitasIdeal ? 'bg-warning bg-opacity-25 text-dark' : 'bg-success bg-opacity-10 text-success' }}">
                                <i class="bi {{ $jumlah >= $kapasitasIdeal ? 'bi-exclamation-circle' : 'bi-check-circle' }} me-1"></i>{{ $statusIdeal }}
                            </span>
                            <small class="d-block text-muted mt-2">
                                @if ($jumlah > $kapasitasIdeal)
                                    Melebihi kapasitas ideal sebanyak {{ $jumlah - $kapasitasIdeal }} siswa.
                                @elseif ($jumlah < $kapasitasIdeal)
                                    {{ $kapasitasIdeal - $jumlah }} siswa lagi menuju kapasitas ideal.
                                @endif
                                Kapasitas ideal bukan batas penerimaan.
                            </small>
                        </div>
                    </div>
                    <div class="d-flex gap-2 pt-2 border-top border-light">
                        <a href="{{ url('/super-admin/detail-kelas/' . $rombel->id) }}" class="btn btn-sm btn-sitaka-outline flex-grow-1 rounded-xl"><i class="bi bi-people me-1"></i> Lihat Siswa</a>
                        <a href="#modalKelas{{ $rombel->id }}" data-bs-toggle="modal" class="btn btn-sm btn-light text-primary rounded-xl" title="Edit Kelas" aria-label="Edit Kelas"><i class="bi bi-pencil-square"></i></a>
                        @if (!$digunakan)
                            <form method="POST" action="{{ url('/super-admin/delete-kelas/' . $rombel->id) }}">
                                @csrf
                                @method('DELETE')
                                <a href="#" class="btn btn-sm btn-light text-danger rounded-xl" title="Hapus Kelas" aria-label="Hapus Kelas" onclick="event.preventDefault(); if (confirm('Yakin ingin menghapus kelas ini?')) this.closest('form').requestSubmit();"><i class="bi bi-trash"></i></a>
                            </form>
                        @else
                            <span class="btn btn-sm btn-light text-muted disabled rounded-xl" title="Kelas sudah digunakan"><i class="bi bi-lock"></i></span>
                        @endif
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="card-sitaka bg-white shadow-sm rounded-3xl p-5 text-center text-muted">
                    <i class="bi bi-door-closed fs-1 d-block mb-2"></i>
                    {{ $periode ? 'Belum ada kelas pada periode ini.' : 'Silakan pilih tahun ajaran dan semester.' }}
                </div>
            </div>
        @endforelse
        <div id="kelas-tidak-ditemukan" class="col-12 d-none">
            <div class="card-sitaka bg-white shadow-sm rounded-3xl p-4 text-center text-muted">Tidak ada kelas yang sesuai pencarian.</div>
        </div>
    </div>

    @if ($periode && $gurus->isNotEmpty())
        @include('super-admin.kelas.form', ['rombel' => null])
    @endif
    @foreach ($kelas as $rombel)
        @include('super-admin.kelas.form', ['rombel' => $rombel])
    @endforeach

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const cari = document.getElementById('cari-kelas');
            const tingkat = document.getElementById('tingkat-filter');
            const items = document.querySelectorAll('.kelas-item');
            function filterKelas() {
                let terlihat = 0;
                items.forEach(function (item) {
                    const cocok = (!tingkat.value || item.dataset.tingkat === tingkat.value)
                        && item.dataset.cari.toLowerCase().includes(cari.value.trim().toLowerCase());
                    item.classList.toggle('d-none', !cocok);
                    if (cocok) terlihat++;
                });
                document.getElementById('kelas-tidak-ditemukan').classList.toggle('d-none', items.length === 0 || terlihat > 0);
            }
            cari.addEventListener('input', filterKelas);
            tingkat.addEventListener('change', filterKelas);
            @if ($errors->any() && old('form_kelas'))
                const modalId = 'modalKelas' + @json(old('form_kelas'));
                const modal = document.getElementById(modalId);
                if (modal && window.bootstrap) bootstrap.Modal.getOrCreateInstance(modal).show();
            @endif
        });
    </script>
@endsection
