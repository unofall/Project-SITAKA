@extends('layouts.public')

@section('title', 'Fasilitas Ramah Anak — TK Ade Irma | SIATAKA')
@section('meta_description', 'Sarana dan prasarana belajar yang higienis, berstandar keselamatan tinggi, dan merangsang rasa gembira anak di TK Ade Irma.')

@section('content')

{{-- =========================================================================
     PAGE HEADER
     ========================================================================= --}}
<section class="py-5 bg-sitaka-mint position-relative overflow-hidden border-bottom border-success border-opacity-10">

    <div class="container position-relative z-1 py-3 py-lg-4 text-center">
        {{-- <nav aria-label="breadcrumb" class="d-inline-block mb-3">
            <ol class="breadcrumb bg-white px-3 py-2 rounded-pill shadow-sm small mb-0">
                <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-decoration-none text-sitaka-primary"><i class="bi bi-house-door-fill me-1"></i>Beranda</a></li>
                <li class="breadcrumb-item active text-muted" aria-current="page">Fasilitas Sekolah</li>
            </ol>
        </nav> --}}
        <span class="d-block badge-sitaka-light mx-auto mb-2" style="width: fit-content;">
            <i class="bi bi-buildings-fill text-sitaka-primary"></i> Sarana & Prasarana
        </span>
        <h1 class="font-heading display-5 fw-black text-sitaka-dark mb-3">
            Lingkungan Belajar yang Nyaman, <br class="d-none d-md-block">
            <span class="text-sitaka-primary">Aman, Bersih & Ramah Anak</span>
        </h1>
        <p class="text-sitaka-muted lead fs-6 mx-auto mb-0" style="max-width: 680px;">
            Setiap fasilitas di TK Ade Irma didesain dengan standar ergonomis anak usia dini, dilengkapi pengaman sudut furnitur, sirkulasi udara optimal, dan sanitasi higienis.
        </p>
    </div>
</section>

{{-- =========================================================================
     STANDAR KESELAMATAN & KEBERSIHAN
     ========================================================================= --}}
<section class="py-4 bg-white border-bottom border-light">
    <div class="container">
        <div class="row g-3 text-center">
            <div class="col-md-3 col-6" data-aos="fade-up" data-aos-delay="100">
                <div class="p-3 rounded-2xl bg-sitaka-mint border border-success border-opacity-10">
                    <i class="bi bi-shield-check text-sitaka-primary fs-3 d-block mb-1"></i>
                    <strong class="text-sitaka-dark small d-block">100% Child-Proof</strong>
                    <span class="text-muted" style="font-size: 0.75rem;">Furnitur berujung tumpul</span>
                </div>
            </div>
            <div class="col-md-3 col-6" data-aos="fade-up" data-aos-delay="200">
                <div class="p-3 rounded-2xl bg-sitaka-mint border border-success border-opacity-10">
                    <i class="bi bi-camera-video-fill text-sitaka-primary fs-3 d-block mb-1"></i>
                    <strong class="text-sitaka-dark small d-block">CCTV 24 Jam</strong>
                    <span class="text-muted" style="font-size: 0.75rem;">Pengawasan area 16 titik</span>
                </div>
            </div>
            <div class="col-md-3 col-6" data-aos="fade-up" data-aos-delay="300">
                <div class="p-3 rounded-2xl bg-sitaka-mint border border-success border-opacity-10">
                    <i class="bi bi-sparkles text-warning fs-3 d-block mb-1"></i>
                    <strong class="text-sitaka-dark small d-block">Disinfeksi Berkala</strong>
                    <span class="text-muted" style="font-size: 0.75rem;">Sterilisasi mainan harian</span>
                </div>
            </div>
            <div class="col-md-3 col-6" data-aos="fade-up" data-aos-delay="400">
                <div class="p-3 rounded-2xl bg-sitaka-mint border border-success border-opacity-10">
                    <i class="bi bi-heart-pulse-fill text-danger fs-3 d-block mb-1"></i>
                    <strong class="text-sitaka-dark small d-block">UKS Siaga & P3K</strong>
                    <span class="text-muted" style="font-size: 0.75rem;">Kerja sama puskesmas resmi</span>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- =========================================================================
     DAFTAR FASILITAS LENGKAP
     ========================================================================= --}}
