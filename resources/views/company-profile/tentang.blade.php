@extends('layouts.public')

@section('title', 'Tentang Kami — TK Ade Irma | SIATAKA')
@section('meta_description', 'Mengenal lebih dekat TK Ade Irma: Sejarah, Visi, Misi, Filosofi Pendidikan Karakter, dan Akreditasi Sekolah Ramah Anak.')

@section('content')

{{-- =========================================================================
     PAGE HEADER / HERO BANNER
     ========================================================================= --}}
<section class="py-5 bg-sitaka-mint position-relative overflow-hidden border-bottom border-success border-opacity-10">
    <div class="container position-relative z-1 py-3 py-lg-4 text-center">
        {{-- <nav aria-label="breadcrumb" class="d-inline-block mb-3">
            <ol class="breadcrumb bg-white px-3 py-2 rounded-pill shadow-sm small mb-0">
                <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-decoration-none text-sitaka-primary"><i class="bi bi-house-door-fill me-1"></i>Beranda</a></li>
                <li class="breadcrumb-item active text-muted" aria-current="page">Tentang Sekolah</li>
            </ol>
        </nav> --}}
        <span class="d-block badge-sitaka-light mx-auto mb-2" style="width: fit-content;">
            <i class="bi bi-heart-fill text-danger"></i> Profil & Identitas Sekolah
        </span>
        <h1 class="font-heading display-5 fw-black text-sitaka-dark mb-3">
            Membangun Karakter Ceria, <br class="d-none d-md-block">
            <span class="text-sitaka-primary">Masa Depan Berakhlak Mulia</span>
        </h1>
        <p class="text-sitaka-muted lead fs-6 mx-auto mb-0" style="max-width: 680px;">
            Mengenal perjalanan, visi pengabdian, dan komitmen TK Ade Irma dalam mendampingi usia emas buah hati Anda dengan ketulusan dan profesionalitas.
        </p>
    </div>
</section>

{{-- =========================================================================
     SEJARAH & FILOSOFI
     ========================================================================= --}}
<section class="py-5 py-lg-6 bg-white">
    <div class="container py-4">
        <div class="row align-items-center g-5">
            <div class="col-lg-6" data-aos="fade-right">
                <div class="position-relative">
                    <div class="rounded-3xl overflow-hidden shadow-2xl border border-white" style="border-width: 6px !important;">
                        <img src="https://images.unsplash.com/photo-1509062522246-3755977927d7?auto=format&fit=crop&w=900&q=80"
                             alt="Gedung dan suasana belajar TK Ade Irma" class="w-100 object-fit-cover" style="min-height: 420px; max-height: 500px;">
                    </div>
                    <div class="position-absolute bottom-0 end-0 bg-sitaka-dark text-white p-4 rounded-2xl shadow-xl m-4 d-none d-sm-block"
                         data-aos="zoom-in" data-aos-delay="200" style="max-width: 250px;">
                        <div class="d-flex align-items-center gap-2 mb-1">
                            <i class="bi bi-patch-check-fill text-warning fs-3"></i>
                            <span class="font-heading fw-bold fs-5">Akreditasi A</span>
                        </div>
                        <small class="text-white-50 d-block">Peringkat Unggul dari Badan Akreditasi Nasional PAUD</small>
                    </div>
                </div>
            </div>

            <div class="col-lg-6" data-aos="fade-left">
                <span class="badge-sitaka-light mb-2">
                    <i class="bi bi-clock-history text-sitaka-primary"></i> Sejak 2014
                </span>
                <h2 class="font-heading display-6 fw-black text-sitaka-dark mb-3">
                    Sejarah Singkat & Komitmen Kami
                </h2>
                <p class="text-sitaka-muted leading-relaxed mb-3">
                    <strong>Taman Kanak-Kanak (TK) Ade Irma</strong> didirikan dengan semangat mulia untuk memberikan akses pendidikan anak usia dini yang bermutu tinggi, berorientasi nilai moral luhur, dan menyenangkan bagi anak-anak di lingkungan perkotaan.
                </p>
                <p class="text-sitaka-muted leading-relaxed mb-4">
                    Nama <em>Ade Irma</em> menjadi pengingat akan ketulusan, kepolosan, dan perlindungan penuh kasih bagi setiap anak. Di sini, kami meyakini bahwa setiap anak lahir dengan keunikan dan potensi fitrah yang luar biasa. Tugas kami adalah menyiram dan memupuk fitrah tersebut dengan stimulasi yang tepat tanpa merampas hak masa kecil mereka untuk bermain.
                </p>

                <div class="row g-3">
                    <div class="col-sm-6">
                        <div class="p-3 rounded-2xl bg-sitaka-mint border border-success border-opacity-10">
                            <h4 class="font-heading fw-black text-sitaka-primary fs-3 mb-0">1.200+</h4>
                            <span class="fw-bold text-sitaka-dark small">Alumni Sukses di Jenjang SD</span>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="p-3 rounded-2xl bg-sitaka-mint border border-success border-opacity-10">
                            <h4 class="font-heading fw-black text-sitaka-primary fs-3 mb-0">1 : 10</h4>
                            <span class="fw-bold text-sitaka-dark small">Rasio Guru & Murid Terjaga</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- =========================================================================
     VISI, MISI & NILAI UTAMA
     ========================================================================= --}}
<section class="py-5 py-lg-6 bg-sitaka-mint position-relative">
    <div class="container py-4">
        <div class="text-center mx-auto mb-5" style="max-width: 680px;" data-aos="fade-up">
            <span class="badge-sitaka-light mb-2">
                <i class="bi bi-compass-fill text-sitaka-primary"></i> Kompas Pengabdian
            </span>
            <h2 class="font-heading display-6 fw-black text-sitaka-dark mb-3">
                Visi, Misi & 5 Nilai Utama
            </h2>
            <p class="text-sitaka-muted">
                Prinsip dasar yang menuntun para pendidik dan manajemen dalam menyelenggarakan kegiatan belajar-mengajar harian.
            </p>
        </div>

        <div class="row g-4 mb-5">
            {{-- Visi --}}
            <div class="col-lg-6" data-aos="fade-up" data-aos-delay="100">
                <div class="card-sitaka p-4 p-md-5 h-100 bg-white">
                    <div class="rounded-2xl bg-sitaka-light text-sitaka-primary d-inline-flex align-items-center justify-content-center p-3 mb-3">
                        <i class="bi bi-eye-fill fs-3"></i>
                    </div>
                    <h3 class="font-heading fs-4 fw-bold text-sitaka-dark mb-3">Visi Sekolah</h3>
                    <p class="text-sitaka-muted lead fs-6 fst-italic mb-0 leading-relaxed border-start border-sitaka-primary border-4 ps-3">
                        "Terwujudnya generasi anak usia dini yang beriman dan bertakwa, berkarakter mulia, cerdas, kreatif, mandiri, peduli lingkungan, serta bahagia dalam belajar."
                    </p>
                </div>
            </div>

            {{-- Misi --}}
            <div class="col-lg-6" data-aos="fade-up" data-aos-delay="200">
                <div class="card-sitaka p-4 p-md-5 h-100 bg-white">
                    <div class="rounded-2xl bg-sitaka-light text-sitaka-primary d-inline-flex align-items-center justify-content-center p-3 mb-3">
                        <i class="bi bi-bullseye fs-3"></i>
                    </div>
                    <h3 class="font-heading fs-4 fw-bold text-sitaka-dark mb-3">Misi Sekolah</h3>
                    <ul class="list-unstyled d-flex flex-column gap-2 text-sitaka-muted small mb-0">
                        <li class="d-flex align-items-start gap-2">
                            <i class="bi bi-check-circle-fill text-sitaka-primary mt-1"></i>
                            <span>Menanamkan nilai-nilai keagamaan, akhlak karimah, dan pembiasaan ibadah sehari-hari sejak usia dini.</span>
                        </li>
                        <li class="d-flex align-items-start gap-2">
                            <i class="bi bi-check-circle-fill text-sitaka-primary mt-1"></i>
                            <span>Menyelenggarakan pembelajaran aktif, inovatif, dan berpusat pada minat serta bakat anak (learning through play).</span>
                        </li>
                        <li class="d-flex align-items-start gap-2">
                            <i class="bi bi-check-circle-fill text-sitaka-primary mt-1"></i>
                            <span>Membina kemandirian, kepercayaan diri, kedisiplinan, dan kemampuan sosialisasi anak secara sehat.</span>
                        </li>
                        <li class="d-flex align-items-start gap-2">
                            <i class="bi bi-check-circle-fill text-sitaka-primary mt-1"></i>
                            <span>Membangun kolaborasi yang erat dan transparan antara pihak sekolah dan orang tua murid melalui SIATAKA.</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        {{-- 5 Nilai Utama --}}
        <h4 class="font-heading fs-5 fw-bold text-center text-sitaka-dark mb-4">5 Pilar Karakter TK Ade Irma</h4>
        <div class="row g-3">
            <div class="col-lg col-md-4 col-6" data-aos="zoom-in" data-aos-delay="100">
                <div class="card-sitaka p-3 text-center h-100 bg-white">
                    <div class="rounded-circle bg-sitaka-light text-sitaka-primary mx-auto d-flex align-items-center justify-content-center mb-2" style="width: 50px; height: 50px;">
                        <i class="bi bi-heart-pulse-fill fs-5"></i>
                    </div>
                    <h6 class="font-heading fw-bold text-sitaka-dark mb-1 fs-6">Kasih Sayang</h6>
                    <small class="text-muted" style="font-size: 0.75rem;">Mendidik tanpa kekerasan & penuh empati</small>
                </div>
            </div>
            <div class="col-lg col-md-4 col-6" data-aos="zoom-in" data-aos-delay="200">
                <div class="card-sitaka p-3 text-center h-100 bg-white">
                    <div class="rounded-circle bg-warning bg-opacity-25 text-warning mx-auto d-flex align-items-center justify-content-center mb-2" style="width: 50px; height: 50px;">
                        <i class="bi bi-person-arms-up fs-5 text-dark"></i>
                    </div>
                    <h6 class="font-heading fw-bold text-sitaka-dark mb-1 fs-6">Kemandirian</h6>
                    <small class="text-muted" style="font-size: 0.75rem;">Mampu merawat diri & bertanggung jawab</small>
                </div>
            </div>
            <div class="col-lg col-md-4 col-6" data-aos="zoom-in" data-aos-delay="300">
                <div class="card-sitaka p-3 text-center h-100 bg-white">
                    <div class="rounded-circle bg-sitaka-light text-sitaka-primary mx-auto d-flex align-items-center justify-content-center mb-2" style="width: 50px; height: 50px;">
                        <i class="bi bi-lightbulb-fill fs-5"></i>
                    </div>
                    <h6 class="font-heading fw-bold text-sitaka-dark mb-1 fs-6">Kreativitas</h6>
                    <small class="text-muted" style="font-size: 0.75rem;">Bebas berekspresi & kaya imajinasi</small>
                </div>
            </div>
            <div class="col-lg col-md-4 col-6" data-aos="zoom-in" data-aos-delay="400">
                <div class="card-sitaka p-3 text-center h-100 bg-white">
                    <div class="rounded-circle bg-sitaka-orange bg-opacity-25 text-sitaka-orange mx-auto d-flex align-items-center justify-content-center mb-2" style="width: 50px; height: 50px;">
                        <i class="bi bi-shield-check fs-5"></i>
                    </div>
                    <h6 class="font-heading fw-bold text-sitaka-dark mb-1 fs-6">Kejujuran</h6>
                    <small class="text-muted" style="font-size: 0.75rem;">Berani berkata benar & berintegritas</small>
                </div>
            </div>
            <div class="col-lg col-md-4 col-6" data-aos="zoom-in" data-aos-delay="500">
                <div class="card-sitaka p-3 text-center h-100 bg-white">
                    <div class="rounded-circle bg-sitaka-light text-sitaka-primary mx-auto d-flex align-items-center justify-content-center mb-2" style="width: 50px; height: 50px;">
                        <i class="bi bi-people-fill fs-5"></i>
                    </div>
                    <h6 class="font-heading fw-bold text-sitaka-dark mb-1 fs-6">Kebersamaan</h6>
                    <small class="text-muted" style="font-size: 0.75rem;">Toleransi, berbagi & peduli sesama</small>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- =========================================================================
     LEGALITAS & AKREDITASI
     ========================================================================= --}}
<section class="py-5 py-lg-6 bg-white">
    <div class="container py-4">
        <div class="card-sitaka p-4 p-md-5 rounded-3xl border-success border-opacity-10 shadow-sm">
            <div class="row align-items-center g-4">
                <div class="col-lg-3 text-center text-lg-start">
                    <div class="rounded-2xl bg-sitaka-light text-sitaka-primary p-4 d-inline-block text-center shadow-sm">
                        <i class="bi bi-patch-check-fill display-3 text-sitaka-primary"></i>
                        <h5 class="font-heading fw-black mt-2 mb-0">TERAKREDITASI "A"</h5>
                        <small class="text-muted">BAN PAUD & PNF</small>
                    </div>
                </div>
                <div class="col-lg-9">
                    <h3 class="font-heading fs-4 fw-bold text-sitaka-dark mb-2">Legalitas & Identitas Resmi Sekolah</h3>
                    <p class="text-sitaka-muted small leading-relaxed mb-4">
                        TK Ade Irma beroperasi di bawah naungan Yayasan Pendidikan Ade Irma Suryani dan terdaftar secara resmi di Kementerian Pendidikan Dasar dan Menengah Republik Indonesia dengan data pokok pendidikan (Dapodik) terverifikasi.
                    </p>
                    <div class="row g-3 small">
                        <div class="col-sm-4">
                            <span class="text-muted d-block">Nomor Pokok Sekolah Nasional:</span>
                            <strong class="text-sitaka-dark fs-6">NPSN: 20108921</strong>
                        </div>
                        <div class="col-sm-4">
                            <span class="text-muted d-block">SK Izin Operasional:</span>
                            <strong class="text-sitaka-dark fs-6">421.1/182-Disdik/2014</strong>
                        </div>
                        <div class="col-sm-4">
                            <span class="text-muted d-block">Status Akreditasi:</span>
                            <strong class="text-success fs-6">A (Unggul) — Berlaku s.d 2028</strong>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- =========================================================================
     CTA SECTION
     ========================================================================= --}}
<section class="py-5 bg-sitaka-dark text-white text-center position-relative overflow-hidden">
    <div class="container position-relative z-1 py-4">
        <h2 class="font-heading display-6 fw-black text-white mb-3">Tertarik Menjadi Bagian dari Keluarga TK Ade Irma?</h2>
        <p class="text-white-50 lead fs-6 mx-auto mb-4" style="max-width: 620px;">
            Daftarkan putra-putri tercinta atau jadwalkan kunjungan langsung (School Tour) untuk melihat fasilitas kami.
        </p>
        <div class="d-flex flex-wrap justify-content-center gap-3">
            <a href="{{ route('ppdb.info') }}" class="btn btn-sitaka-yellow btn-lg">
                <i class="bi bi-pencil-square"></i> Informasi PPDB 2026/2027
            </a>
            <a href="{{ route('kontak') }}" class="btn btn-sitaka-ghost btn-lg">
                <i class="bi bi-geo-alt"></i> Jadwalkan Kunjungan Sekolah
            </a>
        </div>
    </div>
</section>

@endsection
