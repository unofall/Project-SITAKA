@extends('layouts.public')

@section('title', 'SIATAKA — TK Ade Irma | Sistem Informasi Akademik Taman Kanak-Kanak')
@section('meta_description', 'Selamat datang di SIATAKA TK Ade Irma. Temani Langkah Kecil, Tumbuhkan Masa Depan Besar. Pendidikan anak usia dini yang menyenangkan, berkarakter, dan ramah anak.')

@section('content')

{{-- =========================================================================
     1. HERO SECTION
     ========================================================================= --}}
<section class="position-relative py-5 py-lg-6 overflow-hidden bg-sitaka-mint">
    {{-- Decorative Blobs
    <div class="blob-decor blob-green top-0 start-0" style="width: 480px; height: 480px;"></div>
    <div class="blob-decor blob-yellow bottom-0 end-0" style="width: 420px; height: 420px;"></div> --}}

    <div class="container position-relative z-1 py-4 py-lg-5">
        <div class="row align-items-center g-5">
            {{-- Kiri: Content Hero --}}
            <div class="col-lg-6" data-aos="fade-right" data-aos-duration="900">
                <div class="d-inline-flex align-items-center gap-2 badge-sitaka-light mb-3 shadow-sm">
                    <span class="badge bg-sitaka-primary text-white rounded-pill px-2 py-0.5">PPDB 2026/2027</span>
                    <span class="small fw-bold">Pendaftaran Siswa Baru Telah Dibuka!</span>
                </div>

                <h1 class="font-heading display-4 fw-black text-sitaka-dark mb-3 lh-sm">
                    Temani Langkah Kecil, <br class="d-none d-md-block">
                    <span class="text-sitaka-primary position-relative d-inline-block">
                        Tumbuhkan Masa Depan
                        <svg class="position-absolute start-0 bottom-0 w-100" style="height: 10px; margin-bottom: -6px;" viewBox="0 0 200 9" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M2.5 6.5C58.5 2.5 142.5 2 197.5 6.5" stroke="#F6C453" stroke-width="4" stroke-linecap="round"/>
                        </svg>
                    </span> Besar
                </h1>

                <p class="lead text-sitaka-muted mb-4 fs-6 fs-md-5 leading-relaxed">
                    Memberikan pengalaman belajar yang menyenangkan, aman, dan penuh kasih di <strong>TK Ade Irma</strong> untuk membangun generasi yang cerdas, mandiri, kreatif, dan berkarakter mulia.
                </p>

                <div class="d-flex flex-wrap align-items-center gap-3 mb-5">
                    <a href="#ppdb" class="btn btn-sitaka-primary btn-lg">
                        <i class="bi bi-pencil-square"></i> Daftar PPDB Sekarang
                    </a>
                    <a href="#tentang" class="btn btn-sitaka-outline btn-lg">
                        <i class="bi bi-compass"></i> Lihat Profil Sekolah
                    </a>
                </div>

                {{-- Trust Highlights --}}
                <div class="pt-4 border-top border-success border-opacity-10 d-flex flex-wrap align-items-center gap-4">
                    <div class="d-flex align-items-center gap-2">
                        <div class="d-flex text-warning fs-6">
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-fill"></i>
                        </div>
                        <span class="fw-bold text-sitaka-dark small">4.9/5 Kepuasan Orang Tua</span>
                    </div>
                    <div class="d-flex align-items-center gap-2 text-sitaka-muted small">
                        <i class="bi bi-shield-fill-check text-sitaka-primary fs-5"></i>
                        <span>100% Lingkungan Ramah & Aman</span>
                    </div>
                </div>
            </div>

            {{-- Kanan: Visual Hero dengan Floating Badges --}}
            <div class="col-lg-6" data-aos="fade-left" data-aos-duration="1000">
                <div class="position-relative mx-auto" style="max-width: 520px;">
                    {{-- Decorative frame / background circle --}}
                    <div class="position-absolute top-50 start-50 translate-middle rounded-circle bg-white shadow-lg"
                         style="width: 95%; height: 95%; z-index: 0; border: 8px solid #E8F5EE;"></div>

                    {{-- Main Photo Card --}}
                    <div class="position-relative z-1 rounded-3xl overflow-hidden shadow-2xl border border-white" style="border-width: 6px !important;">
                        <img src="https://images.unsplash.com/photo-1587654780291-39c9404d746b?auto=format&fit=crop&w=900&q=80"
                             alt="Anak-anak belajar ceria di TK Ade Irma"
                             class="img-fluid w-100 object-fit-cover"
                             style="min-height: 420px; max-height: 480px;">
                    </div>

                    {{-- Floating Badge 1 (Kiri Atas) --}}
                    <div class="position-absolute top-0 start-0 translate-middle-x z-2 d-none d-sm-flex align-items-center gap-2 bg-white p-3 rounded-2xl shadow-lg border border-success border-opacity-10"
                         data-aos="zoom-in" data-aos-delay="400" style="margin-top: 30px;">
                        <div class="rounded-xl d-flex align-items-center justify-content-center bg-sitaka-light text-sitaka-primary" style="width: 44px; height: 44px;">
                            <i class="bi bi-emoji-smile-fill fs-4"></i>
                        </div>
                        <div>
                            <span class="d-block fw-black font-heading text-sitaka-dark fs-6">Belajar Ceria</span>
                            <small class="text-muted" style="font-size: 0.75rem;">Metode Sentra & Bermain</small>
                        </div>
                    </div>

                    {{-- Floating Badge 2 (Kanan Bawah) --}}
                    <div class="position-absolute bottom-0 end-0 translate-middle-x z-2 d-none d-sm-flex align-items-center gap-3 bg-white p-3 rounded-2xl shadow-lg border border-warning border-opacity-20"
                         data-aos="zoom-in" data-aos-delay="600" style="margin-bottom: -20px; margin-right: -40px;">
                        <div class="rounded-xl d-flex align-items-center justify-content-center bg-warning bg-opacity-25 text-warning" style="width: 48px; height: 48px;">
                            <i class="bi bi-award-fill fs-3 text-dark"></i>
                        </div>
                        <div>
                            <span class="d-block fw-black font-heading text-sitaka-dark fs-6">Akreditasi "A"</span>
                            <small class="text-muted" style="font-size: 0.75rem;">Badan Akreditasi Nasional</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- =========================================================================
     2. STATISTICS SECTION
     ========================================================================= --}}
<section class="py-5 bg-white border-bottom border-success border-opacity-10 position-relative z-2" style="margin-top: -30px;">
    <div class="container">
        <div class="row g-4">
            {{-- Stat 1 --}}
            <div class="col-lg-3 col-6" data-aos="fade-up" data-aos-delay="100">
                <div class="card-sitaka p-4 text-center h-100 d-flex flex-column align-items-center justify-content-center">
                    <div class="rounded-2xl bg-sitaka-light text-sitaka-primary d-flex align-items-center justify-content-center mb-3" style="width: 58px; height: 58px;">
                        <i class="bi bi-people-fill fs-3"></i>
                    </div>
                    <h2 class="font-heading fw-black display-6 text-sitaka-dark mb-1">150+</h2>
                    <span class="fw-bold text-sitaka-primary small text-uppercase tracking-wider">Siswa Ceria</span>
                    <small class="text-muted mt-1">Aktif & Berprestasi</small>
                </div>
            </div>

            {{-- Stat 2 --}}
            <div class="col-lg-3 col-6" data-aos="fade-up" data-aos-delay="200">
                <div class="card-sitaka p-4 text-center h-100 d-flex flex-column align-items-center justify-content-center">
                    <div class="rounded-2xl bg-sitaka-light text-sitaka-primary d-flex align-items-center justify-content-center mb-3" style="width: 58px; height: 58px;">
                        <i class="bi bi-person-heart fs-3"></i>
                    </div>
                    <h2 class="font-heading fw-black display-6 text-sitaka-dark mb-1">15</h2>
                    <span class="fw-bold text-sitaka-primary small text-uppercase tracking-wider">Guru & Staf</span>
                    <small class="text-muted mt-1">Sertifikasi & Penuh Kasih</small>
                </div>
            </div>

            {{-- Stat 3 --}}
            <div class="col-lg-3 col-6" data-aos="fade-up" data-aos-delay="300">
                <div class="card-sitaka p-4 text-center h-100 d-flex flex-column align-items-center justify-content-center">
                    <div class="rounded-2xl bg-sitaka-light text-sitaka-primary d-flex align-items-center justify-content-center mb-3" style="width: 58px; height: 58px;">
                        <i class="bi bi-grid-1x2-fill fs-3"></i>
                    </div>
                    <h2 class="font-heading fw-black display-6 text-sitaka-dark mb-1">8+</h2>
                    <span class="fw-bold text-sitaka-primary small text-uppercase tracking-wider">Program Unggulan</span>
                    <small class="text-muted mt-1">Kurikulum Berbasis Karakter</small>
                </div>
            </div>

            {{-- Stat 4 --}}
            <div class="col-lg-3 col-6" data-aos="fade-up" data-aos-delay="400">
                <div class="card-sitaka p-4 text-center h-100 d-flex flex-column align-items-center justify-content-center">
                    <div class="rounded-2xl bg-sitaka-light text-sitaka-primary d-flex align-items-center justify-content-center mb-3" style="width: 58px; height: 58px;">
                        <i class="bi bi-clock-history fs-3"></i>
                    </div>
                    <h2 class="font-heading fw-black display-6 text-sitaka-dark mb-1">10+</h2>
                    <span class="fw-bold text-sitaka-primary small text-uppercase tracking-wider">Tahun Mengabdi</span>
                    <small class="text-muted mt-1">Dipercaya Para Orang Tua</small>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- =========================================================================
     3. WHY CHOOSE US (MENGAPA MEMILIH SIATAKA TK ADE IRMA)
     ========================================================================= --}}
<section class="py-5 py-lg-6 bg-sitaka-mint">
    <div class="container py-4">
        {{-- Section Header --}}
        <div class="text-center mx-auto mb-5" style="max-width: 680px;" data-aos="fade-up">
            <span class="badge-sitaka-light mb-2">
                <i class="bi bi-stars text-warning"></i> Keunggulan Sekolah
            </span>
            <h2 class="font-heading display-6 fw-black text-sitaka-dark mb-3">
                Mengapa Memilih TK Ade Irma?
            </h2>
            <p class="text-sitaka-muted">
                Kami merancang setiap sudut lingkungan dan kurikulum agar setiap anak merasa dihargai, aman, dan bersemangat untuk mengeksplorasi potensi terbaiknya.
            </p>
        </div>

        {{-- 4 Cards Grid --}}
        <div class="row g-4">
            {{-- Card 1 --}}
            <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="100">
                <div class="card-sitaka card-feature p-4 h-100 d-flex flex-column">
                    <div class="rounded-2xl bg-sitaka-light text-sitaka-primary d-flex align-items-center justify-content-center mb-4" style="width: 62px; height: 62px;">
                        <i class="bi bi-mortarboard-fill fs-3"></i>
                    </div>
                    <h4 class="font-heading fs-5 fw-bold text-sitaka-dark mb-2">Pendidikan Berkualitas</h4>
                    <p class="text-sitaka-muted small leading-relaxed mb-0">
                        Pembelajaran dirancang khusus sesuai tahapan perkembangan usia emas anak (golden age) dengan stimulasi holistik.
                    </p>
                </div>
            </div>

            {{-- Card 2 --}}
            <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="200">
                <div class="card-sitaka card-feature p-4 h-100 d-flex flex-column">
                    <div class="rounded-2xl bg-sitaka-light text-sitaka-primary d-flex align-items-center justify-content-center mb-4" style="width: 62px; height: 62px;">
                        <i class="bi bi-heart-pulse-fill fs-3 text-sitaka-primary"></i>
                    </div>
                    <h4 class="font-heading fs-5 fw-bold text-sitaka-dark mb-2">Guru Berpengalaman</h4>
                    <p class="text-sitaka-muted small leading-relaxed mb-0">
                        Didampingi tenaga pendidik profesional, bersertifikasi, penyabar, dan membimbing dengan kehangatan kasih sayang.
                    </p>
                </div>
            </div>

            {{-- Card 3 --}}
            <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="300">
                <div class="card-sitaka card-feature p-4 h-100 d-flex flex-column">
                    <div class="rounded-2xl bg-sitaka-light text-sitaka-primary d-flex align-items-center justify-content-center mb-4" style="width: 62px; height: 62px;">
                        <i class="bi bi-shield-fill-check fs-3"></i>
                    </div>
                    <h4 class="font-heading fs-5 fw-bold text-sitaka-dark mb-2">Lingkungan Aman & Asri</h4>
                    <p class="text-sitaka-muted small leading-relaxed mb-0">
                        Fasilitas indoor dan outdoor yang higienis, ber-AC, diawasi CCTV 24 jam, serta bebas dari potensi bahaya bagi anak.
                    </p>
                </div>
            </div>

            {{-- Card 4 --}}
            <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="400">
                <div class="card-sitaka card-feature p-4 h-100 d-flex flex-column">
                    <div class="rounded-2xl bg-sitaka-light text-sitaka-primary d-flex align-items-center justify-content-center mb-4" style="width: 62px; height: 62px;">
                        <i class="bi bi-controller fs-3 text-sitaka-orange"></i>
                    </div>
                    <h4 class="font-heading fs-5 fw-bold text-sitaka-dark mb-2">Belajar Sambil Bermain</h4>
                    <p class="text-sitaka-muted small leading-relaxed mb-0">
                        Mengembangkan imajinasi, logika, dan motorik anak secara alami lewat aktivitas bermain kreatif dan menyenangkan.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- =========================================================================
     4. PROGRAM PENDIDIKAN
     ========================================================================= --}}
