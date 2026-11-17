@extends('layouts.company-profile')

@section('title', 'PPDB Online 2026/2027 — TK Ade Irma | SIATAKA')
@section('meta_description', 'Pendaftaran Peserta Didik Baru (PPDB) TK Ade Irma Tahun Ajaran 2026/2027. Simak jadwal, persyaratan, alur 5 tahap, dan formulir pendaftaran langsung tanpa harus buat akun.')

@section('content')

{{-- =========================================================================
     PAGE HEADER / HERO BANNER PPDB
     ========================================================================= --}}
<section class="py-5 bg-sitaka-mint position-relative overflow-hidden border-bottom border-success border-opacity-10">

    <div class="container position-relative z-1 py-4 py-lg-5 text-center">
        <nav aria-label="breadcrumb" class="d-inline-block mb-3">
            <ol class="breadcrumb bg-white px-3 py-2 rounded-pill shadow-sm small mb-0">
                <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-decoration-none text-sitaka-primary"><i class="bi bi-house-door-fill me-1"></i>Beranda</a></li>
                <li class="breadcrumb-item active text-muted" aria-current="page">PPDB Online</li>
            </ol>
        </nav>

        <div class="d-inline-flex align-items-center gap-2 badge-sitaka-light mb-3 shadow-sm">
            <span class="badge bg-warning text-dark fw-bold rounded-pill px-2 py-0.5">Gelombang 1 Dibuka</span>
            <span class="small fw-bold">Tahun Ajaran 2026/2027</span>
        </div>

        <h1 class="font-heading display-5 fw-black text-sitaka-dark mb-3">
            Pendaftaran Peserta Didik Baru <br class="d-none d-md-block">
            <span class="text-sitaka-primary">TK Ade Irma (SIATAKA)</span>
        </h1>
        <p class="text-sitaka-muted lead fs-6 mx-auto mb-4" style="max-width: 680px;">
            Mulai perjalanan pendidikan anak Anda bersama kami. Pendaftaran dapat dilakukan langsung tanpa perlu membuat akun terlebih dahulu. Cukup isi formulir data anak, data orang tua, dan berkas persyaratan.
        </p>

        <div class="d-flex flex-wrap justify-content-center gap-3">
            <a href="{{ route('ppdb.daftar') }}" class="btn btn-sitaka-primary btn-lg">
                <i class="bi bi-pencil-square"></i> Isi Formulir Pendaftaran Sekarang
            </a>
            <a href="#jadwal" class="btn btn-sitaka-outline btn-lg">
                <i class="bi bi-calendar3"></i> Lihat Jadwal & Syarat
            </a>
        </div>
    </div>
</section>

{{-- =========================================================================
     ALUR PENDAFTARAN 5 TAHAP
     ========================================================================= --}}
<section class="py-5 py-lg-6 bg-white">
    <div class="container py-4">
        <div class="text-center mx-auto mb-5" style="max-width: 680px;" data-aos="fade-up">
            <span class="badge-sitaka-light mb-2">
                <i class="bi bi-diagram-3-fill text-sitaka-primary"></i> Panduan Langkah
            </span>
            <h2 class="font-heading display-6 fw-black text-sitaka-dark mb-3">
                Alur Pendaftaran PPDB 5 Langkah Mudah
            </h2>
            <p class="text-sitaka-muted">
                Semua proses pendaftaran dapat dilakukan secara praktis dari rumah tanpa ribet membuat akun di awal.
            </p>
        </div>

        {{-- Desktop Stepper (Horizontal) / Mobile (Vertical) --}}
        <div class="row g-4 position-relative">
            {{-- Step 1 --}}
            <div class="col-lg col-md-6 col-12" data-aos="fade-up" data-aos-delay="100">
                <div class="card-sitaka p-4 text-center h-100 d-flex flex-column align-items-center">
                    <div class="rounded-circle bg-sitaka-primary text-white font-heading fw-bold fs-5 d-flex align-items-center justify-content-center mb-3 shadow-sm" style="width: 56px; height: 56px;">
                        01
                    </div>
                    <h5 class="font-heading fs-6 fw-bold text-sitaka-dark mb-2">Isi Data Anak & Wali</h5>
                    <p class="text-sitaka-muted small mb-0">
                        Isi NIK anak, nama lengkap, tanggal lahir, jenjang kelas, dan data kontak orang tua.
                    </p>
                </div>
            </div>

            {{-- Step 2 --}}
            <div class="col-lg col-md-6 col-12" data-aos="fade-up" data-aos-delay="200">
                <div class="card-sitaka p-4 text-center h-100 d-flex flex-column align-items-center">
                    <div class="rounded-circle bg-sitaka-primary text-white font-heading fw-bold fs-5 d-flex align-items-center justify-content-center mb-3 shadow-sm" style="width: 56px; height: 56px;">
                        02
                    </div>
                    <h5 class="font-heading fs-6 fw-bold text-sitaka-dark mb-2">Unggah Dokumen</h5>
                    <p class="text-sitaka-muted small mb-0">
                        Upload scan/foto Akta Kelahiran, Kartu Keluarga (KK), dan pas foto berwarna calon siswa.
                    </p>
                </div>
            </div>

            {{-- Step 3 --}}
            <div class="col-lg col-md-6 col-12" data-aos="fade-up" data-aos-delay="300">
                <div class="card-sitaka p-4 text-center h-100 d-flex flex-column align-items-center">
                    <div class="rounded-circle bg-sitaka-primary text-white font-heading fw-bold fs-5 d-flex align-items-center justify-content-center mb-3 shadow-sm" style="width: 56px; height: 56px;">
                        03
                    </div>
                    <h5 class="font-heading fs-6 fw-bold text-sitaka-dark mb-2">Simpan Bukti Daftar</h5>
                    <p class="text-sitaka-muted small mb-0">
                        Dapatkan Nomor Registrasi PPDB dan simpan NIK anak sebagai tanda bukti pendaftaran resmi.
                    </p>
                </div>
            </div>

            {{-- Step 4 --}}
            <div class="col-lg col-md-6 col-12" data-aos="fade-up" data-aos-delay="400">
                <div class="card-sitaka p-4 text-center h-100 d-flex flex-column align-items-center">
                    <div class="rounded-circle bg-sitaka-primary text-white font-heading fw-bold fs-5 d-flex align-items-center justify-content-center mb-3 shadow-sm" style="width: 56px; height: 56px;">
                        04
                    </div>
                    <h5 class="font-heading fs-6 fw-bold text-sitaka-dark mb-2">Verifikasi & Aktivasi</h5>
                    <p class="text-sitaka-muted small mb-0">
                        Panitia/Admin sekolah memverifikasi berkas dan menginput/mengaktivasi akun Anda ke sistem.
                    </p>
                </div>
            </div>

            {{-- Step 5 --}}
            <div class="col-lg col-md-6 col-12" data-aos="fade-up" data-aos-delay="500">
                <div class="card-sitaka p-4 text-center h-100 d-flex flex-column align-items-center">
                    <div class="rounded-circle bg-warning text-dark font-heading fw-bold fs-5 d-flex align-items-center justify-content-center mb-3 shadow-sm" style="width: 56px; height: 56px;">
                        05
                    </div>
                    <h5 class="font-heading fs-6 fw-bold text-sitaka-dark mb-2">Login Pakai NIK Anak</h5>
                    <p class="text-sitaka-muted small mb-0">
                        Masuk ke portal SIATAKA menggunakan NIK Anak untuk melihat hasil pengumuman & rapor.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- =========================================================================
     JADWAL & PERSYARATAN BERKAS
     ========================================================================= --}}
<section id="jadwal" class="py-5 py-lg-6 bg-sitaka-mint">
    <div class="container py-4">
        <div class="row g-5">
            {{-- Kolom Kiri: Jadwal PPDB --}}
            <div class="col-lg-6" data-aos="fade-right">
                <span class="badge-sitaka-light mb-2">
                    <i class="bi bi-calendar-event-fill text-sitaka-primary"></i> Timeline Resmi
                </span>
                <h3 class="font-heading fs-3 fw-bold text-sitaka-dark mb-3">Jadwal & Agenda PPDB 2026/2027</h3>
                <p class="text-sitaka-muted small mb-4">
                    Catat tanggal-tanggal penting berikut agar tidak melewatkan masa pendaftaran gelombang yang dipilih.
                </p>

                <div class="d-flex flex-column gap-3">
                    <div class="p-3.5 rounded-2xl bg-white border border-success border-opacity-10 shadow-sm d-flex align-items-center gap-3">
                        <div class="rounded-xl bg-sitaka-light text-sitaka-primary p-3 text-center" style="min-width: 68px;">
                            <span class="d-block font-heading fw-bold fs-4 lh-1">01</span>
                            <small class="text-uppercase" style="font-size: 0.65rem;">Gelombang</small>
                        </div>
                        <div>
                            <strong class="text-sitaka-dark fs-6 d-block">Gelombang 1 (Early Bird)</strong>
                            <span class="text-sitaka-primary fw-semibold small d-block">12 Oktober – 31 Desember 2026</span>
                            <small class="text-muted">Potongan Biaya Pengembangan 25% + Free 1 Pasang Seragam</small>
                        </div>
                    </div>

                    <div class="p-3.5 rounded-2xl bg-white border border-success border-opacity-10 shadow-sm d-flex align-items-center gap-3">
                        <div class="rounded-xl bg-warning bg-opacity-25 text-dark p-3 text-center" style="min-width: 68px;">
                            <span class="d-block font-heading fw-bold fs-4 lh-1">02</span>
                            <small class="text-uppercase" style="font-size: 0.65rem;">Gelombang</small>
                        </div>
                        <div>
                            <strong class="text-sitaka-dark fs-6 d-block">Gelombang 2 (Reguler)</strong>
                            <span class="text-warning fw-bold small d-block">05 Januari – 31 Maret 2027</span>
                            <small class="text-muted">Pendaftaran reguler selama kuota kelas masih tersedia</small>
                        </div>
                    </div>

                    <div class="p-3.5 rounded-2xl bg-white border border-success border-opacity-10 shadow-sm d-flex align-items-center gap-3">
                        <div class="rounded-xl bg-sitaka-light text-sitaka-primary p-3 text-center" style="min-width: 68px;">
                            <span class="d-block font-heading fw-bold fs-4 lh-1">03</span>
                            <small class="text-uppercase" style="font-size: 0.65rem;">Observasi</small>
                        </div>
                        <div>
                            <strong class="text-sitaka-dark fs-6 d-block">Observasi Santai Anak & Wawancara Wali</strong>
                            <span class="text-sitaka-primary fw-semibold small d-block">Setiap Sabtu (Sesuai Undangan)</span>
                            <small class="text-muted">Bermain interaktif bersama guru untuk mengenal gaya belajar anak</small>
                        </div>
                    </div>

                    <div class="p-3.5 rounded-2xl bg-white border border-success border-opacity-10 shadow-sm d-flex align-items-center gap-3">
                        <div class="rounded-xl bg-sitaka-orange bg-opacity-25 text-sitaka-orange p-3 text-center" style="min-width: 68px;">
                            <span class="d-block font-heading fw-bold fs-4 lh-1">04</span>
                            <small class="text-uppercase" style="font-size: 0.65rem;">Orientasi</small>
                        </div>
                        <div>
                            <strong class="text-sitaka-dark fs-6 d-block">Masa Pengenalan Lingkungan Sekolah (MPLS)</strong>
                            <span class="text-sitaka-orange fw-bold small d-block">13 – 17 Juli 2027</span>
                            <small class="text-muted">Hari pertama masuk sekolah dan adaptasi anak</small>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Kolom Kanan: Persyaratan Berkas --}}
            <div class="col-lg-6" data-aos="fade-left">
                <span class="badge-sitaka-light mb-2">
                    <i class="bi bi-file-earmark-check-fill text-sitaka-primary"></i> Berkas Pendukung
                </span>
                <h3 class="font-heading fs-3 fw-bold text-sitaka-dark mb-3">Persyaratan Administrasi</h3>
                <p class="text-sitaka-muted small mb-4">
                    Dokumen yang perlu disiapkan dalam bentuk scan atau foto jelas (format JPG/PNG/PDF):
                </p>

                <div class="card-sitaka p-4 p-md-5 bg-white">
                    <ul class="list-unstyled d-flex flex-column gap-3 mb-4">
                        <li class="d-flex align-items-start gap-3">
                            <i class="bi bi-check-circle-fill text-sitaka-primary fs-5 mt-0.5"></i>
                            <div>
                                <strong class="text-sitaka-dark d-block">Akta Kelahiran Anak (1 Lembar)</strong>
                                <small class="text-muted">Untuk verifikasi tanggal lahir dan usia resmi anak.</small>
                            </div>
                        </li>
                        <li class="d-flex align-items-start gap-3">
                            <i class="bi bi-check-circle-fill text-sitaka-primary fs-5 mt-0.5"></i>
                            <div>
                                <strong class="text-sitaka-dark d-block">Kartu Keluarga (KK)</strong>
                                <small class="text-muted">Memastikan data domisili dan NIK Calon Siswa (digunakan untuk login).</small>
                            </div>
                        </li>
                        <li class="d-flex align-items-start gap-3">
                            <i class="bi bi-check-circle-fill text-sitaka-primary fs-5 mt-0.5"></i>
                            <div>
                                <strong class="text-sitaka-dark d-block">Pas Foto Berwarna Anak (Ukuran 3x4)</strong>
                                <small class="text-muted">Latar belakang warna merah atau biru polos.</small>
                            </div>
                        </li>
                        <li class="d-flex align-items-start gap-3">
                            <i class="bi bi-check-circle-fill text-sitaka-primary fs-5 mt-0.5"></i>
                            <div>
                                <strong class="text-sitaka-dark d-block">KTP Ayah & Bunda / Wali</strong>
                                <small class="text-muted">Sebagai kontak penanggung jawab resmi anak di sekolah.</small>
                            </div>
                        </li>
                    </ul>

                    <div class="p-3 rounded-2xl bg-sitaka-mint border border-success border-opacity-15 small text-sitaka-muted d-flex align-items-center gap-2">
                        <i class="bi bi-info-circle-fill text-sitaka-primary fs-5"></i>
                        <span>Seluruh berkas dapat langsung diunggah melalui formulir online di website ini.</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- =========================================================================
     FAQ SEPUTAR PPDB (ACCORDION)
     ========================================================================= --}}
<section class="py-5 py-lg-6 bg-white">
    <div class="container py-4">
        <div class="text-center mx-auto mb-5" style="max-width: 680px;" data-aos="fade-up">
            <span class="badge-sitaka-light mb-2">
                <i class="bi bi-question-circle-fill text-sitaka-primary"></i> Tanya Jawab
            </span>
            <h2 class="font-heading display-6 fw-black text-sitaka-dark mb-3">
                Pertanyaan yang Sering Diajukan (FAQ)
            </h2>
            <p class="text-sitaka-muted">
                Temukan jawaban cepat seputar proses pendaftaran, observasi, dan akun login orang tua di SIATAKA.
            </p>
        </div>

        <div class="row justify-content-center">
            <div class="col-lg-9" data-aos="fade-up">
                <div class="accordion accordion-flush d-flex flex-column gap-3" id="faqAccordion">
                    {{-- FAQ 1: Akun & Login NIK --}}
                    <div class="accordion-item rounded-2xl border overflow-hidden shadow-sm">
                        <h2 class="accordion-header" id="faqHeading0">
                            <button class="accordion-button collapsed fw-bold text-sitaka-dark p-4 bg-white" type="button" data-bs-toggle="collapse" data-bs-target="#faqCollapse0" aria-expanded="false" aria-controls="faqCollapse0">
                                Apakah saya harus membuat akun terlebih dahulu untuk mendaftar?
                            </button>
                        </h2>
                        <div id="faqCollapse0" class="accordion-collapse collapse" aria-labelledby="faqHeading0" data-bs-parent="#faqAccordion">
                            <div class="accordion-body text-sitaka-muted small leading-relaxed pt-0 pb-4 px-4">
                                <strong>Tidak perlu.</strong> Ayah Bunda dapat langsung mengisi formulir pendaftaran siswa baru beserta mengunggah dokumen persyaratan. Akun wali murid nantinya akan dibuatkan dan diaktivasi langsung oleh Super Admin/Admin sekolah setelah berkas diverifikasi. Setelah aktif, Anda dapat masuk (login) ke sistem menggunakan <strong>NIK Anak</strong>.
                            </div>
                        </div>
                    </div>

                    {{-- FAQ 2: Tes Calistung --}}
                    <div class="accordion-item rounded-2xl border overflow-hidden shadow-sm">
                        <h2 class="accordion-header" id="faqHeading1">
                            <button class="accordion-button collapsed fw-bold text-sitaka-dark p-4 bg-white" type="button" data-bs-toggle="collapse" data-bs-target="#faqCollapse1" aria-expanded="false" aria-controls="faqCollapse1">
                                Apakah ada tes membaca atau berhitung saat observasi masuk?
                            </button>
                        </h2>
                        <div id="faqCollapse1" class="accordion-collapse collapse" aria-labelledby="faqHeading1" data-bs-parent="#faqAccordion">
                            <div class="accordion-body text-sitaka-muted small leading-relaxed pt-0 pb-4 px-4">
                                <strong>Tidak ada tes calistung sama sekali.</strong> Di TK Ade Irma, observasi dilakukan murni melalui sesi bermain interaktif, menggambar santai, dan bercerita ringan bersama guru untuk mengenal tingkat kemandirian, sosialisasi, dan gaya belajar buah hati Anda.
                            </div>
                        </div>
                    </div>

                    {{-- FAQ 3: Toilet Training --}}
                    <div class="accordion-item rounded-2xl border overflow-hidden shadow-sm">
                        <h2 class="accordion-header" id="faqHeading2">
                            <button class="accordion-button collapsed fw-bold text-sitaka-dark p-4 bg-white" type="button" data-bs-toggle="collapse" data-bs-target="#faqCollapse2" aria-expanded="false" aria-controls="faqCollapse2">
                                Bagaimana jika anak saya belum lancar toilet training?
                            </button>
                        </h2>
                        <div id="faqCollapse2" class="accordion-collapse collapse" aria-labelledby="faqHeading2" data-bs-parent="#faqAccordion">
                            <div class="accordion-body text-sitaka-muted small leading-relaxed pt-0 pb-4 px-4">
                                Jangan khawatir, Ayah Bunda! Salah satu program pembiasaan di kelas TK A adalah latihan kemandirian toilet training. Dewan guru dan staf pengasuh kami dengan sabar akan membimbing anak mengenali sinyal tubuhnya secara bertahap dan penuh empati.
                            </div>
                        </div>
                    </div>

                    {{-- FAQ 4: Biaya Angsuran --}}
                    <div class="accordion-item rounded-2xl border overflow-hidden shadow-sm">
                        <h2 class="accordion-header" id="faqHeading4">
                            <button class="accordion-button collapsed fw-bold text-sitaka-dark p-4 bg-white" type="button" data-bs-toggle="collapse" data-bs-target="#faqCollapse4" aria-expanded="false" aria-controls="faqCollapse4">
                                Apakah biaya pendidikan dapat diangsur?
                            </button>
                        </h2>
                        <div id="faqCollapse4" class="accordion-collapse collapse" aria-labelledby="faqHeading4" data-bs-parent="#faqAccordion">
                            <div class="accordion-body text-sitaka-muted small leading-relaxed pt-0 pb-4 px-4">
                                Ya, pihak yayasan menyediakan skema angsuran biaya pengembangan hingga 3 kali termin pembayaran selama semester pertama untuk meringankan para orang tua murid. Rincian skema dapat dikonsultasikan saat daftar ulang.
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- =========================================================================
     CTA FINAL PPDB
     ========================================================================= --}}
<section class="py-5 bg-sitaka-dark text-white text-center position-relative">
    <div class="container py-4">
        <h2 class="font-heading display-6 fw-black text-white mb-3">Amankan Kuota Buah Hati Anda Sekarang</h2>
        <p class="text-white-50 lead fs-6 mx-auto mb-4" style="max-width: 620px;">
            Daftarkan putra-putri tercinta langsung dari rumah tanpa ribet.
        </p>
        <div class="d-flex flex-wrap justify-content-center gap-3">
            <a href="{{ route('ppdb.daftar') }}" class="btn btn-sitaka-yellow btn-lg">
                <i class="bi bi-pencil-square"></i> Isi Formulir Pendaftaran Online
            </a>
            <a href="https://wa.me/6281234567890" target="_blank" class="btn btn-sitaka-ghost btn-lg">
                <i class="bi bi-whatsapp"></i> Chat WhatsApp Panitia
            </a>
        </div>
    </div>
</section>

@endsection
