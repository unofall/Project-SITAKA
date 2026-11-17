@extends('layouts.admin-guru')

@section('title', 'Dashboard Guru — SIATAKA TK Ade Irma')

@section('content')

{{-- =========================================================================
     GREETING & QUICK CLOCK IN/OUT
     ========================================================================= --}}
<div class="card-sitaka p-4 p-md-5 bg-white border-0 shadow-sm rounded-3xl mb-4 position-relative overflow-hidden">
    <div class="row align-items-center g-4">
        <div class="col-lg-7">
            <span class="badge bg-sitaka-light text-sitaka-dark fw-bold rounded-pill px-3 py-1 mb-2 small">
                <i class="bi bi-sun-fill text-warning me-1"></i> Selamat Pagi, Pendidik Hebat!
            </span>
            <h1 class="font-heading fs-3 fw-black text-sitaka-dark mb-2">
                Selamat Datang, Bu Siti Rahmawati, S.Pd. 🌸
            </h1>
            <p class="text-sitaka-muted small mb-3 leading-relaxed">
                Wali Kelas <strong>TK A-1</strong> (Kelompok Usia 4 – 5 Tahun). Semangat mendampingi dan membersamai eksplorasi ceria ananda hari ini.
            </p>
            <div class="d-flex flex-wrap gap-2 text-muted small">
                <span><i class="bi bi-clock text-sitaka-primary me-1"></i> Jam Mengajar: 07.30 – 11.00 WIB</span>
                <span>•</span>
                <span><i class="bi bi-geo-alt text-sitaka-primary me-1"></i> Ruang Kelas Tematik Sentra Bahan Alam</span>
            </div>
        </div>

        {{-- Widget Absen Guru --}}
        <div class="col-lg-5">
            <div class="p-4 rounded-2xl bg-sitaka-mint border border-success border-opacity-20 text-center">
                <span class="text-muted small fw-semibold d-block mb-1">Presensi Guru Hari Ini</span>
                <div class="d-flex align-items-center justify-content-center gap-2 mb-3">
                    <span class="badge bg-success rounded-pill px-3 py-1 small">
                        <i class="bi bi-check-circle-fill me-1"></i> Sudah Absen Masuk (07.12 WIB)
                    </span>
                </div>
                <div class="d-flex justify-content-center gap-2">
                    <button class="btn btn-sm btn-secondary rounded-xl px-3 small disabled" disabled>
                        <i class="bi bi-box-arrow-in-right"></i> Masuk (Selesai)
                    </button>
                    <button class="btn btn-sm btn-sitaka-primary rounded-xl px-3 small" onclick="alert('Absen pulang berhasil dicatat!');">
                        <i class="bi bi-box-arrow-right"></i> Absen Pulang
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- =========================================================================
     STATISTIK KELAS SAYA
     ========================================================================= --}}
<div class="row g-3 g-lg-4 mb-4">
    <div class="col-xl-3 col-6">
        <div class="card-sitaka p-4 p-md-4 h-100 bg-white border-0 shadow-sm text-center">
            <div class="rounded-circle bg-sitaka-light text-sitaka-primary mx-auto d-flex align-items-center justify-content-center mb-2" style="width: 48px; height: 48px;">
                <i class="bi bi-people-fill fs-4"></i>
            </div>
            <h3 class="font-heading fw-black fs-2 text-sitaka-dark mb-0">15</h3>
            <span class="text-muted small fw-semibold">Siswa di Kelas TK A-1</span>
        </div>
    </div>

    <div class="col-xl-3 col-6">
        <div class="card-sitaka p-4 p-md-4 h-100 bg-white border-0 shadow-sm text-center">
            <div class="rounded-circle bg-success bg-opacity-15 text-light mx-auto d-flex align-items-center justify-content-center mb-2" style="width: 48px; height: 48px;">
                <i class="bi bi-check-lg fs-3"></i>
            </div>
            <h3 class="font-heading fw-black fs-2 text-success mb-0" id="statHadir">13</h3>
            <span class="text-success small fw-bold">Hadir di Kelas</span>
        </div>
    </div>

    <div class="col-xl-3 col-6">
        <div class="card-sitaka p-4 p-md-4 h-100 bg-white border-0 shadow-sm text-center">
            <div class="rounded-circle bg-info bg-opacity-15 text-light mx-auto d-flex align-items-center justify-content-center mb-2" style="width: 48px; height: 48px;">
                <i class="bi bi-info-lg fs-3"></i>
            </div>
            <h3 class="font-heading fw-black fs-2 text-info mb-0">1</h3>
            <span class="text-info small fw-bold">Izin (Wali)</span>
        </div>
    </div>

    <div class="col-xl-3 col-6">
        <div class="card-sitaka p-4 p-md-4 h-100 bg-white border-0 shadow-sm text-center">
            <div class="rounded-circle bg-danger bg-opacity-15 text-light mx-auto d-flex align-items-center justify-content-center mb-2" style="width: 48px; height: 48px;">
                <i class="bi bi-heart-pulse-fill fs-4 text-light"></i>
            </div>
            <h3 class="font-heading fw-black fs-2 text-danger mb-0">1</h3>
            <span class="text-danger small fw-bold">Sakit</span>
        </div>
    </div>
</div>

{{-- =========================================================================
     INPUT PRESENSI KELAS TK A-1 (INTERAKTIF CEPAT)
     ========================================================================= --}}
