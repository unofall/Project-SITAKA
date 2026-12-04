<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Formulir PPDB — TK Ade Irma</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/css/sitaka.css') }}">
    <style>
        body {
            background: #f3f8f5;
            color: #233c2e
        }

        .wrap {
            max-width: 980px;
            margin: 28px auto;
            padding: 0 16px
        }

        .paper {
            background: white;
            border: 1px solid #e2ebe5;
            border-radius: 18px;
            padding: 24px
        }

        .form-control,
        .form-select {
            min-height: 43px;
            border-radius: 10px;
            border-color: #dce7e0
        }

        .form-control:focus,
        .form-select:focus {
            border-color: #2e7d5b;
            box-shadow: 0 0 0 3px #2e7d5b20
        }

        .section-title {
            border-bottom: 1px solid #e1e9e4;
            padding-bottom: 9px;
            font-weight: 700;
            color: #246649;
            font-size: 1rem
        }

        .btn-green {
            background: #2e7d5b;
            color: white
        }

        .btn-green:hover {
            background: #246649;
            color: white
        }

        .step-label {
            color: #64756b;
            padding: 10px 5px;
            border-bottom: 3px solid #e2eae4;
            font-size: .85rem;
            text-align: center;
            flex: 1
        }

        .step-label.active {
            border-color: #2e7d5b;
            color: #246649;
            font-weight: 700
        }

        [hidden] {
            display: none !important
        }
    </style>
</head>

