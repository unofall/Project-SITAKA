@extends('layouts.super-admin')

@section('title', 'Detail PPDB — SITAKA')

@push('styles')
    <style>
        #detailPpdb .pp-data {
            display: flex;
            justify-content: space-between;
            align-items: start;
            gap: 16px;
            padding: 12px 0;
            border-bottom: 1px solid #e8efeb;
            font-size: .85rem;
        }

        #detailPpdb .pp-data strong {
            text-align: right;
            overflow-wrap: anywhere;
            min-width: 0;
        }

        #detailPpdb .pp-data:last-child {
            border: 0;
        }

        #detailPpdb .form-control,
        #detailPpdb .form-select {
            border: 1px solid #dce9e0;
            border-radius: 10px;
            font-size: .85rem;
            min-height: 42px;
        }

        #detailPpdb .form-control:focus,
        #detailPpdb .form-select:focus {
            border-color: #2e7d5b;
            box-shadow: 0 0 0 3px rgba(46, 125, 91, .1);
        }

        #detailPpdb .doc-icon {
            width: 42px;
            height: 42px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            background: #e8f4ed;
            color: #2e7d5b;
            font-size: 1.2rem;
            flex-shrink: 0;
        }

        #detailPpdb .doc-card {
            border: 1px solid #e8efeb;
            border-radius: 14px;
        }

        #detailPpdb .doc-card.payment {
            border-color: #b8d8c4;
            background: #f8fcf9;
        }

        #detailPpdb .pp-data span {
            flex: 1;
        }

        #detailPpdb .pp-data strong {
            flex: 1.2;
        }

        #detailPpdb .pp-progress {
            height: 7px;
        }
    </style>
@endpush

@section('content')
    @php
        $status = [
            'pending' => ['Menunggu', 'warning'],
            'diproses' => ['Diproses', 'info'],
            'diterima' => ['Diterima', 'success'],
            'ditolak' => ['Ditolak', 'danger'],
        ];
        $item = $status[$ppdb->status_daftar] ?? [$ppdb->status_daftar, 'secondary'];
        $terbuka = in_array($ppdb->status_daftar, ['pending', 'diproses'], true) && $ppdb->user_id === null;
        $requiredDocs = \App\Support\PpdbForm::requiredDocs($ppdb);
        $docTotal = count($requiredDocs);
        $missingDocs = collect($requiredDocs)->filter(
            fn($jenis) => $ppdb->dokumen->where('jenis_dokumen', $jenis)->isEmpty(),
        );
        $validCount = collect($requiredDocs)
            ->filter(
                fn($jenis) => $ppdb->dokumen->where('jenis_dokumen', $jenis)->count() === 1 &&
                    $ppdb->dokumen->where('jenis_dokumen', $jenis)->first()->status_verifikasi === 'valid',
            )
            ->count();
        $docStatuses = [
            'pending' => ['Menunggu', 'warning'],
            'valid' => ['Valid', 'success'],
            'revisi' => ['Revisi', 'danger'],
        ];
        $docIcons = [
            'Akta Kelahiran' => 'bi-file-earmark-person',
            'Kartu Keluarga' => 'bi-people',
            'Pas Foto Anak' => 'bi-image',
            'Bukti Pembayaran' => 'bi-receipt',
        ];
        $semuaValid =
            $ppdb->dokumen->isNotEmpty() && $ppdb->dokumen->every(fn($d) => $d->status_verifikasi === 'valid');
        foreach ($requiredDocs as $jenis) {
            $semuaValid = $semuaValid && $ppdb->dokumen->where('jenis_dokumen', $jenis)->count() === 1;
        }
        $sections = \App\Support\PpdbForm::sections($ppdb);
        $sections['Register Peserta Didik']['NIS'] = $ppdb->siswa?->nis ?? '-';
        $sections['Register Peserta Didik']['NISN'] = $ppdb->siswa?->nisn ?? '-';
        $sections['Register Peserta Didik']['Tanggal Masuk TK Ade Irma'] = \App\Support\PpdbForm::display($ppdb->siswa?->tanggal_masuk, 'tanggal_masuk');
        $sections['Register Peserta Didik']['Kelompok Kelas'] = $ppdb->pilihan_program;
        $sections['Register Peserta Didik']['Persetujuan'] = $ppdb->pernyataan_ortu ? 'Disetujui' : 'Belum disetujui';
    @endphp
    <div id="detailPpdb">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb small mb-2">
                <li class="breadcrumb-item"><a href="{{ route('super-admin.dashboard') }}"
                        class="text-sitaka-primary text-decoration-none">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="/super-admin/data-ppdb"
                        class="text-sitaka-primary text-decoration-none">Kelola PPDB</a></li>
                <li class="breadcrumb-item active" aria-current="page">Detail</li>
            </ol>
        </nav>
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
            <div>
                <h1 class="font-heading fs-3 fw-black text-sitaka-dark mb-1">Detail Pendaftaran</h1>
                <p class="text-muted small mb-0">{{ $ppdb->no_pendaftaran }} ·
                    {{ $ppdb->tgl_daftar ? \Carbon\Carbon::parse($ppdb->tgl_daftar)->format('d M Y') : '-' }}</p>
            </div>
            <a href="/super-admin/data-ppdb" class="btn btn-light"><i class="bi bi-arrow-left me-1"></i> Kembali</a>
        </div>
        @if (session('success'))
            <div class="alert alert-success" role="status">{{ session('success') }}</div>
        @endif
        @if ($errors->any() || session('error'))
            <div class="alert alert-danger" role="alert">
                @if (session('error'))
                    <div>{{ session('error') }}</div>
                @endif
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif
        <div
            class="card-sitaka bg-white shadow-sm rounded-3xl p-3 mb-4 d-flex flex-row align-items-center justify-content-between gap-3">
            <div>
                <div class="fw-bold text-sitaka-dark">{{ $ppdb->nama_calon_siswa }}</div><small class="text-muted">Status
                    pendaftaran</small>
            </div>
            <span
                class="badge rounded-pill bg-{{ $item[1] }} bg-opacity-10 text-{{ $item[1] }} px-3 py-2">{{ $item[0] }}</span>
        </div>
        <div class="row g-3 mb-4">
            @foreach ($sections as $judul => $fields)
                <div class="col-lg-6">
                    <div class="card-sitaka bg-white shadow-sm rounded-3xl p-4 h-100">
                        <h2 class="fs-6 fw-bold text-sitaka-dark mb-3">{{ $judul }}</h2>
                        @foreach ($fields as $label => $value)
                            <div class="pp-data"><span
                                    class="text-muted">{{ $label }}</span><strong>{{ $value ?? '-' }}</strong>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>
        <div class="card-sitaka bg-white shadow-sm rounded-3xl p-4 mb-4">
            <div class="d-flex justify-content-between align-items-center gap-3 mb-2">
                <h2 class="fs-6 fw-bold text-sitaka-dark mb-0">Verifikasi Berkas & Pembayaran</h2><span
                    id="validCount" class="fw-semibold text-sitaka-primary small">{{ $validCount }}/{{ $docTotal }} berkas valid</span>
            </div>
            <div id="docProgress" class="progress pp-progress mb-3" role="progressbar" aria-label="Dokumen valid"
                aria-valuenow="{{ $validCount }}" aria-valuemin="0" aria-valuemax="{{ $docTotal }}">
                <div id="docProgressBar" class="progress-bar bg-success" style="width:{{ $validCount / $docTotal * 100 }}%"></div>
            </div>
            @if ($missingDocs->isNotEmpty())
                <div class="alert alert-warning small">Berkas belum tersedia: {{ $missingDocs->implode(', ') }}. Lengkapi
                    melalui prosedur resmi sekolah sebelum menerima pendaftaran.</div>
            @endif
            @if(($ppdb->format_berkas ?? null) === 'gabungan')
                <div class="alert alert-info small">Periksa isi PDF: Akta Kelahiran, KK, Pas Foto Anak, Bukti Pembayaran. Tandai valid hanya jika semua lengkap dan pembayaran sudah cocok.</div>
            @endif
            <p class="small text-muted">Lihat atau unduh setiap dokumen sebelum menerima calon siswa. Untuk bukti
                pembayaran, cocokkan nominal dan mutasi rekening sekolah.</p>
            @if ($terbuka)
                <form id="formVerifikasi" action="/super-admin/data-ppdb/{{ $ppdb->id }}/verifikasi" method="POST">
                    @csrf
                    @method('PATCH')
            @endif
            <div class="row g-3">
                @forelse($ppdb->dokumen as $dokumen)
                    <div class="col-md-6">
                        <div
                            class="doc-card p-3 h-100 {{ $dokumen->jenis_dokumen === 'Bukti Pembayaran' ? 'payment' : '' }}">
                            @php [$docLabel, $docColor] = $docStatuses[$dokumen->status_verifikasi] ?? ['Periksa', 'secondary']; @endphp
                            <div class="d-flex align-items-center gap-3 mb-3">
                                <div class="doc-icon"><i
                                        class="bi {{ $docIcons[$dokumen->jenis_dokumen] ?? 'bi-file-earmark' }}"></i></div>
                                <div class="flex-grow-1">
                                    <h3 class="fs-6 fw-bold mb-1">{{ $dokumen->jenis_dokumen }}</h3><span
                                        class="doc-status badge bg-{{ $docColor }} bg-opacity-10 text-{{ $docColor }} rounded-pill">{{ $docLabel }}</span>
                                </div>
                            </div>
                            @if ($dokumen->jenis_dokumen === 'Bukti Pembayaran')
                                <div class="small text-muted mb-3">Cocokkan bukti transfer dengan mutasi rekening resmi dan
                                    nominal pendaftaran. Status valid bukan konfirmasi otomatis dari bank.</div>
                            @endif
                            <div class="d-flex flex-wrap gap-2 mb-3">
                                {{-- Lihat dokumen di tab baru --}}
                                <a href="/super-admin/data-ppdb/{{ $ppdb->id }}/dokumen/{{ $dokumen->id }}/lihat"
                                    class="btn btn-light text-info" target="_blank" rel="noopener noreferrer"
                                    title="Lihat Dokumen">
                                    <i class="bi bi-eye me-1"></i> Lihat Dokumen
                                </a>

                                {{-- Unduh dokumen --}}
                                <a href="/super-admin/data-ppdb/{{ $ppdb->id }}/dokumen/{{ $dokumen->id }}"
                                    class="btn btn-light text-primary" title="Unduh Berkas">
                                    <i class="bi bi-download me-1"></i> Unduh Berkas
                                </a>
                            </div>
                            @if ($terbuka)
                                @php
                                    $statusInput = old('dokumen.' . $dokumen->id . '.status_verifikasi', $dokumen->status_verifikasi);
                                    $catatanInput = old('dokumen.' . $dokumen->id . '.catatan_revisi', $dokumen->catatan_revisi);
                                @endphp
                                <label class="form-label small fw-bold" for="status-{{ $dokumen->id }}">Hasil Verifikasi</label>
                                <select class="form-select mb-2 js-doc-status" name="dokumen[{{ $dokumen->id }}][status_verifikasi]"
                                    id="status-{{ $dokumen->id }}" data-jenis="{{ $dokumen->jenis_dokumen }}"
                                    data-saved="{{ $dokumen->status_verifikasi }}" required>
                                    @foreach (['pending' => 'Pending', 'valid' => 'Valid', 'revisi' => 'Revisi'] as $key => $label)
                                        <option value="{{ $key }}" @selected($statusInput === $key)>{{ $label }}</option>
                                    @endforeach
                                </select>
                                <div class="js-revisi" @if($statusInput !== 'revisi') hidden @endif>
                                    <label class="form-label small fw-bold" for="catatan-{{ $dokumen->id }}">Catatan revisi *</label>
                                    <textarea id="catatan-{{ $dokumen->id }}" name="dokumen[{{ $dokumen->id }}][catatan_revisi]"
                                        rows="2" maxlength="2000" class="form-control js-doc-note"
                                        data-saved="{{ $dokumen->catatan_revisi ?? '' }}" @required($statusInput === 'revisi')>{{ $catatanInput }}</textarea>
                                </div>
                            @elseif($dokumen->catatan_revisi)
                                <p class="small mb-0">{{ $dokumen->catatan_revisi }}</p>
                            @endif
                        </div>
                    </div>
                @empty
                    <p class="text-muted small">Belum ada dokumen.</p>
                @endforelse
            </div>
            @if ($terbuka)
                <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mt-4 pt-3 border-top">
                    <small id="verificationHint" class="text-muted" aria-live="polite">Perubahan akan disimpan sekaligus.</small>
                    @if ($ppdb->dokumen->isNotEmpty())
                        <a href="#" class="btn btn-sitaka-primary" onclick="event.preventDefault(); this.closest('form').requestSubmit();">
                            <i class="bi bi-check2-all me-1"></i> Simpan Semua Verifikasi
                        </a>
                    @endif
                </div>
                </form>
            @endif
        </div>
        @if ($terbuka)
            <div class="card-sitaka bg-white shadow-sm rounded-3xl p-4 mb-4">
                <h2 class="fs-6 fw-bold text-sitaka-dark">Konfirmasi Penerimaan</h2>
                <p class="small text-muted">Setelah diterima, akun login dan profil siswa dibuat secara otomatis. Pastikan
                    seluruh data benar.</p>
                <div class="alert {{ $sisaKuotaSekolah === 0 ? 'alert-danger' : 'alert-info' }} small">
                    <strong>Kuota TK: {{ $jumlahAktifSekolah }} / {{ $kuotaSekolah }} siswa aktif.</strong>
                    {{ $sisaKuotaSekolah === 0 ? 'Kuota penuh. Penerimaan siswa baru belum dapat dilakukan.' : 'Sisa kuota bersama: ' . $sisaKuotaSekolah . ' siswa.' }}
                </div>
                @if ($sisaKuotaSekolah === 0)
                    <div class="alert alert-warning small">Tunggu hingga tersedia kuota sekolah sebelum menerima pendaftar ini. Status pendaftaran tetap tersimpan.</div>
                @elseif (!$semuaValid)
                    <div class="alert alert-warning small">Seluruh berkas, termasuk bukti pembayaran, harus valid sebelum
                        siswa dapat diterima.</div>
                @elseif($kelas->isEmpty())
                    <div class="alert alert-warning small">Belum ada kelas pada tahun ajaran aktif.</div>
                @else
                    <form id="formTerima" action="/super-admin/data-ppdb/{{ $ppdb->id }}/terima" method="POST"
                        onsubmit="return confirm('Terima calon siswa dan buat akun siswa sekarang?')">
                        @csrf
                        <div class="row g-3">
                            <div class="col-md-6"><label for="kelas_id"
                                    class="form-label small fw-bold">Kelas</label><select name="kelas_id" id="kelas_id"
                                    class="form-select" required>
                                    <option value="">Pilih Kelas</option>
                                    @foreach ($kelas as $k)
                                        <option value="{{ $k->id }}" @selected((string) old('kelas_id') === (string) $k->id)>
                                            {{ $k->nama_kelas }} (TK {{ $k->tingkat }}) — {{ $k->siswa_aktif_count }}/{{ \App\Support\KuotaSekolah::IDEAL_PER_KELAS }} siswa
                                            @if ($k->siswa_aktif_count >= \App\Support\KuotaSekolah::IDEAL_PER_KELAS)
                                                — {{ \App\Support\KuotaSekolah::statusKelas((int) $k->siswa_aktif_count) }}
                                            @endif
                                        </option>
                                    @endforeach
                                </select>
                                <small class="text-muted">Kapasitas ideal {{ \App\Support\KuotaSekolah::IDEAL_PER_KELAS }} siswa per kelas boleh dilampaui jika kuota TK masih tersedia.</small>
                            </div>
                            <div class="col-md-6">
                                <label for="tanggal_masuk" class="form-label small fw-bold">Tanggal Masuk TK Ade Irma</label>
                                <input type="date" id="tanggal_masuk" class="form-control" value="{{ now()->toDateString() }}" disabled>
                                <small class="text-muted">Otomatis mengikuti tanggal penerimaan.</small>
                            </div>
                            @if ($ppdb->jenis_pendaftaran === 'pindahan' && !$ppdb->tanggal_masuk_sekolah_asal)
                                <div class="col-md-6">
                                    <label for="tanggal_masuk_sekolah_asal" class="form-label small fw-bold">Tanggal Masuk Sekolah Asal</label>
                                    <input type="date" id="tanggal_masuk_sekolah_asal" name="tanggal_masuk_sekolah_asal" class="form-control" value="{{ old('tanggal_masuk_sekolah_asal') }}" min="{{ \Carbon\Carbon::parse($ppdb->tanggal_lahir)->toDateString() }}" max="{{ now()->toDateString() }}" required>
                                    <small class="text-muted">Lengkapi riwayat sekolah asal untuk data pindahan lama.</small>
                                </div>
                            @endif
                            <div class="col-12">
                                <label for="email" class="form-label small fw-bold">Email Login Akun Siswa</label>
                                <input type="email" id="email" class="form-control" value="{{ $emailLogin }}" disabled>
                                <small class="text-muted">Otomatis dari email orang tua jika tersedia dan unik. Jika tidak, sistem membuat identitas login pengganti.</small>
                            </div>
                            <div class="col-12">
                                <label for="password_awal" class="form-label small fw-bold">Password Awal</label>
                                <input type="text" id="password_awal" class="form-control" value="Tanggal lahir siswa (DDMMYYYY)" disabled>
                                <small class="text-muted">Contoh: 12 Mei 2022 menjadi 12052022. Orang tua harus segera mengganti password setelah login. Password tanggal lahir mudah ditebak; gunakan aktivasi aman sebelum hosting publik.</small>
                            </div>
                        </div>
                        <p id="acceptHint" class="small text-muted mt-3">Pastikan semua verifikasi telah disimpan.</p>
                        <a href="#" id="btnTerima" class="btn btn-sitaka-primary"
                            onclick="event.preventDefault(); if (this.getAttribute('aria-disabled') !== 'true') this.closest('form').requestSubmit();">
                            <i class="bi bi-person-check me-1"></i> Terima Siswa
                        </a>
                    </form>
                @endif
                <hr>
                <form method="POST" action="/super-admin/data-ppdb/{{ $ppdb->id }}/tolak"
                    onsubmit="return confirm('Yakin ingin menolak pendaftaran ini?')">
                    @csrf
                    <a href="#" class="btn btn-outline-danger"
                        onclick="event.preventDefault(); this.closest('form').requestSubmit();"><i
                            class="bi bi-x-circle me-1"></i> Tolak Pendaftaran</a>
                </form>
            </div>
        @elseif($ppdb->status_daftar === 'diterima')
            <div class="alert alert-success">Pendaftaran diterima. Akun: {{ $ppdb->user?->email ?? '-' }} · Kelas:
                {{ $ppdb->siswa?->kelas?->nama_kelas ?? '-' }}</div>
        @elseif($ppdb->status_daftar === 'ditolak')
            <div class="alert alert-danger">Pendaftaran ditolak. Tidak ada akun atau profil siswa baru yang dibuat dari
                pendaftaran ini.</div>
        @endif
    </div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const form = document.getElementById('formVerifikasi');
        if (!form) return;

        const selects = Array.from(form.querySelectorAll('.js-doc-status'));
        const requiredDocs = @json($requiredDocs);
        const statuses = {
            pending: ['Menunggu', 'warning'],
            valid: ['Valid', 'success'],
            revisi: ['Revisi', 'danger']
        };
        const btnTerima = document.getElementById('btnTerima');
        const formTerima = document.getElementById('formTerima');
        let dirty = false;

        function updateVerification() {
            dirty = false;
            selects.forEach(function (select) {
                const card = select.closest('.doc-card');
                const badge = card.querySelector('.doc-status');
                const note = card.querySelector('.js-doc-note');
                const revision = card.querySelector('.js-revisi');
                const [label, color] = statuses[select.value] || statuses.pending;
                badge.className = `doc-status badge bg-${color} bg-opacity-10 text-${color} rounded-pill`;
                badge.textContent = label;
                revision.hidden = select.value !== 'revisi';
                note.required = select.value === 'revisi';
                const effectiveNote = note.required ? note.value.trim() : '';
                if (select.value !== select.dataset.saved || effectiveNote !== note.dataset.saved.trim()) dirty = true;
            });

            const valid = requiredDocs.filter(function (jenis) {
                const matching = selects.filter(select => select.dataset.jenis === jenis);
                return matching.length === 1 && matching[0].value === 'valid';
            }).length;
            document.getElementById('validCount').textContent = `${valid}/${requiredDocs.length} berkas valid`;
            document.getElementById('docProgress').setAttribute('aria-valuenow', valid);
            document.getElementById('docProgressBar').style.width = `${valid / requiredDocs.length * 100}%`;
            document.getElementById('verificationHint').textContent = dirty
                ? 'Perubahan belum disimpan. Klik Simpan Semua Verifikasi.'
                : 'Tidak ada perubahan yang belum disimpan.';

            if (btnTerima) {
                const locked = dirty || valid !== requiredDocs.length || selects.some(select => select.value !== 'valid');
                btnTerima.classList.toggle('disabled', locked);
                btnTerima.setAttribute('aria-disabled', String(locked));
                document.getElementById('kelas_id').disabled = locked;
                document.getElementById('acceptHint').textContent = locked
                    ? 'Simpan perubahan verifikasi sebelum menerima siswa.' : 'Seluruh verifikasi sudah disimpan.';
            }
        }
        form.addEventListener('change', updateVerification);
        form.addEventListener('input', updateVerification);
        form.addEventListener('submit', function () { dirty = false; });
        if (formTerima) formTerima.addEventListener('submit', function (event) {
            if (dirty || btnTerima.getAttribute('aria-disabled') === 'true') event.preventDefault();
        });
        updateVerification();
    });
</script>
@endpush
