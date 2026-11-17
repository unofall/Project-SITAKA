@extends('layouts.super-admin')

@section('title', 'Profil Lembaga & Sekolah — SITAKA')

@section('content')
    <style>
        .profile-info {
            display: flex;
            align-items: center;
            min-height: 38px;
            height: auto;
            color: #495057;
            line-height: 1.5;
            white-space: normal;
            cursor: default;
        }

        .profile-info.multiline {
            min-height: 90px;
            align-items: flex-start;
        }

        .profile-label {
            margin-bottom: 6px;
            color: #343a40;
            font-size: 0.8rem;
            font-weight: 700;
        }

        .profile-section-title {
            color: var(--sitaka-dark);
            font-size: 1rem;
            font-weight: 700;
        }

        .profile-section-icon {
            display: flex;
            flex-shrink: 0;
            align-items: center;
            justify-content: center;
            width: 38px;
            height: 38px;
        }

        .profile-cover {
            width: 100%;
            height: 180px;
            object-fit: cover;
        }

        .profile-list {
            white-space: pre-line;
            line-height: 1.8;
        }

        .profile-contact-icon {
            display: flex;
            flex-shrink: 0;
            align-items: center;
            justify-content: center;
            width: 38px;
            height: 38px;
        }

        @media (max-width: 576px) {
            .profile-header-actions {
                width: 100%;
            }

            .profile-header-actions .btn {
                flex: 1;
            }

            .profile-cover {
                height: 150px;
            }
        }
    </style>

    {{-- Header --}}
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3 mb-4">
        <div>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb small mb-1">
                    <li class="breadcrumb-item">
                        <a href="{{ route('super-admin.dashboard') }}" class="text-decoration-none text-sitaka-primary">
                            Dashboard
                        </a>
                    </li>
                    <li class="breadcrumb-item active text-muted" aria-current="page">
                        Profil Sekolah
                    </li>
                </ol>
            </nav>
            <h1 class="font-heading fs-3 fw-black text-sitaka-dark mb-0">
                Profil Sekolah & Lembaga
            </h1>
            <small class="text-muted">
                Informasi identitas, legalitas, visi, misi, dan kontak sekolah.
            </small>
        </div>

        <div class="profile-header-actions d-flex flex-wrap gap-2">
            <a href="{{ route('tentang') }}" target="_blank" rel="noopener noreferrer"
                class="btn btn-outline-sitaka-primary rounded-xl px-3 py-2 small">
                <i class="bi bi-box-arrow-up-right me-1"></i>
                Lihat Web Publik
            </a>
            <a href="#" class="btn btn-sitaka-primary rounded-xl px-3 py-2 small fw-bold">
                <i class="bi bi-pencil-square me-1"></i>
                Edit Profil
            </a>
        </div>
    </div>

    {{-- Banner Profil Sekolah --}}
    <div class="card-sitaka p-4 bg-white border-0 shadow-sm rounded-3xl mb-4 overflow-hidden position-relative">
        <div class="position-absolute top-0 end-0 p-4 opacity-10 d-none d-md-block">
            <i class="bi bi-bank text-sitaka-primary" style="font-size: 8rem;"></i>
        </div>

        <div class="row align-items-center g-4 position-relative">
            <div class="col-auto">
                <div class="rounded-3xl d-flex align-items-center justify-content-center shadow-sm text-white"
                    style="width: 100px; height: 100px; background: linear-gradient(135deg, #2E7D5B 0%, #1F5C43 100%);">
                    <span class="font-heading fw-black" style="font-size: 3rem;">S</span>
                </div>
            </div>

            <div class="col">
                <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                    <h2 class="font-heading fs-4 fw-black text-sitaka-dark mb-0">
                        TK ADE IRMA
                    </h2>
                    <span class="badge bg-success bg-opacity-15 text-success rounded-pill px-3 py-1 fw-bold small">
                        <i class="bi bi-patch-check-fill me-1"></i>
                        Terakreditasi A
                    </span>
                    <span class="badge bg-sitaka-light text-sitaka-dark rounded-pill px-3 py-1 small">
                        NPSN: 20108922
                    </span>
                </div>

                <p class="text-muted small mb-2">
                    Yayasan Perguruan Ade Irma Suryani Nasution &bull;
                    Kecamatan Tebet, Kota Jakarta Selatan, DKI Jakarta
                </p>

                <div class="d-flex flex-wrap gap-3 text-muted small">
                    <span>
                        <i class="bi bi-telephone-fill text-sitaka-primary me-1"></i>
                        (021) 830-1234
                    </span>
                    <span>
                        <i class="bi bi-envelope-fill text-sitaka-primary me-1"></i>
                        info@tkadeirma.sch.id
                    </span>
                    <span>
                        <i class="bi bi-globe text-sitaka-primary me-1"></i>
                        https://siataka.sch.id
                    </span>
                </div>
            </div>
        </div>
    </div>

    {{-- Informasi Profil Sekolah --}}
    <div class="row g-4">
        {{-- Kolom Kiri --}}
        <div class="col-lg-7">
            {{-- Identitas Lembaga --}}
            <div class="card-sitaka p-4 bg-white border-0 shadow-sm rounded-3xl mb-4">
                <div class="d-flex align-items-center gap-2 mb-3 pb-3 border-bottom">
                    <div class="profile-section-icon rounded-xl bg-sitaka-light text-sitaka-primary">
                        <i class="bi bi-building fs-5"></i>
                    </div>
                    <div>
                        <h5 class="profile-section-title mb-0">Identitas Lembaga</h5>
                        <small class="text-muted">Data pokok perizinan dan kependidikan PAUD.</small>
                    </div>
                </div>

                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="profile-label">Nama Satuan Pendidikan</label>
                        <div class="form-control bg-light border-0 rounded-xl profile-info">
                            TK ADE IRMA SURYANI
                        </div>
                    </div>

                    <div class="col-md-6">
                        <label class="profile-label">Bentuk Pendidikan</label>
                        <div class="form-control bg-light border-0 rounded-xl profile-info">
                            TK (Taman Kanak-Kanak)
                        </div>
                    </div>

                    <div class="col-md-6">
                        <label class="profile-label">NPSN</label>
                        <div class="form-control bg-light border-0 rounded-xl profile-info">
                            20108922
                        </div>
                    </div>

                    <div class="col-md-6">
                        <label class="profile-label">Status Akreditasi BAN-PDM</label>
                        <div class="form-control bg-light border-0 rounded-xl profile-info">
                            Peringkat A (Unggul)
                        </div>
                    </div>

                    <div class="col-md-6">
                        <label class="profile-label">Nomor SK Akreditasi</label>
                        <div class="form-control bg-light border-0 rounded-xl profile-info">
                            129/BAN-PAUD/2023
                        </div>
                    </div>

                    <div class="col-md-6">
                        <label class="profile-label">Nama Yayasan Penyelenggara</label>
                        <div class="form-control bg-light border-0 rounded-xl profile-info">
                            Yayasan Ade Irma Suryani Nasution
                        </div>
                    </div>

                    <div class="col-md-6">
                        <label class="profile-label">Nomor Izin Operasional</label>
                        <div class="form-control bg-light border-0 rounded-xl profile-info">
                            421.1/089/Disdik/2019
                        </div>
                    </div>

                    <div class="col-md-6">
                        <label class="profile-label">Nama Kepala Sekolah</label>
                        <div class="form-control bg-light border-0 rounded-xl profile-info">
                            Hj. Nurhayati, S.Pd., M.M.
                        </div>
                    </div>

                    <div class="col-md-6">
                        <label class="profile-label">NIP / NUPTK Kepala Sekolah</label>
                        <div class="form-control bg-light border-0 rounded-xl profile-info">
                            19780512 200312 2 004
                        </div>
                    </div>

                    <div class="col-12">
                        <label class="profile-label">Alamat Lengkap Sekolah</label>
                        <div class="form-control bg-light border-0 rounded-xl profile-info multiline">
                            Jl. Tebet Barat Dalam Raya No. 45, RT.04/RW.02, Tebet Barat,
                            Kec. Tebet, Kota Jakarta Selatan, DKI Jakarta 12810
                        </div>
                    </div>
                </div>
            </div>

            {{-- Visi dan Misi --}}
            <div class="card-sitaka p-4 bg-white border-0 shadow-sm rounded-3xl mb-4">
                <div class="d-flex align-items-center gap-2 mb-3 pb-3 border-bottom">
                    <div class="profile-section-icon rounded-xl bg-sitaka-light text-sitaka-primary">
                        <i class="bi bi-compass fs-5"></i>
                    </div>
                    <div>
                        <h5 class="profile-section-title mb-0">Visi & Misi Satuan PAUD</h5>
                        <small class="text-muted">Arah pedoman pendidikan dan kurikulum operasional.</small>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="profile-label">Visi Sekolah</label>
                    <div class="form-control bg-light border-0 rounded-xl profile-info multiline">
                        Mewujudkan generasi anak usia dini yang beriman dan bertakwa, cerdas,
                        berkarakter mulia, mandiri, dan berwawasan lingkungan dalam suasana
                        belajar yang membahagiakan.
                    </div>
                </div>

                <div>
                    <label class="profile-label">Misi Sekolah</label>
                    <div class="form-control bg-light border-0 rounded-xl profile-info multiline profile-list">1. Menanamkan nilai-nilai keagamaan, toleransi, dan budi pekerti luhur sejak usia dini.
                        2. Mengembangkan potensi kecerdasan majemuk (multiple intelligences) anak melalui pendekatan
                        "Bermain Sambil Belajar".
                        3. Menumbuhkan rasa kemandirian, kepercayaan diri, dan kepekaan sosial emosional anak.
                        4. Menciptakan lingkungan belajar yang ramah anak, aman, nyaman, dan kaya stimulasi kreatif.
                        5. Membangun kemitraan yang selaras antara sekolah, orang tua, dan masyarakat sekitar.</div>
                </div>
            </div>
        </div>

        {{-- Kolom Kanan --}}
        <div class="col-lg-5">
            {{-- Foto Sampul --}}
            <div class="card-sitaka p-4 bg-white border-0 shadow-sm rounded-3xl mb-4">
                <div class="d-flex align-items-center gap-2 mb-3 pb-3 border-bottom">
                    <div class="profile-section-icon rounded-xl bg-sitaka-light text-sitaka-primary">
                        <i class="bi bi-images fs-5"></i>
                    </div>
                    <div>
                        <h5 class="profile-section-title mb-0">Foto Sampul Profil</h5>
                        <small class="text-muted">Foto yang ditampilkan di halaman Tentang Kami.</small>
                    </div>
                </div>

                <div class="rounded-2xl overflow-hidden shadow-sm position-relative mb-2">
                    <img src="https://images.unsplash.com/photo-1580582932707-520aed937b7b?auto=format&fit=crop&w=800&q=80"
                        alt="Gedung TK Ade Irma" class="profile-cover">
                    <div
                        class="position-absolute bottom-0 start-0 end-0 p-2 bg-dark bg-opacity-50 text-white small text-center">
                        Gedung Utama & Playground Ramah Anak
                    </div>
                </div>

                <small class="text-muted">
                    <i class="bi bi-info-circle me-1"></i>
                    Gunakan menu Edit Profil untuk mengganti foto sampul.
                </small>
            </div>

            {{-- Kontak dan Media Sosial --}}
            <div class="card-sitaka p-4 bg-white border-0 shadow-sm rounded-3xl mb-4">
                <div class="d-flex align-items-center gap-2 mb-3 pb-3 border-bottom">
                    <div class="profile-section-icon rounded-xl bg-sitaka-light text-sitaka-primary">
                        <i class="bi bi-telephone-inbound fs-5"></i>
                    </div>
                    <div>
                        <h5 class="profile-section-title mb-0">Kontak & Media Sosial</h5>
                        <small class="text-muted">Saluran informasi bagi orang tua siswa.</small>
                    </div>
                </div>

                <div class="d-flex flex-column gap-3">
                    <div>
                        <label class="profile-label">Nomor Telepon Kantor</label>
                        <div class="form-control bg-light border-0 rounded-xl profile-info">
                            <i class="bi bi-telephone text-sitaka-primary me-2"></i>
                            (021) 830-1234
                        </div>
                    </div>

                    <div>
                        <label class="profile-label">WhatsApp Hotline PPDB</label>
                        <div class="form-control bg-light border-0 rounded-xl profile-info">
                            <i class="bi bi-whatsapp text-success me-2"></i>
                            0812-9876-5432
                        </div>
                    </div>

                    <div>
                        <label class="profile-label">Email Resmi</label>
                        <div class="form-control bg-light border-0 rounded-xl profile-info">
                            <i class="bi bi-envelope text-sitaka-primary me-2"></i>
                            info@tkadeirma.sch.id
                        </div>
                    </div>

                    <div>
                        <label class="profile-label">Instagram</label>
                        <div class="form-control bg-light border-0 rounded-xl profile-info">
                            <i class="bi bi-instagram text-danger me-2"></i>
                            @tkadeirma.official
                        </div>
                    </div>

                    <div>
                        <label class="profile-label">Jam Operasional Layanan</label>
                        <div class="form-control bg-light border-0 rounded-xl profile-info">
                            <i class="bi bi-clock text-sitaka-primary me-2"></i>
                            Senin - Jumat: 07.30 - 14.30 WIB
                        </div>
                    </div>
                </div>
            </div>

            {{-- Rekening Bank --}}
            <div class="card-sitaka p-4 bg-white border-0 shadow-sm rounded-3xl mb-4">
                <div class="d-flex align-items-center gap-2 mb-3 pb-3 border-bottom">
                    <div class="profile-section-icon rounded-xl bg-sitaka-light text-sitaka-primary">
                        <i class="bi bi-credit-card-2-front fs-5"></i>
                    </div>
                    <div>
                        <h5 class="profile-section-title mb-0">Rekening Bank Resmi</h5>
                        <small class="text-muted">Informasi administrasi biaya PPDB.</small>
                    </div>
                </div>

                <div class="d-flex flex-column gap-3">
                    <div>
                        <label class="profile-label">Nama Bank</label>
                        <div class="form-control bg-light border-0 rounded-xl profile-info">
                            Bank Syariah Indonesia (BSI)
                        </div>
                    </div>

                    <div>
                        <label class="profile-label">Nomor Rekening</label>
                        <div class="form-control bg-light border-0 rounded-xl profile-info font-monospace fw-bold">
                            7123-4567-8901
                        </div>
                    </div>

                    <div>
                        <label class="profile-label">Atas Nama Rekening</label>
                        <div class="form-control bg-light border-0 rounded-xl profile-info">
                            YAYASAN ADE IRMA SURYANI
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