<body>
    <main class="wrap">
        <div class="paper mb-3 d-flex align-items-center gap-3"><img src="{{ asset('assets/img/logo_tk_biru.png') }}"
                alt="Logo TK" width="54">
            <div>
                <h1 class="h4 fw-bold mb-1">Formulir Peserta Didik</h1>
                <p class="small text-muted mb-0">TK Ade Irma / Kartika XIX-27</p>
            </div>
        </div>
        @if (session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif
        @if ($errors->any())
            <div class="alert alert-danger"><strong>Periksa kembali formulir:</strong>
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul><small>File PDF harus dipilih ulang setelah validasi gagal.</small>
            </div>
        @endif
        <div class="paper">
            <div class="d-flex mb-4" id="steps">
                <div class="step-label active">1. Data Pribadi</div>
                <div class="step-label">2. Keluarga & Periodik</div>
                <div class="step-label">3. Register & Berkas</div>
            </div>
            <form id="ppdbForm" action="{{ route('ppdb.store') }}" method="POST" enctype="multipart/form-data"
                novalidate>
                @csrf
                @foreach (\App\Support\PpdbForm::pages() as $page => $sections)
                    <section class="form-step" data-step="{{ $page }}"
                        @if ($page !== 0) hidden @endif>
                        @foreach ($sections as $title => $names)
                            <h2 class="section-title mt-3">{{ $title }}</h2>
                            @if ($title === 'Data Pribadi')
                                <p class="small text-muted">NISN akan diisi sekolah setelah tersedia. Siswa pindahan
                                    juga menyerahkan NISN kepada petugas sekolah.</p>
                            @endif
                            <div class="row g-3 mb-4">
                                @foreach ($names as $name)
                                    @include('auth._ppdb-field', [
                                        'name' => $name,
                                        'default' =>
                                            $name === 'jenis_pendaftaran'
                                                ? 'baru'
                                                : ($name === 'kewarganegaraan'
                                                    ? 'WNI'
                                                    : null),
                                    ])
                                    @if ($name === 'jenis_pendaftaran')
                                        <div class="col-md-6" id="nisPindahan" hidden>
                                            <label for="nis_info" class="form-label fw-semibold small">NIS / Nomor Induk
                                                PD</label>
                                            <input id="nis_info" type="text" class="form-control"
                                                placeholder="Diisi oleh sekolah" disabled>
                                            <small class="text-muted">NIS dan NISN tetap ditetapkan Super Admin.</small>
                                        </div>
                                    @endif
                                @endforeach
                            </div>
                        @endforeach
                        @if ($page === 2)
                            <p class="small text-muted">NIS dan NISN diisi sekolah. Untuk pindahan, isi tanggal pertama
                                kali masuk di sekolah asal, bukan tanggal masuk TK Ade Irma. Data keluar diisi sekolah
                                apabila siswa sudah keluar.</p>
                            <h2 class="section-title">Pembayaran Pendaftaran</h2>
                            <div class="border rounded-3 p-3 mb-4 small">
                                @if (config('ppdb.pembayaran.demo', true))
                                    <div class="alert alert-warning py-2">Rekening sementara untuk pengujian. Jangan
                                        transfer sebelum sekolah mengonfirmasi rekening dan nominal resmi.</div>
                                @endif
                                <div>Bank: <strong>{{ config('ppdb.pembayaran.bank') ?? '-' }}</strong></div>
                                <div>Nomor Rekening: <strong>{{ config('ppdb.pembayaran.rekening') ?? '-' }}</strong>
                                </div>
                                <div>Atas Nama: <strong>{{ config('ppdb.pembayaran.atas_nama') ?? '-' }}</strong></div>
                                <div>Biaya:
                                    <strong>{{ config('ppdb.pembayaran.nominal') === null ? 'Belum ditentukan' : 'Rp ' . number_format((int) config('ppdb.pembayaran.nominal'), 0, ',', '.') }}</strong>
                                </div>
                                <p class="mb-0 mt-2 text-muted">Simpan bukti pembayaran dan masukkan ke dalam PDF
                                    gabungan.</p>
                            </div>
                            <h2 class="section-title">Dokumen Wajib — Satu PDF</h2>
                            <p class="small">Gabungkan Akta Kelahiran, Kartu Keluarga, Pas Foto Anak, dan Bukti
                                Pembayaran dalam satu file PDF, sesuai urutan tersebut. Maksimal 10 MB.</p>
                            <input type="file" id="berkas_gabungan" name="berkas_gabungan"
                                accept="application/pdf,.pdf" required
                                class="form-control @error('berkas_gabungan') is-invalid @enderror">
                            @error('berkas_gabungan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-check mt-3"><input class="form-check-input" type="checkbox"
                                    name="pernyataan_ortu" id="pernyataan_ortu" value="1" required
                                    @checked(old('pernyataan_ortu'))><label class="form-check-label small"
                                    for="pernyataan_ortu">Saya menyatakan data dan dokumen yang dikirim benar. Saya
                                    memahami data digunakan sekolah untuk administrasi penerimaan.</label></div>
                        @endif
                    </section>
                @endforeach
                <div class="d-flex justify-content-between gap-2 border-top pt-3 mt-4"><a id="cancel"
                        href="{{ route('ppdb.info') }}" class="btn btn-light border">Batal</a><button id="prev"
                        type="button" class="btn btn-light border" hidden>Kembali</button><button id="next"
                        type="button" class="btn btn-green">Selanjutnya</button><button id="submit" type="submit"
                        class="btn btn-green" hidden>Kirim Pendaftaran</button></div>
            </form>
        </div>
    </main>
    <script>
        (() => {
            const form = document.getElementById('ppdbForm'),
                pages = [...form.querySelectorAll('.form-step')];
            const el = id => document.getElementById(id);
            let step = 0;

            function conditional() {
                const pindahan = el('jenis_pendaftaran').value === 'pindahan';
                for (const name of ['tanggal_masuk_sekolah_asal', 'sekolah_asal']) {
                    const input = el(name);
                    input.closest('[data-field]').hidden = !pindahan;
                    input.required = pindahan;
                    input.disabled = !pindahan;
                }
                el('nisPindahan').hidden = !pindahan;
                el('tanggal_masuk_sekolah_asal').min = el('tanggal_lahir').value;
                el('tanggal_masuk_sekolah_asal').max = '{{ now()->toDateString() }}';
                const wni = el('kewarganegaraan').value === 'WNI';
                el('nik_anak').required = wni;
                el('no_kk').required = wni;
                el('no_kitas').required = !wni;
                el('no_kitas').closest('[data-field]').hidden = wni;
                el('no_kitas').disabled = wni;
            }

            function show(n) {
                step = n;
                pages.forEach((p, i) => p.hidden = i !== n);
                document.querySelectorAll('.step-label').forEach((p, i) => p.classList.toggle('active', i === n));
                el('prev').hidden = n === 0;
                el('cancel').hidden = n !== 0;
                el('next').hidden = n === pages.length - 1;
                el('submit').hidden = n !== pages.length - 1;
            }

            function invalid(p) {
                return [...p.querySelectorAll('input,select,textarea')].find(x => !x.disabled && !x.checkValidity());
            }
            el('kewarganegaraan').addEventListener('change', conditional);
            el('jenis_pendaftaran').addEventListener('change', conditional);
            el('tanggal_lahir').addEventListener('change', conditional);
            conditional();
            el('next').addEventListener('click', () => {
                const bad = invalid(pages[step]);
                if (bad) {
                    bad.reportValidity();
                    return;
                }
                show(step + 1);
                window.scrollTo(0, 0);
            });
            el('prev').addEventListener('click', () => {
                show(step - 1);
                window.scrollTo(0, 0);
            });
            form.addEventListener('submit', e => {
                for (let i = 0; i < pages.length; i++) {
                    const bad = invalid(pages[i]);
                    if (bad) {
                        e.preventDefault();
                        show(i);
                        bad.reportValidity();
                        return;
                    }
                }
                el('submit').disabled = true;
            });
            const error = pages.findIndex(p => p.querySelector('.is-invalid'));
            show(error < 0 ? 0 : error);
        })();
    </script>
</body>

</html>
