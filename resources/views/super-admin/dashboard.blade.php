@extends('layouts.super-admin')

@section('title', 'Dashboard Super Admin — SIATAKA TK Ade Irma')

@section('content')
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3 mb-4">
        <div>
            <h1 class="font-heading fs-3 fw-black text-sitaka-dark mb-1">
                Dashboard Super Admin
            </h1>
            <p class="text-sitaka-muted small mb-0">
                Selamat datang di Sistem Informasi Akademik <strong>TK Ade Irma</strong>. Pantau data sekolah secara
                realtime.
            </p>
        </div>

        <div class="d-flex align-items-center gap-2">
            <button
                class="btn btn-sm btn-white bg-white border border-light rounded-xl shadow-xs py-2 px-3 small text-sitaka-dark d-flex align-items-center gap-1.5"
                onclick="window.location.reload();">
                <i class="bi bi-arrow-clockwise text-sitaka-primary"></i> Segarkan Data
            </button>
            <a href="{{ route('ppdb.daftar') }}" target="_blank"
                class="btn btn-sm btn-sitaka-primary py-2 px-3 small d-flex align-items-center gap-1.5">
                <i class="bi bi-plus-circle"></i> Input Siswa / PPDB
            </a>
        </div>
    </div>


    <div class="row g-3 g-lg-4 mb-4">

        {{-- Total Siswa --}}
        <div class="col-12 col-md-6 col-xl-4">
            <div class="card-sitaka p-4 p-md-4 h-100 bg-white border-0 shadow-sm text-center">
                <div class="rounded-circle bg-sitaka-light text-sitaka-primary mx-auto d-flex align-items-center justify-content-center mb-2"
                    style="width: 48px; height: 48px;">
                    <i class="bi bi-people-fill fs-4"></i>
                </div>
                <h3 class="font-heading fw-black fs-2 text-sitaka-dark mb-0">15</h3>
                <span class="text-muted small fw-semibold">Siswa di Kelas TK A-1</span>
            </div>
        </div>

        {{-- Total Guru & Staf --}}
        <div class="col-12 col-md-6 col-xl-4">
            <div class="card-sitaka p-4 p-md-4 h-100 bg-white border-0 shadow-sm text-center">
                <div class="rounded-circle bg-info bg-opacity-10 text-info mx-auto d-flex align-items-center justify-content-center mb-2"
                    style="width: 48px; height: 48px;">
                    <i class="bi bi-person-badge fs-4"></i>
                </div>
                <h3 class="font-heading fw-black fs-2 text-info mb-0">5</h3>
                <span class="text-muted small fw-semibold">Total Guru Pengajar</span>
            </div>
        </div>

        {{-- Pendaftar PPDB --}}
        <div class="col-12 col-md-6 col-xl-4">
            <div class="card-sitaka p-4 p-md-4 h-100 bg-white border-0 shadow-sm text-center">
                <div class="rounded-circle bg-danger bg-opacity-10 text-danger mx-auto d-flex align-items-center justify-content-center mb-2"
                    style="width: 48px; height: 48px;">
                    <i class="bi bi-file-earmark-person-fill fs-4"></i>
                </div>
                <h3 class="font-heading fw-black fs-2 text-danger mb-0">15</h3>
                <span class="text-muted small fw-semibold">Total Pendaftar PPDB</span>
            </div>
        </div>

    </div>

    <div class="card-sitaka p-4 bg-white border-0 shadow-sm rounded-3xl mb-4">
        <div
            class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-2 mb-3 pb-2 border-bottom border-light">
            <div class="d-flex align-items-center gap-2">
                <div class="rounded-xl bg-sitaka-light text-sitaka-primary p-2">
                    <i class="bi bi-calendar2-check-fill fs-5"></i>
                </div>
                <div>
                    <h4 class="font-heading fs-6 fw-bold text-sitaka-dark mb-0">Presensi Siswa Hari Ini</h4>
                    <small class="text-muted">{{ date('l, d F Y') }}</small>
                </div>
            </div>
            <span class="badge bg-success bg-opacity-10 text-success fw-bold rounded-pill px-3 py-1.5 small">
                Tingkat Kehadiran: 94.6%
            </span>
        </div>

        <div class="row g-3">
            <div class="col-6 col-md-3">
                <div class="p-3 rounded-2xl bg-success bg-opacity-10 border border-success border-opacity-20 text-center">
                    <span class="text-success small fw-bold text-uppercase d-block mb-1">Hadir</span>
                    <h3 class="font-heading fw-black text-success fs-3 mb-0">142</h3>
                    <small class="text-muted" style="font-size: 0.7rem;">Siswa di Sekolah</small>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="p-3 rounded-2xl bg-info bg-opacity-10 border border-info border-opacity-20 text-center">
                    <span class="text-info small fw-bold text-uppercase d-block mb-1">Izin</span>
                    <h3 class="font-heading fw-black text-info fs-3 mb-0">4</h3>
                    <small class="text-muted" style="font-size: 0.7rem;">Ada Keterangan</small>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="p-3 rounded-2xl bg-warning bg-opacity-10 border border-warning border-opacity-25 text-center">
                    <span class="text-warning-emphasis small fw-bold text-uppercase d-block mb-1">Sakit</span>
                    <h3 class="font-heading fw-black text-warning-emphasis fs-3 mb-0">3</h3>
                    <small class="text-muted" style="font-size: 0.7rem;">Surat Dokter / WA</small>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="p-3 rounded-2xl bg-danger bg-opacity-10 border border-danger border-opacity-20 text-center">
                    <span class="text-danger small fw-bold text-uppercase d-block mb-1">Alpa</span>
                    <h3 class="font-heading fw-black text-danger fs-3 mb-0">1</h3>
                    <small class="text-muted" style="font-size: 0.7rem;">Tanpa Keterangan</small>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-lg-7">
            <div class="card-sitaka p-4 bg-white border-0 shadow-sm rounded-3xl h-100">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div>
                        <h4 class="font-heading fs-6 fw-bold text-sitaka-dark mb-0">Statistik Pendaftaran PPDB 2026/2027
                        </h4>
                        <small class="text-muted">Tren pendaftar per bulan (TK A & TK B)</small>
                    </div>
                    <span class="badge bg-sitaka-light text-sitaka-dark small fw-bold rounded-pill">Total: 38
                        Pendaftar</span>
                </div>
                <div style="height: 270px;">
                    <canvas id="chartPPDB"></canvas>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="card-sitaka p-4 bg-white border-0 shadow-sm rounded-3xl h-100">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div>
                        <h4 class="font-heading fs-6 fw-bold text-sitaka-dark mb-0">Kehadiran Mingguan</h4>
                        <small class="text-muted">Persentase siswa hadir (Senin – Jumat)</small>
                    </div>
                </div>
                <div style="height: 270px;">
                    <canvas id="chartPresensi"></canvas>
                </div>
            </div>
        </div>
    </div>

    <div class="card-sitaka bg-white border-0 shadow-sm rounded-3xl overflow-hidden mb-4">
        <div
            class="p-4 border-bottom border-light d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3">
            <div>
                <h4 class="font-heading fs-6 fw-bold text-sitaka-dark mb-1">
                    Pendaftaran PPDB Terbaru & Menunggu Verifikasi
                </h4>
                <p class="text-sitaka-muted small mb-0">
                    Verifikasi berkas (Akta & KK) calon siswa untuk mengaktivasi akun wali murid login via NIK Anak.
                </p>
            </div>
            <div class="d-flex align-items-center gap-2">
                <div class="input-group input-group-sm" style="max-width: 220px;">
                    <span class="input-group-text bg-light border-0"><i class="bi bi-search"></i></span>
                    <input type="text" class="form-control bg-light border-0 shadow-none"
                        placeholder="Cari NIK / Nama...">
                </div>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 text-sitaka-dark" style="font-size: 0.85rem;">
                <thead class="bg-sitaka-mint text-sitaka-dark small text-uppercase font-heading">
                    <tr>
                        <th class="ps-4 py-3">No. Pendaftaran</th>
                        <th class="py-3">Calon Siswa & NIK</th>
                        <th class="py-3">Kelas</th>
                        <th class="py-3">Wali Murid & WA</th>
                        <th class="py-3">Tanggal Daftar</th>
                        <th class="py-3">Status</th>
                        <th class="py-3 text-center pe-4">Aksi</th>
                    </tr>
                </thead>
                <tbody>

                    {{-- Row 1: Menunggu Verifikasi --}}
                    <tr>
                        <td class="ps-4 fw-bold font-heading text-sitaka-primary">PPDB-2026-001</td>
                        <td>
                            <div class="d-flex align-items-center gap-2.5">
                                <div>
                                    <strong class="d-block text-sitaka-dark">Aisyah Putri</strong>
                                    <small class="text-muted font-monospace">NIK: 3171012345670001</small>
                                </div>
                            </div>
                        </td>
                        <td><span class="badge bg-sitaka-light text-sitaka-dark fw-bold">TK A</span></td>
                        <td>
                            <strong class="d-block">Rahmat Hidayat</strong>
                            <small class="text-success"><i class="bi bi-whatsapp"></i> 0812-3456-7890</small>
                        </td>
                        <td>01 Nov 2026</td>
                        <td>
                            <span class="badge bg-warning text-dark fw-bold rounded-pill px-2.5 py-1">
                                <i class="bi bi-clock me-1"></i> Menunggu Verifikasi
                            </span>
                        </td>
                        <td class="text-center pe-4">
                            <button class="btn btn-sm btn-sitaka-primary py-1 px-2.5 rounded-xl small"
                                onclick="bukaModalVerifikasi('PPDB-2026-001', 'Aisyah Putri', '3171012345670001', 'TK A')">
                                <i class="bi bi-check2-circle me-1"></i> Verifikasi
                            </button>
                        </td>
                    </tr>

                    {{-- Row 2: Diverifikasi --}}
                    <tr>
                        <td class="ps-4 fw-bold font-heading text-sitaka-primary">PPDB-2026-002</td>
                        <td>
                            <div class="d-flex align-items-center gap-2.5">
                                <div>
                                    <strong class="d-block text-sitaka-dark">Muhammad Al-Fatih</strong>
                                    <small class="text-muted font-monospace">NIK: 3171019876540002</small>
                                </div>
                            </div>
                        </td>
                        <td><span class="badge bg-warning bg-opacity-25 text-dark fw-bold">TK B</span></td>
                        <td>
                            <strong class="d-block">Budi Santoso</strong>
                            <small class="text-success"><i class="bi bi-whatsapp"></i> 0813-9876-5432</small>
                        </td>
                        <td>01 Nov 2026</td>
                        <td>
                            <span class="badge bg-success bg-opacity-15 fw-bold rounded-pill py-1">
                                <i class="bi bi-patch-check me-1"></i> Berkas Valid
                            </span>
                        </td>
                        <td class="text-center pe-4">
                            <button class="btn btn-sm btn-outline-success py-1  rounded-xl small">
                                <i class="bi bi-eye"></i> Detail Peserta
                            </button>
                        </td>
                    </tr>

                    {{-- Row 3: Diterima --}}
                    <tr>
                        <td class="ps-4 fw-bold font-heading text-sitaka-primary">PPDB-2026-003</td>
                        <td>
                            <div class="d-flex align-items-center gap-2.5">
                                <div>
                                    <strong class="d-block text-sitaka-dark">Khadijah Azzahra</strong>
                                    <small class="text-muted font-monospace">NIK: 3171015566770003</small>
                                </div>
                            </div>
                        </td>
                        <td><span class="badge bg-sitaka-light text-sitaka-dark fw-bold">TK A</span></td>
                        <td>
                            <strong class="d-block">Hendra Pratama</strong>
                            <small class="text-success"><i class="bi bi-whatsapp"></i> 0857-1122-3344</small>
                        </td>
                        <td>31 Okt 2026</td>
                        <td>
                            <span class="badge bg-success bg-opacity-15 text-success fw-bold rounded-pill px-2.5 py-1">
                                <i class="bi bi-check-all me-1"></i> Diterima
                            </span>
                        </td>
                        <td class="text-center pe-4">
                            <span class="badge bg-light text-muted small py-1 px-2">Akun Aktif (NIK)</span>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    {{-- =========================================================================
     MODAL VERIFIKASI BERKAS & AKTIVASI AKUN ORANG TUA
     ========================================================================= --}}
    <div class="modal fade" id="modalVerifikasiAdmin" tabindex="-1" aria-labelledby="modalVerifikasiLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content rounded-3xl border-0 shadow-2xl overflow-hidden">
                <div class="modal-header bg-sitaka-primary text-white border-0 py-3 px-4">
                    <h5 class="modal-title font-heading fs-6 fw-bold mb-0" id="modalVerifikasiLabel">
                        <i class="bi bi-shield-check me-1 text-warning"></i> Verifikasi PPDB & Aktivasi Akun
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <div class="modal-body p-4 bg-white">
                    <p class="text-sitaka-muted small mb-3">
                        Pastikan berkas Akta Kelahiran dan Kartu Keluarga calon siswa telah sesuai. Setelah disetujui, akun
                        orang tua akan otomatis diaktivasi menggunakan <strong>NIK Anak</strong>.
                    </p>

                    <div class="p-3 rounded-2xl bg-sitaka-mint border border-success border-opacity-20 mb-3 small">
                        <div class="d-flex justify-content-between mb-1">
                            <span class="text-muted">No. Pendaftaran:</span>
                            <strong class="text-sitaka-primary" id="vNoDaftar">-</strong>
                        </div>
                        <div class="d-flex justify-content-between mb-1">
                            <span class="text-muted">Nama Siswa:</span>
                            <strong class="text-sitaka-dark" id="vNamaSiswa">-</strong>
                        </div>
                        <div class="d-flex justify-content-between mb-1">
                            <span class="text-muted">NIK Anak (Akun):</span>
                            <strong class="font-monospace text-sitaka-dark" id="vNikAnak">-</strong>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span class="text-muted">Kelompok:</span>
                            <strong class="text-sitaka-dark" id="vJenjang">-</strong>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-bold text-sitaka-dark">Ubah Status Pendaftaran:</label>
                        <select class="form-select rounded-xl border-success border-opacity-25 shadow-none small"
                            id="selectStatusPPDB">
                            <option value="diterima" selected>Terima & Aktivasi Akun Siswa (Diterima)</option>
                            <option value="diverifikasi">Berkas Valid (Menunggu Observasi)</option>
                            <option value="ditolak">Tolak Pendaftaran (Berkas Tidak Sesuai)</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-bold text-sitaka-dark">Catatan untuk Orang Tua
                            (Opsional):</label>
                        <textarea class="form-control rounded-xl border-success border-opacity-25 shadow-none small" rows="2"
                            placeholder="Contoh: Berkas lengkap. Silakan hadir sesi observasi Sabtu depan."></textarea>
                    </div>

                    <div class="d-flex justify-content-end gap-2 pt-2">
                        <button type="button" class="btn btn-sm btn-light rounded-xl px-3"
                            data-bs-dismiss="modal">Batal</button>
                        <button type="button" class="btn btn-sm btn-sitaka-primary rounded-xl px-4"
                            onclick="simpanVerifikasi()">
                            <i class="bi bi-check-circle-fill me-1"></i> Simpan & Aktivasi Akun
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                // 1. Chart PPDB (Line / Bar)
                const ctxPPDB = document.getElementById('chartPPDB');
                if (ctxPPDB) {
                    new Chart(ctxPPDB, {
                        type: 'bar',
                        data: {
                            labels: ['Agu', 'Sep', 'Okt', 'Nov', 'Des', 'Jan'],
                            datasets: [{
                                    label: 'TK A (Usia 4-5 th)',
                                    data: [4, 7, 12, 16, 0, 0],
                                    backgroundColor: '#2E7D5B',
                                    borderRadius: 8,
                                },
                                {
                                    label: 'TK B (Usia 5-6 th)',
                                    data: [2, 5, 8, 12, 0, 0],
                                    backgroundColor: '#F6C453',
                                    borderRadius: 8,
                                }
                            ]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            plugins: {
                                legend: {
                                    position: 'bottom',
                                    labels: {
                                        boxWidth: 12,
                                        font: {
                                            family: 'Plus Jakarta Sans',
                                            size: 11
                                        }
                                    }
                                }
                            },
                            scales: {
                                y: {
                                    beginAtZero: true,
                                    grid: {
                                        color: 'rgba(0,0,0,0.05)'
                                    }
                                },
                                x: {
                                    grid: {
                                        display: false
                                    }
                                }
                            }
                        }
                    });
                }

                // 2. Chart Kehadiran Mingguan (Bar)
                const ctxPresensi = document.getElementById('chartPresensi');
                if (ctxPresensi) {
                    new Chart(ctxPresensi, {
                        type: 'line',
                        data: {
                            labels: ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat'],
                            datasets: [{
                                label: '% Kehadiran Siswa',
                                data: [96, 94, 98, 92, 95],
                                borderColor: '#2E7D5B',
                                backgroundColor: 'rgba(46, 125, 91, 0.1)',
                                fill: true,
                                tension: 0.4,
                                pointBackgroundColor: '#1F5C43',
                                pointRadius: 5
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            plugins: {
                                legend: {
                                    display: false
                                }
                            },
                            scales: {
                                y: {
                                    min: 80,
                                    max: 100,
                                    grid: {
                                        color: 'rgba(0,0,0,0.05)'
                                    }
                                },
                                x: {
                                    grid: {
                                        display: false
                                    }
                                }
                            }
                        }
                    });
                }
            });

            // Helper Modal Verifikasi
            function bukaModalVerifikasi(noDaftar, nama, nik, jenjang) {
                document.getElementById('vNoDaftar').textContent = noDaftar;
                document.getElementById('vNamaSiswa').textContent = nama;
                document.getElementById('vNikAnak').textContent = nik;
                document.getElementById('vJenjang').textContent = jenjang;

                const modal = new bootstrap.Modal(document.getElementById('modalVerifikasiAdmin'));
                modal.show();
            }

            function simpanVerifikasi() {
                alert('Berhasil! Status PPDB diperbarui dan akun orang tua telah diaktivasi dengan NIK Anak.');
                const modalEl = document.getElementById('modalVerifikasiAdmin');
                const modal = bootstrap.Modal.getInstance(modalEl);
                if (modal) modal.hide();
            }
        </script>
    @endpush

@endsection
