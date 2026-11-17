@extends('layouts.public')

@section('title', 'Hubungi Kami — TK Ade Irma | SIATAKA')
@section('meta_description', 'Kontak, alamat, jam operasional, dan formulir pesan langsung ke kantor administrasi TK Ade
    Irma.')

@section('content')

    {{-- =========================================================================
     PAGE HEADER
     ========================================================================= --}}
    <section class="py-5 bg-sitaka-mint position-relative overflow-hidden border-bottom border-success border-opacity-10">

        <div class="container position-relative z-1 py-3 py-lg-4 text-center">
            <span class="d-block badge-sitaka-light mx-auto mb-2" style="width: fit-content;">
                <i class="bi bi-chat-heart-fill text-sitaka-primary"></i> Layanan Komunikasi Terbuka
            </span>
            <h1 class="font-heading display-5 fw-black text-sitaka-dark mb-3">
                Kami Senang Mendengar <br class="d-none d-md-block">
                <span class="text-sitaka-primary">dari Ayah & Bunda</span>
            </h1>
            <p class="text-sitaka-muted lead fs-6 mx-auto mb-0" style="max-width: 680px;">
                Punya pertanyaan mengenai program sekolah, biaya PPDB, atau ingin menjadwalkan kunjungan langsung ke
                sekolah? Tim kami siap menyambut dengan ramah.
            </p>
        </div>
    </section>

    {{-- =========================================================================
     INFO CARDS
     ========================================================================= --}}
    <section class="py-5 bg-white border-bottom border-light">
        <div class="container">
            <div class="row g-4">
                {{-- Card 1: Alamat --}}
                <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="100">
                    <div class="card-sitaka p-4 text-center h-100">
                        <div class="rounded-2xl bg-sitaka-light text-sitaka-primary mx-auto d-flex align-items-center justify-content-center mb-3"
                            style="width: 58px; height: 58px;">
                            <i class="bi bi-geo-alt-fill fs-3"></i>
                        </div>
                        <h5 class="font-heading fs-6 fw-bold text-sitaka-dark mb-1">Alamat Sekolah</h5>
                        <p class="text-muted small mb-0">
                            Jl. Ade Irma Suryani No. 15, Kec. Harapan Mulia, Kota Jakarta, Indonesia
                        </p>
                    </div>
                </div>

                {{-- Card 2: Telepon & WA --}}
                <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="200">
                    <div class="card-sitaka p-4 text-center h-100">
                        <div class="rounded-2xl bg-warning bg-opacity-25 text-warning mx-auto d-flex align-items-center justify-content-center mb-3"
                            style="width: 58px; height: 58px;">
                            <i class="bi bi-telephone-fill fs-3 text-dark"></i>
                        </div>
                        <h5 class="font-heading fs-6 fw-bold text-sitaka-dark mb-1">Telepon & WA</h5>
                        <p class="text-muted small mb-0">
                            (021) 1234-5678<br>
                            <a href="https://wa.me/6281234567890" target="_blank"
                                class="text-success text-decoration-none fw-semibold">
                                +62 812-3456-7890 (WA)
                            </a>
                        </p>
                    </div>
                </div>

                {{-- Card 3: Email --}}
                <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="300">
                    <div class="card-sitaka p-4 text-center h-100">
                        <div class="rounded-2xl bg-sitaka-light text-sitaka-primary mx-auto d-flex align-items-center justify-content-center mb-3"
                            style="width: 58px; height: 58px;">
                            <i class="bi bi-envelope-fill fs-3"></i>
                        </div>
                        <h5 class="font-heading fs-6 fw-bold text-sitaka-dark mb-1">Email Resmi</h5>
                        <p class="text-muted small mb-0">
                            info@tkadeirma.sch.id<br>
                            ppdb@tkadeirma.sch.id
                        </p>
                    </div>
                </div>

                {{-- Card 4: Jam Kerja --}}
                <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="400">
                    <div class="card-sitaka p-4 text-center h-100">
                        <div class="rounded-2xl bg-sitaka-orange bg-opacity-25 text-sitaka-orange mx-auto d-flex align-items-center justify-content-center mb-3"
                            style="width: 58px; height: 58px;">
                            <i class="bi bi-clock-fill fs-3"></i>
                        </div>
                        <h5 class="font-heading fs-6 fw-bold text-sitaka-dark mb-1">Jam Operasional</h5>
                        <p class="text-muted small mb-0">
                            Senin – Jumat: 07.30 – 14.00 WIB<br>
                            Sabtu (Janji Temu): 08.00 – 12.00
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- =========================================================================
     FORMULIR PESAN & GOOGLE MAPS
     ========================================================================= --}}
    <section class="py-5 py-lg-6 bg-sitaka-mint">
        <div class="container py-4">
            <div class="row g-5">
                {{-- Kolom Kiri: Form Kirim Pesan --}}
                <div class="col-lg-7" data-aos="fade-right">
                    <div class="card-sitaka p-4 p-md-5 bg-white shadow-sm">
                        <span class="badge-sitaka-light mb-2">Formulir Kontak</span>
                        <h3 class="font-heading fs-4 fw-bold text-sitaka-dark mb-2">Kirimkan Pesan atau Pertanyaan</h3>
                        <p class="text-sitaka-muted small leading-relaxed mb-4">
                            Silakan isi formulir di bawah ini. Tim administrasi kami akan merespons melalui email atau
                            WhatsApp dalam 1x24 jam kerja.
                        </p>

                        <form action="#" method="POST"
                            onsubmit="event.preventDefault(); alert('Terima kasih! Pesan Anda telah terkirim kepada tim administrasi TK Ade Irma.'); this.reset();">
                            @csrf
                            <div class="row g-3 mb-3">
                                <div class="col-md-6">
                                    <label for="nama" class="form-label small fw-bold text-sitaka-dark">Nama Lengkap
                                        Ayah / Bunda *</label>
                                    <input type="text" id="nama" name="nama" required
                                        class="form-control rounded-xl py-2.5 border-success border-opacity-25 shadow-none"
                                        placeholder="Contoh: Ibu Rina Amalia">
                                </div>
                                <div class="col-md-6">
                                    <label for="whatsapp" class="form-label small fw-bold text-sitaka-dark">Nomor WhatsApp
                                        Aktif *</label>
                                    <input type="tel" id="whatsapp" name="whatsapp" required
                                        class="form-control rounded-xl py-2.5 border-success border-opacity-25 shadow-none"
                                        placeholder="Contoh: 081234567890">
                                </div>
                            </div>

                            <div class="row g-3 mb-3">
                                <div class="col-md-6">
                                    <label for="email" class="form-label small fw-bold text-sitaka-dark">Alamat Email
                                        *</label>
                                    <input type="email" id="email" name="email" required
                                        class="form-control rounded-xl py-2.5 border-success border-opacity-25 shadow-none"
                                        placeholder="emailanda@gmail.com">
                                </div>
                                <div class="col-md-6">
                                    <label for="kategori" class="form-label small fw-bold text-sitaka-dark">Kategori
                                        Pertanyaan *</label>
                                    <select id="kategori" name="kategori" required
                                        class="form-select rounded-xl py-2.5 border-success border-opacity-25 shadow-none">
                                        <option value="" selected disabled>Pilih Topik Pertanyaan</option>
                                        <option value="ppdb">Informasi PPDB & Biaya Masuk</option>
                                        <option value="school_tour">Jadwal School Tour (Kunjungan)</option>
                                        <option value="kurikulum">Kurikulum & Program Khusus</option>
                                        <option value="lainnya">Lainnya</option>
                                    </select>
                                </div>
                            </div>

                            <div class="mb-4">
                                <label for="pesan" class="form-label small fw-bold text-sitaka-dark">Isi Pesan /
                                    Pertanyaan *</label>
                                <textarea id="pesan" name="pesan" rows="4" required
                                    class="form-control rounded-xl border-success border-opacity-25 shadow-none"
                                    placeholder="Tuliskan pesan atau pertanyaan Anda secara rinci..."></textarea>
                            </div>

                            <button type="submit" class="btn btn-sitaka-primary btn-lg w-100">
                                <i class="bi bi-send-fill"></i> Kirim Pesan Sekarang
                            </button>
                        </form>
                    </div>
                </div>

                {{-- Kolom Kanan: Peta Lokasi & Info Kunjungan --}}
                <div class="col-lg-5" data-aos="fade-left">
                    <div class="d-flex flex-column gap-4">
                        {{-- Google Maps Card --}}
                        <div class="card-sitaka overflow-hidden bg-white shadow-sm">
                            <div class="p-3 border-bottom bg-light">
                                <h6 class="font-heading fw-bold text-sitaka-dark mb-0 small">
                                    <i class="bi bi-geo-alt-fill text-danger me-1"></i> Lokasi Kampus TK Ade Irma
                                </h6>
                            </div>
                            <div class="ratio ratio-4x3">
                                <iframe
                                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d126930.34757302484!2d106.7891781!3d-6.2293867!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69f3e49fe3ddb3%3A0x729dc9e888a6ff34!2sJakarta!5e0!3m2!1sid!2sid!4v1698765432100!5m2!1sid!2sid"
                                    style="border:0;" allowfullscreen="" loading="lazy"
                                    referrerpolicy="no-referrer-when-downgrade"></iframe>
                            </div>
                        </div>

                        {{-- Panduan Kunjungan (School Tour) --}}
                        <div class="card-sitaka p-4 bg-white shadow-sm">
                            <h6 class="font-heading fw-bold text-sitaka-dark mb-2">
                                <i class="bi bi-info-circle-fill text-sitaka-primary me-1"></i> Panduan Kunjungan Sekolah
                            </h6>
                            <p class="text-muted small leading-relaxed mb-3">
                                Untuk menjaga ketenangan proses belajar mengajar anak di kelas, kunjungan langsung (School
                                Tour) disarankan mengikuti jadwal:
                            </p>
                            <ul class="list-unstyled d-flex flex-column gap-2 small text-muted mb-0">
                                <li class="d-flex align-items-center gap-2">
                                    <i class="bi bi-check2 text-success fw-bold"></i>
                                    <span><strong>Hari Kerja:</strong> Pukul 11.30 – 13.30 WIB (Setelah kelas
                                        selesai)</span>
                                </li>
                                <li class="d-flex align-items-center gap-2">
                                    <i class="bi bi-check2 text-success fw-bold"></i>
                                    <span><strong>Hari Sabtu:</strong> Pukul 08.30 – 11.30 WIB (Sesuai janji temu)</span>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection
