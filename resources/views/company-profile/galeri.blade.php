@extends('layouts.public')

@section('title', 'Galeri Ceria — TK Ade Irma | SIATAKA')
@section('meta_description', 'Dokumentasi foto dan video aktivitas belajar, bermain, field trip, dan pentas seni ceria siswa-siswi TK Ade Irma.')

@section('content')

{{-- =========================================================================
     PAGE HEADER
     ========================================================================= --}}
<section class="py-5 bg-sitaka-mint position-relative overflow-hidden border-bottom border-success border-opacity-10">
    <div class="container position-relative z-1 py-3 py-lg-4 text-center">
        <span class="d-block badge-sitaka-light mx-auto mb-2" style="width: fit-content;">
            <i class="bi bi-camera-fill text-sitaka-primary"></i> Momen Penuh Tawa
        </span>
        <h1 class="font-heading display-5 fw-black text-sitaka-dark mb-3">
            Galeri Aktivitas Ceria, <br class="d-none d-md-block">
            <span class="text-sitaka-primary">Setiap Detik Berharga Bagi Buah Hati</span>
        </h1>
        <p class="text-sitaka-muted lead fs-6 mx-auto mb-0" style="max-width: 680px;">
            Kumpulan potret hangat tawa, kerja sama, dan keceriaan buah hati saat mengeksplorasi dunia belajarnya di TK Ade Irma.
        </p>
    </div>
</section>

{{-- =========================================================================
     GALERI FILTER & GRID DENGAN VANILLA JS LIGHTBOX
     ========================================================================= --}}
<section class="py-5 py-lg-6 bg-white">
    <div class="container py-4">
        {{-- Category Filter Pills --}}
        <div class="d-flex flex-wrap justify-content-center gap-2 mb-5" data-aos="fade-up">
            <button class="btn btn-sm btn-sitaka-primary px-3 rounded-pill filter-gallery-btn active" data-filter="all">Semua Foto</button>
            <button class="btn btn-sm btn-sitaka-outline px-3 rounded-pill filter-gallery-btn" data-filter="belajar">Belajar di Sentra</button>
            <button class="btn btn-sm btn-sitaka-outline px-3 rounded-pill filter-gallery-btn" data-filter="outing">Field Trip & Alam</button>
            <button class="btn btn-sm btn-sitaka-outline px-3 rounded-pill filter-gallery-btn" data-filter="seni">Pentas Seni & Tari</button>
            <button class="btn btn-sm btn-sitaka-outline px-3 rounded-pill filter-gallery-btn" data-filter="kegiatan">Perayaan Sekolah</button>
        </div>

        {{-- Gallery Grid --}}
        <div class="row g-3 g-md-4" id="galleryGrid">
            {{-- Foto 1 --}}
            <div class="col-lg-3 col-md-4 col-6 gallery-col" data-category="seni" data-aos="zoom-in" data-aos-delay="100">
                <div class="gallery-item gallery-trigger"
                     data-img-src="https://images.unsplash.com/photo-1503454537195-1dcabb73ffb9?auto=format&fit=crop&w=1200&q=80"
                     data-title="Aktivitas Melukis Bebas"
                     data-caption="Siswa TK A mengekspresikan imajinasinya lewat perpaduan warna air ramah anak di Sentra Seni.">
                    <img src="https://images.unsplash.com/photo-1503454537195-1dcabb73ffb9?auto=format&fit=crop&w=600&q=80" alt="Melukis bersama">
                    <div class="gallery-overlay">
                        <span class="badge bg-warning text-dark small fw-bold mb-1">Sentra Seni</span>
                        <h6 class="font-heading fs-6 fw-bold mb-0 text-white">Melukis Bebas</h6>
                    </div>
                </div>
            </div>

            {{-- Foto 2 --}}
            <div class="col-lg-3 col-md-4 col-6 gallery-col" data-category="belajar" data-aos="zoom-in" data-aos-delay="150">
                <div class="gallery-item gallery-trigger"
                     data-img-src="https://images.unsplash.com/photo-1577896851231-70ef18881754?auto=format&fit=crop&w=1200&q=80"
                     data-title="Mendongeng Interaktif"
                     data-caption="Sesi dongeng fabel moral bersama Ibu Guru di perpustakaan mini TK Ade Irma.">
                    <img src="https://images.unsplash.com/photo-1577896851231-70ef18881754?auto=format&fit=crop&w=600&q=80" alt="Mendongeng buku">
                    <div class="gallery-overlay">
                        <span class="badge bg-sitaka-light text-sitaka-dark small fw-bold mb-1">Literasi</span>
                        <h6 class="font-heading fs-6 fw-bold mb-0 text-white">Dongeng Fabel Ceria</h6>
                    </div>
                </div>
            </div>

            {{-- Foto 3 --}}
            <div class="col-lg-3 col-md-4 col-6 gallery-col" data-category="kegiatan" data-aos="zoom-in" data-aos-delay="200">
                <div class="gallery-item gallery-trigger"
                     data-img-src="https://images.unsplash.com/photo-1544717302-de2939b7ef71?auto=format&fit=crop&w=1200&q=80"
                     data-title="Senam Pagi Anak Ceria"
                     data-caption="Senam irama pagi setiap hari Jumat bersama seluruh siswa dan dewan guru di halaman utama.">
                    <img src="https://images.unsplash.com/photo-1544717302-de2939b7ef71?auto=format&fit=crop&w=600&q=80" alt="Senam pagi">
                    <div class="gallery-overlay">
                        <span class="badge bg-warning text-dark small fw-bold mb-1">Kesehatan</span>
                        <h6 class="font-heading fs-6 fw-bold mb-0 text-white">Senam Ceria Pagi</h6>
                    </div>
                </div>
            </div>

            {{-- Foto 4 --}}
            <div class="col-lg-3 col-md-4 col-6 gallery-col" data-category="seni" data-aos="zoom-in" data-aos-delay="250">
                <div class="gallery-item gallery-trigger"
                     data-img-src="https://images.unsplash.com/photo-1516627145497-ae6968895b74?auto=format&fit=crop&w=1200&q=80"
                     data-title="Pentas Tari Tradisional"
                     data-caption="Penampilan tari kreasi anak nusantara dalam peringatan Hari Kartini dan Budaya Nasional.">
                    <img src="https://images.unsplash.com/photo-1516627145497-ae6968895b74?auto=format&fit=crop&w=600&q=80" alt="Pentas tari tradisional">
                    <div class="gallery-overlay">
                        <span class="badge bg-sitaka-orange text-white small fw-bold mb-1">Pentas Seni</span>
                        <h6 class="font-heading fs-6 fw-bold mb-0 text-white">Tari Tradisional Anak</h6>
                    </div>
                </div>
            </div>

            {{-- Foto 5 --}}
            <div class="col-lg-3 col-md-4 col-6 gallery-col" data-category="outing" data-aos="zoom-in" data-aos-delay="300">
                <div class="gallery-item gallery-trigger"
                     data-img-src="https://images.unsplash.com/photo-1567057420215-0af14e0404a3?auto=format&fit=crop&w=1200&q=80"
                     data-title="Fun Gardening Class"
                     data-caption="Anak-anak belajar menanam biji bunga dan mengenal aneka dedaunan di kebun sains sekolah.">
                    <img src="https://images.unsplash.com/photo-1567057420215-0af14e0404a3?auto=format&fit=crop&w=600&q=80" alt="Berkebun edukatif">
                    <div class="gallery-overlay">
                        <span class="badge bg-sitaka-light text-sitaka-dark small fw-bold mb-1">Edukasi Alam</span>
                        <h6 class="font-heading fs-6 fw-bold mb-0 text-white">Berkebun Ceria</h6>
                    </div>
                </div>
            </div>

            {{-- Foto 6 --}}
            <div class="col-lg-3 col-md-4 col-6 gallery-col" data-category="belajar" data-aos="zoom-in" data-aos-delay="350">
                <div class="gallery-item gallery-trigger"
                     data-img-src="https://images.unsplash.com/photo-1588072432836-e10032774350?auto=format&fit=crop&w=1200&q=80"
                     data-title="Bermain Balok Geometri"
                     data-caption="Mengasah konsentrasi, arsitektur sederhana, dan logika spasial anak di Sentra Balok.">
                    <img src="https://images.unsplash.com/photo-1588072432836-e10032774350?auto=format&fit=crop&w=600&q=80" alt="Bermain puzzle">
                    <div class="gallery-overlay">
                        <span class="badge bg-warning text-dark small fw-bold mb-1">Sentra Balok</span>
                        <h6 class="font-heading fs-6 fw-bold mb-0 text-white">Konstruksi Balok Kayu</h6>
                    </div>
                </div>
            </div>

            {{-- Foto 7 --}}
            <div class="col-lg-3 col-md-4 col-6 gallery-col" data-category="outing" data-aos="zoom-in" data-aos-delay="400">
                <div class="gallery-item gallery-trigger"
                     data-img-src="https://images.unsplash.com/photo-1543269865-cbf427effbad?auto=format&fit=crop&w=1200&q=80"
                     data-title="Field Trip ke Kebun Binatang"
                     data-caption="Pengenalan satwa dan fauna secara langsung saat kegiatan outing class tahunan siswa.">
                    <img src="https://images.unsplash.com/photo-1543269865-cbf427effbad?auto=format&fit=crop&w=600&q=80" alt="Field trip anak">
                    <div class="gallery-overlay">
                        <span class="badge bg-sitaka-light text-sitaka-dark small fw-bold mb-1">Outing Class</span>
                        <h6 class="font-heading fs-6 fw-bold mb-0 text-white">Eksplorasi Fauna</h6>
                    </div>
                </div>
            </div>

            {{-- Foto 8 --}}
            <div class="col-lg-3 col-md-4 col-6 gallery-col" data-category="kegiatan" data-aos="zoom-in" data-aos-delay="450">
                <div class="gallery-item gallery-trigger"
                     data-img-src="https://images.unsplash.com/photo-1511632765486-a01980e01a18?auto=format&fit=crop&w=1200&q=80"
                     data-title="Wisuda & Pelepasan Siswa TK B"
                     data-caption="Momen haru kelulusan siswa TK B sebelum melangkah percaya diri ke jenjang Sekolah Dasar.">
                    <img src="https://images.unsplash.com/photo-1511632765486-a01980e01a18?auto=format&fit=crop&w=600&q=80" alt="Wisuda siswa TK">
                    <div class="gallery-overlay">
                        <span class="badge bg-warning text-dark small fw-bold mb-1">Kelulusan</span>
                        <h6 class="font-heading fs-6 fw-bold mb-0 text-white">Wisuda Angkatan IX</h6>
                    </div>
                </div>
            </div>

            {{-- Foto 9 --}}
            <div class="col-lg-3 col-md-4 col-6 gallery-col" data-category="kegiatan" data-aos="zoom-in" data-aos-delay="500">
                <div class="gallery-item gallery-trigger"
                     data-img-src="https://images.unsplash.com/photo-1472162072942-cd5147eb3902?auto=format&fit=crop&w=1200&q=80"
                     data-title="Fun Cooking Day Bersama"
                     data-caption="Belajar membuat sandwich sayur buah sehat dan mengenalkan adab makan yang baik.">
                    <img src="https://images.unsplash.com/photo-1472162072942-cd5147eb3902?auto=format&fit=crop&w=600&q=80" alt="Fun cooking day">
                    <div class="gallery-overlay">
                        <span class="badge bg-sitaka-orange text-white small fw-bold mb-1">Cooking Class</span>
                        <h6 class="font-heading fs-6 fw-bold mb-0 text-white">Fun Cooking Day</h6>
                    </div>
                </div>
            </div>

            {{-- Foto 10 --}}
            <div class="col-lg-3 col-md-4 col-6 gallery-col" data-category="belajar" data-aos="zoom-in" data-aos-delay="550">
                <div class="gallery-item gallery-trigger"
                     data-img-src="https://images.unsplash.com/photo-1587654780291-39c9404d746b?auto=format&fit=crop&w=1200&q=80"
                     data-title="Sentra Persiapan & Huruf"
                     data-caption="Mengenal bentuk huruf vokal dan angka dengan media kartu bergambar warna-warni.">
                    <img src="https://images.unsplash.com/photo-1587654780291-39c9404d746b?auto=format&fit=crop&w=600&q=80" alt="Belajar huruf">
                    <div class="gallery-overlay">
                        <span class="badge bg-sitaka-light text-sitaka-dark small fw-bold mb-1">Sentra Persiapan</span>
                        <h6 class="font-heading fs-6 fw-bold mb-0 text-white">Pra-Membaca Asyik</h6>
                    </div>
                </div>
            </div>

            {{-- Foto 11 --}}
            <div class="col-lg-3 col-md-4 col-6 gallery-col" data-category="seni" data-aos="zoom-in" data-aos-delay="600">
                <div class="gallery-item gallery-trigger"
                     data-img-src="https://images.unsplash.com/photo-1460518451282-474b15672043?auto=format&fit=crop&w=1200&q=80"
                     data-title="Kreasi Kolase Kertas Origami"
                     data-caption="Melatih koordinasi mata dan jemari tangan anak dalam merobek dan menempel pola kupu-kupu.">
                    <img src="https://images.unsplash.com/photo-1460518451282-474b15672043?auto=format&fit=crop&w=600&q=80" alt="Origami anak">
                    <div class="gallery-overlay">
                        <span class="badge bg-warning text-dark small fw-bold mb-1">Prakarya</span>
                        <h6 class="font-heading fs-6 fw-bold mb-0 text-white">Kolase Origami</h6>
                    </div>
                </div>
            </div>

            {{-- Foto 12 --}}
            <div class="col-lg-3 col-md-4 col-6 gallery-col" data-category="outing" data-aos="zoom-in" data-aos-delay="650">
                <div class="gallery-item gallery-trigger"
                     data-img-src="https://images.unsplash.com/photo-1564429238817-393be4286b2d?auto=format&fit=crop&w=1200&q=80"
                     data-title="Permainan Ketangkasan Outdoor"
                     data-caption="Berlatih keseimbangan melompat lingkaran ban di area rumput sintetis playground sekolah.">
                    <img src="https://images.unsplash.com/photo-1564429238817-393be4286b2d?auto=format&fit=crop&w=600&q=80" alt="Playground anak">
                    <div class="gallery-overlay">
                        <span class="badge bg-sitaka-light text-sitaka-dark small fw-bold mb-1">Playground</span>
                        <h6 class="font-heading fs-6 fw-bold mb-0 text-white">Permainan Ketangkasan</h6>
                    </div>
                </div>
            </div>
        </div>

        {{-- Hint & Notification --}}
        <div class="text-center mt-5">
            <p class="text-muted small">
                <i class="bi bi-info-circle text-sitaka-primary me-1"></i> Klik pada salah satu foto untuk memperbesar tampilan dalam mode Lightbox.
            </p>
        </div>
    </div>
</section>

{{-- =========================================================================
     VANILLA JS GALLERY FILTER
     ========================================================================= --}}
@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const filterBtns = document.querySelectorAll('.filter-gallery-btn');
        const galleryCols = document.querySelectorAll('.gallery-col');

        filterBtns.forEach(btn => {
            btn.addEventListener('click', function () {
                filterBtns.forEach(b => {
                    b.classList.remove('btn-sitaka-primary', 'active');
                    b.classList.add('btn-sitaka-outline');
                });
                this.classList.remove('btn-sitaka-outline');
                this.classList.add('btn-sitaka-primary', 'active');

                const filterValue = this.getAttribute('data-filter');

                galleryCols.forEach(col => {
                    if (filterValue === 'all' || col.getAttribute('data-category') === filterValue) {
                        col.style.display = 'block';
                    } else {
                        col.style.display = 'none';
                    }
                });

                AOS.refresh();
            });
        });
    });
</script>
@endpush

@endsection