<section id="program" class="py-5 py-lg-6 bg-white">
    <div class="container py-4">
        {{-- Section Header --}}
        <div class="text-center mx-auto mb-5" style="max-width: 680px;" data-aos="fade-up">
            <span class="badge-sitaka-light mb-2">
                <i class="bi bi-book-half text-sitaka-primary"></i> Kurikulum Pilihan
            </span>
            <h2 class="font-heading display-6 fw-black text-sitaka-dark mb-3">
                Program Pendidikan Kami
            </h2>
            <p class="text-sitaka-muted">
                Program terstruktur yang berpusat pada anak (student-centered), mengombinasikan kurikulum nasional dengan metode stimulasi modern.
            </p>
        </div>

        <div class="row g-4">
            {{-- Program 1: TK A --}}
            <div class="col-lg-6" data-aos="fade-up" data-aos-delay="100">
                <div class="card-sitaka p-4 p-md-5 h-100 border-start border-sitaka-primary border-4">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <span class="badge-sitaka-light">Usia 4 – 5 Tahun</span>
                        <div class="rounded-circle bg-sitaka-light d-flex align-items-center justify-content-center" style="width: 44px; height: 44px;">
                            <span class="font-heading fw-black text-sitaka-primary fs-5">01</span>
                        </div>
                    </div>
                    <h3 class="font-heading fs-4 fw-bold text-sitaka-dark mb-3">Program Kelas TK A</h3>
                    <p class="text-sitaka-muted mb-4">
                        Program untuk anak usia awal dengan fokus utama pada adaptasi sosial, kemandirian personal, stimulasi sensori motorik, serta pengenalan lingkungan belajar yang bersahabat.
                    </p>
                    <ul class="list-unstyled d-flex flex-column gap-2 mb-0 small text-sitaka-muted">
                        <li class="d-flex align-items-center gap-2">
                            <i class="bi bi-check-circle-fill text-sitaka-primary"></i> Latihan toilet training & kemandirian makan
                        </li>
                        <li class="d-flex align-items-center gap-2">
                            <i class="bi bi-check-circle-fill text-sitaka-primary"></i> Pengenalan warna, bentuk, alfabet, dan angka dasar
                        </li>
                        <li class="d-flex align-items-center gap-2">
                            <i class="bi bi-check-circle-fill text-sitaka-primary"></i> Keterampilan motorik halus & gerak motorik kasar
                        </li>
                    </ul>
                </div>
            </div>

            {{-- Program 2: TK B --}}
            <div class="col-lg-6" data-aos="fade-up" data-aos-delay="200">
                <div class="card-sitaka p-4 p-md-5 h-100 border-start border-sitaka-primary border-4">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <span class="badge-sitaka-yellow">Usia 5 – 6 Tahun</span>
                        <div class="rounded-circle bg-warning bg-opacity-25 d-flex align-items-center justify-content-center" style="width: 44px; height: 44px;">
                            <span class="font-heading fw-black text-dark fs-5">02</span>
                        </div>
                    </div>
                    <h3 class="font-heading fs-4 fw-bold text-sitaka-dark mb-3">Program Kelas TK B</h3>
                    <p class="text-sitaka-muted mb-4">
                        Program pemantapan dan persiapan mental serta akademis anak menuju jenjang Sekolah Dasar (SD), memperkuat logika berhitung santai, membaca permulaan, dan kepemimpinan.
                    </p>
                    <ul class="list-unstyled d-flex flex-column gap-2 mb-0 small text-sitaka-muted">
                        <li class="d-flex align-items-center gap-2">
                            <i class="bi bi-check-circle-fill text-warning"></i> Pra-membaca, menulis santai, dan berhitung aplikatif
                        </li>
                        <li class="d-flex align-items-center gap-2">
                            <i class="bi bi-check-circle-fill text-warning"></i> Pemecahan masalah sederhana (problem solving)
                        </li>
                        <li class="d-flex align-items-center gap-2">
                            <i class="bi bi-check-circle-fill text-warning"></i> Pembiasaan disiplin dan rasa tanggung jawab
                        </li>
                    </ul>
                </div>
            </div>

            {{-- Program 3: Seni & Kreativitas --}}
            <div class="col-lg-6" data-aos="fade-up" data-aos-delay="300">
                <div class="card-sitaka p-4 p-md-5 h-100 border-start border-sitaka-primary border-4">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <span class="badge-sitaka-orange">Eksplorasi Minat</span>
                        <div class="rounded-circle bg-sitaka-orange bg-opacity-25 d-flex align-items-center justify-content-center" style="width: 44px; height: 44px;">
                            <span class="font-heading fw-black text-sitaka-orange fs-5">03</span>
                        </div>
                    </div>
                    <h3 class="font-heading fs-4 fw-bold text-sitaka-dark mb-3">Seni, Musik & Kreativitas</h3>
                    <p class="text-sitaka-muted mb-4">
                        Mengembangkan imajinasi dan ekspresi emosi anak lewat melukis, seni kolase, alat musik perkusi sederhana, drama peran, serta tarian gerak berirama.
                    </p>
                    <ul class="list-unstyled d-flex flex-column gap-2 mb-0 small text-sitaka-muted">
                        <li class="d-flex align-items-center gap-2">
                            <i class="bi bi-check-circle-fill text-sitaka-orange"></i> Mengasah kepekaan estetika dan kecerdasan musikal
                        </li>
                        <li class="d-flex align-items-center gap-2">
                            <i class="bi bi-check-circle-fill text-sitaka-orange"></i> Wadah percaya diri melalui pentas seni tahunan
                        </li>
                    </ul>
                </div>
            </div>

            {{-- Program 4: Karakter & Budi Pekerti --}}
            <div class="col-lg-6" data-aos="fade-up" data-aos-delay="400">
                <div class="card-sitaka p-4 p-md-5 h-100 border-start border-sitaka-primary border-4">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <span class="badge-sitaka-light">Fondasi Moral</span>
                        <div class="rounded-circle bg-sitaka-light d-flex align-items-center justify-content-center" style="width: 44px; height: 44px;">
                            <span class="font-heading fw-black text-sitaka-primary fs-5">04</span>
                        </div>
                    </div>
                    <h3 class="font-heading fs-4 fw-bold text-sitaka-dark mb-3">Pengembangan Karakter & Akhlak</h3>
                    <p class="text-sitaka-muted mb-4">
                        Membangun sikap mandiri, percaya diri, peduli sesama, budaya 5S (Senyum, Salam, Sapa, Sopan, Santun), serta pembiasaan doa-doa harian sejak dini.
                    </p>
                    <ul class="list-unstyled d-flex flex-column gap-2 mb-0 small text-sitaka-muted">
                        <li class="d-flex align-items-center gap-2">
                            <i class="bi bi-check-circle-fill text-sitaka-primary"></i> Penanaman empati, berbagi makanan & tolong menolong
                        </li>
                        <li class="d-flex align-items-center gap-2">
                            <i class="bi bi-check-circle-fill text-sitaka-primary"></i> Pembinaan moral berbasis nilai agama & budaya luhur
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- =========================================================================
     5. ABOUT SECTION (TENTANG SITAKA TK ADE IRMA)
     ========================================================================= --}}
