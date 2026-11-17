@extends('layouts.public')

@section('title', 'Guru & Staf — TK Ade Irma | SIATAKA')
@section('meta_description', 'Dewan Guru dan Tenaga Kependidikan TK Ade Irma. Pendidik bersertifikasi, berdedikasi, dan membimbing dengan kehangatan kasih sayang.')

@section('content')

{{-- =========================================================================
     PAGE HEADER
     ========================================================================= --}}
<section class="py-5 bg-sitaka-mint position-relative overflow-hidden border-bottom border-success border-opacity-10">
    <div class="container position-relative z-1 py-3 py-lg-4 text-center">
        {{-- <nav aria-label="breadcrumb" class="d-inline-block mb-3">
            <ol class="breadcrumb bg-white px-3 py-2 rounded-pill shadow-sm small mb-0">
                <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-decoration-none text-sitaka-primary"><i class="bi bi-house-door-fill me-1"></i>Beranda</a></li>
                <li class="breadcrumb-item active text-muted" aria-current="page">Guru & Staf</li>
            </ol>
        </nav> --}}
        <span class="d-block badge-sitaka-light mx-auto mb-2" style="width: fit-content;">
            <i class="bi bi-person-heart text-danger"></i> Pendidik Penuh Kasih
        </span>
        <h1 class="font-heading display-5 fw-black text-sitaka-dark mb-3">
            Dewan Guru & Tenaga Kependidikan, <br class="d-none d-md-block">
            <span class="text-sitaka-primary">Sahabat Terbaik Tumbuh Kembang Anak</span>
        </h1>
        <p class="text-sitaka-muted lead fs-6 mx-auto mb-0" style="max-width: 680px;">
            Dipandu oleh para pendidik berlatar belakang Pendidikan Guru PAUD (PG-PAUD) dan Psikologi yang bersertifikasi dan berkomitmen tinggi.
        </p>
    </div>
</section>

{{-- =========================================================================
     SAMBUTAN KEPALA SEKOLAH
     ========================================================================= --}}
<section class="py-5 bg-white border-bottom border-light">
    <div class="container py-4">
        <div class="card-sitaka p-4 p-md-5 rounded-3xl bg-sitaka-mint border-success border-opacity-10 shadow-sm" data-aos="fade-up">
            <div class="row align-items-center g-4 g-lg-5">
                <div class="col-lg-4 text-center">
                    <div class="position-relative d-inline-block">
                        <img src="https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?auto=format&fit=crop&w=600&q=80"
                             alt="Ibu Hj. Siti Rahmawati, S.Pd."
                             class="rounded-3xl shadow-lg object-fit-cover border border-white"
                             style="width: 240px; height: 280px; border-width: 6px !important;">
                        <span class="position-absolute bottom-0 start-50 translate-middle-x badge bg-sitaka-dark text-white rounded-pill px-3 py-1.5 shadow-sm small">
                            Kepala Sekolah
                        </span>
                    </div>
                </div>
                <div class="col-lg-8">
                    <span class="badge-sitaka-light mb-2">
                        <i class="bi bi-chat-quote-fill text-sitaka-primary"></i> Sambutan Hangat
                    </span>
                    <h3 class="font-heading fs-4 fw-bold text-sitaka-dark mb-3">
                        "Setiap Anak Memiliki Cahaya dan Bakat Keunikannya Masing-Masing"
                    </h3>
                    <p class="text-sitaka-muted small leading-relaxed mb-3">
                        <em>Assalamu’alaikum Warahmatullahi Wabarakatuh,</em><br>
                        Selamat datang Ayah, Bunda, dan para sahabat pendidikan di TK Ade Irma. Kami percaya bahwa usia prasekolah adalah fase paling fundamental dalam pembentukan karakter, kecerdasan sosial, dan fitrah keingintahuan anak.
                    </p>
                    <p class="text-sitaka-muted small leading-relaxed mb-4">
                        Seluruh dewan guru di TK Ade Irma berikrar bukan hanya bertindak sebagai pengajar, melainkan sebagai fasilitator yang mengasuh dengan kelembutan, mendengarkan celoteh mereka dengan sabar, dan menanamkan nilai-nilai kebaikan yang abadi.
                    </p>
                    <div class="d-flex align-items-center gap-3">
                        <div>
                            <strong class="text-sitaka-dark d-block">Hj. Siti Rahmawati, S.Pd., M.Pd.</strong>
                            <small class="text-sitaka-primary fw-semibold">Kepala Sekolah TK Ade Irma (Masa Khidmat 2020 – Sekarang)</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- =========================================================================
     DAFTAR GURU & STAFF
     ========================================================================= --}}
<section class="py-5 py-lg-6 bg-white">
    <div class="container py-4">
        {{-- Filter Buttons --}}
        <div class="d-flex flex-wrap justify-content-center gap-2 mb-5" data-aos="fade-up">
            <button class="btn btn-sm btn-sitaka-primary px-3 rounded-pill filter-guru-btn active" data-filter="all">Semua Dewan Guru</button>
            <button class="btn btn-sm btn-sitaka-outline px-3 rounded-pill filter-guru-btn" data-filter="tka">Guru Kelas TK A</button>
            <button class="btn btn-sm btn-sitaka-outline px-3 rounded-pill filter-guru-btn" data-filter="tkb">Guru Kelas TK B</button>
            <button class="btn btn-sm btn-sitaka-outline px-3 rounded-pill filter-guru-btn" data-filter="ekskul">Pembina Seni & Ekskul</button>
            <button class="btn btn-sm btn-sitaka-outline px-3 rounded-pill filter-guru-btn" data-filter="staff">Tenaga Kependidikan & Medis</button>
        </div>

        <div class="row g-4" id="guruGrid">
            {{-- Guru 1 --}}
            <div class="col-lg-3 col-md-6 col-12 guru-item" data-category="tka" data-aos="fade-up" data-aos-delay="100">
                <div class="card-sitaka overflow-hidden text-center h-100 d-flex flex-column">
                    <div class="position-relative overflow-hidden bg-light" style="height: 260px;">
                        <img src="https://images.unsplash.com/photo-1544717305-2782549b5136?auto=format&fit=crop&w=600&q=80"
                             alt="Dewi Anggraeni, S.Pd." class="w-100 h-100 object-fit-cover transition duration-300">
                        <span class="position-absolute bottom-0 start-50 translate-middle-x badge bg-sitaka-primary text-white rounded-pill px-3 py-1 mb-2 small shadow-sm">
                            Wali Kelas TK A-1
                        </span>
                    </div>
                    <div class="p-4 d-flex flex-column flex-grow-1">
                        <h4 class="font-heading fs-6 fw-bold text-sitaka-dark mb-1">Dewi Anggraeni, S.Pd.</h4>
                        <p class="text-sitaka-primary small fw-semibold mb-2">S1 PG-PAUD Universitas Negeri</p>
                        <p class="text-muted small mb-3 flex-grow-1">"Mendidik dengan sabar adalah kunci membuka gerbang senyum anak."</p>
                        <span class="badge bg-light text-muted small rounded-pill py-1.5">Pengalaman: 8 Tahun</span>
                    </div>
                </div>
            </div>

            {{-- Guru 2 --}}
            <div class="col-lg-3 col-md-6 col-12 guru-item" data-category="tka" data-aos="fade-up" data-aos-delay="200">
                <div class="card-sitaka overflow-hidden text-center h-100 d-flex flex-column">
                    <div class="position-relative overflow-hidden bg-light" style="height: 260px;">
                        <img src="https://images.unsplash.com/photo-1573497019940-1c28c88b4f3e?auto=format&fit=crop&w=600&q=80"
                             alt="Anisa Fitriani, S.Pd." class="w-100 h-100 object-fit-cover transition duration-300">
                        <span class="position-absolute bottom-0 start-50 translate-middle-x badge bg-sitaka-primary text-white rounded-pill px-3 py-1 mb-2 small shadow-sm">
                            Pendamping TK A-1
                        </span>
                    </div>
                    <div class="p-4 d-flex flex-column flex-grow-1">
                        <h4 class="font-heading fs-6 fw-bold text-sitaka-dark mb-1">Anisa Fitriani, S.Pd.</h4>
                        <p class="text-sitaka-primary small fw-semibold mb-2">S1 Pendidikan Guru Usia Dini</p>
                        <p class="text-muted small mb-3 flex-grow-1">"Bermain adalah pekerjaan utama anak-anak, dampingi dengan riang."</p>
                        <span class="badge bg-light text-muted small rounded-pill py-1.5">Pengalaman: 5 Tahun</span>
                    </div>
                </div>
            </div>

            {{-- Guru 3 --}}
            <div class="col-lg-3 col-md-6 col-12 guru-item" data-category="tkb" data-aos="fade-up" data-aos-delay="300">
                <div class="card-sitaka overflow-hidden text-center h-100 d-flex flex-column">
                    <div class="position-relative overflow-hidden bg-light" style="height: 260px;">
                        <img src="https://images.unsplash.com/photo-1580894732444-8ecded7900cd?auto=format&fit=crop&w=600&q=80"
                             alt="Nur Hasanah, S.Psi." class="w-100 h-100 object-fit-cover transition duration-300">
                        <span class="position-absolute bottom-0 start-50 translate-middle-x badge bg-warning text-dark fw-bold rounded-pill px-3 py-1 mb-2 small shadow-sm">
                            Wali Kelas TK B-1
                        </span>
                    </div>
                    <div class="p-4 d-flex flex-column flex-grow-1">
                        <h4 class="font-heading fs-6 fw-bold text-sitaka-dark mb-1">Nur Hasanah, S.Psi.</h4>
                        <p class="text-sitaka-primary small fw-semibold mb-2">S1 Psikologi Perkembangan Anak</p>
                        <p class="text-muted small mb-3 flex-grow-1">"Kesiapan emosional adalah fondasi terbaik untuk anak melangkah ke SD."</p>
                        <span class="badge bg-light text-muted small rounded-pill py-1.5">Pengalaman: 9 Tahun</span>
                    </div>
                </div>
            </div>

            {{-- Guru 4 --}}
            <div class="col-lg-3 col-md-6 col-12 guru-item" data-category="tkb" data-aos="fade-up" data-aos-delay="400">
                <div class="card-sitaka overflow-hidden text-center h-100 d-flex flex-column">
                    <div class="position-relative overflow-hidden bg-light" style="height: 260px;">
                        <img src="https://images.unsplash.com/photo-1594744803329-e58b31de8bf5?auto=format&fit=crop&w=600&q=80"
                             alt="Maya Kartika, S.Pd." class="w-100 h-100 object-fit-cover transition duration-300">
                        <span class="position-absolute bottom-0 start-50 translate-middle-x badge bg-warning text-dark fw-bold rounded-pill px-3 py-1 mb-2 small shadow-sm">
                            Pendamping TK B-1
                        </span>
                    </div>
                    <div class="p-4 d-flex flex-column flex-grow-1">
                        <h4 class="font-heading fs-6 fw-bold text-sitaka-dark mb-1">Maya Kartika, S.Pd.</h4>
                        <p class="text-sitaka-primary small fw-semibold mb-2">S1 Pendidikan Guru PAUD</p>
                        <p class="text-muted small mb-3 flex-grow-1">"Menumbuhkan kecintaan membaca dimulai dari dongeng penuh kasih."</p>
                        <span class="badge bg-light text-muted small rounded-pill py-1.5">Pengalaman: 6 Tahun</span>
                    </div>
                </div>
            </div>

            {{-- Guru 5 (Ekskul) --}}
            <div class="col-lg-3 col-md-6 col-12 guru-item" data-category="ekskul" data-aos="fade-up" data-aos-delay="500">
                <div class="card-sitaka overflow-hidden text-center h-100 d-flex flex-column">
                    <div class="position-relative overflow-hidden bg-light" style="height: 260px;">
                        <img src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=600&q=80"
                             alt="Rina Wahyuni, S.Sn." class="w-100 h-100 object-fit-cover transition duration-300">
                        <span class="position-absolute bottom-0 start-50 translate-middle-x badge bg-sitaka-orange text-white rounded-pill px-3 py-1 mb-2 small shadow-sm">
                            Guru Seni & Musik
                        </span>
                    </div>
                    <div class="p-4 d-flex flex-column flex-grow-1">
                        <h4 class="font-heading fs-6 fw-bold text-sitaka-dark mb-1">Rina Wahyuni, S.Sn.</h4>
                        <p class="text-sitaka-primary small fw-semibold mb-2">S1 Seni Rupa & Pertunjukan</p>
                        <p class="text-muted small mb-3 flex-grow-1">"Warna dan nada adalah bahasa imajinasi murni seorang anak."</p>
                        <span class="badge bg-light text-muted small rounded-pill py-1.5">Pengalaman: 7 Tahun</span>
                    </div>
                </div>
            </div>

            {{-- Guru 6 (Ekskul Agama/Tahfidz) --}}
            <div class="col-lg-3 col-md-6 col-12 guru-item" data-category="ekskul" data-aos="fade-up" data-aos-delay="600">
                <div class="card-sitaka overflow-hidden text-center h-100 d-flex flex-column">
                    <div class="position-relative overflow-hidden bg-light" style="height: 260px;">
                        <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=600&q=80"
                             alt="Ustadz Ahmad Fauzi, S.Pd.I." class="w-100 h-100 object-fit-cover transition duration-300">
                        <span class="position-absolute bottom-0 start-50 translate-middle-x badge bg-sitaka-light text-sitaka-dark fw-bold rounded-pill px-3 py-1 mb-2 small shadow-sm">
                            Guru PAI & Tahfidz
                        </span>
                    </div>
                    <div class="p-4 d-flex flex-column flex-grow-1">
                        <h4 class="font-heading fs-6 fw-bold text-sitaka-dark mb-1">Ahmad Fauzi, S.Pd.I.</h4>
                        <p class="text-sitaka-primary small fw-semibold mb-2">S1 Pendidikan Agama Islam</p>
                        <p class="text-muted small mb-3 flex-grow-1">"Menyemai bibit kecintaan pada Al-Qur'an sejak usia dini."</p>
                        <span class="badge bg-light text-muted small rounded-pill py-1.5">Pengalaman: 10 Tahun</span>
                    </div>
                </div>
            </div>

            {{-- Guru 7 (Staff Medis) --}}
            <div class="col-lg-3 col-md-6 col-12 guru-item" data-category="staff" data-aos="fade-up" data-aos-delay="700">
                <div class="card-sitaka overflow-hidden text-center h-100 d-flex flex-column">
                    <div class="position-relative overflow-hidden bg-light" style="height: 260px;">
                        <img src="https://images.unsplash.com/photo-1559839734-2b71ea197ec2?auto=format&fit=crop&w=600&q=80"
                             alt="Ns. Sarah Amalia, S.Kep." class="w-100 h-100 object-fit-cover transition duration-300">
                        <span class="position-absolute bottom-0 start-50 translate-middle-x badge bg-danger text-white rounded-pill px-3 py-1 mb-2 small shadow-sm">
                            Tenaga Medis UKS
                        </span>
                    </div>
                    <div class="p-4 d-flex flex-column flex-grow-1">
                        <h4 class="font-heading fs-6 fw-bold text-sitaka-dark mb-1">Ns. Sarah Amalia, S.Kep.</h4>
                        <p class="text-sitaka-primary small fw-semibold mb-2">S1 Keperawatan & P3K Anak</p>
                        <p class="text-muted small mb-3 flex-grow-1">"Kesehatan fisik dan kenyamanan anak adalah prioritas nomor satu kami."</p>
                        <span class="badge bg-light text-muted small rounded-pill py-1.5">Pengalaman: 6 Tahun</span>
                    </div>
                </div>
            </div>

            {{-- Guru 8 (Administrasi & IT) --}}
            <div class="col-lg-3 col-md-6 col-12 guru-item" data-category="staff" data-aos="fade-up" data-aos-delay="800">
                <div class="card-sitaka overflow-hidden text-center h-100 d-flex flex-column">
                    <div class="position-relative overflow-hidden bg-light" style="height: 260px;">
                        <img src="https://images.unsplash.com/photo-1531746020798-e6953c6e8e04?auto=format&fit=crop&w=600&q=80"
                             alt="Bambang Triyono, S.Kom." class="w-100 h-100 object-fit-cover transition duration-300">
                        <span class="position-absolute bottom-0 start-50 translate-middle-x badge bg-sitaka-dark text-white rounded-pill px-3 py-1 mb-2 small shadow-sm">
                            Admin SIATAKA & TU
                        </span>
                    </div>
                    <div class="p-4 d-flex flex-column flex-grow-1">
                        <h4 class="font-heading fs-6 fw-bold text-sitaka-dark mb-1">Bambang Triyono, S.Kom.</h4>
                        <p class="text-sitaka-primary small fw-semibold mb-2">S1 Sistem Informasi</p>
                        <p class="text-muted small mb-3 flex-grow-1">"Pelayanan administrasi sekolah yang cepat, transparan, dan terpercaya."</p>
                        <span class="badge bg-light text-muted small rounded-pill py-1.5">Pengalaman: 5 Tahun</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- =========================================================================
     VANILLA JS FILTER UNTUK GURU
     ========================================================================= --}}
@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const filterBtns = document.querySelectorAll('.filter-guru-btn');
        const guruItems = document.querySelectorAll('.guru-item');

        filterBtns.forEach(btn => {
            btn.addEventListener('click', function () {
                // Update active state
                filterBtns.forEach(b => {
                    b.classList.remove('btn-sitaka-primary', 'active');
                    b.classList.add('btn-sitaka-outline');
                });
                this.classList.remove('btn-sitaka-outline');
                this.classList.add('btn-sitaka-primary', 'active');

                const filterValue = this.getAttribute('data-filter');

                guruItems.forEach(item => {
                    if (filterValue === 'all' || item.getAttribute('data-category') === filterValue) {
                        item.style.display = 'block';
                    } else {
                        item.style.display = 'none';
                    }
                });

                // Refresh AOS position
                AOS.refresh();
            });
        });
    });
</script>
@endpush

@endsection