<div class="card-sitaka bg-white border-0 shadow-sm rounded-3xl overflow-hidden mb-4">
    <div class="p-4 border-bottom border-light d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3">
        <div>
            <h4 class="font-heading fs-6 fw-bold text-sitaka-dark mb-1">
                Presensi Cepat Siswa Kelas TK A-1 Hari Ini
            </h4>
            <p class="text-sitaka-muted small mb-0">
                Centang status kehadiran masing-masing siswa dan simpan ke database.
            </p>
        </div>
        <button class="btn btn-sm btn-sitaka-primary rounded-xl px-4 py-2" onclick="alert('Presensi siswa TK A-1 berhasil disimpan!');">
            <i class="bi bi-save-fill me-1"></i> Simpan Presensi Kelas
        </button>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 text-sitaka-dark small">
            <thead class="bg-sitaka-mint text-sitaka-dark text-uppercase font-heading" style="font-size: 0.75rem;">
                <tr>
                    <th class="ps-4 py-3">No</th>
                    <th class="py-3">Nama Siswa</th>
                    <th class="py-3">NIK Anak</th>
                    <th class="py-3 text-center">Hadir (H)</th>
                    <th class="py-3 text-center">Izin (I)</th>
                    <th class="py-3 text-center">Sakit (S)</th>
                    <th class="py-3 text-center">Alpa (A)</th>
                    <th class="py-3 pe-4">Catatan Perkembangan Harian</th>
                </tr>
            </thead>
            <tbody>
                {{-- Siswa 1 --}}
                <tr>
                    <td class="ps-4 fw-bold">1</td>
                    <td>
                        <strong class="text-sitaka-dark d-block">Aisyah Putri</strong>
                        <small class="text-muted">Perempuan</small>
                    </td>
                    <td class="font-monospace text-muted">3171012345670001</td>
                    <td class="text-center"><input class="form-check-input" type="radio" name="presensi_1" checked></td>
                    <td class="text-center"><input class="form-check-input" type="radio" name="presensi_1"></td>
                    <td class="text-center"><input class="form-check-input" type="radio" name="presensi_1"></td>
                    <td class="text-center"><input class="form-check-input" type="radio" name="presensi_1"></td>
                    <td class="pe-4">
                        <input type="text" class="form-control form-control-sm rounded-xl border-light shadow-none" value="Sangat antusias saat mencocokkan pola daun.">
                    </td>
                </tr>

                {{-- Siswa 2 --}}
                <tr>
                    <td class="ps-4 fw-bold">2</td>
                    <td>
                        <strong class="text-sitaka-dark d-block">Muhammad Al-Fatih</strong>
                        <small class="text-muted">Laki-laki</small>
                    </td>
                    <td class="font-monospace text-muted">3171019876540002</td>
                    <td class="text-center"><input class="form-check-input" type="radio" name="presensi_2" checked></td>
                    <td class="text-center"><input class="form-check-input" type="radio" name="presensi_2"></td>
                    <td class="text-center"><input class="form-check-input" type="radio" name="presensi_2"></td>
                    <td class="text-center"><input class="form-check-input" type="radio" name="presensi_2"></td>
                    <td class="pe-4">
                        <input type="text" class="form-control form-control-sm rounded-xl border-light shadow-none" value="Mandiri merapikan mangkuk playdough.">
                    </td>
                </tr>

                {{-- Siswa 3 (Izin) --}}
                <tr>
                    <td class="ps-4 fw-bold">3</td>
                    <td>
                        <strong class="text-sitaka-dark d-block">Bilal Ramadhan</strong>
                        <small class="text-muted">Laki-laki</small>
                    </td>
                    <td class="font-monospace text-muted">3171013344550003</td>
                    <td class="text-center"><input class="form-check-input" type="radio" name="presensi_3"></td>
                    <td class="text-center"><input class="form-check-input" type="radio" name="presensi_3" checked></td>
                    <td class="text-center"><input class="form-check-input" type="radio" name="presensi_3"></td>
                    <td class="text-center"><input class="form-check-input" type="radio" name="presensi_3"></td>
                    <td class="pe-4">
                        <input type="text" class="form-control form-control-sm rounded-xl border-light shadow-none" value="Izin ada acara keluarga ke luar kota.">
                    </td>
                </tr>

                {{-- Siswa 4 (Sakit) --}}
                <tr>
                    <td class="ps-4 fw-bold">4</td>
                    <td>
                        <strong class="text-sitaka-dark d-block">Khadijah Azzahra</strong>
                        <small class="text-muted">Perempuan</small>
                    </td>
                    <td class="font-monospace text-muted">3171015566770004</td>
                    <td class="text-center"><input class="form-check-input" type="radio" name="presensi_4"></td>
                    <td class="text-center"><input class="form-check-input" type="radio" name="presensi_4"></td>
                    <td class="text-center"><input class="form-check-input" type="radio" name="presensi_4" checked></td>
                    <td class="text-center"><input class="form-check-input" type="radio" name="presensi_4"></td>
                    <td class="pe-4">
                        <input type="text" class="form-control form-control-sm rounded-xl border-light shadow-none" value="Demam flu ringan, istirahat di rumah.">
                    </td>
                </tr>

                {{-- Siswa 5 --}}
                <tr>
                    <td class="ps-4 fw-bold">5</td>
                    <td>
                        <strong class="text-sitaka-dark d-block">Fathir Ar-Rasyid</strong>
                        <small class="text-muted">Laki-laki</small>
                    </td>
                    <td class="font-monospace text-muted">3171017788990005</td>
                    <td class="text-center"><input class="form-check-input" type="radio" name="presensi_5" checked></td>
                    <td class="text-center"><input class="form-check-input" type="radio" name="presensi_5"></td>
                    <td class="text-center"><input class="form-check-input" type="radio" name="presensi_5"></td>
                    <td class="text-center"><input class="form-check-input" type="radio" name="presensi_5"></td>
                    <td class="pe-4">
                        <input type="text" class="form-control form-control-sm rounded-xl border-light shadow-none" value="Mampu menyebutkan warna primer dengan tepat.">
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

@endsection