<section id="tentang" class="py-5 py-lg-6 bg-sitaka-mint position-relative overflow-hidden">
    <div class="blob-decor blob-green top-50 start-0 translate-middle-y" style="width: 400px; height: 400px;"></div>

    <div class="container position-relative z-1 py-4">
        <div class="row align-items-center g-5">
            {{-- Kiri: Foto Sekolah & Siswa --}}
            <div class="col-lg-6" data-aos="fade-right">
                <div class="position-relative">
                    <div class="rounded-3xl overflow-hidden shadow-2xl border border-white" style="border-width: 6px !important;">
                        <img src="https://images.unsplash.com/photo-1509062522246-3755977927d7?auto=format&fit=crop&w=900&q=80"
                             alt="Gedung dan kegiatan belajar TK Ade Irma"
                             class="img-fluid w-100 object-fit-cover" style="min-height: 400px; max-height: 460px;">
                    </div>

                    {{-- Decorative Experience Badge --}}
                    <div class="position-absolute bottom-0 start-0 bg-sitaka-dark text-white p-4 rounded-2xl shadow-xl m-4 d-none d-sm-block"
                         data-aos="zoom-in" data-aos-delay="300" style="max-width: 240px;">
                        <div class="d-flex align-items-center gap-2 mb-1">
                            <i class="bi bi-trophy-fill text-warning fs-4"></i>
                            <span class="fs-4 fw-black font-heading">10+ Tahun</span>
                        </div>
                        <small class="text-white-50 d-block leading-tight">Mendidik ribuan generasi penerus dengan penuh dedikasi</small>
                    </div>
                </div>
            </div>

            {{-- Kanan: Penjelasan Tentang Sekolah --}}
            <div class="col-lg-6" data-aos="fade-left">
                <span class="badge-sitaka-light mb-2">
                    <i class="bi bi-info-circle-fill text-sitaka-primary"></i> Profil Sekolah
                </span>
                <h2 class="font-heading display-6 fw-black text-sitaka-dark mb-3">
                    Mengenal Lebih Dekat <br>
                    <span class="text-sitaka-primary">TK Ade Irma</span>
                </h2>
                <p class="text-sitaka-muted leading-relaxed mb-4">
                    <strong>TK Ade Irma</strong> hadir sebagai rumah kedua yang hangat bagi putra-putri tercinta. Berdiri dengan tekad memberikan fondasi pendidikan karakter yang kokoh, kami mengintegrasikan pembelajaran berbasis aktivitas (activity-based learning) dengan pendekatan kasih sayang.
                </p>

                {{-- Visi & Checklist --}}
                <div class="bg-white p-4 rounded-2xl shadow-sm border border-success border-opacity-10 mb-4">
                    <div class="d-flex align-items-start gap-3 mb-3">
                        <div class="rounded-xl bg-sitaka-light text-sitaka-primary p-2 mt-1">
                            <i class="bi bi-eye-fill fs-5"></i>
                        </div>
                        <div>
                            <h5 class="font-heading fs-6 fw-bold text-sitaka-dark mb-1">Visi Kami</h5>
                            <p class="text-sitaka-muted small mb-0">
                                "Mewujudkan generasi anak usia dini yang beriman, berakhlak mulia, cerdas, kreatif, mandiri, dan mencintai lingkungan."
                            </p>
                        </div>
                    </div>

                    <div class="d-flex align-items-start gap-3">
                        <div class="rounded-xl bg-sitaka-light text-sitaka-primary p-2 mt-1">
                            <i class="bi bi-bullseye fs-5"></i>
                        </div>
                        <div>
                            <h5 class="font-heading fs-6 fw-bold text-sitaka-dark mb-1">Misi Unggulan</h5>
                            <p class="text-sitaka-muted small mb-0">
                                Mengembangkan rasa ingin tahu, melatih kebiasaan hidup bersih sehat, serta membina keterampilan sosial-emosional anak dengan rasio guru ideal 1:10.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="d-flex gap-3">
                    <a href="#guru" class="btn btn-sitaka-primary">
                        <i class="bi bi-people-fill"></i> Temui Dewan Guru Kami
                    </a>
                    <a href="#kontak" class="btn btn-sitaka-outline">
                        <i class="bi bi-geo-alt"></i> Lokasi Kami
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- =========================================================================
     6. GURU & TENAGA PENDIDIK
     ========================================================================= --}}
<section id="guru" class="py-5 py-lg-6 bg-white">
    <div class="container py-4">
        {{-- Section Header --}}
        <div class="text-center mx-auto mb-5" style="max-width: 680px;" data-aos="fade-up">
            <span class="badge-sitaka-light mb-2">
                <i class="bi bi-heart-fill text-danger"></i> Tenaga Pendidik
            </span>
            <h2 class="font-heading display-6 fw-black text-sitaka-dark mb-3">
                Guru & Tenaga Pendidik
            </h2>
            <p class="text-sitaka-muted">
                Didampingi oleh dewan guru yang profesional, penuh kesabaran, berlatar belakang pendidikan anak usia dini (PAUD/PGTK), dan berdedikasi tinggi.
            </p>
        </div>

        {{-- Grid Responsive: Desktop 4, Tablet 2, Mobile 1 --}}
        <div class="row g-4">
            {{-- Guru 1 --}}
            <div class="col-lg-3 col-md-6 col-12" data-aos="fade-up" data-aos-delay="100">
                <div class="card-sitaka overflow-hidden text-center h-100">
                    <div class="position-relative overflow-hidden bg-light" style="height: 260px;">
                        <img src="https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?auto=format&fit=crop&w=600&q=80"
                             alt="Ibu Hj. Siti Rahmawati, S.Pd. - Kepala Sekolah"
                             class="w-100 h-100 object-fit-cover transition duration-300">
                        <span class="position-absolute bottom-0 start-50 translate-middle-x badge bg-sitaka-primary text-white rounded-pill px-3 py-1 mb-2 small shadow-sm">
                            Kepala Sekolah
                        </span>
                    </div>
                    <div class="p-4">
                        <h4 class="font-heading fs-6 fw-bold text-sitaka-dark mb-1">Hj. Siti Rahmawati, S.Pd.</h4>
                        <p class="text-sitaka-primary small fw-semibold mb-2">S1 Pendidikan Guru PAUD</p>
                        <p class="text-muted small mb-0">12 Tahun Pengalaman Membimbing Anak Usia Dini</p>
                    </div>
                </div>
            </div>

            {{-- Guru 2 --}}
            <div class="col-lg-3 col-md-6 col-12" data-aos="fade-up" data-aos-delay="200">
                <div class="card-sitaka overflow-hidden text-center h-100">
                    <div class="position-relative overflow-hidden bg-light" style="height: 260px;">
                        <img src="https://images.unsplash.com/photo-1580894732444-8ecded7900cd?auto=format&fit=crop&w=600&q=80"
                             alt="Ibu Nur Hasanah, S.Psi. - Wali Kelas TK B"
                             class="w-100 h-100 object-fit-cover transition duration-300">
                        <span class="position-absolute bottom-0 start-50 translate-middle-x badge bg-warning text-dark fw-bold rounded-pill px-3 py-1 mb-2 small shadow-sm">
                            Wali Kelas TK B
                        </span>
                    </div>
                    <div class="p-4">
                        <h4 class="font-heading fs-6 fw-bold text-sitaka-dark mb-1">Nur Hasanah, S.Psi.</h4>
                        <p class="text-sitaka-primary small fw-semibold mb-2">S1 Psikologi Perkembangan</p>
                        <p class="text-muted small mb-0">Spesialis Kesiapan Belajar & Emosional Anak</p>
                    </div>
                </div>
            </div>

            {{-- Guru 3 --}}
            <div class="col-lg-3 col-md-6 col-12" data-aos="fade-up" data-aos-delay="300">
                <div class="card-sitaka overflow-hidden text-center h-100">
                    <div class="position-relative overflow-hidden bg-light" style="height: 260px;">
                        <img src="https://images.unsplash.com/photo-1544717305-2782549b5136?auto=format&fit=crop&w=600&q=80"
                             alt="Ibu Dewi Anggraeni, S.Pd. - Wali Kelas TK A"
                             class="w-100 h-100 object-fit-cover transition duration-300">
                        <span class="position-absolute bottom-0 start-50 translate-middle-x badge bg-sitaka-primary text-white rounded-pill px-3 py-1 mb-2 small shadow-sm">
                            Wali Kelas TK A
                        </span>
                    </div>
                    <div class="p-4">
                        <h4 class="font-heading fs-6 fw-bold text-sitaka-dark mb-1">Dewi Anggraeni, S.Pd.</h4>
                        <p class="text-sitaka-primary small fw-semibold mb-2">S1 Pendidikan Anak Usia Dini</p>
                        <p class="text-muted small mb-0">Fokus Pada Stimulasi Sensori & Kreativitas</p>
                    </div>
                </div>
            </div>

            {{-- Guru 4 --}}
            <div class="col-lg-3 col-md-6 col-12" data-aos="fade-up" data-aos-delay="400">
                <div class="card-sitaka overflow-hidden text-center h-100">
                    <div class="position-relative overflow-hidden bg-light" style="height: 260px;">
                        <img src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=600&q=80"
                             alt="Ibu Rina Wahyuni, S.Sn. - Pembina Seni & Kreativitas"
                             class="w-100 h-100 object-fit-cover transition duration-300">
                        <span class="position-absolute bottom-0 start-50 translate-middle-x badge bg-sitaka-orange text-white rounded-pill px-3 py-1 mb-2 small shadow-sm">
                            Guru Seni & Musik
                        </span>
                    </div>
                    <div class="p-4">
                        <h4 class="font-heading fs-6 fw-bold text-sitaka-dark mb-1">Rina Wahyuni, S.Sn.</h4>
                        <p class="text-sitaka-primary small fw-semibold mb-2">S1 Seni Rupa & Musik</p>
                        <p class="text-muted small mb-0">Mengembangkan Talenta & Ekspresi Ceria Anak</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- =========================================================================
     7. FASILITAS SEKOLAH
     ========================================================================= --}}
