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

            <form id="formPendaftaranPPDB" action="#" method="POST" enctype="multipart/form-data"
                class="ppdb-card">
                @csrf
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
                        <div class="step-label">Berkas</div>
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
                            <input type="text" id="nik_anak" name="nik_anak" class="form-control" minlength="16"
                                maxlength="16"pattern="[0-9]{16}" inputmode="numeric"
                                placeholder="Masukkan 16 digit NIK" required>
                        </div>

                        {{-- <div class="col-md-6">
                            <label for="jenjang_kelas" class="form-label">
                                Pilihan Kelompok Kelas <span class="text-danger">*</span>
                            </label>
                            <select id="jenjang_kelas" name="jenjang_kelas" class="form-select" required>
                                <option value="" selected disabled>Pilih Jenjang Kelas</option>
                                <option value="TK A">TK A (Usia 4–5 Tahun)</option>
                                <option value="TK B">TK B (Usia 5–6 Tahun)</option>
                            </select>
                        </div> --}}

                        <div class="col-md-6">
                            <label for="nama_lengkap_anak" class="form-label">
                                Nama Lengkap Calon Siswa <span class="text-danger">*</span>
                            </label>
                            <input type="text" id="nama_lengkap_anak" name="nama_lengkap_anak" class="form-control"
                                placeholder="Nama sesuai Akta Kelahiran" required>
                        </div>

                        <div class="col-md-4">
                            <label for="tempat_lahir" class="form-label">
                                Tempat Lahir <span class="text-danger">*</span>
                            </label>
                            <input type="text" id="tempat_lahir" name="tempat_lahir" class="form-control"
                                placeholder="Kota kelahiran" required>
                        </div>

                        <div class="col-md-4">
                            <label for="tanggal_lahir" class="form-label">
                                Tanggal Lahir <span class="text-danger">*</span>
                            </label>
                            <input type="date" id="tanggal_lahir" name="tanggal_lahir" class="form-control" required>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label d-block">
                                Jenis Kelamin <span class="text-danger">*</span>
                            </label>
                            <div class="d-flex gap-3 pt-2">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="jenis_kelamin" id="jk_l"
                                        value="Laki-laki" required>
                                    <label class="form-check-label small" for="jk_l">
                                        Laki-laki
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="jenis_kelamin"
                                        id="jk_p" value="Perempuan">
                                    <label class="form-check-label small" for="jk_p">
                                        Perempuan
                                    </label>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <label for="agama" class="form-label">
                                Agama <span class="text-danger">*</span>
                            </label>
                            <select id="agama" name="agama" class="form-select" required>
                                <option value="" selected disabled>Pilih Agama</option>
                                <option value="Islam">Islam</option>
                                <option value="Kristen Protestan">Kristen Protestan</option>
                                <option value="Katolik">Katolik</option>
                                <option value="Hindu">Hindu</option>
                                <option value="Buddha">Buddha</option>
                                <option value="Konghucu">Konghucu</option>
                            </select>
                        </div>

                        {{-- UKURAN BAJU --}}
                        <div class="col-md-8">
                            <label for="ukuran_baju" class="form-label">
                                Ukuran Baju Seragam <span class="text-danger">*</span>
                            </label>
                            <select id="ukuran_baju" name="ukuran_baju" class="form-select" required>
                                <option value="" selected disabled>Pilih Ukuran Baju</option>
                                <option value="S">S</option>
                                <option value="M">M</option>
                                <option value="L">L</option>
                                <option value="XL">XL</option>
                                <option value="Jumbo">Jumbo</option>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label for="anak_ke" class="form-label">
                                Anak Ke- <span class="text-danger">*</span>
                            </label>
                            <input type="number" id="anak_ke" name="anak_ke" min="1" max="15"
                                class="form-control" placeholder="Contoh: 1" required>
                        </div>

                        <div class="col-md-6">
                            <label for="jumlah_saudara" class="form-label">
                                Jumlah Saudara Kandung
                            </label>
                            <input type="number" id="jumlah_saudara" name="jumlah_saudara" min="0"
                                max="15" class="form-control" placeholder="Contoh: 2">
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
                            <input type="text" id="nama_ayah" name="nama_ayah" class="form-control"
                                placeholder="Nama ayah sesuai KTP" required>
                        </div>

                        <div class="col-md-6">
                            <label for="pekerjaan_ayah" class="form-label">
                                Pekerjaan Ayah <span class="text-danger">*</span>
                            </label>
                            <input type="text" id="pekerjaan_ayah" name="pekerjaan_ayah" class="form-control"
                                placeholder="Contoh: Karyawan Swasta" required>
                        </div>

                        <div class="col-md-6">
                            <label for="nama_ibu" class="form-label">
                                Nama Lengkap Ibu Kandung <span class="text-danger">*</span>
                            </label>
                            <input type="text" id="nama_ibu" name="nama_ibu" class="form-control"
                                placeholder="Nama ibu sesuai KTP" required>
                        </div>

                        <div class="col-md-6">
                            <label for="pekerjaan_ibu" class="form-label">
                                Pekerjaan Ibu <span class="text-danger">*</span>
                            </label>
                            <input type="text" id="pekerjaan_ibu" name="pekerjaan_ibu" class="form-control"
                                placeholder="Contoh: Ibu Rumah Tangga" required>
                        </div>

                        <div class="col-md-6">
                            <label for="no_whatsapp" class="form-label">
                                Nomor WhatsApp Aktif Wali <span class="text-danger">*</span>
                            </label>
                            <div class="input-group">
                                <span class="input-group-text bg-light text-success">
                                    <i class="bi bi-whatsapp"></i>
                                </span>
                                <input type="tel" id="no_whatsapp" name="no_whatsapp" class="form-control"
                                    placeholder="Contoh: 081234567890" required>
                            </div>
                            <small class="text-muted">
                                Digunakan untuk notifikasi pendaftaran.
                            </small>
                        </div>

                        <div class="col-md-6">
                            <label for="email_ortu" class="form-label">
                                Alamat Email Orang Tua (Opsional)
                            </label>
                            <input type="email" id="email_ortu" name="email_ortu" class="form-control"
                                placeholder="orangtua@gmail.com">
                        </div>

                        <div class="col-12">
                            <label for="alamat_domisili" class="form-label">
                                Alamat Lengkap Domisili <span class="text-danger">*</span>
                            </label>
                            <textarea id="alamat_domisili" name="alamat_domisili" rows="3" class="form-control"
                                placeholder="Nama jalan, RT/RW, kelurahan, kecamatan, kota/kabupaten" required></textarea>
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
                                Unggah Berkas Persyaratan
                            </h3>
                            <small class="text-muted">
                                Unggah dokumen dengan gambar yang jelas dan mudah dibaca.
                            </small>
                        </div>
                    </div>

                    <div class="alert alert-info border-0 rounded-3 small">
                        <i class="bi bi-info-circle-fill me-1"></i>
                        Format berkas JPG, JPEG, PNG, atau PDF. Maksimal ukuran 2 MB per berkas.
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
                            </div>
                        </div>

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
                            <span>Nama Ibu</span>
                            <strong id="review_ibu">-</strong>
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

                    <div class="p-3 bg-sitaka-mint rounded-3 mb-4">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="pernyataan_ortu" required>
                            <label class="form-check-label small text-sitaka-dark" for="pernyataan_ortu">
                                Saya menyatakan bahwa seluruh data yang diisi
                                adalah benar dan sesuai dokumen resmi. Saya
                                bersedia mengikuti ketentuan PPDB TK Ade Irma.
                            </label>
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

{{-- MODAL SUKSES --}}
<div class="modal fade" id="modalSuksesPPDB" tabindex="-1" aria-labelledby="modalSuksesPPDBLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-0 shadow">
            <div class="modal-body text-center p-4 p-md-5">
                <div class="rounded-circle bg-success bg-opacity-10 text-success
                            d-flex align-items-center justify-content-center mx-auto mb-3"
                    style="width:70px;height:70px;">
                    <i class="bi bi-check-circle-fill fs-1"></i>
                </div>

                <h4 class="font-heading fw-bold text-sitaka-dark">
                    Formulir Berhasil Dikirim!
                </h4>
                <p class="text-muted small">
                    Terima kasih telah melakukan pendaftaran di TK Ade Irma.
                    Silakan tunggu proses verifikasi berkas oleh admin.
                </p>

                <div class="bg-sitaka-mint rounded-3 p-3 mb-3 text-start">
                    <small class="text-muted d-block">NIK Calon Siswa</small>
                    <strong id="successNik">-</strong>
                    <hr>
                    <small class="text-muted d-block">Nama Calon Siswa</small>
                    <strong id="successNama">-</strong>
                </div>

                <button type="button" class="btn-next w-100" data-bs-dismiss="modal">
                    Selesai
                </button>
            </div>
        </div>
    </div>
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
                getValue('jenjang_kelas');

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
            event.preventDefault();

            if (!validateCurrentStep()) return;

            document.getElementById('successNik').textContent =
                getValue('nik_anak');

            document.getElementById('successNama').textContent =
                getValue('nama_lengkap_anak');

            const modal = new bootstrap.Modal(
                document.getElementById('modalSuksesPPDB')
            );

            modal.show();
        });

        showStep(1);
    });
</script>

{{-- @endsection --}}