<section class="py-5 py-lg-6 bg-white">
    <div class="container py-4">
        <div class="row g-4 g-lg-5">
            {{-- Fasilitas 1 --}}
            <div class="col-lg-6" data-aos="fade-up" data-aos-delay="100">
                <div class="card-sitaka overflow-hidden h-100">
                    <div class="position-relative" style="height: 280px;">
                        <img src="https://images.unsplash.com/photo-1580582932707-520aed937b7b?auto=format&fit=crop&w=900&q=80"
                             alt="Ruang Kelas Tematik Ber-AC" class="w-100 h-100 object-fit-cover">
                        <span class="position-absolute top-0 end-0 bg-white text-sitaka-dark fw-bold rounded-pill px-3 py-1 m-3 small shadow-sm">
                            <i class="bi bi-snow text-primary me-1"></i> Full AC & Audio
                        </span>
                    </div>
                    <div class="p-4 p-md-5">
                        <span class="badge-sitaka-light mb-2">Area Pembelajaran Utama</span>
                        <h3 class="font-heading fs-4 fw-bold text-sitaka-dark mb-2">Ruang Kelas Tematik Ber-AC</h3>
                        <p class="text-sitaka-muted small leading-relaxed mb-3">
                            Setiap ruang kelas ditata dengan warna lembut yang menenangkan, lantai berkarpet busa empuk, meja kursi bundar ramah anak, dan papan smart TV interaktif untuk media audio visual bercerita.
                        </p>
                        <div class="d-flex flex-wrap gap-2 small text-muted">
                            <span class="badge bg-light text-dark">Kapasitas Maks. 15 Siswa</span>
                            <span class="badge bg-light text-dark">Peredam Suara</span>
                            <span class="badge bg-light text-dark">Loker Siswa Pribadi</span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Fasilitas 2 --}}
            <div class="col-lg-6" data-aos="fade-up" data-aos-delay="200">
                <div class="card-sitaka overflow-hidden h-100">
                    <div class="position-relative" style="height: 280px;">
                        <img src="https://images.unsplash.com/photo-1564429238817-393be4286b2d?auto=format&fit=crop&w=900&q=80"
                             alt="Playground Outdoor Rumput Sintetis" class="w-100 h-100 object-fit-cover">
                        <span class="position-absolute top-0 end-0 bg-white text-sitaka-dark fw-bold rounded-pill px-3 py-1 m-3 small shadow-sm">
                            <i class="bi bi-shield-check text-success me-1"></i> Rumput Sintetis
                        </span>
                    </div>
                    <div class="p-4 p-md-5">
                        <span class="badge-sitaka-yellow mb-2">Aktivitas Fisik & Motorik</span>
                        <h3 class="font-heading fs-4 fw-bold text-sitaka-dark mb-2">Playground Outdoor & Wahana Aman</h3>
                        <p class="text-sitaka-muted small leading-relaxed mb-3">
                            Area bermain luar ruangan yang luas beralaskan rumput sintetis higienis. Dilengkapi perosotan berundak rendah, ayunan berpelindung sabuk, jembatan goyang mini, dan terowongan edukasi.
                        </p>
                        <div class="d-flex flex-wrap gap-2 small text-muted">
                            <span class="badge bg-light text-dark">Lantai Busa Anti-Benturan</span>
                            <span class="badge bg-light text-dark">Kanopi Peneduh Panas</span>
                            <span class="badge bg-light text-dark">Pengawasan Penuh Guru</span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Fasilitas 3 --}}
            <div class="col-lg-6" data-aos="fade-up" data-aos-delay="300">
                <div class="card-sitaka overflow-hidden h-100">
                    <div class="position-relative" style="height: 280px;">
                        <img src="https://images.unsplash.com/photo-1524995997946-a1c2e315a42f?auto=format&fit=crop&w=900&q=80"
                             alt="Pojok Baca & Mini Library" class="w-100 h-100 object-fit-cover">
                        <span class="position-absolute top-0 end-0 bg-white text-sitaka-dark fw-bold rounded-pill px-3 py-1 m-3 small shadow-sm">
                            <i class="bi bi-book text-warning me-1"></i> 500+ Buku Dongeng
                        </span>
                    </div>
                    <div class="p-4 p-md-5">
                        <span class="badge-sitaka-light mb-2">Literasi Anak Usia Dini</span>
                        <h3 class="font-heading fs-4 fw-bold text-sitaka-dark mb-2">Pojok Baca & Mini Library</h3>
                        <p class="text-sitaka-muted small leading-relaxed mb-3">
                            Perpustakaan mini berkarpet bulu tebal dan bean bag warna-warni yang mengundang anak untuk betah berlama-lama membaca buku dongeng bergambar, pop-up book, dan ensiklopedia anak.
                        </p>
                        <div class="d-flex flex-wrap gap-2 small text-muted">
                            <span class="badge bg-light text-dark">Audio Book Player</span>
                            <span class="badge bg-light text-dark">Boneka Tangan Dongeng</span>
                            <span class="badge bg-light text-dark">Buku Dwibahasa (ID/EN)</span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Fasilitas 4 --}}
            <div class="col-lg-6" data-aos="fade-up" data-aos-delay="400">
                <div class="card-sitaka overflow-hidden h-100">
                    <div class="position-relative" style="height: 280px;">
                        <img src="https://images.unsplash.com/photo-1519452635265-7b1fbfd1e4e0?auto=format&fit=crop&w=900&q=80"
                             alt="Ruang UKS & Tumbuh Kembang" class="w-100 h-100 object-fit-cover">
                        <span class="position-absolute top-0 end-0 bg-white text-sitaka-dark fw-bold rounded-pill px-3 py-1 m-3 small shadow-sm">
                            <i class="bi bi-heart-pulse text-danger me-1"></i> Perawat Siaga
                        </span>
                    </div>
                    <div class="p-4 p-md-5">
                        <span class="badge-sitaka-orange mb-2">Kesehatan & Pertolongan Pertama</span>
                        <h3 class="font-heading fs-4 fw-bold text-sitaka-dark mb-2">Ruang UKS Ramah Anak</h3>
                        <p class="text-sitaka-muted small leading-relaxed mb-3">
                            Tempat tidur istirahat yang bersih, timbangan dan pengukur tinggi badan berkala, obat-obatan standar anak, serta dipantau langsung oleh perawat bersertifikasi P3K anak.
                        </p>
                        <div class="d-flex flex-wrap gap-2 small text-muted">
                            <span class="badge bg-light text-dark">Pemeriksaan Dokter Berkala</span>
                            <span class="badge bg-light text-dark">Kartu Tumbuh Kembang</span>
                            <span class="badge bg-light text-dark">Oksigen & Termometer Digital</span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Fasilitas 5 --}}
            <div class="col-lg-6" data-aos="fade-up" data-aos-delay="500">
                <div class="card-sitaka overflow-hidden h-100">
                    <div class="position-relative" style="height: 280px;">
                        <img src="https://images.unsplash.com/photo-1460518451282-474b15672043?auto=format&fit=crop&w=900&q=80"
                             alt="Studio Kreasi Seni & Musik" class="w-100 h-100 object-fit-cover">
                        <span class="position-absolute top-0 end-0 bg-white text-sitaka-dark fw-bold rounded-pill px-3 py-1 m-3 small shadow-sm">
                            <i class="bi bi-palette text-sitaka-orange me-1"></i> Art & Music
                        </span>
                    </div>
                    <div class="p-4 p-md-5">
                        <span class="badge-sitaka-light mb-2">Eksplorasi Talenta</span>
                        <h3 class="font-heading fs-4 fw-bold text-sitaka-dark mb-2">Studio Kreativitas, Seni & Musik</h3>
                        <p class="text-sitaka-muted small leading-relaxed mb-3">
                            Ruangan khusus untuk menumpahkan imajinasi melukis cat air non-toksik, bermain drum anak, kulintang mini, pianika, dan panggung kecil untuk latihan pentas tari.
                        </p>
                        <div class="d-flex flex-wrap gap-2 small text-muted">
                            <span class="badge bg-light text-dark">Celemek Pelindung Cat</span>
                            <span class="badge bg-light text-dark">Instrumen Musik Perkusi</span>
                            <span class="badge bg-light text-dark">Cermin Tari Dinding</span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Fasilitas 6 --}}
            <div class="col-lg-6" data-aos="fade-up" data-aos-delay="600">
                <div class="card-sitaka overflow-hidden h-100">
                    <div class="position-relative" style="height: 280px;">
                        <img src="https://images.unsplash.com/photo-1585320806297-9794b3e4eeae?auto=format&fit=crop&w=900&q=80"
                             alt="Kebun Sains & Eksplorasi Sensori" class="w-100 h-100 object-fit-cover">
                        <span class="position-absolute top-0 end-0 bg-white text-sitaka-dark fw-bold rounded-pill px-3 py-1 m-3 small shadow-sm">
                            <i class="bi bi-flower1 text-success me-1"></i> Edukasi Alam
                        </span>
                    </div>
                    <div class="p-4 p-md-5">
                        <span class="badge-sitaka-yellow mb-2">Cinta Lingkungan</span>
                        <h3 class="font-heading fs-4 fw-bold text-sitaka-dark mb-2">Kebun Sains & Area Sensorik</h3>
                        <p class="text-sitaka-muted small leading-relaxed mb-3">
                            Petak mini kebun hidroponik dan tanaman sayur ramah anak, ditambah bak pasir kinetik bersih serta jalan setapak bebatuan halus untuk terapi stimulasi sensori telapak kaki.
                        </p>
                        <div class="d-flex flex-wrap gap-2 small text-muted">
                            <span class="badge bg-light text-dark">Eksperimen Menyiram Sayur</span>
                            <span class="badge bg-light text-dark">Pasir Silika Higienis</span>
                            <span class="badge bg-light text-dark">Terapi Sensori Alami</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- =========================================================================
     CTA VISIT SEKOLAH
     ========================================================================= --}}
<section class="py-5 bg-sitaka-mint border-top border-success border-opacity-10 text-center">
    <div class="container py-4">
        <h2 class="font-heading display-6 fw-black text-sitaka-dark mb-3">Ingin Melihat Langsung Fasilitas Kami?</h2>
        <p class="text-sitaka-muted lead fs-6 mx-auto mb-4" style="max-width: 620px;">
            Kami membuka pintu dengan senang hati untuk Ayah Bunda yang ingin melakukan School Tour bersama si kecil.
        </p>
        <div class="d-flex flex-wrap justify-content-center gap-3">
            <a href="{{ route('kontak') }}" class="btn btn-sitaka-primary btn-lg">
                <i class="bi bi-calendar-check"></i> Jadwalkan School Tour
            </a>
            <a href="https://wa.me/6281234567890" target="_blank" class="btn btn-sitaka-outline btn-lg">
                <i class="bi bi-whatsapp"></i> Chat Admin Sekolah
            </a>
        </div>
    </div>
</section>

@endsection