<section id="fasilitas" class="py-5 py-lg-6 bg-sitaka-mint">
    <div class="container py-4">
        {{-- Section Header --}}
        <div class="text-center mx-auto mb-5" style="max-width: 680px;" data-aos="fade-up">
            <span class="badge-sitaka-light mb-2">
                <i class="bi bi-buildings-fill text-sitaka-primary"></i> Sarana & Prasarana
            </span>
            <h2 class="font-heading display-6 fw-black text-sitaka-dark mb-3">
                Fasilitas Ramah Anak
            </h2>
            <p class="text-sitaka-muted">
                Ruang belajar dan sarana bermain yang dirancang higienis, berstandar keselamatan tinggi, dan merangsang rasa gembira anak setiap hari.
            </p>
        </div>

        <div class="row g-4">
            {{-- Fasilitas 1 --}}
            <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="100">
                <div class="card-sitaka overflow-hidden h-100">
                    <div class="position-relative" style="height: 220px;">
                        <img src="https://images.unsplash.com/photo-1580582932707-520aed937b7b?auto=format&fit=crop&w=700&q=80"
                             alt="Ruang Kelas Tematik Ber-AC" class="w-100 h-100 object-fit-cover">
                        <span class="position-absolute top-0 end-0 bg-white text-sitaka-dark fw-bold rounded-pill px-3 py-1 m-3 small shadow-sm">
                            <i class="bi bi-snow text-primary me-1"></i> Full AC
                        </span>
                    </div>
                    <div class="p-4">
                        <h4 class="font-heading fs-5 fw-bold text-sitaka-dark mb-2">Ruang Kelas Tematik</h4>
                        <p class="text-sitaka-muted small mb-0">
                            Kelas nyaman ber-AC dengan meja kursi ergonomis ramah anak, peredam suara, dan perlengkapan edukasi interaktif.
                        </p>
                    </div>
                </div>
            </div>

            {{-- Fasilitas 2 --}}
            <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="200">
                <div class="card-sitaka overflow-hidden h-100">
                    <div class="position-relative" style="height: 220px;">
                        <img src="https://images.unsplash.com/photo-1564429238817-393be4286b2d?auto=format&fit=crop&w=700&q=80"
                             alt="Playground Outdoor Luas" class="w-100 h-100 object-fit-cover">
                        <span class="position-absolute top-0 end-0 bg-white text-sitaka-dark fw-bold rounded-pill px-3 py-1 m-3 small shadow-sm">
                            <i class="bi bi-shield-check text-success me-1"></i> Rumput Sintetis
                        </span>
                    </div>
                    <div class="p-4">
                        <h4 class="font-heading fs-5 fw-bold text-sitaka-dark mb-2">Playground Luas</h4>
                        <p class="text-sitaka-muted small mb-0">
                            Taman bermain luar ruangan beralas rumput sintetis lembut dengan perosotan, ayunan, dan terowongan edukatif.
                        </p>
                    </div>
                </div>
            </div>

            {{-- Fasilitas 3 --}}
            <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="300">
                <div class="card-sitaka overflow-hidden h-100">
                    <div class="position-relative" style="height: 220px;">
                        <img src="https://images.unsplash.com/photo-1524995997946-a1c2e315a42f?auto=format&fit=crop&w=700&q=80"
                             alt="Perpustakaan Mini & Pojok Baca" class="w-100 h-100 object-fit-cover">
                        <span class="position-absolute top-0 end-0 bg-white text-sitaka-dark fw-bold rounded-pill px-3 py-1 m-3 small shadow-sm">
                            <i class="bi bi-book text-warning me-1"></i> 500+ Buku Anak
                        </span>
                    </div>
                    <div class="p-4">
                        <h4 class="font-heading fs-5 fw-bold text-sitaka-dark mb-2">Pojok Baca & Mini Library</h4>
                        <p class="text-sitaka-muted small mb-0">
                            Ruang membaca dongeng yang santai beralaskan karpet lembut dengan koleksi buku bergambar dan audio book anak.
                        </p>
                    </div>
                </div>
            </div>

            {{-- Fasilitas 4 --}}
            <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="400">
                <div class="card-sitaka overflow-hidden h-100">
                    <div class="position-relative" style="height: 220px;">
                        <img src="https://images.unsplash.com/photo-1519452635265-7b1fbfd1e4e0?auto=format&fit=crop&w=700&q=80"
                             alt="Ruang UKS & Konsultasi Tumbuh Kembang" class="w-100 h-100 object-fit-cover">
                        <span class="position-absolute top-0 end-0 bg-white text-sitaka-dark fw-bold rounded-pill px-3 py-1 m-3 small shadow-sm">
                            <i class="bi bi-heart-pulse text-danger me-1"></i> Tenaga Medis
                        </span>
                    </div>
                    <div class="p-4">
                        <h4 class="font-heading fs-5 fw-bold text-sitaka-dark mb-2">Ruang UKS Ramah Anak</h4>
                        <p class="text-sitaka-muted small mb-0">
                            Fasilitas pertolongan pertama yang higienis, nyaman, dan bekerja sama dengan puskesmas serta dokter anak berkala.
                        </p>
                    </div>
                </div>
            </div>

            {{-- Fasilitas 5 --}}
            <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="500">
                <div class="card-sitaka overflow-hidden h-100">
                    <div class="position-relative" style="height: 220px;">
                        <img src="https://images.unsplash.com/photo-1460518451282-474b15672043?auto=format&fit=crop&w=700&q=80"
                             alt="Ruang Kreativitas & Seni" class="w-100 h-100 object-fit-cover">
                        <span class="position-absolute top-0 end-0 bg-white text-sitaka-dark fw-bold rounded-pill px-3 py-1 m-3 small shadow-sm">
                            <i class="bi bi-palette text-sitaka-orange me-1"></i> Art Studio
                        </span>
                    </div>
                    <div class="p-4">
                        <h4 class="font-heading fs-5 fw-bold text-sitaka-dark mb-2">Ruang Kreativitas & Seni</h4>
                        <p class="text-sitaka-muted small mb-0">
                            Studio prakarya, melukis, eksperimen sains sederhana, dan pengenalan instrumen musik yang bebas dieksplorasi anak.
                        </p>
                    </div>
                </div>
            </div>

            {{-- Fasilitas 6 --}}
            <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="600">
                <div class="card-sitaka overflow-hidden h-100">
                    <div class="position-relative" style="height: 220px;">
                        <img src="https://images.unsplash.com/photo-1585320806297-9794b3e4eeae?auto=format&fit=crop&w=700&q=80"
                             alt="Kebun Edukasi & Area Bermain Pasir" class="w-100 h-100 object-fit-cover">
                        <span class="position-absolute top-0 end-0 bg-white text-sitaka-dark fw-bold rounded-pill px-3 py-1 m-3 small shadow-sm">
                            <i class="bi bi-flower1 text-success me-1"></i> Alam Terbuka
                        </span>
                    </div>
                    <div class="p-4">
                        <h4 class="font-heading fs-5 fw-bold text-sitaka-dark mb-2">Kebun Sains & Area Sensorik</h4>
                        <p class="text-sitaka-muted small mb-0">
                            Zona bercocok tanam mini dan bak pasir kinetik bersih untuk mengasah rasa cinta alam dan stimulasi sensori motorik.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- =========================================================================
     8. GALERI KEGIATAN CERIA (DENGAN VANILLA JS MODAL LIGHTBOX)
     ========================================================================= --}}
