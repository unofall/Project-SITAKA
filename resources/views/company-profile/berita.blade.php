@extends('layouts.public')

@section('title', 'Berita & Artikel Parenting — TK Ade Irma | SIATAKA')
@section('meta_description', 'Kabar terkini seputar kegiatan sekolah, pengumuman resmi, dan tips parenting mendampingi anak usia prasekolah dari TK Ade Irma.')

@section('content')

{{-- =========================================================================
     PAGE HEADER
     ========================================================================= --}}
<section class="py-5 bg-sitaka-mint position-relative overflow-hidden border-bottom border-success border-opacity-10">
    <div class="container position-relative z-1 py-3 py-lg-4 text-center">
        <span class="d-block badge-sitaka-light mx-auto mb-2" style="width: fit-content;">
            <i class="bi bi-newspaper text-sitaka-primary"></i> Warta & Tips Edukasi
        </span>
        <h1 class="font-heading display-5 fw-black text-sitaka-dark mb-3">
            Kabar Terkini & Inspirasi Parenting, <br class="d-none d-md-block">
            <span class="text-sitaka-primary">Tumbuh Bersama Buah Hati</span>
        </h1>
        <p class="text-sitaka-muted lead fs-6 mx-auto mb-0" style="max-width: 680px;">
            Menyajikan informasi agenda sekolah, pengumuman resmi, serta wawasan praktis bagi Ayah Bunda dalam mendampingi usia emas anak.
        </p>
    </div>
</section>

{{-- =========================================================================
     MAIN NEWS CONTENT + SIDEBAR
     ========================================================================= --}}
<section class="py-5 py-lg-6 bg-white">
    <div class="container py-4">
        {{-- Search & Filters --}}
        <div class="row align-items-center justify-content-between g-3 mb-5" data-aos="fade-up">
            <div class="col-lg-6">
                <div class="d-flex flex-wrap gap-2">
                    <button class="btn btn-sm btn-sitaka-primary px-3 rounded-pill active">Semua</button>
                    <button class="btn btn-sm btn-sitaka-outline px-3 rounded-pill">Pengumuman</button>
                    <button class="btn btn-sm btn-sitaka-outline px-3 rounded-pill">Tips Parenting</button>
                    <button class="btn btn-sm btn-sitaka-outline px-3 rounded-pill">Kegiatan Siswa</button>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="input-group">
                    <span class="input-group-text bg-sitaka-mint border-success border-opacity-25 text-sitaka-primary rounded-start-xl">
                        <i class="bi bi-search"></i>
                    </span>
                    <input type="text" class="form-control border-success border-opacity-25 rounded-end-xl shadow-none py-2" placeholder="Cari judul berita atau artikel...">
                </div>
            </div>
        </div>

        {{-- Featured Article (Artikel Utama) --}}
        <div class="card-sitaka overflow-hidden mb-5 border-success border-opacity-10 shadow-sm" data-aos="fade-up">
            <div class="row g-0 align-items-center">
                <div class="col-lg-6">
                    <div style="height: 360px;">
                        <img src="https://images.unsplash.com/photo-1502086223501-7ea6ecd79368?auto=format&fit=crop&w=1000&q=80"
                             alt="Penerimaan Peserta Didik Baru 2026/2027" class="w-100 h-100 object-fit-cover">
                    </div>
                </div>
                <div class="col-lg-6 p-4 p-md-5">
                    <div class="d-flex align-items-center gap-2 mb-2">
                        <span class="badge bg-warning text-dark fw-bold rounded-pill px-3 py-1 small">Sorotan Utama</span>
                        <span class="badge-sitaka-light small"><i class="bi bi-tag-fill me-1"></i> PPDB Online</span>
                        <small class="text-muted"><i class="bi bi-calendar3 me-1"></i> 12 Oktober 2026</small>
                    </div>
                    <h2 class="font-heading fs-3 fw-bold text-sitaka-dark mb-3">
                        <a href="{{ route('berita.detail', ['slug' => 'ppdb-2026-resmi-dibuka']) }}" class="text-sitaka-dark text-decoration-none hover-primary">
                            Penerimaan Peserta Didik Baru (PPDB) 2026/2027 Resmi Dibuka: Kuota Terbatas Gelombang 1
                        </a>
                    </h2>
                    <p class="text-sitaka-muted small leading-relaxed mb-4">
                        TK Ade Irma secara resmi mengumumkan pembukaan pendaftaran murid baru untuk jenjang TK A dan TK B tahun ajaran 2026/2027. Pada gelombang pertama ini, tersedia beasiswa subsidi biaya pengembangan serta potongan formulir bagi pendaftar awal...
                    </p>
                    <div class="d-flex align-items-center justify-content-between">
                        <div class="d-flex align-items-center gap-2">
                            <div class="rounded-circle bg-sitaka-light text-sitaka-primary d-flex align-items-center justify-content-center" style="width: 36px; height: 36px;">
                                <i class="bi bi-person-fill fs-6"></i>
                            </div>
                            <small class="text-muted fw-semibold">Humas TK Ade Irma</small>
                        </div>
                        <a href="{{ route('berita.detail', ['slug' => 'ppdb-2026-resmi-dibuka']) }}" class="btn btn-sitaka-primary btn-sm">
                            Baca Selengkapnya <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        {{-- Grid Berita Lainnya --}}
        <div class="row g-4">
            {{-- Berita 2 --}}
            <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="100">
                <div class="card-sitaka overflow-hidden h-100 d-flex flex-column">
                    <div class="position-relative" style="height: 220px;">
                        <img src="https://images.unsplash.com/photo-1503454537195-1dcabb73ffb9?auto=format&fit=crop&w=700&q=80"
                             alt="Tips Menumbuhkan Kemandirian Anak" class="w-100 h-100 object-fit-cover transition duration-300">
                    </div>
                    <div class="p-4 d-flex flex-column flex-grow-1">
                        <div class="d-flex align-items-center justify-content-between mb-2">
                            <span class="badge-sitaka-yellow small">Parenting Tips</span>
                            <small class="text-muted"><i class="bi bi-calendar3 me-1"></i> 28 September 2026</small>
                        </div>
                        <h4 class="font-heading fs-5 fw-bold text-sitaka-dark mb-2">
                            <a href="{{ route('berita.detail', ['slug' => 'tips-melatih-kemandirian-anak']) }}" class="text-sitaka-dark text-decoration-none">
                                5 Cara Mudah Melatih Kemandirian Anak Sebelum Masuk Sekolah
                            </a>
                        </h4>
                        <p class="text-sitaka-muted small leading-relaxed mb-4 flex-grow-1">
                            Mulai dari kebiasaan merapikan mainan sendiri hingga memakai sepatu tanpa dibantu, simak tips aplikatif bagi Ayah Bunda untuk melatih kemandirian si kecil di rumah...
                        </p>
                        <a href="{{ route('berita.detail', ['slug' => 'tips-melatih-kemandirian-anak']) }}" class="fw-bold text-sitaka-primary text-decoration-none small d-inline-flex align-items-center gap-1">
                            Baca Selengkapnya <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>

            {{-- Berita 3 --}}
            <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="200">
                <div class="card-sitaka overflow-hidden h-100 d-flex flex-column">
                    <div class="position-relative" style="height: 220px;">
                        <img src="https://images.unsplash.com/photo-1472162072942-cd5147eb3902?auto=format&fit=crop&w=700&q=80"
                             alt="Keseruan Fun Cooking Day" class="w-100 h-100 object-fit-cover transition duration-300">
                    </div>
                    <div class="p-4 d-flex flex-column flex-grow-1">
                        <div class="d-flex align-items-center justify-content-between mb-2">
                            <span class="badge-sitaka-orange small">Kegiatan Siswa</span>
                            <small class="text-muted"><i class="bi bi-calendar3 me-1"></i> 15 September 2026</small>
                        </div>
                        <h4 class="font-heading fs-5 fw-bold text-sitaka-dark mb-2">
                            <a href="{{ route('berita.detail', ['slug' => 'fun-cooking-day-2026']) }}" class="text-sitaka-dark text-decoration-none">
                                Keseruan "Fun Cooking Day": Mengenal Makanan Bergizi Seimbang
                            </a>
                        </h4>
                        <p class="text-sitaka-muted small leading-relaxed mb-4 flex-grow-1">
                            Siswa-siswi TK Ade Irma begitu antusias berkreasi membuat roti lapis buah warna-warni bersama para bunda dan guru, mengasah motorik halus dan nutrisi sehat...
                        </p>
                        <a href="{{ route('berita.detail', ['slug' => 'fun-cooking-day-2026']) }}" class="fw-bold text-sitaka-primary text-decoration-none small d-inline-flex align-items-center gap-1">
                            Baca Selengkapnya <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>

            {{-- Berita 4 --}}
            <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="300">
                <div class="card-sitaka overflow-hidden h-100 d-flex flex-column">
                    <div class="position-relative" style="height: 220px;">
                        <img src="https://images.unsplash.com/photo-1544717305-2782549b5136?auto=format&fit=crop&w=700&q=80"
                             alt="Sosialisasi Kesehatan Gigi" class="w-100 h-100 object-fit-cover transition duration-300">
                    </div>
                    <div class="p-4 d-flex flex-column flex-grow-1">
                        <div class="d-flex align-items-center justify-content-between mb-2">
                            <span class="badge-sitaka-light small">Kesehatan Anak</span>
                            <small class="text-muted"><i class="bi bi-calendar3 me-1"></i> 05 September 2026</small>
                        </div>
                        <h4 class="font-heading fs-5 fw-bold text-sitaka-dark mb-2">
                            <a href="{{ route('berita.detail', ['slug' => 'pemeriksaan-gigi-berkala']) }}" class="text-sitaka-dark text-decoration-none">
                                Pemeriksaan Gigi & Mulut Berkala Bersama Dokter Gigi Puskesmas
                            </a>
                        </h4>
                        <p class="text-sitaka-muted small leading-relaxed mb-4 flex-grow-1">
                            Mendidik kebiasaan sikat gigi yang benar sejak dini lewat simulasi boneka rahang ceria dan pembagian sikat gigi edukatif kepada seluruh siswa...
                        </p>
                        <a href="{{ route('berita.detail', ['slug' => 'pemeriksaan-gigi-berkala']) }}" class="fw-bold text-sitaka-primary text-decoration-none small d-inline-flex align-items-center gap-1">
                            Baca Selengkapnya <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>

            {{-- Berita 5 --}}
            <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="400">
                <div class="card-sitaka overflow-hidden h-100 d-flex flex-column">
                    <div class="position-relative" style="height: 220px;">
                        <img src="https://images.unsplash.com/photo-1516627145497-ae6968895b74?auto=format&fit=crop&w=700&q=80"
                             alt="Peringatan Hari Kartini Ceria" class="w-100 h-100 object-fit-cover transition duration-300">
                    </div>
                    <div class="p-4 d-flex flex-column flex-grow-1">
                        <div class="d-flex align-items-center justify-content-between mb-2">
                            <span class="badge-sitaka-yellow small">Pentas Seni</span>
                            <small class="text-muted"><i class="bi bi-calendar3 me-1"></i> 21 Agustus 2026</small>
                        </div>
                        <h4 class="font-heading fs-5 fw-bold text-sitaka-dark mb-2">
                            <a href="{{ route('berita.detail', ['slug' => 'karnaval-budaya-cilik']) }}" class="text-sitaka-dark text-decoration-none">
                                Karnaval Pakaian Adat & Parade Kebudayaan Nusantara Cilik
                            </a>
                        </h4>
                        <p class="text-sitaka-muted small leading-relaxed mb-4 flex-grow-1">
                            Menumbuhkan rasa bangga terhadap keanekaragaman budaya bangsa sejak usia prasekolah melalui fashion show baju adat sederhana...
                        </p>
                        <a href="{{ route('berita.detail', ['slug' => 'karnaval-budaya-cilik']) }}" class="fw-bold text-sitaka-primary text-decoration-none small d-inline-flex align-items-center gap-1">
                            Baca Selengkapnya <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>

            {{-- Berita 6 --}}
            <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="500">
                <div class="card-sitaka overflow-hidden h-100 d-flex flex-column">
                    <div class="position-relative" style="height: 220px;">
                        <img src="https://images.unsplash.com/photo-1567057420215-0af14e0404a3?auto=format&fit=crop&w=700&q=80"
                             alt="Edukasi Hidroponik Anak" class="w-100 h-100 object-fit-cover transition duration-300">
                    </div>
                    <div class="p-4 d-flex flex-column flex-grow-1">
                        <div class="d-flex align-items-center justify-content-between mb-2">
                            <span class="badge-sitaka-light small">Edukasi Alam</span>
                            <small class="text-muted"><i class="bi bi-calendar3 me-1"></i> 10 Agustus 2026</small>
                        </div>
                        <h4 class="font-heading fs-5 fw-bold text-sitaka-dark mb-2">
                            <a href="{{ route('berita.detail', ['slug' => 'panen-sayur-bayam-mini']) }}" class="text-sitaka-dark text-decoration-none">
                                Panen Raya Sayur Bayam Hidroponik di Kebun Sains Siswa
                            </a>
                        </h4>
                        <p class="text-sitaka-muted small leading-relaxed mb-4 flex-grow-1">
                            Sensasi memetik sayuran hasil rawatan sendiri yang membuat anak-anak yang semula enggan makan sayur menjadi bersemangat mencicipi...
                        </p>
                        <a href="{{ route('berita.detail', ['slug' => 'panen-sayur-bayam-mini']) }}" class="fw-bold text-sitaka-primary text-decoration-none small d-inline-flex align-items-center gap-1">
                            Baca Selengkapnya <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        {{-- Pagination --}}
        <div class="d-flex justify-content-center mt-5" data-aos="fade-up">
            <nav aria-label="Navigasi Halaman Berita">
                <ul class="pagination gap-1">
                    <li class="page-item disabled"><span class="page-link rounded-xl border-0"><i class="bi bi-chevron-left"></i></span></li>
                    <li class="page-item active"><span class="page-link rounded-xl bg-sitaka-primary border-0 text-white">1</span></li>
                    <li class="page-item"><a class="page-link rounded-xl border-0 text-sitaka-dark" href="#">2</a></li>
                    <li class="page-item"><a class="page-link rounded-xl border-0 text-sitaka-dark" href="#">3</a></li>
                    <li class="page-item"><a class="page-link rounded-xl border-0 text-sitaka-dark" href="#"><i class="bi bi-chevron-right"></i></a></li>
                </ul>
            </nav>
        </div>
    </div>
</section>

@endsection
