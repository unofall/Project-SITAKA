@extends('layouts.public')

@section('title', 'Program Pendidikan — TK Ade Irma | SIATAKA')
@section('meta_description', 'Program pendidikan, kurikulum berbasis sentra, dan kegiatan ekstrakurikuler unggulan di TK Ade Irma untuk tumbuh kembang optimal anak usia dini.')

@section('content')

{{-- =========================================================================
     PAGE HEADER
     ========================================================================= --}}
<section class="py-5 bg-sitaka-mint position-relative overflow-hidden border-bottom border-success border-opacity-10">
    <div class="container position-relative z-1 py-3 py-lg-4 text-center">
        {{-- <nav aria-label="breadcrumb" class="d-inline-block mb-3">
            <ol class="breadcrumb bg-white px-3 py-2 rounded-pill shadow-sm small mb-0">
                <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-decoration-none text-sitaka-primary"><i class="bi bi-house-door-fill me-1"></i>Beranda</a></li>
                <li class="breadcrumb-item active text-muted" aria-current="page">Program Pendidikan</li>
            </ol>
        </nav> --}}
        <span class="d-block badge-sitaka-light mx-auto mb-2" style="width: fit-content;">
            <i class="bi bi-book-half text-sitaka-primary"></i> Kurikulum Sentra & Holistik
        </span>
        <h1 class="font-heading display-5 fw-black text-sitaka-dark mb-3">
            Program Belajar Ceria, <br class="d-none d-md-block">
            <span class="text-sitaka-primary">Stimulasi Menyenangkan untuk Buah Hati</span>
        </h1>
        <p class="text-sitaka-muted lead fs-6 mx-auto mb-0" style="max-width: 680px;">
            Kurikulum terpadu yang memadukan Kurikulum Merdeka PAUD dengan pendekatan Metode Sentra (BCCT) untuk mengasah kecerdasan jamak (Multiple Intelligences) anak.
        </p>
    </div>
</section>

{{-- =========================================================================
     PROGRAM REGULER (TK A & TK B)
     ========================================================================= --}}
<section class="py-5 py-lg-6 bg-white">
    <div class="container py-4">
        <div class="text-center mx-auto mb-5" style="max-width: 680px;" data-aos="fade-up">
            <span class="badge-sitaka-light mb-2">
                <i class="bi bi-award-fill text-warning"></i> Jenjang Pendidikan
            </span>
            <h2 class="font-heading display-6 fw-black text-sitaka-dark mb-3">
                Kelas Reguler TK Ade Irma
            </h2>
            <p class="text-sitaka-muted">
                Dua tingkatan kelas yang dirancang spesifik dengan target capaian perkembangan kognitif, afektif, dan psikomotorik yang terukur.
            </p>
        </div>

        <div class="row g-4 g-lg-5">
            {{-- Kelas TK A --}}
            <div class="col-lg-6" data-aos="fade-up" data-aos-delay="100">
                <div class="card-sitaka p-4 p-md-5 h-100 border-start border-sitaka-primary border-4 d-flex flex-column">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <span class="badge-sitaka-light fs-6">Usia 4 – 5 Tahun</span>
                        <div class="rounded-circle bg-sitaka-light text-sitaka-primary d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                            <span class="font-heading fw-black fs-5">A</span>
                        </div>
                    </div>
                    <h3 class="font-heading fs-4 fw-bold text-sitaka-dark mb-2">Program Kelas TK A (Kelompok A)</h3>
                    <p class="text-sitaka-muted small leading-relaxed mb-4">
                        Fokus pada adaptasi sosial anak, kemandirian dasar, pembiasaan tata krama, serta stimulasi sensori motorik awal melalui eksplorasi lingkungan yang menyenangkan.
                    </p>

                    <h6 class="font-heading fw-bold text-sitaka-dark fs-6 mb-3">Fokus Pembelajaran:</h6>
                    <ul class="list-unstyled d-flex flex-column gap-2.5 small text-sitaka-muted mb-4 flex-grow-1">
                        <li class="d-flex align-items-start gap-2">
                            <i class="bi bi-check-circle-fill text-sitaka-primary mt-1"></i>
                            <span><strong>Kemandirian Personal:</strong> Toilet training, melepas/memakai sepatu dan tas sendiri, merapikan mainan.</span>
                        </li>
                        <li class="d-flex align-items-start gap-2">
                            <i class="bi bi-check-circle-fill text-sitaka-primary mt-1"></i>
                            <span><strong>Stimulasi Motorik:</strong> Menggunting pola dasar, meronce, meremas playdough, melompat satu kaki.</span>
                        </li>
                        <li class="d-flex align-items-start gap-2">
                            <i class="bi bi-check-circle-fill text-sitaka-primary mt-1"></i>
                            <span><strong>Pra-Literasi & Numerasi:</strong> Pengenalan warna primer/sekunder, bunyi huruf vokal, dan membilang 1–10.</span>
                        </li>
                        <li class="d-flex align-items-start gap-2">
                            <i class="bi bi-check-circle-fill text-sitaka-primary mt-1"></i>
                            <span><strong>Sosialisasi:</strong> Belajar berbagi, mengantre giliran, dan mengekspresikan emosi dengan tenang.</span>
                        </li>
                    </ul>

                    <div class="pt-3 border-top border-light d-flex justify-content-between align-items-center">
                        <span class="text-muted small"><i class="bi bi-clock me-1"></i> 08.00 – 11.00 WIB</span>
                        <span class="badge bg-success bg-opacity-10 text-success fw-bold px-3 py-1 rounded-pill">Senin – Jumat</span>
                    </div>
                </div>
            </div>

            {{-- Kelas TK B --}}
            <div class="col-lg-6" data-aos="fade-up" data-aos-delay="200">
                <div class="card-sitaka p-4 p-md-5 h-100 border-start border-warning border-4 d-flex flex-column">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <span class="badge-sitaka-yellow fs-6">Usia 5 – 6 Tahun</span>
                        <div class="rounded-circle bg-warning bg-opacity-25 text-dark d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                            <span class="font-heading fw-black fs-5">B</span>
                        </div>
                    </div>
                    <h3 class="font-heading fs-4 fw-bold text-sitaka-dark mb-2">Program Kelas TK B (Kelompok B)</h3>
                    <p class="text-sitaka-muted small leading-relaxed mb-4">
                        Program pemantapan mental, karakter, dan kecakapan fondasi calistung santai berbasis konteks nyata untuk kesiapan memasuki jenjang Sekolah Dasar (SD).
                    </p>

                    <h6 class="font-heading fw-bold text-sitaka-dark fs-6 mb-3">Fokus Pembelajaran:</h6>
                    <ul class="list-unstyled d-flex flex-column gap-2.5 small text-sitaka-muted mb-4 flex-grow-1">
                        <li class="d-flex align-items-start gap-2">
                            <i class="bi bi-check-circle-fill text-warning mt-1"></i>
                            <span><strong>Kesiapan Membaca & Menulis:</strong> Mengenal kata bergambar, menulis nama sendiri, dan menyimak cerita panjang.</span>
                        </li>
                        <li class="d-flex align-items-start gap-2">
                            <i class="bi bi-check-circle-fill text-warning mt-1"></i>
                            <span><strong>Logika & Matematika Konseptual:</strong> Penjumlahan/pengurangan sederhana dengan benda nyata, pola bentuk, waktu.</span>
                        </li>
                        <li class="d-flex align-items-start gap-2">
                            <i class="bi bi-check-circle-fill text-warning mt-1"></i>
                            <span><strong>Kepemimpinan & Tanggung Jawab:</strong> Menjadi ketua baris kelas, merawat kebun mini kelas, menyelesaikan tugas mandiri.</span>
                        </li>
                        <li class="d-flex align-items-start gap-2">
                            <i class="bi bi-check-circle-fill text-warning mt-1"></i>
                            <span><strong>Pendidikan Budi Pekerti:</strong> Hafalan surat pendek, doa harian, dan pemahaman adab sopan santun.</span>
                        </li>
                    </ul>

                    <div class="pt-3 border-top border-light d-flex justify-content-between align-items-center">
                        <span class="text-muted small"><i class="bi bi-clock me-1"></i> 08.00 – 11.30 WIB</span>
                        <span class="badge bg-warning bg-opacity-25 text-dark fw-bold px-3 py-1 rounded-pill">Senin – Jumat</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- =========================================================================
     METODE SENTRA (BCCT)
     ========================================================================= --}}
<section class="py-5 py-lg-6 bg-sitaka-mint">
    <div class="container py-4">
        <div class="text-center mx-auto mb-5" style="max-width: 680px;" data-aos="fade-up">
            <span class="badge-sitaka-light mb-2">
                <i class="bi bi-grid-3x3-gap-fill text-sitaka-primary"></i> Pendekatan Pedagogik
            </span>
            <h2 class="font-heading display-6 fw-black text-sitaka-dark mb-3">
                5 Sentra Pembelajaran Tematik
            </h2>
            <p class="text-sitaka-muted">
                Siswa belajar berpindah sentra sesuai tema mingguan untuk merangsang berbagai aspek kecerdasan anak secara seimbang.
            </p>
        </div>

        <div class="row g-4">
            {{-- Sentra 1 --}}
            <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="100">
                <div class="card-sitaka p-4 h-100 bg-white">
                    <div class="rounded-2xl bg-sitaka-light text-sitaka-primary p-3 d-inline-flex mb-3">
                        <i class="bi bi-box fs-3"></i>
                    </div>
                    <h4 class="font-heading fs-5 fw-bold text-sitaka-dark mb-2">Sentra Balok & Konstruksi</h4>
                    <p class="text-sitaka-muted small leading-relaxed mb-0">
                        Mengasah pemikiran spasial, arsitektur sederhana, keseimbangan, konsep geometri, dan kerjasama tim lewat ratusan balok kayu presisi.
                    </p>
                </div>
            </div>

            {{-- Sentra 2 --}}
            <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="200">
                <div class="card-sitaka p-4 h-100 bg-white">
                    <div class="rounded-2xl bg-sitaka-light text-sitaka-primary p-3 d-inline-flex mb-3">
                        <i class="bi bi-droplet-half fs-3"></i>
                    </div>
                    <h4 class="font-heading fs-5 fw-bold text-sitaka-dark mb-2">Sentra Bahan Alam & Sains</h4>
                    <p class="text-sitaka-muted small leading-relaxed mb-0">
                        Eksplorasi air, pasir, tanah liat, dedaunan, dan eksperimen sains mini untuk merangsang indera peraba, logika sebab-akibat, dan cinta alam.
                    </p>
                </div>
            </div>

            {{-- Sentra 3 --}}
            <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="300">
                <div class="card-sitaka p-4 h-100 bg-white">
                    <div class="rounded-2xl bg-sitaka-light text-sitaka-primary p-3 d-inline-flex mb-3">
                        <i class="bi bi-people fs-3"></i>
                    </div>
                    <h4 class="font-heading fs-5 fw-bold text-sitaka-dark mb-2">Sentra Main Peran (Makro & Mikro)</h4>
                    <p class="text-sitaka-muted small leading-relaxed mb-0">
                        Bermain peran profesi (dokter, pemadam kebakaran, kasir, chef) untuk memperluas kosa kata, empati sosial, dan pemecahan masalah emosional.
                    </p>
                </div>
            </div>

            {{-- Sentra 4 --}}
            <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="400">
                <div class="card-sitaka p-4 h-100 bg-white">
                    <div class="rounded-2xl bg-sitaka-light text-sitaka-primary p-3 d-inline-flex mb-3">
                        <i class="bi bi-palette fs-3 text-sitaka-orange"></i>
                    </div>
                    <h4 class="font-heading fs-5 fw-bold text-sitaka-dark mb-2">Sentra Seni & Kreativitas</h4>
                    <p class="text-sitaka-muted small leading-relaxed mb-0">
                        Mengekspresikan diri melalui melukis finger painting, kolase biji-bijian, musik perkusi, dan kerajinan tangan origami.
                    </p>
                </div>
            </div>

            {{-- Sentra 5 --}}
            <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="500">
                <div class="card-sitaka p-4 h-100 bg-white">
                    <div class="rounded-2xl bg-sitaka-light text-sitaka-primary p-3 d-inline-flex mb-3">
                        <i class="bi bi-pencil-square fs-3 text-warning"></i>
                    </div>
                    <h4 class="font-heading fs-5 fw-bold text-sitaka-dark mb-2">Sentra Persiapan & Ibadah</h4>
                    <p class="text-sitaka-muted small leading-relaxed mb-0">
                        Latihan pra-membaca, berhitung santai menggunakan flashcard interaktif, serta pembiasaan doa harian dan praktik wudhu / ibadah praktis.
                    </p>
                </div>
            </div>

            {{-- Rasio Guru --}}
            <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="600">
                <div class="card-sitaka p-4 h-100 bg-sitaka-dark text-white d-flex flex-column justify-content-center">
                    <i class="bi bi-heart-fill fs-2 text-warning mb-2"></i>
                    <h4 class="font-heading fs-5 fw-bold text-white mb-2">Pendampingan Individual</h4>
                    <p class="text-white-50 small mb-0">
                        Dengan batas maksimal 15 siswa per kelas yang didampingi 1 Guru Utama dan 1 Guru Pendamping, setiap anak mendapatkan perhatian optimal.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- =========================================================================
     PROGRAM EKSTRAKURIKULER
     ========================================================================= --}}
<section class="py-5 py-lg-6 bg-white">
    <div class="container py-4">
        <div class="text-center mx-auto mb-5" style="max-width: 680px;" data-aos="fade-up">
            <span class="badge-sitaka-light mb-2">
                <i class="bi bi-stars text-warning"></i> Minat & Bakat
            </span>
            <h2 class="font-heading display-6 fw-black text-sitaka-dark mb-3">
                Ekstrakurikuler Pilihan
            </h2>
            <p class="text-sitaka-muted">
                Wadah penyaluran bakat anak di luar jam kelas reguler dengan bimbingan pelatih berpengalaman dan bersertifikat.
            </p>
        </div>

        <div class="row g-4">
            <div class="col-lg-4 col-md-6" data-aos="zoom-in" data-aos-delay="100">
                <div class="card-sitaka p-4 h-100 d-flex gap-3 align-items-start">
                    <div class="rounded-2xl bg-sitaka-light text-sitaka-primary p-3 flex-shrink-0">
                        <i class="bi bi-brush-fill fs-4"></i>
                    </div>
                    <div>
                        <h5 class="font-heading fw-bold text-sitaka-dark fs-6 mb-1">Seni Lukis & Mewarnai</h5>
                        <p class="text-muted small mb-2">Teknik gradasi krayon, komposisi warna, dan persiapan lomba anak.</p>
                        <span class="badge bg-light text-muted small">Setiap Selasa • 11.30 WIB</span>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-md-6" data-aos="zoom-in" data-aos-delay="200">
                <div class="card-sitaka p-4 h-100 d-flex gap-3 align-items-start">
                    <div class="rounded-2xl bg-warning bg-opacity-25 text-warning p-3 flex-shrink-0">
                        <i class="bi bi-music-note-beamed fs-4 text-dark"></i>
                    </div>
                    <div>
                        <h5 class="font-heading fw-bold text-sitaka-dark fs-6 mb-1">Tari Tradisional & Modern</h5>
                        <p class="text-muted small mb-2">Melatih kelenturan tubuh, rasa irama, dan kepercayaan diri di atas panggung.</p>
                        <span class="badge bg-light text-muted small">Setiap Rabu • 11.30 WIB</span>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-md-6" data-aos="zoom-in" data-aos-delay="300">
                <div class="card-sitaka p-4 h-100 d-flex gap-3 align-items-start">
                    <div class="rounded-2xl bg-sitaka-orange bg-opacity-25 text-sitaka-orange p-3 flex-shrink-0">
                        <i class="bi bi-translate fs-4"></i>
                    </div>
                    <div>
                        <h5 class="font-heading fw-bold text-sitaka-dark fs-6 mb-1">Fun English for Kids</h5>
                        <p class="text-muted small mb-2">Pengenalan bahasa Inggris percakapan sehari-hari lewat lagu dan boneka tangan.</p>
                        <span class="badge bg-light text-muted small">Setiap Kamis • 11.30 WIB</span>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-md-6" data-aos="zoom-in" data-aos-delay="400">
                <div class="card-sitaka p-4 h-100 d-flex gap-3 align-items-start">
                    <div class="rounded-2xl bg-sitaka-light text-sitaka-primary p-3 flex-shrink-0">
                        <i class="bi bi-book fs-4"></i>
                    </div>
                    <div>
                        <h5 class="font-heading fw-bold text-sitaka-dark fs-6 mb-1">Tahfidz Cilik & Doa</h5>
                        <p class="text-muted small mb-2">Hafalan surat pendek Juz 30 metode talqin ceria bersama ustadz/ustadzah.</p>
                        <span class="badge bg-light text-muted small">Setiap Jumat • 10.30 WIB</span>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-md-6" data-aos="zoom-in" data-aos-delay="500">
                <div class="card-sitaka p-4 h-100 d-flex gap-3 align-items-start">
                    <div class="rounded-2xl bg-sitaka-light text-sitaka-primary p-3 flex-shrink-0">
                        <i class="bi bi-dribbble fs-4"></i>
                    </div>
                    <div>
                        <h5 class="font-heading fw-bold text-sitaka-dark fs-6 mb-1">Mini Soccer & Olahraga</h5>
                        <p class="text-muted small mb-2">Latihan ketangkasan kaki, kerjasama tim, dan kebugaran jasmani anak.</p>
                        <span class="badge bg-light text-muted small">Setiap Sabtu • 08.00 WIB</span>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-md-6" data-aos="zoom-in" data-aos-delay="600">
                <div class="card-sitaka p-4 h-100 d-flex gap-3 align-items-start">
                    <div class="rounded-2xl bg-warning bg-opacity-25 text-warning p-3 flex-shrink-0">
                        <i class="bi bi-disc fs-4 text-dark"></i>
                    </div>
                    <div>
                        <h5 class="font-heading fw-bold text-sitaka-dark fs-6 mb-1">Marching Band Cilik</h5>
                        <p class="text-muted small mb-2">Mengenal ketukan drum, belira, dan kekompakan kelompok musik.</p>
                        <span class="badge bg-light text-muted small">Setiap Sabtu • 09.30 WIB</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- =========================================================================
     JADWAL RUTINITAS HARIAN (DAILY ROUTINE)
     ========================================================================= --}}
<section class="py-5 py-lg-6 bg-sitaka-mint">
    <div class="container py-4">
        <div class="text-center mx-auto mb-5" style="max-width: 680px;" data-aos="fade-up">
            <span class="badge-sitaka-light mb-2">
                <i class="bi bi-clock-fill text-sitaka-primary"></i> Hari Belajar Siswa
            </span>
            <h2 class="font-heading display-6 fw-black text-sitaka-dark mb-3">
                Jadwal Rutinitas Harian Anak
            </h2>
            <p class="text-sitaka-muted">
                Struktur kegiatan terjadwal secara seimbang antara belajar, istirahat, makan sehat, dan bermain bebas.
            </p>
        </div>

        <div class="card-sitaka p-4 p-md-5 bg-white rounded-3xl mx-auto shadow-sm" style="max-width: 860px;" data-aos="fade-up">
            <div class="d-flex flex-column gap-3">
                <div class="d-flex align-items-center gap-3 p-3 rounded-2xl bg-sitaka-mint">
                    <span class="badge bg-sitaka-primary text-white px-3 py-2 rounded-xl fw-bold" style="min-width: 130px;">07.30 – 08.00</span>
                    <div>
                        <strong class="text-sitaka-dark d-block">Penyambutan Siswa & Senam Ceria</strong>
                        <small class="text-muted">Guru menyambut siswa di gerbang (5S), ikrar, dan senam fisik motorik ringan.</small>
                    </div>
                </div>

                <div class="d-flex align-items-center gap-3 p-3 rounded-2xl bg-white border border-light">
                    <span class="badge bg-sitaka-light text-sitaka-dark px-3 py-2 rounded-xl fw-bold" style="min-width: 130px;">08.00 – 08.30</span>
                    <div>
                        <strong class="text-sitaka-dark d-block">Circle Time & Pembukaan Sentra</strong>
                        <small class="text-muted">Berdoa bersama, apersepsi tema mingguan, dan pembagian peran di sentra.</small>
                    </div>
                </div>

                <div class="d-flex align-items-center gap-3 p-3 rounded-2xl bg-sitaka-mint">
                    <span class="badge bg-sitaka-primary text-white px-3 py-2 rounded-xl fw-bold" style="min-width: 130px;">08.30 – 09.45</span>
                    <div>
                        <strong class="text-sitaka-dark d-block">Aktivitas Utama di Sentra Pilihan</strong>
                        <small class="text-muted">Eksplorasi materi, karya mandiri, permainan terarah didampingi guru sentra.</small>
                    </div>
                </div>

                <div class="d-flex align-items-center gap-3 p-3 rounded-2xl bg-white border border-light">
                    <span class="badge bg-sitaka-light text-sitaka-dark px-3 py-2 rounded-xl fw-bold" style="min-width: 130px;">09.45 – 10.15</span>
                    <div>
                        <strong class="text-sitaka-dark d-block">Snack Time Sehat & Toilet Training</strong>
                        <small class="text-muted">Cuci tangan pakai sabun, adab makan dan minum, berbagi camilan sehat.</small>
                    </div>
                </div>

                <div class="d-flex align-items-center gap-3 p-3 rounded-2xl bg-sitaka-mint">
                    <span class="badge bg-sitaka-primary text-white px-3 py-2 rounded-xl fw-bold" style="min-width: 130px;">10.15 – 10.45</span>
                    <div>
                        <strong class="text-sitaka-dark d-block">Free Play di Playground Outdoor</strong>
                        <small class="text-muted">Bermain bebas di wahana terbuka ramah anak diawasi ketat oleh dewan guru.</small>
                    </div>
                </div>

                <div class="d-flex align-items-center gap-3 p-3 rounded-2xl bg-white border border-light">
                    <span class="badge bg-warning text-dark px-3 py-2 rounded-xl fw-bold" style="min-width: 130px;">10.45 – 11.00</span>
                    <div>
                        <strong class="text-sitaka-dark d-block">Recalling, Doa Penutup & Penjemputan</strong>
                        <small class="text-muted">Mengingat kembali apa yang dipelajari hari ini, berdoa, dan penjemputan teratur.</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- =========================================================================
     CTA KE PPDB
     ========================================================================= --}}
<section class="py-5 bg-sitaka-dark text-white text-center position-relative">
    <div class="container py-4">
        <h2 class="font-heading display-6 fw-black text-white mb-3">Siap Daftarkan Buah Hati di Program Terbaik Kami?</h2>
        <p class="text-white-50 lead fs-6 mx-auto mb-4" style="max-width: 620px;">
            Kuota terbatas untuk masing-masing kelas TK A dan TK B demi menjaga rasio guru-murid yang ideal.
        </p>
        <a href="{{ route('ppdb.info') }}" class="btn btn-sitaka-yellow btn-lg">
            <i class="bi bi-pencil-square"></i> Daftar PPDB 2026/2027 Sekarang
        </a>
    </div>
</section>

@endsection
