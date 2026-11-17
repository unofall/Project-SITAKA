{{-- @extends('layouts.company-profile')

@section('title', 'Formulir Pendaftaran Siswa Baru (PPDB) — TK Ade Irma')
@section('meta_description', 'Formulir pendaftaran online peserta didik baru TK Ade Irma. Isi data anak, data orang tua, dan unggah berkas akta kelahiran, KK, serta pas foto anak.')

@section('content') --}}

<head>
        <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Masuk ke SIATAKA — TK Ade Irma</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@600;700;800;900&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Bootstrap 5.3 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- SITAKA Custom CSS -->
    <link rel="stylesheet" href="{{ url('assets/sitaka.css') }}">

    <style>
        body {
            background-color: #F2FAF5;
            min-height: 100vh;
        }
        .auth-split-wrapper {
            min-height: 100vh;
        }
        .auth-sidebar {
            background: linear-gradient(135deg, #1F5C43 0%, #2E7D5B 100%);
            position: relative;
            overflow: hidden;
        }
        .form-control-sitaka {
            border-radius: 0.875rem;
            padding: 0.75rem 1rem;
            border: 1px solid rgba(46, 125, 91, 0.25);
            background-color: #ffffff;
            transition: all 0.2s ease;
        }
        .form-control-sitaka:focus {
            border-color: #2E7D5B;
            box-shadow: 0 0 0 4px rgba(46, 125, 91, 0.15);
            outline: none;
        }
    </style>
</head>

<div class="container-fluid">
    <section class="py-5 bg-sitaka-mint position-relative overflow-hidden border-success border-opacity-10">

        <div class="container position-relative z-1 py-3 text-center">
            <h1 class="font-heading display-6 fw-black text-sitaka-dark mb-2">
                Formulir Pendaftaran Siswa Baru
            </h1>
            <p class="text-sitaka-muted lead fs-6 mx-auto mb-0" style="max-width: 680px;">
                Lengkapi biodata calon siswa, data orang tua, serta unggah berkas persyaratan di bawah ini. Akun wali murid akan diaktivasi oleh Admin setelah berkas diverifikasi.
            </p>
        </div>
    </section>

    <section class="pb-5 py-lg-6 bg-sitaka-mint">
        <div class="container py-2">
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <form id="formPendaftaranPPDB" action="#" method="POST" enctype="multipart/form-data" class="card-sitaka p-4 p-md-5 bg-white shadow-lg border-0 rounded-3xl" onsubmit="handlePPDBSubmit(event)">
                        @csrf

                        {{-- ==================================================
                             BAGIAN 1: DATA CALON SISWA
                             ================================================== --}}
                        <div class="mb-5">
                            <div class="d-flex align-items-center gap-3 pb-3 mb-4 border-bottom border-success border-opacity-25">
                                <div class="rounded-2xl bg-sitaka-primary text-white font-heading fw-bold d-flex align-items-center justify-content-center" style="width: 44px; height: 44px;">
                                    01
                                </div>
                                <div>
                                    <h3 class="font-heading fs-5 fw-bold text-sitaka-dark mb-0">Data Calon Peserta Didik</h3>
                                    <small class="text-muted">Pastikan data anak sesuai dengan Akta Kelahiran dan Kartu Keluarga.</small>
                                </div>
                            </div>

                            <div class="row g-3">
                                {{-- NIK Anak --}}
                                <div class="col-md-6">
                                    <label for="nik_anak" class="form-label small fw-bold text-sitaka-dark">
                                        NIK Calon Siswa (16 Digit) <span class="text-danger">*</span>
                                    </label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-end-0 rounded-start-xl text-muted">
                                            <i class="bi bi-card-text"></i>
                                        </span>
                                        <input type="text" id="nik_anak" name="nik_anak" required minlength="16" maxlength="16" pattern="[0-9]{16}"
                                               class="form-control rounded-end-xl shadow-none py-2.5 border-success border-opacity-25"
                                               placeholder="Contoh: 3171012345670001">
                                    </div>
                                </div>

                                {{-- Jenjang Kelas --}}
                                <div class="col-md-6">
                                    <label for="jenjang_kelas" class="form-label small fw-bold text-sitaka-dark">
                                        Pilihan Kelompok Kelas <span class="text-danger">*</span>
                                    </label>
                                    <select id="jenjang_kelas" name="jenjang_kelas" required class="form-select rounded-xl shadow-none py-2.5 border-success border-opacity-25">
                                        <option value="" selected disabled>Pilih Jenjang Kelas</option>
                                        <option value="TK A">TK A (Usia 4 – 5 Tahun)</option>
                                        <option value="TK B">TK B (Usia 5 – 6 Tahun)</option>
                                    </select>
                                </div>

                                {{-- Nama Lengkap Anak --}}
                                <div class="col-md-8">
                                    <label for="nama_lengkap_anak" class="form-label small fw-bold text-sitaka-dark">
                                        Nama Lengkap Calon Siswa <span class="text-danger">*</span>
                                    </label>
                                    <input type="text" id="nama_lengkap_anak" name="nama_lengkap_anak" required
                                           class="form-control rounded-xl shadow-none py-2.5 border-success border-opacity-25"
                                           placeholder="Nama lengkap sesuai Akta Kelahiran">
                                </div>

                                {{-- Jenis Kelamin --}}
                                <div class="col-md-4">
                                    <label class="form-label small fw-bold text-sitaka-dark d-block">
                                        Jenis Kelamin <span class="text-danger">*</span>
                                    </label>
                                    <div class="d-flex gap-4 pt-1">
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="jenis_kelamin" id="jk_l" value="Laki-laki" required>
                                            <label class="form-check-label small" for="jk_l">Laki-laki</label>
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="jenis_kelamin" id="jk_p" value="Perempuan">
                                            <label class="form-check-label small" for="jk_p">Perempuan</label>
                                        </div>
                                    </div>
                                </div>

                                {{-- Tempat Lahir --}}
                                <div class="col-md-6">
                                    <label for="tempat_lahir" class="form-label small fw-bold text-sitaka-dark">
                                        Tempat Lahir <span class="text-danger">*</span>
                                    </label>
                                    <input type="text" id="tempat_lahir" name="tempat_lahir" required
                                           class="form-control rounded-xl shadow-none py-2.5 border-success border-opacity-25"
                                           placeholder="Kota kelahiran">
                                </div>

                                {{-- Tanggal Lahir --}}
                                <div class="col-md-6">
                                    <label for="tanggal_lahir" class="form-label small fw-bold text-sitaka-dark">
                                        Tanggal Lahir <span class="text-danger">*</span>
                                    </label>
                                    <input type="date" id="tanggal_lahir" name="tanggal_lahir" required
                                           class="form-control rounded-xl shadow-none py-2.5 border-success border-opacity-25">
                                </div>

                                {{-- Agama --}}
                                <div class="col-md-4">
                                    <label for="agama" class="form-label small fw-bold text-sitaka-dark">
                                        Agama <span class="text-danger">*</span>
                                    </label>
                                    <select id="agama" name="agama" required class="form-select rounded-xl shadow-none py-2.5 border-success border-opacity-25">
                                        <option value="" selected disabled>Pilih Agama</option>
                                        <option value="Islam">Islam</option>
                                        <option value="Kristen Protestan">Kristen Protestan</option>
                                        <option value="Katolik">Katolik</option>
                                        <option value="Hindu">Hindu</option>
                                        <option value="Buddha">Buddha</option>
                                        <option value="Konghucu">Konghucu</option>
                                    </select>
                                </div>

                                {{-- Anak Ke- --}}
                                <div class="col-md-4">
                                    <label for="anak_ke" class="form-label small fw-bold text-sitaka-dark">
                                        Anak Ke- <span class="text-danger">*</span>
                                    </label>
                                    <input type="number" id="anak_ke" name="anak_ke" min="1" max="15" required
                                           class="form-control rounded-xl shadow-none py-2.5 border-success border-opacity-25" placeholder="1">
                                </div>

                                {{-- Jumlah Saudara --}}
                                <div class="col-md-4">
                                    <label for="jumlah_saudara" class="form-label small fw-bold text-sitaka-dark">
                                        Jumlah Saudara Kandung
                                    </label>
                                    <input type="number" id="jumlah_saudara" name="jumlah_saudara" min="0" max="15"
                                           class="form-control rounded-xl shadow-none py-2.5 border-success border-opacity-25" placeholder="0">
                                </div>
                            </div>
                        </div>


                        {{-- ==================================================
                             BAGIAN 2: DATA ORANG TUA / WALI
                             ================================================== --}}
                        <div class="mb-5">
                            <div class="d-flex align-items-center gap-3 pb-3 mb-4 border-bottom border-success border-opacity-25">
                                <div class="rounded-2xl bg-sitaka-primary text-white font-heading fw-bold d-flex align-items-center justify-content-center" style="width: 44px; height: 44px;">
                                    02
                                </div>
                                <div>
                                    <h3 class="font-heading fs-5 fw-bold text-sitaka-dark mb-0">Data Orang Tua / Wali Murid</h3>
                                    <small class="text-muted">Data kontak untuk pemberitahuan seleksi, verifikasi, dan administrasi sekolah.</small>
                                </div>
                            </div>

                            <div class="row g-3">
                                {{-- Nama Ayah --}}
                                <div class="col-md-6">
                                    <label for="nama_ayah" class="form-label small fw-bold text-sitaka-dark">
                                        Nama Lengkap Ayah Kandung <span class="text-danger">*</span>
                                    </label>
                                    <input type="text" id="nama_ayah" name="nama_ayah" required
                                           class="form-control rounded-xl shadow-none py-2.5 border-success border-opacity-25"
                                           placeholder="Nama ayah sesuai KTP">
                                </div>

                                {{-- Pekerjaan Ayah --}}
                                <div class="col-md-6">
                                    <label for="pekerjaan_ayah" class="form-label small fw-bold text-sitaka-dark">
                                        Pekerjaan Ayah <span class="text-danger">*</span>
                                    </label>
                                    <input type="text" id="pekerjaan_ayah" name="pekerjaan_ayah" required
                                           class="form-control rounded-xl shadow-none py-2.5 border-success border-opacity-25"
                                           placeholder="Contoh: Karyawan Swasta / Wiraswasta / PNS">
                                </div>

                                {{-- Nama Ibu --}}
                                <div class="col-md-6">
                                    <label for="nama_ibu" class="form-label small fw-bold text-sitaka-dark">
                                        Nama Lengkap Ibu Kandung <span class="text-danger">*</span>
                                    </label>
                                    <input type="text" id="nama_ibu" name="nama_ibu" required
                                           class="form-control rounded-xl shadow-none py-2.5 border-success border-opacity-25"
                                           placeholder="Nama ibu sesuai KTP">
                                </div>

                                {{-- Pekerjaan Ibu --}}
                                <div class="col-md-6">
                                    <label for="pekerjaan_ibu" class="form-label small fw-bold text-sitaka-dark">
                                        Pekerjaan Ibu <span class="text-danger">*</span>
                                    </label>
                                    <input type="text" id="pekerjaan_ibu" name="pekerjaan_ibu" required
                                           class="form-control rounded-xl shadow-none py-2.5 border-success border-opacity-25"
                                           placeholder="Contoh: Ibu Rumah Tangga / Guru / Dokter">
                                </div>

                                {{-- Nomor WhatsApp Aktif --}}
                                <div class="col-md-6">
                                    <label for="no_whatsapp" class="form-label small fw-bold text-sitaka-dark">
                                        Nomor WhatsApp Aktif Wali <span class="text-danger">*</span>
                                    </label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-end-0 rounded-start-xl text-success">
                                            <i class="bi bi-whatsapp"></i>
                                        </span>
                                        <input type="tel" id="no_whatsapp" name="no_whatsapp" required
                                               class="form-control rounded-end-xl shadow-none py-2.5 border-success border-opacity-25"
                                               placeholder="Contoh: 081234567890">
                                    </div>
                                    <small class="text-muted" style="font-size: 0.72rem;">Nomor ini digunakan untuk notifikasi status pendaftaran dan surat panggilan.</small>
                                </div>

                                {{-- Email Orang Tua --}}
                                <div class="col-md-6">
                                    <label for="email_ortu" class="form-label small fw-bold text-sitaka-dark">
                                        Alamat Email Orang Tua (Opsional)
                                    </label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-end-0 rounded-start-xl text-muted">
                                            <i class="bi bi-envelope"></i>
                                        </span>
                                        <input type="email" id="email_ortu" name="email_ortu"
                                               class="form-control rounded-end-xl shadow-none py-2.5 border-success border-opacity-25"
                                               placeholder="orangtua@gmail.com">
                                    </div>
                                </div>

                                {{-- Alamat Domisili --}}
                                <div class="col-12">
                                    <label for="alamat_domisili" class="form-label small fw-bold text-sitaka-dark">
                                        Alamat Lengkap Domisili / Tempat Tinggal <span class="text-danger">*</span>
                                    </label>
                                    <textarea id="alamat_domisili" name="alamat_domisili" rows="3" required
                                              class="form-control rounded-xl shadow-none border-success border-opacity-25"
                                              placeholder="Jl. Nama Jalan No. XX, RT 00 / RW 00, Kelurahan, Kecamatan, Kota / Kabupaten"></textarea>
                                </div>
                            </div>
                        </div>


                        {{-- ==================================================
                             BAGIAN 3: UNGGAH DOKUMEN PERSYARATAN
                             ================================================== --}}
                        <div class="mb-5">
                            <div class="d-flex align-items-center gap-3 pb-3 mb-4 border-bottom border-success border-opacity-25">
                                <div class="rounded-2xl bg-sitaka-primary text-white font-heading fw-bold d-flex align-items-center justify-content-center" style="width: 44px; height: 44px;">
                                    03
                                </div>
                                <div>
                                    <h3 class="font-heading fs-5 fw-bold text-sitaka-dark mb-0">Unggah Berkas Persyaratan</h3>
                                    <small class="text-muted">Format yang didukung: JPG, PNG, atau PDF (Ukuran maks. 2MB per berkas).</small>
                                </div>
                            </div>

                            <div class="row g-4">
                                {{-- Berkas 1: Akta Kelahiran --}}
                                <div class="col-md-4 ">
                                    <div class="p-3 rounded-2xl bg-sitaka-mint border border-success border-opacity-20 h-100 d-flex flex-column">
                                        <div class="d-flex align-items-center gap-2 mb-2">
                                            <i class="bi bi-file-earmark-person text-sitaka-primary fs-4"></i>
                                            <strong class="text-sitaka-dark small">Akta Kelahiran <span class="text-danger">*</span></strong>
                                        </div>
                                        <p class="text-muted mb-3 flex-grow-1" style="font-size: 0.75rem;">Scan atau foto jelas akta kelahiran anak.</p>
                                        <input type="file" id="berkas_akta" name="berkas_akta" required accept=".jpg,.jpeg,.png,.pdf"
                                               class="form-control form-control-sm rounded-xl border-success border-opacity-25">
                                    </div>
                                </div>

                                {{-- Berkas 2: Kartu Keluarga --}}
                                <div class="col-md-4">
                                    <div class="p-3 rounded-2xl bg-sitaka-mint border border-success border-opacity-20 h-100 d-flex flex-column">
                                        <div class="d-flex align-items-center gap-2 mb-2">
                                            <i class="bi bi-people text-sitaka-primary fs-4"></i>
                                            <strong class="text-sitaka-dark small">Kartu Keluarga (KK) <span class="text-danger">*</span></strong>
                                        </div>
                                        <p class="text-muted mb-3 flex-grow-1" style="font-size: 0.75rem;">Scan atau foto jelas kartu keluarga terbaru.</p>
                                        <input type="file" id="berkas_kk" name="berkas_kk" required accept=".jpg,.jpeg,.png,.pdf"
                                               class="form-control form-control-sm rounded-xl border-success border-opacity-25">
                                    </div>
                                </div>

                                {{-- Berkas 3: Pas Foto Anak --}}
                                <div class="col-md-4">
                                    <div class="p-3 rounded-2xl bg-sitaka-mint border border-success border-opacity-20 h-100 d-flex flex-column">
                                        <div class="d-flex align-items-center gap-2 mb-2">
                                            <i class="bi bi-image text-sitaka-primary fs-4"></i>
                                            <strong class="text-sitaka-dark small">Pas Foto Berwarna Anak <span class="text-danger">*</span></strong>
                                        </div>
                                        <p class="text-muted mb-3 flex-grow-1" style="font-size: 0.75rem;">Pas foto 3x4 latar belakang merah / biru.</p>
                                        <input type="file" id="berkas_foto" name="berkas_foto" required accept=".jpg,.jpeg,.png"
                                               class="form-control form-control-sm rounded-xl border-success border-opacity-25">
                                    </div>
                                </div>
                            </div>
                        </div>


                        {{-- ==================================================
                             PERSETUJUAN & TOMBOL KIRIM
                             ================================================== --}}
                        <div class="p-4 rounded-2xl bg-light mb-4">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="pernyataan_ortu" required>
                                <label class="form-check-label small text-muted user-select-none" for="pernyataan_ortu">
                                    Dengan ini saya menyatakan bahwa data calon siswa dan orang tua yang saya isikan adalah benar dan valid sesuai dokumen resmi. Saya bersedia mengikuti seluruh tahapan seleksi dan ketentuan PPDB di <strong>TK Ade Irma</strong>.
                                </label>
                            </div>
                        </div>

                        <div class="d-flex flex-column flex-sm-row align-items-center justify-content-between gap-3">
                            <a href="{{ route('ppdb.info') }}" class="btn btn-sitaka-outline w-100 w-sm-auto">
                                Kembali ke Informasi
                            </a>
                            <button type="submit" class="btn btn-sitaka-primary btn-lg w-100 w-sm-auto px-5 ">
                                 Kirim Formulir Pendaftaran
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>


    <div class="modal fade" id="modalSuksesPPDB" tabindex="-1" aria-labelledby="modalSuksesPPDBLabel" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content rounded-3xl border-0 overflow-hidden shadow-2xl">
                <div class="modal-header bg-sitaka-primary text-white border-0 py-3 px-4">
                    <div class="d-flex align-items-center gap-2">
                        <i class="bi bi-check-circle-fill fs-4 text-warning"></i>
                        <h5 class="modal-title font-heading fw-bold fs-6 mb-0" id="modalSuksesPPDBLabel">Pendaftaran Berhasil Dikirim!</h5>
                    </div>
                </div>

                <div class="modal-body p-4 p-md-5 bg-white">
                    <div class="text-center mb-4">
                        <div class="rounded-circle bg-sitaka-light text-sitaka-primary mx-auto d-flex align-items-center justify-content-center mb-3" style="width: 72px; height: 72px;">
                            <i class="bi bi-patch-check-fill fs-1 text-sitaka-primary"></i>
                        </div>
                        <h3 class="font-heading fs-4 fw-black text-sitaka-dark mb-1">Terima Kasih, Formulir Telah Diterima!</h3>
                        <p class="text-sitaka-muted small mb-0">
                            Data calon siswa telah tersimpan di sistem SIATAKA dan menunggu verifikasi berkas oleh admin/panitia.
                        </p>
                    </div>

                    {{-- Kartu Bukti Pendaftaran Sementara --}}
                    <div class="card-sitaka p-4 rounded-2xl bg-sitaka-mint border-success border-opacity-25 mb-4 position-relative overflow-hidden">
                        <div class="d-flex justify-content-between align-items-center mb-3 pb-2 border-bottom border-success border-opacity-15">
                            <div class="d-flex align-items-center gap-2">
                                <div class="rounded-xl d-flex align-items-center justify-content-center shadow-sm" style="width: 32px; height: 32px; background: #2E7D5B; color: #fff;">
                                    <span class="font-heading fw-bold small">S</span>
                                </div>
                                <span class="font-heading fw-bold text-sitaka-dark small">TANDA BUKTI PENDAFTARAN PPDB</span>
                            </div>
                            <span class="badge bg-warning text-dark fw-bold rounded-pill px-2.5 py-1 small">MENUNGGU VERIFIKASI</span>
                        </div>

                        <div class="row g-3 small">
                            <div class="col-sm-6">
                                <span class="text-muted d-block" style="font-size: 0.725rem;">Nomor Registrasi PPDB:</span>
                                <strong class="font-heading text-sitaka-primary fs-5" id="resNoPendaftaran">PPDB-2026-008</strong>
                            </div>
                            <div class="col-sm-6">
                                <span class="text-muted d-block" style="font-size: 0.725rem;">NIK Siswa (Akun Login Anda Nanti):</span>
                                <strong class="font-heading text-sitaka-dark fs-5" id="resNikAnak">3171012345670001</strong>
                            </div>
                            <div class="col-sm-6">
                                <span class="text-muted d-block" style="font-size: 0.725rem;">Nama Calon Siswa:</span>
                                <strong class="text-sitaka-dark" id="resNamaAnak">-</strong>
                            </div>
                            <div class="col-sm-6">
                                <span class="text-muted d-block" style="font-size: 0.725rem;">Pilihan Kelompok:</span>
                                <strong class="text-sitaka-dark" id="resJenjang">-</strong>
                            </div>
                            <div class="col-sm-6">
                                <span class="text-muted d-block" style="font-size: 0.725rem;">Nomor WhatsApp Wali:</span>
                                <strong class="text-sitaka-dark" id="resWhatsapp">-</strong>
                            </div>
                            <div class="col-sm-6">
                                <span class="text-muted d-block" style="font-size: 0.725rem;">Tanggal Pendaftaran:</span>
                                <strong class="text-sitaka-dark">{{ date('d F Y, H:i') }} WIB</strong>
                            </div>
                        </div>
                    </div>

                    {{-- Instruksi Login NIK Anak --}}
                    <div class="p-3 rounded-2xl bg-light border border-light small text-muted mb-4">
                        <strong class="text-sitaka-dark d-block mb-1">
                            <i class="bi bi-key-fill text-warning me-1"></i> Cara Masuk ke Portal SIATAKA Setelah Diverifikasi:
                        </strong>
                        <ul class="mb-0 ps-3">
                            <li>Super Admin / Admin akan memeriksa keaslian berkas dalam 1–2 hari kerja.</li>
                            <li>Admin akan menambahkan akun Anda ke dalam sistem dan mengirimkan konfirmasi via WhatsApp.</li>
                            <li>Setelah diverifikasi, Anda dapat login di halaman <strong>Masuk</strong> menggunakan <strong>NIK Anak</strong> dan kata sandi tanggal lahir anak (Format: <code>DDMMYYYY</code>).</li>
                        </ul>
                    </div>

                    <div class="d-flex flex-wrap justify-content-center gap-3">
                        <button type="button" class="btn btn-sitaka-outline" onclick="window.print()">
                            <i class="bi bi-printer-fill"></i> Cetak Bukti Pendaftaran
                        </button>
                        <a href="{{ route('home') }}" class="btn btn-sitaka-primary">
                            <i class="bi bi-house-door-fill"></i> Selesai & Kembali ke Beranda
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Vanilla JS Handler --}}
@push('scripts')
<script>
    function handlePPDBSubmit(e) {
        e.preventDefault();

        const nik = document.getElementById('nik_anak').value;
        const nama = document.getElementById('nama_lengkap_anak').value;
        const jenjang = document.getElementById('jenjang_kelas').value;
        const wa = document.getElementById('no_whatsapp').value;

        // Populate modal data
        document.getElementById('resNikAnak').textContent = nik;
        document.getElementById('resNamaAnak').textContent = nama;
        document.getElementById('resJenjang').textContent = jenjang;
        document.getElementById('resWhatsapp').textContent = wa;

        // Generate nomor pendaftaran dummy
        const randomNum = Math.floor(100 + Math.random() * 900);
        document.getElementById('resNoPendaftaran').textContent = 'PPDB-2026-' + randomNum;

        // Show modal
        const modalEl = document.getElementById('modalSuksesPPDB');
        const modal = new bootstrap.Modal(modalEl);
        modal.show();
    }
</script>
@endpush