<section id="galeri" class="py-5 py-lg-6 bg-white">
    <div class="container py-4">
        {{-- Section Header --}}
        <div class="text-center mx-auto mb-5" style="max-width: 680px;" data-aos="fade-up">
            <span class="badge-sitaka-light mb-2">
                <i class="bi bi-camera-fill text-sitaka-primary"></i> Momen Bahagia
            </span>
            <h2 class="font-heading display-6 fw-black text-sitaka-dark mb-3">
                Galeri Aktivitas Ceria Siswa
            </h2>
            <p class="text-sitaka-muted">
                Intip keceriaan dan tawa buah hati kita dalam ragam aktivitas belajar, bermain, serta pentas kreativitas di TK Ade Irma.
            </p>
        </div>

        {{-- Grid Galeri: Desktop 4, Tablet 2-3, Mobile 2 --}}
        <div class="row g-3 g-md-4">
            {{-- Galeri 1 --}}
            <div class="col-lg-3 col-md-4 col-6" data-aos="zoom-in" data-aos-delay="100">
                <div class="gallery-item gallery-trigger"
                     data-img-src="https://images.unsplash.com/photo-1503454537195-1dcabb73ffb9?auto=format&fit=crop&w=1200&q=80"
                     data-title="Aktivitas Melukis Bebas"
                     data-caption="Siswa TK A mengekspresikan imajinasinya melalui perpaduan warna air ramah anak.">
                    <img src="https://images.unsplash.com/photo-1503454537195-1dcabb73ffb9?auto=format&fit=crop&w=600&q=80" alt="Melukis bersama">
                    <div class="gallery-overlay">
                        <span class="badge bg-warning text-dark small fw-bold mb-1">Kreativitas</span>
                        <h6 class="font-heading fs-6 fw-bold mb-0 text-white">Melukis Bebas</h6>
                    </div>
                </div>
            </div>

            {{-- Galeri 2 --}}
            <div class="col-lg-3 col-md-4 col-6" data-aos="zoom-in" data-aos-delay="200">
                <div class="gallery-item gallery-trigger"
                     data-img-src="https://images.unsplash.com/photo-1577896851231-70ef18881754?auto=format&fit=crop&w=1200&q=80"
                     data-title="Belajar Membaca Ceria"
                     data-caption="Sesi dongeng interaktif bersama Ibu Guru di perpustakaan mini TK Ade Irma.">
                    <img src="https://images.unsplash.com/photo-1577896851231-70ef18881754?auto=format&fit=crop&w=600&q=80" alt="Membaca buku dongeng">
                    <div class="gallery-overlay">
                        <span class="badge bg-sitaka-light text-sitaka-dark small fw-bold mb-1">Literasi</span>
                        <h6 class="font-heading fs-6 fw-bold mb-0 text-white">Mendongeng Ceria</h6>
                    </div>
                </div>
            </div>

            {{-- Galeri 3 --}}
            <div class="col-lg-3 col-md-4 col-6" data-aos="zoom-in" data-aos-delay="300">
                <div class="gallery-item gallery-trigger"
                     data-img-src="https://images.unsplash.com/photo-1544717302-de2939b7ef71?auto=format&fit=crop&w=1200&q=80"
                     data-title="Senam Pagi & Olahraga"
                     data-caption="Kegiatan senam irama ceria setiap Jumat pagi untuk menyehatkan tubuh dan jiwa anak.">
                    <img src="https://images.unsplash.com/photo-1544717302-de2939b7ef71?auto=format&fit=crop&w=600&q=80" alt="Senam pagi siswa">
                    <div class="gallery-overlay">
                        <span class="badge bg-warning text-dark small fw-bold mb-1">Kesehatan</span>
                        <h6 class="font-heading fs-6 fw-bold mb-0 text-white">Senam Ceria Pagi</h6>
                    </div>
                </div>
            </div>

            {{-- Galeri 4 --}}
            <div class="col-lg-3 col-md-4 col-6" data-aos="zoom-in" data-aos-delay="400">
                <div class="gallery-item gallery-trigger"
                     data-img-src="https://images.unsplash.com/photo-1516627145497-ae6968895b74?auto=format&fit=crop&w=1200&q=80"
                     data-title="Pentas Seni & Tari Budaya"
                     data-caption="Penampilan tari tradisional siswa TK B dalam perayaan hari Kartini sekolah.">
                    <img src="https://images.unsplash.com/photo-1516627145497-ae6968895b74?auto=format&fit=crop&w=600&q=80" alt="Pentas seni budaya">
                    <div class="gallery-overlay">
                        <span class="badge bg-sitaka-orange text-white small fw-bold mb-1">Pentas Seni</span>
                        <h6 class="font-heading fs-6 fw-bold mb-0 text-white">Tari Tradisional</h6>
                    </div>
                </div>
            </div>

            {{-- Galeri 5 --}}
            <div class="col-lg-3 col-md-4 col-6" data-aos="zoom-in" data-aos-delay="500">
                <div class="gallery-item gallery-trigger"
                     data-img-src="https://images.unsplash.com/photo-1567057420215-0af14e0404a3?auto=format&fit=crop&w=1200&q=80"
                     data-title="Fun Gardening Class"
                     data-caption="Anak-anak belajar menanam biji bunga matahari dan menyiram tanaman di kebun sains sekolah.">
                    <img src="https://images.unsplash.com/photo-1567057420215-0af14e0404a3?auto=format&fit=crop&w=600&q=80" alt="Berkebun edukatif">
                    <div class="gallery-overlay">
                        <span class="badge bg-sitaka-light text-sitaka-dark small fw-bold mb-1">Cinta Alam</span>
                        <h6 class="font-heading fs-6 fw-bold mb-0 text-white">Fun Gardening</h6>
                    </div>
                </div>
            </div>

            {{-- Galeri 6 --}}
            <div class="col-lg-3 col-md-4 col-6" data-aos="zoom-in" data-aos-delay="600">
                <div class="gallery-item gallery-trigger"
                     data-img-src="https://images.unsplash.com/photo-1588072432836-e10032774350?auto=format&fit=crop&w=1200&q=80"
                     data-title="Bermain Puzzle & Balok"
                     data-caption="Mengasah konsentrasi dan pemikiran spasial lewat permainan konstruksi balok kayu.">
                    <img src="https://images.unsplash.com/photo-1588072432836-e10032774350?auto=format&fit=crop&w=600&q=80" alt="Bermain puzzle">
                    <div class="gallery-overlay">
                        <span class="badge bg-warning text-dark small fw-bold mb-1">Logika</span>
                        <h6 class="font-heading fs-6 fw-bold mb-0 text-white">Bermain Puzzle</h6>
                    </div>
                </div>
            </div>

            {{-- Galeri 7 --}}
            <div class="col-lg-3 col-md-4 col-6" data-aos="zoom-in" data-aos-delay="700">
                <div class="gallery-item gallery-trigger"
                     data-img-src="https://images.unsplash.com/photo-1543269865-cbf427effbad?auto=format&fit=crop&w=1200&q=80"
                     data-title="Field Trip Edukatif"
                     data-caption="Kunjungan tahunan ke museum hewan dan taman mini untuk memperluas wawasan anak.">
                    <img src="https://images.unsplash.com/photo-1543269865-cbf427effbad?auto=format&fit=crop&w=600&q=80" alt="Field trip anak">
                    <div class="gallery-overlay">
                        <span class="badge bg-sitaka-light text-sitaka-dark small fw-bold mb-1">Outing Class</span>
                        <h6 class="font-heading fs-6 fw-bold mb-0 text-white">Field Trip Ceria</h6>
                    </div>
                </div>
            </div>

            {{-- Galeri 8 --}}
            <div class="col-lg-3 col-md-4 col-6" data-aos="zoom-in" data-aos-delay="800">
                <div class="gallery-item gallery-trigger"
                     data-img-src="https://images.unsplash.com/photo-1511632765486-a01980e01a18?auto=format&fit=crop&w=1200&q=80"
                     data-title="Wisuda & Pelepasan Siswa TK B"
                     data-caption="Momen penuh haru dan bangga saat pelepasan siswa melangkah ke jenjang Sekolah Dasar.">
                    <img src="https://images.unsplash.com/photo-1511632765486-a01980e01a18?auto=format&fit=crop&w=600&q=80" alt="Wisuda TK">
                    <div class="gallery-overlay">
                        <span class="badge bg-warning text-dark small fw-bold mb-1">Kelulusan</span>
                        <h6 class="font-heading fs-6 fw-bold mb-0 text-white">Pelepasan Siswa</h6>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- =========================================================================
     9. BERITA & ARTIKEL EDUKASI
     ========================================================================= --}}
<section id="berita" class="py-5 py-lg-6 bg-sitaka-mint">
    <div class="container py-4">
        {{-- Section Header --}}
        <div class="text-center mx-auto mb-5" style="max-width: 680px;" data-aos="fade-up">
            <span class="badge-sitaka-light mb-2">
                <i class="bi bi-newspaper text-sitaka-primary"></i> Warta & Tips Parenting
            </span>
            <h2 class="font-heading display-6 fw-black text-sitaka-dark mb-3">
                Berita & Artikel Terkini
            </h2>
            <p class="text-sitaka-muted">
                Dapatkan kabar terbaru agenda sekolah serta panduan mendampingi tumbuh kembang anak usia prasekolah secara positif.
            </p>
        </div>

        <div class="row g-4">
            {{-- Berita 1 --}}
            <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="100">
                <div class="card-sitaka overflow-hidden h-100 d-flex flex-column">
                    <div class="position-relative overflow-hidden" style="height: 220px;">
                        <img src="https://images.unsplash.com/photo-1502086223501-7ea6ecd79368?auto=format&fit=crop&w=700&q=80"
                             alt="PPDB TK Ade Irma Gelombang 1" class="w-100 h-100 object-fit-cover transition duration-300">
                    </div>
                    <div class="p-4 d-flex flex-column flex-grow-1">
                        <div class="d-flex align-items-center justify-content-between mb-2">
                            <span class="badge-sitaka-light small">Pengumuman</span>
                            <small class="text-muted"><i class="bi bi-calendar3 me-1"></i> 12 Oktober 2026</small>
                        </div>
                        <h4 class="font-heading fs-5 fw-bold text-sitaka-dark mb-2">
                            Penerimaan Peserta Didik Baru (PPDB) 2026/2027 Resmi Dibuka
                        </h4>
                        <p class="text-sitaka-muted small leading-relaxed mb-4 flex-grow-1">
                            TK Ade Irma membuka pendaftaran siswa baru untuk tahun ajaran 2026/2027 dengan kuota terbatas. Nikmati fasilitas beasiswa dan diskon biaya pengembangan gelombang pertama...
                        </p>
                        <a href="#ppdb" class="fw-bold text-sitaka-primary text-decoration-none small d-inline-flex align-items-center gap-1">
                            Baca Selengkapnya <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>

            {{-- Berita 2 --}}
            <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="200">
                <div class="card-sitaka overflow-hidden h-100 d-flex flex-column">
                    <div class="position-relative overflow-hidden" style="height: 220px;">
                        <img src="https://images.unsplash.com/photo-1503454537195-1dcabb73ffb9?auto=format&fit=crop&w=700&q=80"
                             alt="Tips Menumbuhkan Kemandirian Anak" class="w-100 h-100 object-fit-cover transition duration-300">
                    </div>
                    <div class="p-4 d-flex flex-column flex-grow-1">
                        <div class="d-flex align-items-center justify-content-between mb-2">
                            <span class="badge-sitaka-yellow small">Parenting Tips</span>
                            <small class="text-muted"><i class="bi bi-calendar3 me-1"></i> 28 September 2026</small>
                        </div>
                        <h4 class="font-heading fs-5 fw-bold text-sitaka-dark mb-2">
                            5 Cara Mudah Melatih Kemandirian Anak Sebelum Memasuki Usia Sekolah
                        </h4>
                        <p class="text-sitaka-muted small leading-relaxed mb-4 flex-grow-1">
                            Mulai dari kebiasaan merapikan mainan sendiri hingga memakai sepatu tanpa dibantu, simak tips aplikatif bagi Ayah Bunda untuk melatih kemandirian si kecil di rumah...
                        </p>
                        <a href="#" class="fw-bold text-sitaka-primary text-decoration-none small d-inline-flex align-items-center gap-1">
                            Baca Selengkapnya <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>

            {{-- Berita 3 --}}
            <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="300">
                <div class="card-sitaka overflow-hidden h-100 d-flex flex-column">
                    <div class="position-relative overflow-hidden" style="height: 220px;">
                        <img src="https://images.unsplash.com/photo-1472162072942-cd5147eb3902?auto=format&fit=crop&w=700&q=80"
                             alt="Keseruan Fun Cooking Day" class="w-100 h-100 object-fit-cover transition duration-300">
                    </div>
                    <div class="p-4 d-flex flex-column flex-grow-1">
                        <div class="d-flex align-items-center justify-content-between mb-2">
                            <span class="badge-sitaka-orange small">Kegiatan Siswa</span>
                            <small class="text-muted"><i class="bi bi-calendar3 me-1"></i> 15 September 2026</small>
                        </div>
                        <h4 class="font-heading fs-5 fw-bold text-sitaka-dark mb-2">
                            Keseruan "Fun Cooking Day": Belajar Makanan Bergizi Seimbang
                        </h4>
                        <p class="text-sitaka-muted small leading-relaxed mb-4 flex-grow-1">
                            Siswa-siswi TK Ade Irma begitu antusias berkreasi membuat roti sandwich buah bersama guru dan teman-teman, mengenal aneka vitamin dan rasa dengan riang...
                        </p>
                        <a href="#" class="fw-bold text-sitaka-primary text-decoration-none small d-inline-flex align-items-center gap-1">
                            Baca Selengkapnya <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- =========================================================================
     10. CTA & PPDB LANDING SECTION
     ========================================================================= --}}
