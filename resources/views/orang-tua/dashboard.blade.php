@extends('layouts.orang-tua')

@section('title', 'Dashboard Orang Tua — SIATAKA TK Ade Irma')

@section('content')

{{-- =========================================================================
     GREETING & DATA ANAK CARD
     ========================================================================= --}}
<div class="card-sitaka p-4 p-md-5 bg-white border-0 shadow-sm rounded-3xl mb-4 position-relative overflow-hidden">
    <div class="row align-items-center g-4">
        {{-- Foto & Profil Anak --}}
        <div class="col-lg-8">
            <span class="badge bg-sitaka-light text-sitaka-dark fw-bold rounded-pill px-3 py-1 mb-2 small">
                <i class="bi bi-heart-fill text-danger me-1"></i> Portal Wali Murid
            </span>
            <h1 class="font-heading fs-3 fw-black text-sitaka-dark mb-2">
                Selamat Datang, Bapak/Ibu Rahmat Hidayat 👨‍👩‍👧
            </h1>
            <p class="text-sitaka-muted small mb-4 leading-relaxed">
                Pantau proses belajar, presensi harian, buku penghubung, serta capaian perkembangan ananda tercinta di <strong>TK Ade Irma</strong>.
            </p>

            {{-- Card Ringkas Profil Anak --}}
            <div class="p-3.5 rounded-2xl bg-sitaka-mint border border-success border-opacity-20 d-flex flex-column flex-sm-row align-items-sm-center gap-3">
                <div class="rounded-2xl bg-white p-2 shadow-sm d-flex align-items-center justify-content-center text-center" style="width: 60px; height: 60px; font-size: 1.8rem;">
                    👧
                </div>
                <div class="flex-grow-1">
                    <div class="d-flex align-items-center gap-2">
                        <h4 class="font-heading fs-5 fw-bold text-sitaka-dark mb-0">Aisyah Putri</h4>
                        <span class="badge bg-success rounded-pill px-2.5 py-0.5" style="font-size: 0.65rem;">Siswa Aktif</span>
                    </div>
                    <div class="row g-2 mt-1 small text-muted">
                        <div class="col-sm-6">
                            <span>NIK Anak (Akun Login):</span>
                            <strong class="font-monospace text-sitaka-dark d-block">3171012345670001</strong>
                        </div>
                        <div class="col-sm-6">
                            <span>Kelas & Rombel:</span>
                            <strong class="text-sitaka-dark d-block">TK A-1 (Usia 4–5 Tahun)</strong>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Info Wali Kelas --}}
        <div class="col-lg-4">
            <div class="card-sitaka p-3.5 bg-white border border-light rounded-2xl shadow-xs text-center">
                <img src="https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?auto=format&fit=crop&w=120&q=80"
                     alt="Wali Kelas Bu Siti Rahmawati" class="rounded-circle object-fit-cover shadow-sm mx-auto mb-2" style="width: 54px; height: 54px;">
                <span class="text-muted d-block" style="font-size: 0.725rem;">Wali Kelas Ananda:</span>
                <strong class="text-sitaka-dark d-block small">Bu Siti Rahmawati, S.Pd.</strong>
                <a href="https://wa.me/6281234567890" target="_blank" class="btn btn-sm btn-outline-success rounded-pill mt-2 py-1 px-3 small">
                    <i class="bi bi-whatsapp"></i> Chat Wali Kelas
                </a>
            </div>
        </div>
    </div>
</div>

{{-- =========================================================================
     PROGRESS STATUS PENDAFTARAN PPDB (4 TAHAP)
     ========================================================================= --}}
<div class="card-sitaka p-4 bg-white border-0 shadow-sm rounded-3xl mb-4">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-2 mb-4 pb-2 border-bottom border-light">
        <div>
            <h4 class="font-heading fs-6 fw-bold text-sitaka-dark mb-0">Status Pendaftaran PPDB 2026/2027</h4>
            <small class="text-muted">Nomor Registrasi: <strong class="text-sitaka-primary font-monospace">PPDB-2026-001</strong></small>
        </div>
        <span class="badge bg-success text-white fw-bold rounded-pill px-3 py-1.5 small">
            <i class="bi bi-patch-check-fill me-1 text-warning"></i> DITERIMA SEBAGAI SISWA
        </span>
    </div>

    {{-- Progress Stepper Horizontal --}}
    <div class="row g-3 text-center position-relative">
        {{-- Step 1 --}}
        <div class="col-md-3 col-6">
            <div class="p-3 rounded-2xl bg-success bg-opacity-10 border border-success border-opacity-25 h-100">
                <div class="rounded-circle bg-success text-white fw-bold mx-auto d-flex align-items-center justify-content-center mb-2" style="width: 40px; height: 40px;">
                    <i class="bi bi-check-lg fs-5"></i>
                </div>
                <strong class="text-success d-block small">1. Pendaftaran</strong>
                <span class="text-muted" style="font-size: 0.7rem;">Selesai (12 Okt 2026)</span>
            </div>
        </div>

        {{-- Step 2 --}}
        <div class="col-md-3 col-6">
            <div class="p-3 rounded-2xl bg-success bg-opacity-10 border border-success border-opacity-25 h-100">
                <div class="rounded-circle bg-success text-white fw-bold mx-auto d-flex align-items-center justify-content-center mb-2" style="width: 40px; height: 40px;">
                    <i class="bi bi-check-lg fs-5"></i>
                </div>
                <strong class="text-success d-block small">2. Verifikasi Berkas</strong>
                <span class="text-muted" style="font-size: 0.7rem;">Valid (14 Okt 2026)</span>
            </div>
        </div>

        {{-- Step 3 --}}
        <div class="col-md-3 col-6">
            <div class="p-3 rounded-2xl bg-success bg-opacity-10 border border-success border-opacity-25 h-100">
                <div class="rounded-circle bg-success text-white fw-bold mx-auto d-flex align-items-center justify-content-center mb-2" style="width: 40px; height: 40px;">
                    <i class="bi bi-check-lg fs-5"></i>
                </div>
                <strong class="text-success d-block small">3. Observasi & Diterima</strong>
                <span class="text-muted" style="font-size: 0.7rem;">Lulus (18 Okt 2026)</span>
            </div>
        </div>

        {{-- Step 4 --}}
        <div class="col-md-3 col-6">
            <div class="p-3 rounded-2xl bg-success text-white shadow-sm h-100">
                <div class="rounded-circle bg-white text-success fw-bold mx-auto d-flex align-items-center justify-content-center mb-2" style="width: 40px; height: 40px;">
                    <i class="bi bi-mortarboard-fill fs-5"></i>
                </div>
                <strong class="text-white d-block small">4. Menjadi Siswa</strong>
                <span class="text-white-50" style="font-size: 0.7rem;">Tercatat Resmi di Dapodik</span>
            </div>
        </div>
    </div>
</div>

{{-- =========================================================================
     RINGKASAN KEHADIRAN & BUKU PENGHUBUNG HARIAN
     ========================================================================= --}}
<div class="row g-4 mb-4">
    {{-- Kolom Kiri: Presensi Bulan Ini --}}
    <div class="col-lg-5">
        <div class="card-sitaka p-4 bg-white border-0 shadow-sm rounded-3xl h-100">
            <div class="d-flex justify-content-between align-items-center mb-3 pb-2 border-bottom border-light">
                <h4 class="font-heading fs-6 fw-bold text-sitaka-dark mb-0">Kehadiran Bulan Ini</h4>
                <span class="badge bg-sitaka-light text-sitaka-dark small fw-bold">November 2026</span>
            </div>

            <div class="text-center py-3">
                <div class="d-inline-flex align-items-center justify-content-center rounded-circle bg-sitaka-light text-sitaka-primary mb-2" style="width: 90px; height: 90px;">
                    <span class="font-heading fw-black display-6">95%</span>
                </div>
                <span class="d-block fw-bold text-sitaka-dark small">Tingkat Kehadiran Ananda</span>
            </div>

            <div class="row g-2 text-center mt-2">
                <div class="col-4">
                    <div class="p-2 rounded-xl bg-success bg-opacity-10 text-success">
                        <strong class="d-block fs-5">20</strong>
                        <small style="font-size: 0.7rem;">Hadir</small>
                    </div>
                </div>
                <div class="col-4">
                    <div class="p-2 rounded-xl bg-info bg-opacity-10 text-info">
                        <strong class="d-block fs-5">1</strong>
                        <small style="font-size: 0.7rem;">Izin</small>
                    </div>
                </div>
                <div class="col-4">
                    <div class="p-2 rounded-xl bg-warning bg-opacity-10 text-warning-emphasis">
                        <strong class="d-block fs-5">1</strong>
                        <small style="font-size: 0.7rem;">Sakit</small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Kolom Kanan: Buku Penghubung Digital Harian --}}
    <div class="col-lg-7">
        <div class="card-sitaka p-4 bg-white border-0 shadow-sm rounded-3xl h-100">
            <div class="d-flex justify-content-between align-items-center mb-3 pb-2 border-bottom border-light">
                <div class="d-flex align-items-center gap-2">
                    <i class="bi bi-journal-text text-sitaka-primary fs-5"></i>
                    <h4 class="font-heading fs-6 fw-bold text-sitaka-dark mb-0">Buku Penghubung Digital</h4>
                </div>
                <small class="text-muted">Hari Ini: {{ date('d F Y') }}</small>
            </div>

            <div class="p-3.5 rounded-2xl bg-sitaka-mint border border-success border-opacity-20 mb-3">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <span class="badge bg-sitaka-primary text-white rounded-pill px-2.5 py-0.5" style="font-size: 0.7rem;">Catatan Bu Guru</span>
                    <small class="text-muted">• Pukul 11.15 WIB</small>
                </div>
                <p class="text-sitaka-dark small mb-0 leading-relaxed">
                    <em>"Alhamdulillah hari ini Ananda Aisyah sangat mandiri! Aisyah mampu merapikan celemek lukisnya sendiri dan berani bercerita di depan teman-temannya saat circle time Sentra Bahan Alam. Nafsu makan saat snack time juga sangat lahap."</em>
                </p>
            </div>

            <div class="row g-2 small text-muted">
                <div class="col-6">
                    <div class="p-2.5 rounded-xl bg-light">
                        <span class="text-muted d-block" style="font-size: 0.7rem;">Pemeriksaan Suhu Pagi:</span>
                        <strong class="text-success"><i class="bi bi-thermometer-half"></i> 36.4 °C (Sehat)</strong>
                    </div>
                </div>
                <div class="col-6">
                    <div class="p-2.5 rounded-xl bg-light">
                        <span class="text-muted d-block" style="font-size: 0.7rem;">Agenda Belajar Besok:</span>
                        <strong class="text-sitaka-dark"><i class="bi bi-palette"></i> Sentra Seni (Lukis)</strong>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
