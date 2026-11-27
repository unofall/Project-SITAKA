<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulir PPDB — TK Ade Irma</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Nunito:wght@600;700;800;900&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="{{ asset('assets/css/sitaka.css') }}">
    <style>
        body {
            background: #F2FAF5;
            min-height: 100vh;
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        .ppdb-wrapper {
            max-width: 950px;
            margin: auto;
        }

        .ppdb-card {
            background: #fff;
            border-radius: 24px;
            padding: 32px;
            box-shadow: 0 10px 35px rgba(31, 92, 67, .08);
        }

        .stepper {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 32px;
            position: relative;
        }

        .stepper::before {
            content: "";
            position: absolute;
            height: 3px;
            background: #e5eee8;
            left: 10%;
            right: 10%;
            top: 21px;
            z-index: 0;
        }

        .step-item {
            position: relative;
            z-index: 1;
            text-align: center;
            flex: 1;
        }

        .step-circle {
            width: 44px;
            height: 44px;
            border-radius: 50%;
            background: #e5eee8;
            color: #789084;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
            margin: auto auto 8px;
            transition: .2s;
        }

        .step-item.active .step-circle,
        .step-item.completed .step-circle {
            background: #2E7D5B;
            color: #fff;
        }

        .step-item.active .step-label {
            color: #1F5C43;
            font-weight: 800;
        }

        .step-label {
            font-size: 12px;
            color: #89978f;
            font-weight: 600;
        }

        .step-content {
            display: none;
            animation: fadeIn .25s ease;
        }

        .step-content.active {
            display: block;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(8px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .section-heading {
            display: flex;
            align-items: center;
            gap: 12px;
            padding-bottom: 16px;
            margin-bottom: 22px;
            border-bottom: 1px solid rgba(46, 125, 91, .2);
        }

        .section-icon {
            width: 42px;
            height: 42px;
            flex-shrink: 0;
            border-radius: 13px;
            background: #2E7D5B;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
        }

        .form-label {
            font-size: 13px;
            font-weight: 700;
            color: #244b39;
            margin-bottom: 7px;
        }

        .form-control,
        .form-select {
            border-radius: 11px;
            padding: 11px 13px;
            border: 1px solid rgba(46, 125, 91, .25);
            font-size: 13px;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: #2E7D5B;
            box-shadow: 0 0 0 3px rgba(46, 125, 91, .12);
        }

        .input-group-text {
            border-color: rgba(46, 125, 91, .25);
        }

        .upload-card {
            background: #F2FAF5;
            border: 1px solid rgba(46, 125, 91, .2);
            border-radius: 15px;
            padding: 18px;
            height: 100%;
        }

        .upload-icon {
            width: 42px;
            height: 42px;
            border-radius: 12px;
            background: #dcefe3;
            color: #2E7D5B;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            margin-bottom: 12px;
        }

        .step-buttons {
            display: flex;
            justify-content: space-between;
            gap: 12px;
            margin-top: 30px;
            padding-top: 22px;
            border-top: 1px solid #edf2ee;
        }

        .btn-next {
            background: #2E7D5B;
            color: #fff;
            border: 0;
            border-radius: 11px;
            padding: 11px 24px;
            font-size: 13px;
            font-weight: 700;
        }

        .btn-next:hover {
            background: #1F5C43;
            color: #fff;
        }

        .btn-back {
            background: #fff;
            color: #2E7D5B;
            border: 1px solid #2E7D5B;
            border-radius: 11px;
            padding: 11px 24px;
            font-size: 13px;
            font-weight: 700;
        }

        .btn-back:hover {
            background: #F2FAF5;
            color: #1F5C43;
        }

        .review-item {
            display: flex;
            justify-content: space-between;
            gap: 16px;
            padding: 10px 0;
            border-bottom: 1px solid #edf2ee;
            font-size: 13px;
        }

        .review-item span:first-child {
            color: #718078;
        }

        .review-item strong {
            color: #244b39;
            text-align: right;
            overflow-wrap: anywhere;
        }

        @media (max-width: 576px) {
            .ppdb-card {
                padding: 20px 15px;
                border-radius: 18px;
            }

            .stepper {
                margin-bottom: 25px;
            }

            .step-circle {
                width: 36px;
                height: 36px;
                font-size: 13px;
            }

            .stepper::before {
                top: 17px;
            }

            .step-label {
                font-size: 10px;
            }

            .step-buttons {
                flex-direction: column-reverse;
            }

            .step-buttons button,
            .step-buttons a {
                width: 100%;
                text-align: center;
            }

            .section-heading h3 {
                font-size: 15px;
            }
        }
    </style>
</head>
<body>

<div class="container-fluid px-3 px-md-4">
    {{-- HEADER --}}
    <section class="py-5 bg-sitaka-mint text-center">
        <div class="container py-2">
            <h1 class="font-heading display-6 fw-black text-sitaka-dark mb-2">
                Formulir Pendaftaran Siswa Baru
            </h1>
            <p class="text-sitaka-muted mx-auto mb-0" style="max-width: 650px; font-size: 14px;">
                Lengkapi formulir pendaftaran calon peserta didik TK Ade Irma
                melalui beberapa tahapan berikut.
            </p>
        </div>
    </section>

    <section class="py-3 py-md-5 bg-sitaka-mint">
        <div class="ppdb-wrapper">

            <form id="formPendaftaranPPDB" action="{{ route('ppdb.store') }}" method="POST" enctype="multipart/form-data" novalidate
                class="ppdb-card">
                @csrf

                @if ($errors->any() || session('error'))
                    <div class="alert alert-danger rounded-3 small" role="alert">
                        @if (session('error'))
                            <div>{{ session('error') }}</div>
                        @endif
                        @if ($errors->any())
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        @endif
                        <div class="mt-2">Silakan periksa data dan unggah kembali berkas persyaratan.</div>
                    </div>
                @endif
                {{-- STEPPER --}}
                <div class="stepper">
                    <div class="step-item active" data-step="1">
                        <div class="step-circle">1</div>
                        <div class="step-label">Data Siswa</div>
                    </div>

                    <div class="step-item" data-step="2">
                        <div class="step-circle">2</div>
                        <div class="step-label">Orang Tua</div>
                    </div>

                    <div class="step-item" data-step="3">
                        <div class="step-circle">3</div>
                        <div class="step-label">Berkas & Pembayaran</div>
                    </div>

                    <div class="step-item" data-step="4">
                        <div class="step-circle">4</div>
                        <div class="step-label">Konfirmasi</div>
                    </div>
                </div>

                {{-- =========================================
                     STEP 1: DATA CALON SISWA
                ========================================== --}}
                <div class="step-content active" data-content="1">

                    <div class="section-heading">
                        <div class="section-icon">
                            <i class="bi bi-person-fill"></i>
                        </div>
                        <div>
                            <h3 class="font-heading fw-bold text-sitaka-dark mb-1 fs-5">
                                Data Calon Peserta Didik
                            </h3>
                            <small class="text-muted">
                                Isi identitas calon siswa sesuai dokumen resmi.
                            </small>
                        </div>
                    </div>

                    <div class="row g-3">

                        <div class="col-md-6">
                            <label for="nik_anak" class="form-label">
                                NIK Calon Siswa (16 Digit) <span class="text-danger">*</span>
                            </label>
                            <input type="text" id="nik_anak" name="nik_anak" value="{{ old('nik_anak') }}" class="form-control" minlength="16"
                                maxlength="16" pattern="[0-9]{16}" inputmode="numeric"
                                placeholder="Masukkan 16 digit NIK" required>
                            @error('nik_anak')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="nama_lengkap_anak" class="form-label">
                                Nama Lengkap Calon Siswa <span class="text-danger">*</span>
                            </label>
                            <input type="text" id="nama_lengkap_anak" name="nama_lengkap_anak" maxlength="150" value="{{ old('nama_lengkap_anak') }}" class="form-control"
                                placeholder="Nama sesuai Akta Kelahiran" required>
                            @error('nama_lengkap_anak')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-4">
                            <label for="tempat_lahir" class="form-label">
                                Tempat Lahir <span class="text-danger">*</span>
                            </label>
                            <input type="text" id="tempat_lahir" name="tempat_lahir" maxlength="100" value="{{ old('tempat_lahir') }}" class="form-control"
                                placeholder="Kota kelahiran" required>
                            @error('tempat_lahir')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-4">
                            <label for="tanggal_lahir" class="form-label">
                                Tanggal Lahir <span class="text-danger">*</span>
                            </label>
                            <input type="date" id="tanggal_lahir" name="tanggal_lahir" max="{{ now()->toDateString() }}" value="{{ old('tanggal_lahir') }}" class="form-control" required>
                            @error('tanggal_lahir')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-4">
                            <label class="form-label d-block">
                                Jenis Kelamin <span class="text-danger">*</span>
                            </label>
                            <div class="d-flex gap-3 pt-2">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="jenis_kelamin" id="jk_l"
                                        value="Laki-laki" @checked(old('jenis_kelamin') === 'Laki-laki') required>
                                    <label class="form-check-label small" for="jk_l">
                                        Laki-laki
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="jenis_kelamin"
                                        id="jk_p" value="Perempuan" @checked(old('jenis_kelamin') === 'Perempuan')>
                                    <label class="form-check-label small" for="jk_p">
                                        Perempuan
                                    </label>
                                </div>
                            </div>
                            @error('jenis_kelamin')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-4">
                            <label for="agama" class="form-label">
                                Agama <span class="text-danger">*</span>
                            </label>
                            <select id="agama" name="agama" class="form-select" required>
                                <option value="" @selected(!old('agama')) disabled>Pilih Agama</option>
                                <option value="Islam" @selected(old('agama') === 'Islam')>Islam</option>
                                <option value="Kristen Protestan" @selected(old('agama') === 'Kristen Protestan')>Kristen Protestan</option>
                                <option value="Katolik" @selected(old('agama') === 'Katolik')>Katolik</option>
                                <option value="Hindu" @selected(old('agama') === 'Hindu')>Hindu</option>
                                <option value="Buddha" @selected(old('agama') === 'Buddha')>Buddha</option>
                                <option value="Konghucu" @selected(old('agama') === 'Konghucu')>Konghucu</option>
                            </select>
                            @error('agama')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- UKURAN BAJU --}}
                        <div class="col-md-8">
                            <label for="ukuran_baju" class="form-label">
                                Ukuran Baju Seragam <span class="text-danger">*</span>
                            </label>
                            <select id="ukuran_baju" name="ukuran_baju" class="form-select" required>
                                <option value="" @selected(!old('ukuran_baju')) disabled>Pilih Ukuran Baju</option>
                                <option value="S" @selected(old('ukuran_baju') === 'S')>S</option>
                                <option value="M" @selected(old('ukuran_baju') === 'M')>M</option>
                                <option value="L" @selected(old('ukuran_baju') === 'L')>L</option>
                                <option value="XL" @selected(old('ukuran_baju') === 'XL')>XL</option>
                                <option value="Jumbo" @selected(old('ukuran_baju') === 'Jumbo')>Jumbo</option>
                            </select>
                            @error('ukuran_baju')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="anak_ke" class="form-label">
                                Anak Ke- <span class="text-danger">*</span>
                            </label>
                            <input type="number" id="anak_ke" name="anak_ke" value="{{ old('anak_ke') }}" min="1" max="15"
                                class="form-control" placeholder="Contoh: 1" required>
                            @error('anak_ke')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="jumlah_saudara" class="form-label">
                                Jumlah Saudara Kandung
                            </label>
                            <input type="number" id="jumlah_saudara" name="jumlah_saudara" value="{{ old('jumlah_saudara') }}" min="0"
                                max="15" class="form-control" placeholder="Contoh: 2">
                            @error('jumlah_saudara')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                    </div>
                </div>

                {{-- =========================================
                     STEP 2: DATA ORANG TUA
                ========================================== --}}
                <div class="step-content" data-content="2">

                    <div class="section-heading">
                        <div class="section-icon">
                            <i class="bi bi-people-fill"></i>
                        </div>
                        <div>
                            <h3 class="font-heading fw-bold text-sitaka-dark mb-1 fs-5">
                                Data Orang Tua / Wali Murid
                            </h3>
                            <small class="text-muted">
                                Lengkapi data orang tua sebagai kontak utama sekolah.
                            </small>
                        </div>
                    </div>

                    <div class="row g-3">

                        <div class="col-md-6">
                            <label for="nama_ayah" class="form-label">
                                Nama Lengkap Ayah Kandung <span class="text-danger">*</span>
                            </label>
                            <input type="text" id="nama_ayah" name="nama_ayah" maxlength="150" value="{{ old('nama_ayah') }}" class="form-control"
                                placeholder="Nama ayah sesuai KTP" required>
                            @error('nama_ayah')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="pekerjaan_ayah" class="form-label">
                                Pekerjaan Ayah <span class="text-danger">*</span>
                            </label>
                            <input type="text" id="pekerjaan_ayah" name="pekerjaan_ayah" maxlength="100" value="{{ old('pekerjaan_ayah') }}" class="form-control"
                                placeholder="Contoh: Karyawan Swasta" required>
                            @error('pekerjaan_ayah')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="nama_ibu" class="form-label">
                                Nama Lengkap Ibu Kandung <span class="text-danger">*</span>
                            </label>
                            <input type="text" id="nama_ibu" name="nama_ibu" maxlength="150" value="{{ old('nama_ibu') }}" class="form-control"
                                placeholder="Nama ibu sesuai KTP" required>
                            @error('nama_ibu')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="pekerjaan_ibu" class="form-label">
                                Pekerjaan Ibu <span class="text-danger">*</span>
                            </label>
                            <input type="text" id="pekerjaan_ibu" name="pekerjaan_ibu" maxlength="100" value="{{ old('pekerjaan_ibu') }}" class="form-control"
                                placeholder="Contoh: Ibu Rumah Tangga" required>
                            @error('pekerjaan_ibu')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="no_whatsapp" class="form-label">
                                Nomor WhatsApp Aktif Wali <span class="text-danger">*</span>
                            </label>
                            <div class="input-group">
                                <span class="input-group-text bg-light text-success">
                                    <i class="bi bi-whatsapp"></i>
                                </span>
                                <input type="tel" id="no_whatsapp" name="no_whatsapp" maxlength="20" pattern="\+?[0-9]{8,19}" value="{{ old('no_whatsapp') }}" class="form-control"
                                    placeholder="Contoh: 081234567890" required>
                            </div>
                            @error('no_whatsapp')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                            <small class="text-muted">
                                Digunakan sebagai kontak pendaftaran.
                            </small>
                        </div>

                        <div class="col-md-6">
                            <label for="email_ortu" class="form-label">
                                Alamat Email Orang Tua (Opsional)
                            </label>
                            <input type="email" id="email_ortu" name="email_ortu" maxlength="150" value="{{ old('email_ortu') }}" class="form-control"
                                placeholder="orangtua@gmail.com">
                            @error('email_ortu')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12">
                            <label for="alamat_domisili" class="form-label">
                                Alamat Lengkap Domisili <span class="text-danger">*</span>
                            </label>
                            <textarea id="alamat_domisili" name="alamat_domisili" maxlength="2000" rows="3" class="form-control"
                                placeholder="Nama jalan, RT/RW, kelurahan, kecamatan, kota/kabupaten" required>{{ old('alamat_domisili') }}</textarea>
                            @error('alamat_domisili')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                    </div>
                </div>

                {{-- =========================================
                     STEP 3: UNGGAH BERKAS
                ========================================== --}}
                <div class="step-content" data-content="3">

                    <div class="section-heading">
                        <div class="section-icon">
                            <i class="bi bi-cloud-arrow-up-fill"></i>
                        </div>
                        <div>
                            <h3 class="font-heading fw-bold text-sitaka-dark mb-1 fs-5">
                                Berkas Persyaratan & Pembayaran
                            </h3>
                            <small class="text-muted">
                                Unggah dokumen dengan gambar yang jelas dan mudah dibaca.
                            </small>
                        </div>
                    </div>

                    <div class="alert alert-info border-0 rounded-3 small">
                        <i class="bi bi-info-circle-fill me-1"></i>
                        Akta, KK, dan bukti pembayaran: JPG, JPEG, PNG, atau PDF. Pas foto: JPG, JPEG, atau PNG. Maksimal 2 MB per berkas.
                    </div>

                    <div class="row g-3">

                        <div class="col-md-4">
                            <div class="upload-card">
                                <div class="upload-icon">
                                    <i class="bi bi-file-earmark-person"></i>
                                </div>
                                <label for="berkas_akta" class="form-label">
                                    Akta Kelahiran <span class="text-danger">*</span>
                                </label>
                                <p class="text-muted small">
                                    Scan atau foto Akta Kelahiran anak.
                                </p>
                                <input type="file" id="berkas_akta" name="berkas_akta"
                                    class="form-control form-control-sm" accept=".jpg,.jpeg,.png,.pdf" required>
                                @error('berkas_akta')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="upload-card">
                                <div class="upload-icon">
                                    <i class="bi bi-people"></i>
                                </div>
                                <label for="berkas_kk" class="form-label">
                                    Kartu Keluarga <span class="text-danger">*</span>
                                </label>
                                <p class="text-muted small">
                                    Scan atau foto Kartu Keluarga terbaru.
                                </p>
                                <input type="file" id="berkas_kk" name="berkas_kk"
                                    class="form-control form-control-sm" accept=".jpg,.jpeg,.png,.pdf" required>
                                @error('berkas_kk')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="upload-card">
                                <div class="upload-icon">
                                    <i class="bi bi-image"></i>
                                </div>
                                <label for="berkas_foto" class="form-label">
                                    Pas Foto Anak <span class="text-danger">*</span>
                                </label>
                                <p class="text-muted small">
                                    Pas foto berwarna ukuran 3x4.
                                </p>
                                <input type="file" id="berkas_foto" name="berkas_foto"
                                    class="form-control form-control-sm" accept=".jpg,.jpeg,.png" required>
                                @error('berkas_foto')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                    </div>

                    {{-- INFORMASI PEMBAYARAN --}}
                    <div class="mt-4 p-3 p-md-4 bg-sitaka-mint rounded-3 border">
                        <h5 class="font-heading fw-bold text-sitaka-dark mb-2">
                            <i class="bi bi-bank me-2"></i>Pembayaran Pendaftaran
                        </h5>
                        @if (config('ppdb.pembayaran.demo', true))
                            <div class="alert alert-warning small mb-3">
                                Rekening sementara untuk pengujian. Jangan melakukan transfer sebelum sekolah mengonfirmasi rekening dan nominal resmi.
                            </div>
                        @endif
                        <div class="review-item"><span>Nama Bank</span><strong>{{ config('ppdb.pembayaran.bank') }}</strong></div>
                        <div class="review-item"><span>Nomor Rekening</span><strong>{{ config('ppdb.pembayaran.rekening') }}</strong></div>
                        <div class="review-item"><span>Atas Nama</span><strong>{{ config('ppdb.pembayaran.atas_nama') }}</strong></div>
                        <div class="review-item"><span>Biaya Pendaftaran</span><strong>{{ config('ppdb.pembayaran.nominal') === null ? 'Belum ditentukan' : 'Rp ' . number_format((int) config('ppdb.pembayaran.nominal'), 0, ',', '.') }}</strong></div>
                        <p class="small text-muted mt-3 mb-0">Simpan bukti transfer dan unggah di bawah. Pembayaran diverifikasi secara manual oleh sekolah.</p>
                    </div>
                    <div class="upload-card mt-3">
                        <div class="upload-icon"><i class="bi bi-receipt"></i></div>
                        <label for="bukti_pembayaran" class="form-label">Bukti Pembayaran <span class="text-danger">*</span></label>
                        <p class="text-muted small">Unggah bukti transfer (JPG, JPEG, PNG, atau PDF; maksimal 2 MB).</p>
                        <input type="file" id="bukti_pembayaran" name="bukti_pembayaran"
                            class="form-control form-control-sm" accept=".jpg,.jpeg,.png,.pdf" required>
                        @error('bukti_pembayaran')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                {{-- =========================================
                     STEP 4: KONFIRMASI
                ========================================== --}}
                <div class="step-content" data-content="4">

                    <div class="section-heading">
                        <div class="section-icon">
                            <i class="bi bi-clipboard-check-fill"></i>
                        </div>
                        <div>
                            <h3 class="font-heading fw-bold text-sitaka-dark mb-1 fs-5">
                                Konfirmasi Pendaftaran
                            </h3>
                            <small class="text-muted">
                                Periksa kembali data sebelum mengirim formulir.
                            </small>
                        </div>
                    </div>

                    <div class="mb-4">
                        <h6 class="fw-bold text-sitaka-primary mb-2">
                            <i class="bi bi-person-fill me-1"></i> Data Calon Siswa
                        </h6>
                        <div class="review-item">
                            <span>NIK Anak</span>
                            <strong id="review_nik">-</strong>
                        </div>
                        <div class="review-item">
                            <span>Nama Lengkap</span>
                            <strong id="review_nama">-</strong>
                        </div>
                        <div class="review-item">
                            <span>Kelompok Kelas</span>
                            <strong id="review_kelas">-</strong>
                        </div>
                        <div class="review-item">
                            <span>Jenis Kelamin</span>
                            <strong id="review_jk">-</strong>
                        </div>
                        <div class="review-item">
                            <span>Tempat, Tanggal Lahir</span>
                            <strong id="review_lahir">-</strong>
                        </div>
                        <div class="review-item">
                            <span>Agama</span>
                            <strong id="review_agama">-</strong>
                        </div>
                        <div class="review-item">
                            <span>Ukuran Baju</span>
                            <strong id="review_baju">-</strong>
                        </div>
                        <div class="review-item">
                            <span>Anak Ke-</span>
                            <strong id="review_anak_ke">-</strong>
                        </div>
                        <div class="review-item">
                            <span>Jumlah Saudara Kandung</span>
                            <strong id="review_jumlah_saudara">-</strong>
                        </div>
                    </div>

                    <div class="mb-4">
                        <h6 class="fw-bold text-sitaka-primary mb-2">
                            <i class="bi bi-people-fill me-1"></i> Data Orang Tua
                        </h6>
                        <div class="review-item">
                            <span>Nama Ayah</span>
                            <strong id="review_ayah">-</strong>
                        </div>
                        <div class="review-item">
                            <span>Pekerjaan Ayah</span>
                            <strong id="review_pekerjaan_ayah">-</strong>
                        </div>
                        <div class="review-item">
                            <span>Nama Ibu</span>
                            <strong id="review_ibu">-</strong>
                        </div>
                        <div class="review-item">
                            <span>Pekerjaan Ibu</span>
                            <strong id="review_pekerjaan_ibu">-</strong>
                        </div>
                        <div class="review-item">
                            <span>WhatsApp</span>
                            <strong id="review_wa">-</strong>
                        </div>
                        <div class="review-item">
                            <span>Email</span>
                            <strong id="review_email">-</strong>
                        </div>
                        <div class="review-item">
                            <span>Alamat</span>
                            <strong id="review_alamat">-</strong>
                        </div>
                    </div>

                    <div class="mb-4">
                        <h6 class="fw-bold text-sitaka-primary mb-2">
                            <i class="bi bi-file-earmark-check me-1"></i> Berkas Persyaratan
                        </h6>
                        <div class="review-item">
                            <span>Akta Kelahiran</span>
                            <strong id="review_akta">-</strong>
                        </div>
                        <div class="review-item">
                            <span>Kartu Keluarga</span>
                            <strong id="review_kk">-</strong>
                        </div>
                        <div class="review-item">
                            <span>Pas Foto Anak</span>
                            <strong id="review_foto">-</strong>
                        </div>
                        <div class="review-item">
                            <span>Bukti Pembayaran</span>
                            <strong id="review_pembayaran">-</strong>
                        </div>
                    </div>

                    <div class="p-3 bg-sitaka-mint rounded-3 mb-4">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="pernyataan_ortu" name="pernyataan_ortu" value="1" @checked(old('pernyataan_ortu')) required>
                            <label class="form-check-label small text-sitaka-dark" for="pernyataan_ortu">
                                Saya menyatakan bahwa seluruh data yang diisi
                                adalah benar dan sesuai dokumen resmi. Saya
                                bersedia mengikuti ketentuan PPDB TK Ade Irma.
                            </label>
                            @error('pernyataan_ortu')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                </div>

                {{-- NAVIGASI --}}
                <div class="step-buttons">
                    <button type="button" id="btnPrevious" class="btn-back" style="display:none;">
                        <i class="bi bi-arrow-left me-1"></i> Kembali
                    </button>

                    <a href="{{ route('ppdb.info') }}" style="text-decoration:none;" id="btnCancel"
                        class="btn-back">
                        Kembali ke Informasi
                    </a>

                    <button type="button" id="btnNext" class="btn-next ms-auto">
                        Selanjutnya <i class="bi bi-arrow-right ms-1"></i>
                    </button>

                    <button type="submit" id="btnSubmit" class="btn-next ms-auto" style="display:none;">
                        <i class="bi bi-send-fill me-1"></i>
                        Kirim Formulir
                    </button>
                </div>

            </form>
        </div>
    </section>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const form = document.getElementById('formPendaftaranPPDB');
        const contents = document.querySelectorAll('.step-content');
        const stepItems = document.querySelectorAll('.step-item');

        const btnNext = document.getElementById('btnNext');
        const btnPrevious = document.getElementById('btnPrevious');
        const btnSubmit = document.getElementById('btnSubmit');
        const btnCancel = document.getElementById('btnCancel');

        let currentStep = 1;
        const totalSteps = 4;

        function showStep(step) {
            currentStep = step;

            contents.forEach(content => {
                content.classList.toggle(
                    'active',
                    Number(content.dataset.content) === step
                );
            });

            stepItems.forEach(item => {
                const itemStep = Number(item.dataset.step);

                item.classList.toggle('active', itemStep === step);
                item.classList.toggle('completed', itemStep < step);

                const circle = item.querySelector('.step-circle');

                if (itemStep < step) {
                    circle.innerHTML = '<i class="bi bi-check-lg"></i>';
                } else {
                    circle.textContent = itemStep;
                }
            });

            btnPrevious.style.display = step === 1 ? 'none' : 'inline-block';
            btnCancel.style.display = step === 1 ? 'inline-block' : 'none';
            btnNext.style.display = step === totalSteps ? 'none' : 'inline-block';
            btnSubmit.style.display = step === totalSteps ? 'inline-block' : 'none';

            window.scrollTo({
                top: document.querySelector('.ppdb-card').offsetTop - 20,
                behavior: 'smooth'
            });

            if (step === 4) {
                updateReview();
            }
        }

        function validateCurrentStep() {
            const currentContent = document.querySelector(
                `.step-content[data-content="${currentStep}"]`
            );

            const fields = currentContent.querySelectorAll(
                'input, select, textarea'
            );

            for (const field of fields) {
                if (!field.checkValidity()) {
                    field.reportValidity();
                    field.focus();
                    return false;
                }

                if (field.type === 'file' && field.files.length > 0) {
                    const file = field.files[0];
                    const maxSize = 2 * 1024 * 1024;

                    if (file.size > maxSize) {
                        alert('Ukuran file maksimal 2 MB.');
                        field.value = '';
                        field.focus();
                        return false;
                    }
                }
            }
            return true;
        }

        function getValue(name) {
            const field = form.elements[name];
            if (!field) return '-';
            if (field instanceof RadioNodeList) {
                return field.value || '-';
            }
            return field.value || '-';
        }

        function updateReview() {
            document.getElementById('review_nik').textContent =
                getValue('nik_anak');

            document.getElementById('review_nama').textContent =
                getValue('nama_lengkap_anak');

            document.getElementById('review_kelas').textContent =
                'Ditentukan oleh sekolah';

            document.getElementById('review_jk').textContent =
                getValue('jenis_kelamin');

            document.getElementById('review_lahir').textContent =
                getValue('tempat_lahir') + ', ' + getValue('tanggal_lahir');

            document.getElementById('review_agama').textContent =
                getValue('agama');

            document.getElementById('review_baju').textContent =
                getValue('ukuran_baju');

            document.getElementById('review_ayah').textContent =
                getValue('nama_ayah');

            document.getElementById('review_ibu').textContent =
                getValue('nama_ibu');

            document.getElementById('review_wa').textContent =
                getValue('no_whatsapp');

            document.getElementById('review_email').textContent =
                getValue('email_ortu');

            document.getElementById('review_alamat').textContent =
                getValue('alamat_domisili');

            ['anak_ke', 'jumlah_saudara', 'pekerjaan_ayah', 'pekerjaan_ibu'].forEach(name => {
                document.getElementById('review_' + name).textContent = getValue(name);
            });

            const bukti = form.elements['bukti_pembayaran'].files[0];
            document.getElementById('review_pembayaran').textContent = bukti ? bukti.name : '-';

            ['akta', 'kk', 'foto'].forEach(type => {
                const file = form.elements['berkas_' + type].files[0];
                document.getElementById('review_' + type).textContent = file ? file.name : '-';
            });
        }

        btnNext.addEventListener('click', function() {
            if (!validateCurrentStep()) return;

            if (currentStep < totalSteps) {
                showStep(currentStep + 1);
            }
        });

        btnPrevious.addEventListener('click', function() {
            if (currentStep > 1) {
                showStep(currentStep - 1);
            }
        });

        form.addEventListener('submit', function(event) {
            if (currentStep !== totalSteps) {
                event.preventDefault();
                if (validateCurrentStep()) showStep(currentStep + 1);
                return;
            }
            // Validasi semua tahap sebelum mengirim form ke Laravel.
            for (let step = 1; step <= totalSteps; step++) {
                const content = document.querySelector(`.step-content[data-content="${step}"]`);
                const fields = content.querySelectorAll('input, select, textarea');
                const invalid = Array.from(fields).some(field => !field.checkValidity() ||
                    (field.type === 'file' && field.files.length && field.files[0].size > 2 * 1024 * 1024));

                if (invalid) {
                    event.preventDefault();
                    showStep(step);
                    validateCurrentStep();
                    return;
                }
            }

            // Tidak ada preventDefault jika valid: browser mengirim POST asli.
            if (btnSubmit.disabled) {
                event.preventDefault();
                return;
            }
            btnSubmit.disabled = true;
            btnSubmit.textContent = 'Mengirim formulir...';
        });

        const errorFields = {{ \Illuminate\Support\Js::from($errors->keys()) }};
        const firstErrorStep = Array.from(contents).find(content =>
            Array.from(content.querySelectorAll('[name]')).some(field => errorFields.includes(field.name))
        );
        showStep(firstErrorStep ? Number(firstErrorStep.dataset.content) : 1);

    });
</script>

</body>
</html>