<section id="ppdb" class="py-5 py-lg-6 bg-white position-relative overflow-hidden">
    <div class="container py-4">
        {{-- Banner Box Kontainer PPDB --}}
        <div class="rounded-3xl p-4 p-md-5 position-relative overflow-hidden shadow-2xl text-white"
             style="background: linear-gradient(135deg, #1F5C43 0%, #2E7D5B 100%);"
             data-aos="zoom-in">

            {{-- Decorative circles --}}
            <div class="position-absolute top-0 end-0 rounded-circle bg-warning opacity-10" style="width: 340px; height: 340px; filter: blur(60px);"></div>
            <div class="position-absolute bottom-0 start-0 rounded-circle bg-success opacity-10" style="width: 300px; height: 300px; filter: blur(60px);"></div>

            <div class="row align-items-center g-4 position-relative z-1">
                <div class="col-lg-8">
                    <span class="badge bg-warning text-dark fw-bold rounded-pill px-3 py-1 mb-3">
                        <i class="bi bi-pencil-fill me-1"></i> PPDB Online 2026/2027
                    </span>
                    <h2 class="font-heading display-6 fw-black text-white mb-3">
                        Pendaftaran Peserta Didik Baru <br>
                        <span class="text-warning">TK Ade Irma Telah Dibuka!</span>
                    </h2>
                    <p class="text-white-50 lead fs-6 fs-md-5 mb-4" style="max-width: 600px;">
                        Mulai perjalanan pendidikan awal buah hati Anda bersama kami. Tempat belajar yang ramah, aman, ceria, dan penuh inspirasi untuk masa depannya.
                    </p>

                    <div class="d-flex flex-wrap gap-3">
                        <a href="{{ route('login') ?? url('/login') }}" class="btn btn-sitaka-yellow btn-lg">
                            <i class="bi bi-pencil-square"></i> Daftar Sekarang Secara Online
                        </a>
                        <a href="https://wa.me/6281234567890?text=Halo%20Admin%20TK%20Ade%20Irma,%20saya%20ingin%20bertanya%20mengenai%20pendaftaran%20PPDB" target="_blank" class="btn btn-sitaka-ghost btn-lg">
                            <i class="bi bi-whatsapp"></i> Tanya Panitia PPDB
                        </a>
                    </div>
                </div>

                {{-- Kolom Kanan: Highlight Alur Ringkas PPDB --}}
                <div class="col-lg-4">
                    <div class="bg-white bg-opacity-10 backdrop-blur rounded-2xl p-4 border border-white border-opacity-20">
                        <h5 class="font-heading fw-bold text-white fs-6 mb-3 d-flex align-items-center gap-2">
                            <i class="bi bi-diagram-3-fill text-warning"></i> 5 Langkah Mudah PPDB:
                        </h5>
                        <ul class="list-unstyled d-flex flex-column gap-2 small text-white-50 mb-0">
                            <li class="d-flex align-items-center gap-2">
                                <span class="badge bg-warning text-dark rounded-circle px-2 py-1 fw-bold">01</span>
                                <span>Buat Akun Orang Tua di Website</span>
                            </li>
                            <li class="d-flex align-items-center gap-2">
                                <span class="badge bg-warning text-dark rounded-circle px-2 py-1 fw-bold">02</span>
                                <span>Isi Formulir Biodata Calon Siswa</span>
                            </li>
                            <li class="d-flex align-items-center gap-2">
                                <span class="badge bg-warning text-dark rounded-circle px-2 py-1 fw-bold">03</span>
                                <span>Unggah Berkas (Akta, KK, Foto)</span>
                            </li>
                            <li class="d-flex align-items-center gap-2">
                                <span class="badge bg-warning text-dark rounded-circle px-2 py-1 fw-bold">04</span>
                                <span>Verifikasi Berkas oleh Panitia</span>
                            </li>
                            <li class="d-flex align-items-center gap-2">
                                <span class="badge bg-warning text-dark rounded-circle px-2 py-1 fw-bold">05</span>
                                <span>Pengumuman Hasil & Registrasi</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection
