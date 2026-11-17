@extends('layouts.public')

@section('title', 'Penerimaan Peserta Didik Baru (PPDB) 2026/2027 Resmi Dibuka — TK Ade Irma')
@section('meta_description', 'Informasi lengkap pendaftaran siswa baru TK Ade Irma tahun ajaran 2026/2027. Simak jadwal, syarat, dan jalur beasiswa gelombang pertama.')

@section('content')

{{-- =========================================================================
     PAGE HEADER / BREADCRUMB
     ========================================================================= --}}
<section class="py-4 bg-sitaka-mint border-bottom border-success border-opacity-10">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0 small">
                <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-decoration-none text-sitaka-primary"><i class="bi bi-house-door-fill me-1"></i>Beranda</a></li>
                <li class="breadcrumb-item"><a href="{{ route('berita') }}" class="text-decoration-none text-sitaka-primary">Berita & Artikel</a></li>
                <li class="breadcrumb-item active text-muted" aria-current="page">Pengumuman PPDB 2026/2027</li>
            </ol>
        </nav>
    </div>
</section>

{{-- =========================================================================
     ARTICLE CONTENT & SIDEBAR
     ========================================================================= --}}
<section class="py-5 py-lg-6 bg-white">
    <div class="container py-2">
        <div class="row g-5">
            {{-- Main Column --}}
            <div class="col-lg-8" data-aos="fade-up">
                {{-- Article Meta & Title --}}
                <div class="mb-4">
                    <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
                        <span class="badge-sitaka-light small"><i class="bi bi-tag-fill me-1"></i> Pengumuman Resmi</span>
                        <span class="text-muted small">•</span>
                        <span class="text-muted small"><i class="bi bi-calendar3 me-1"></i> 12 Oktober 2026</span>
                        <span class="text-muted small">•</span>
                        <span class="text-muted small"><i class="bi bi-clock me-1"></i> 4 Menit Baca</span>
                    </div>

                    <h1 class="font-heading display-6 fw-black text-sitaka-dark mb-3 lh-sm">
                        Penerimaan Peserta Didik Baru (PPDB) 2026/2027 Resmi Dibuka: Kuota Terbatas Gelombang 1
                    </h1>

                    <div class="d-flex align-items-center justify-content-between py-3 border-top border-bottom border-light">
                        <div class="d-flex align-items-center gap-3">
                            <div class="rounded-circle bg-sitaka-light text-sitaka-primary d-flex align-items-center justify-content-center" style="width: 44px; height: 44px;">
                                <i class="bi bi-person-fill fs-5"></i>
                            </div>
                            <div>
                                <strong class="text-sitaka-dark d-block small">Tim Humas & PPDB</strong>
                                <span class="text-muted" style="font-size: 0.75rem;">TK Ade Irma Suryani</span>
                            </div>
                        </div>

                        {{-- Share Icons --}}
                        <div class="d-flex align-items-center gap-2">
                            <span class="text-muted small d-none d-sm-inline">Bagikan:</span>
                            <a href="https://api.whatsapp.com/send?text=PPDB%20TK%20Ade%20Irma%20telah%20dibuka!" target="_blank" class="btn btn-sm btn-outline-success rounded-circle" style="width: 34px; height: 34px;" title="WhatsApp">
                                <i class="bi bi-whatsapp"></i>
                            </a>
                            <a href="#" class="btn btn-sm btn-outline-primary rounded-circle" style="width: 34px; height: 34px;" title="Facebook">
                                <i class="bi bi-facebook"></i>
                            </a>
                            <button onclick="navigator.clipboard.writeText(window.location.href); alert('Tautan artikel berhasil disalin!');" class="btn btn-sm btn-outline-secondary rounded-circle" style="width: 34px; height: 34px;" title="Salin Tautan">
                                <i class="bi bi-link-45deg"></i>
                            </button>
                        </div>
                    </div>
                </div>

                {{-- Featured Image --}}
                <div class="rounded-3xl overflow-hidden shadow-sm mb-4">
                    <img src="https://images.unsplash.com/photo-1502086223501-7ea6ecd79368?auto=format&fit=crop&w=1200&q=80"
                         alt="Penerimaan Siswa Baru TK Ade Irma" class="w-100 object-fit-cover" style="max-height: 440px;">
                    <div class="p-2.5 bg-light text-center small text-muted">
                        <em>Suasana penyambutan calon siswa dan orang tua dalam kegiatan Open House TK Ade Irma.</em>
                    </div>
                </div>

                {{-- Article Body --}}
                <div class="article-body text-sitaka-dark leading-relaxed fs-6">
                    <p class="lead text-sitaka-muted mb-4">
                        <strong>Jakarta, 12 Oktober 2026</strong> — Kabar gembira bagi para Ayah dan Bunda yang sedang mencari lingkungan prasekolah terbaik, aman, dan penuh kasih sayang bagi buah hati tercinta. TK Ade Irma secara resmi mengumumkan pembukaan <strong>Penerimaan Peserta Didik Baru (PPDB) Tahun Ajaran 2026/2027</strong> untuk kelompok usia TK A dan TK B.
                    </p>

                    <h3 class="font-heading fs-4 fw-bold text-sitaka-dark mt-4 mb-3">Mengapa Mendaftar di Gelombang Pertama?</h3>
                    <p>
                        Pendaftaran Gelombang 1 berlangsung mulai tanggal <strong>12 Oktober 2026 hingga 31 Desember 2026</strong>. Orang tua yang mendaftarkan putra-putrinya pada periode gelombang pertama ini berhak mendapatkan serangkaian keistimewaan program khusus:
                    </p>

                    <ul class="d-flex flex-column gap-2 mb-4">
                        <li><strong>Potongan Biaya Pengembangan (Uang Pangkal)</strong> sebesar 25% bagi 20 pendaftar pertama.</li>
                        <li><strong>Gratis 1 Set Seragam Batik & Olahraga Ceria</strong> sekolah.</li>
                        <li><strong>Bebas Biaya Observasi & Asesmen Tumbuh Kembang</strong> bersama psikolog anak sekolah.</li>
                        <li><strong>Jaminan Kuota Kelas:</strong> Karena setiap kelas hanya dibatasi maksimal 15 anak demi kenyamanan stimulasi.</li>
                    </ul>

                    <div class="p-4 rounded-2xl bg-sitaka-mint border-start border-sitaka-primary border-4 my-4">
                        <i class="bi bi-quote fs-2 text-sitaka-primary d-block mb-1"></i>
                        <p class="mb-0 fw-semibold text-sitaka-dark fst-italic">
                            "Mendidik anak usia dini bukan sekadar mengenalkan huruf dan angka, melainkan menguatkan rasa percaya diri, menanamkan akhlak karimah, dan memberi ruang bahagia agar mereka mencintai proses belajar seumur hidupnya."
                        </p>
                        <small class="text-muted d-block mt-2">— Ibu Hj. Siti Rahmawati, S.Pd. (Kepala Sekolah TK Ade Irma)</small>
                    </div>

                    <h3 class="font-heading fs-4 fw-bold text-sitaka-dark mt-4 mb-3">Persyaratan Usia Pendaftaran</h3>
                    <p>
                        Berdasarkan panduan pendidikan anak usia dini dari Dinas Pendidikan, ketentuan usia minimal calon peserta didik per 1 Juli 2026 adalah:
                    </p>
                    <ol class="mb-4">
                        <li><strong>Kelompok TK A:</strong> Usia 4 tahun 0 bulan s.d 4 tahun 11 bulan.</li>
                        <li><strong>Kelompok TK B:</strong> Usia 5 tahun 0 bulan s.d 6 tahun 0 bulan.</li>
                    </ol>

                    <h3 class="font-heading fs-4 fw-bold text-sitaka-dark mt-4 mb-3">Kemudahan Pendaftaran Melalui Sistem SIATAKA</h3>
                    <p>
                        Kini seluruh tahapan pendaftaran dapat dilakukan secara mandiri dari rumah melalui portal <strong>SIATAKA (Sistem Informasi Akademik TK Ade Irma)</strong>. Ayah Bunda cukup membuat akun orang tua, mengisi biodata anak, serta mengunggah foto kartu keluarga dan akta kelahiran. Seluruh status verifikasi dan jadwal wawancara santai dapat dipantau langsung secara realtime melalui dashboard.
                    </p>
                </div>

                {{-- Action Box PPDB --}}
                <div class="card-sitaka p-4 rounded-3xl bg-sitaka-dark text-white my-5">
                    <div class="row align-items-center g-3">
                        <div class="col-md-8">
                            <span class="badge bg-warning text-dark fw-bold mb-2">Pendaftaran Terbuka</span>
                            <h4 class="font-heading fs-5 fw-bold text-white mb-1">Daftarkan Putra-Putri Anda Sekarang</h4>
                            <p class="text-white-50 small mb-0">Klik tombol di samping untuk langsung mengisi formulir online resmi.</p>
                        </div>
                        <div class="col-md-4 text-md-end">
                            <a href="{{ route('register') }}" class="btn btn-sitaka-yellow">
                                <i class="bi bi-pencil-square"></i> Daftar Akun PPDB
                            </a>
                        </div>
                    </div>
                </div>

                {{-- Author Bio Box --}}
                <div class="card-sitaka p-4 rounded-2xl bg-sitaka-mint border-success border-opacity-10 d-flex gap-3 align-items-center">
                    <div class="rounded-2xl bg-sitaka-primary text-white d-flex align-items-center justify-content-center p-3 flex-shrink-0" style="width: 58px; height: 58px;">
                        <i class="bi bi-shield-check fs-2"></i>
                    </div>
                    <div>
                        <strong class="text-sitaka-dark d-block">Diterbitkan oleh Tim Publikasi & Humas TK Ade Irma</strong>
                        <p class="text-muted small mb-0">
                            Menyajikan informasi faktual dan terpercaya seputar kegiatan akademik serta pengasuhan ramah anak di TK Ade Irma.
                        </p>
                    </div>
                </div>
            </div>

            {{-- Sidebar Column --}}
            <div class="col-lg-4" data-aos="fade-left">
                <div class="d-flex flex-column gap-4 sticky-top" style="top: 100px;">
                    {{-- Widget 1: Artikel Populer --}}
                    <div class="card-sitaka p-4">
                        <h5 class="font-heading fs-6 fw-bold text-sitaka-dark mb-3 border-bottom pb-2">
                            <i class="bi bi-fire text-danger me-1"></i> Artikel Populer Lainnya
                        </h5>
                        <div class="d-flex flex-column gap-3">
                            <div class="d-flex gap-2 align-items-start">
                                <span class="badge bg-sitaka-light text-sitaka-dark fw-bold">1</span>
                                <div>
                                    <h6 class="fs-6 mb-1">
                                        <a href="{{ route('berita.detail', ['slug' => 'tips-melatih-kemandirian-anak']) }}" class="text-sitaka-dark text-decoration-none small fw-bold">
                                            5 Cara Mudah Melatih Kemandirian Anak Sebelum Masuk Sekolah
                                        </a>
                                    </h6>
                                    <small class="text-muted" style="font-size: 0.7rem;">28 September 2026</small>
                                </div>
                            </div>

                            <div class="d-flex gap-2 align-items-start">
                                <span class="badge bg-sitaka-light text-sitaka-dark fw-bold">2</span>
                                <div>
                                    <h6 class="fs-6 mb-1">
                                        <a href="{{ route('berita.detail', ['slug' => 'fun-cooking-day-2026']) }}" class="text-sitaka-dark text-decoration-none small fw-bold">
                                            Keseruan "Fun Cooking Day": Mengenal Makanan Bergizi Seimbang
                                        </a>
                                    </h6>
                                    <small class="text-muted" style="font-size: 0.7rem;">15 September 2026</small>
                                </div>
                            </div>

                            <div class="d-flex gap-2 align-items-start">
                                <span class="badge bg-sitaka-light text-sitaka-dark fw-bold">3</span>
                                <div>
                                    <h6 class="fs-6 mb-1">
                                        <a href="{{ route('berita.detail', ['slug' => 'pemeriksaan-gigi-berkala']) }}" class="text-sitaka-dark text-decoration-none small fw-bold">
                                            Pemeriksaan Gigi & Mulut Berkala Bersama Dokter Puskesmas
                                        </a>
                                    </h6>
                                    <small class="text-muted" style="font-size: 0.7rem;">05 September 2026</small>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Widget 2: Banner Kontak WhatsApp --}}
                    <div class="card-sitaka p-4 bg-sitaka-mint border-success border-opacity-20 text-center">
                        <div class="rounded-circle bg-success text-white mx-auto d-flex align-items-center justify-content-center mb-3" style="width: 52px; height: 52px;">
                            <i class="bi bi-whatsapp fs-3"></i>
                        </div>
                        <h5 class="font-heading fs-6 fw-bold text-sitaka-dark mb-1">Konsultasi PPDB Langsung</h5>
                        <p class="text-sitaka-muted small mb-3">Ada pertanyaan seputar syarat atau biaya? Tim kami siap menjawab via WhatsApp.</p>
                        <a href="https://wa.me/6281234567890" target="_blank" class="btn btn-sitaka-primary btn-sm w-100">
                            Chat Panitia PPDB
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection
