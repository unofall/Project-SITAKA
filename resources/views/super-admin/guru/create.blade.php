@extends('layouts.super-admin')

@section('title', 'Tambah Guru — SITAKA')

@section('content')

    <style>
        .guru-form-card {
            border: 1px solid #edf2ef;
            border-radius: 18px;
            background: #fff;
            overflow: hidden;
        }

        .guru-section-title {
            display: flex;
            align-items: center;
            gap: 12px;
            padding-bottom: 16px;
            margin-bottom: 22px;
            border-bottom: 1px solid #edf2ef;
        }

        .guru-section-icon {
            width: 42px;
            height: 42px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            background: #e8f5ed;
            color: #2e7d5b;
            font-size: 19px;
            flex-shrink: 0;
        }

        .guru-form-label {
            font-size: .82rem;
            font-weight: 700;
            color: #344b40;
            margin-bottom: 8px;
        }

        .guru-form-control {
            min-height: 45px;
            border: 1px solid #dfe9e3;
            border-radius: 10px;
            font-size: .875rem;
            padding: 10px 13px;
        }

        .guru-form-control:focus {
            border-color: #2e7d5b;
            box-shadow: 0 0 0 3px rgba(46, 125, 91, .12);
        }

        textarea.guru-form-control {
            min-height: 105px;
            resize: vertical;
        }

        .guru-photo-preview {
            width: 125px;
            height: 125px;
            border-radius: 16px;
            border: 2px dashed #c9ddd0;
            background: #f5faf6;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            color: #83a28e;
        }

        .guru-photo-preview img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: none;
        }

        .guru-photo-preview i {
            font-size: 38px;
        }

        .guru-upload-area {
            border: 1px dashed #c9ddd0;
            border-radius: 12px;
            background: #f8fcf9;
            padding: 16px;
        }

        .guru-required {
            color: #dc3545;
        }

        .guru-form-actions {
            position: sticky;
            bottom: 0;
            z-index: 5;
            background: rgba(255, 255, 255, .96);
            backdrop-filter: blur(10px);
            border-top: 1px solid #edf2ef;
        }

        @media (max-width: 576px) {
            .guru-form-actions .btn {
                flex: 1;
            }
        }
    </style>

    {{-- HEADER & BREADCRUMB --}}
    <div class="d-flex flex-column flex-lg-row justify-content-between align-items-start align-items-lg-center gap-3 mb-4">
        <div>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb small mb-2">
                    <li class="breadcrumb-item">
                        <a href="{{ route('super-admin.dashboard') }}"
                            class="text-decoration-none text-sitaka-primary">Dashboard</a>
                    </li>
                    <li class="breadcrumb-item">
                        <a href="/super-admin/data-guru" class="text-decoration-none text-sitaka-primary">Data Guru</a>
                    </li>
                    <li class="breadcrumb-item active text-muted" aria-current="page">Tambah Guru</li>
                </ol>
            </nav>
            <h1 class="font-heading fs-3 fw-black text-sitaka-dark mb-1">Tambah Guru & Tenaga Kependidikan</h1>
            <small class="text-muted">Tambahkan informasi guru dan tenaga kependidikan TK Ade Irma.</small>
        </div>
        <a href="/super-admin/data-guru" class="btn btn-light border rounded-xl px-3">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
    </div>

    {{-- VALIDATION ERROR --}}
    @if ($errors->any())
        <div class="alert alert-danger border-0 rounded-xl mb-4">
            <div class="fw-bold mb-2">
                <i class="bi bi-exclamation-circle me-1"></i>
                Terdapat kesalahan pada pengisian formulir:
            </div>
            <ul class="mb-0 ps-3 small">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger border-0 rounded-xl mb-4">{{ session('error') }}</div>
    @endif

    {{-- FORM TAMBAH GURU --}}
    <form id="guruCreateForm" action="/super-admin/add-guru" method="POST" enctype="multipart/form-data"
        data-draft-key="sitaka:guru:create:{{ auth()->id() }}" data-draft-version="{{ $draftVersion }}"
        data-has-old="{{ session()->hasOldInput() ? '1' : '0' }}">
        <div id="guruDraftNotice" class="alert alert-light border small mb-4" role="status" hidden></div>
        @csrf

        {{-- IDENTITAS GURU --}}
        <div class="guru-form-card p-4 mb-4">
            <div class="guru-section-title">
                <div class="guru-section-icon">
                    <i class="bi bi-person-vcard"></i>
                </div>
                <div>
                    <h5 class="fw-bold text-sitaka-dark mb-1">Identitas Guru</h5>
                    <small class="text-muted">Informasi pribadi guru dan tenaga kependidikan.</small>
                </div>
            </div>

            <div class="row g-3">
                <div class="col-md-6">
                    <label for="nama" class="guru-form-label">Nama Lengkap <span class="guru-required">*</span></label>
                    <input type="text" name="nama" id="nama" maxlength="150"
                        class="form-control guru-form-control @error('nama') is-invalid @enderror"
                        value="{{ old('nama') }}" placeholder="Masukkan nama lengkap" required>
                    @error('nama')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label for="nip" class="guru-form-label">NIP</label>
                    <input type="text" name="nip" id="nip" maxlength="30"
                        class="form-control guru-form-control @error('nip') is-invalid @enderror"
                        value="{{ old('nip') }}" placeholder="Masukkan NIP jika ada">
                    @error('nip')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label for="tempat_lahir" class="guru-form-label">Tempat Lahir</label>
                    <input type="text" name="tempat_lahir" id="tempat_lahir" maxlength="100"
                        class="form-control guru-form-control @error('tempat_lahir') is-invalid @enderror"
                        value="{{ old('tempat_lahir') }}" placeholder="Contoh: Tasikmalaya">
                    @error('tempat_lahir')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label for="tanggal_lahir" class="guru-form-label">Tanggal Lahir</label>
                    <input type="date" name="tanggal_lahir" id="tanggal_lahir" max="{{ now()->toDateString() }}"
                        class="form-control guru-form-control @error('tanggal_lahir') is-invalid @enderror"
                        value="{{ old('tanggal_lahir') }}">
                    @error('tanggal_lahir')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label for="jenis_kelamin" class="guru-form-label">Jenis Kelamin <span
                            class="guru-required">*</span></label>
                    <select name="jenis_kelamin" id="jenis_kelamin"
                        class="form-select guru-form-control @error('jenis_kelamin') is-invalid @enderror" required>
                        <option value="">Pilih jenis kelamin</option>
                        <option value="Laki-laki" {{ old('jenis_kelamin') == 'Laki-laki' ? 'selected' : '' }}>Laki-laki
                        </option>
                        <option value="Perempuan" {{ old('jenis_kelamin') == 'Perempuan' ? 'selected' : '' }}>Perempuan
                        </option>
                    </select>
                    @error('jenis_kelamin')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label for="pendidikan" class="guru-form-label">Pendidikan Terakhir</label>
                    <select name="pendidikan" id="pendidikan"
                        class="form-select guru-form-control @error('pendidikan') is-invalid @enderror">
                        <option value="">Pilih pendidikan terakhir</option>
                        @foreach (['SMA/SMK', 'D1', 'D2', 'D3', 'D4', 'S1', 'S2', 'S3'] as $pendidikan)
                            <option value="{{ $pendidikan }}" {{ old('pendidikan') == $pendidikan ? 'selected' : '' }}>
                                {{ $pendidikan }}
                            </option>
                        @endforeach
                    </select>
                    @error('pendidikan')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        </div>

        {{-- INFORMASI PEKERJAAN --}}
        <div class="guru-form-card p-4 mb-4">
            <div class="guru-section-title">
                <div class="guru-section-icon">
                    <i class="bi bi-briefcase"></i>
                </div>
                <div>
                    <h5 class="fw-bold text-sitaka-dark mb-1">Informasi Pekerjaan</h5>
                    <small class="text-muted">Jabatan dan status kepegawaian di sekolah.</small>
                </div>
            </div>

            <div class="row g-3">
                <div class="col-md-6">
                    <label for="jabatan" class="guru-form-label">Jabatan / Tugas <span
                            class="guru-required">*</span></label>
                    <select name="jabatan" id="jabatan"
                        class="form-select guru-form-control @error('jabatan') is-invalid @enderror" required>
                        <option value="">Pilih jabatan</option>
                        <option value="Kepala Sekolah" {{ old('jabatan') == 'Kepala Sekolah' ? 'selected' : '' }}>Kepala
                            Sekolah</option>
                        <option value="Guru Kelas TK A" {{ old('jabatan') == 'Guru Kelas TK A' ? 'selected' : '' }}>Guru
                            Kelas TK A</option>
                        <option value="Guru Kelas TK B" {{ old('jabatan') == 'Guru Kelas TK B' ? 'selected' : '' }}>Guru
                            Kelas TK B</option>
                        <option value="Guru Pendamping" {{ old('jabatan') == 'Guru Pendamping' ? 'selected' : '' }}>Guru
                            Pendamping</option>
                        <option value="Tenaga Kependidikan"
                            {{ old('jabatan') == 'Tenaga Kependidikan' ? 'selected' : '' }}>Tenaga Kependidikan</option>
                        <option value="Operator Sekolah" {{ old('jabatan') == 'Operator Sekolah' ? 'selected' : '' }}>
                            Operator Sekolah</option>
                    </select>
                    @error('jabatan')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label for="status" class="guru-form-label">Status Kepegawaian <span
                            class="guru-required">*</span></label>
                    <select name="status" id="status"
                        class="form-select guru-form-control @error('status') is-invalid @enderror" required>
                        <option value="aktif" {{ old('status', 'aktif') == 'aktif' ? 'selected' : '' }}>Aktif</option>
                        <option value="nonaktif" {{ old('status') == 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                    </select>
                    @error('status')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        </div>

        {{-- KONTAK & ALAMAT --}}
        <div class="guru-form-card p-4 mb-4">
            <div class="guru-section-title">
                <div class="guru-section-icon">
                    <i class="bi bi-telephone"></i>
                </div>
                <div>
                    <h5 class="fw-bold text-sitaka-dark mb-1">Kontak & Alamat</h5>
                    <small class="text-muted">Informasi komunikasi dan tempat tinggal guru.</small>
                </div>
            </div>

            <div class="row g-3">
                <div class="col-md-6">
                    <label for="no_hp" class="guru-form-label">Nomor HP / WhatsApp</label>
                    <input type="text" name="no_hp" id="no_hp" maxlength="20"
                        class="form-control guru-form-control @error('no_hp') is-invalid @enderror"
                        value="{{ old('no_hp') }}" placeholder="Contoh: 081234567890">
                    @error('no_hp')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-12">
                    <label for="alamat" class="guru-form-label">Alamat Lengkap</label>
                    <textarea name="alamat" id="alamat" class="form-control guru-form-control @error('alamat') is-invalid @enderror"
                        placeholder="Masukkan alamat lengkap">{{ old('alamat') }}</textarea>
                    @error('alamat')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        </div>

        {{-- INFORMASI AKUN LOGIN --}}
        <div class="guru-form-card p-4 mb-4">
            <div class="guru-section-title">
                <div class="guru-section-icon"><i class="bi bi-shield-lock"></i></div>
                <div>
                    <h5 class="fw-bold text-sitaka-dark mb-1">Informasi Akun Login</h5>
                    <small class="text-muted">Akun guru otomatis dibuat bersamaan dengan biodata.</small>
                </div>
            </div>
            <div class="row g-3">
                <div class="col-md-6">
                    <label for="email" class="guru-form-label">Email Login <span
                            class="guru-required">*</span></label>
                    <input type="email" name="email" id="email" maxlength="150" autocomplete="off"
                        class="form-control guru-form-control @error('email') is-invalid @enderror"
                        value="{{ old('email') }}" placeholder="guru@example.com" required>
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6">
                    <label for="role_display" class="guru-form-label">Role</label>
                    <input type="text" id="role_display" class="form-control guru-form-control" value="Guru"
                        disabled>
                </div>
                <div class="col-md-6">
                    <label for="password" class="guru-form-label">Password Awal <span
                            class="guru-required">*</span></label>
                    <input type="password" id="password" name="password" minlength="8" maxlength="72"
                        autocomplete="new-password"
                        class="form-control guru-form-control @error('password') is-invalid @enderror" required>
                    @error('password')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    <small class="text-muted">Minimal 8 karakter. Gunakan password unik dan sulit ditebak.</small>
                </div>
                <div class="col-md-6">
                    <label for="password_confirmation" class="guru-form-label">Konfirmasi Password <span
                            class="guru-required">*</span></label>
                    <input type="password" name="password_confirmation" id="password_confirmation" minlength="8"
                        maxlength="72" autocomplete="new-password" class="form-control guru-form-control" required>
                </div>
                <div class="col-12">
                    <div class="alert alert-light border mb-0 small"><i class="bi bi-info-circle me-1"></i>
                        Sampaikan password awal secara privat kepada guru. Status akun mengikuti status kepegawaian saat
                        akun dibuat.
                    </div>
                </div>
            </div>
        </div>

        {{-- FOTO GURU --}}
        <div class="guru-form-card p-4 mb-4">
            <div class="guru-section-title">
                <div class="guru-section-icon">
                    <i class="bi bi-camera"></i>
                </div>
                <div>
                    <h5 class="fw-bold text-sitaka-dark mb-1">Foto Guru</h5>
                    <small class="text-muted">Unggah foto profil guru atau tenaga kependidikan.</small>
                </div>
            </div>

            <div class="d-flex flex-column flex-sm-row align-items-start gap-4">
                <div class="guru-photo-preview">
                    <i class="bi bi-person-fill" id="photoPlaceholder"></i>
                    <img src="" alt="Preview Foto Guru" id="photoPreview">
                </div>

                <div class="flex-grow-1 w-100">
                    <div class="guru-upload-area">
                        <label for="foto" class="guru-form-label">Pilih Foto</label>
                        <input type="file" name="foto" id="foto"
                            class="form-control guru-form-control @error('foto') is-invalid @enderror"
                            accept="image/jpeg,image/png,image/jpg">
                        <small class="text-muted d-block mt-2">
                            Format JPG, JPEG, atau PNG. Ukuran maksimal 2 MB.
                        </small>
                        @error('foto')
                            <div class="text-danger small mt-2">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>
        </div>

        {{-- FORM ACTION --}}
        <div class="guru-form-actions p-3 rounded-xl mb-4">
            <div class="d-flex justify-content-end align-items-center gap-2">
                <a href="/super-admin/data-guru" id="cancelGuruDraft" class="btn btn-light border rounded-xl px-4 py-2">
                    <i class="bi bi-x-circle me-1"></i> Batal
                </a>
                <button type="submit" class="btn btn-sitaka-primary rounded-xl px-4 py-2 fw-bold">
                    <i class="bi bi-check-circle me-1"></i> Simpan Data Guru
                </button>
            </div>
        </div>

    </form>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('guruCreateForm');
            const draftKey = form.dataset.draftKey;
            const draftVersion = form.dataset.draftVersion;
            const notice = document.getElementById('guruDraftNotice');
            // Hanya biodata; jangan simpan password, token CSRF atau file foto.
            const fields = [
                'nama', 'nip', 'tempat_lahir', 'tanggal_lahir', 'jenis_kelamin',
                'pendidikan', 'jabatan', 'status', 'no_hp', 'alamat', 'email'
            ];

            function clearDraft() {
                try {
                    sessionStorage.removeItem(draftKey);
                } catch (error) {
                    /* storage diblokir */ }
            }

            function saveDraft() {
                try {
                    const values = {};
                    fields.forEach(name => {
                        values[name] = form.elements[name].value;
                    });
                    sessionStorage.setItem(draftKey, JSON.stringify({
                        version: draftVersion,
                        values
                    }));
                } catch (error) {
                    /* old() Laravel tetap tersedia ketika storage diblokir */ }
            }

            try {
                const raw = sessionStorage.getItem(draftKey);
                const draft = raw ? JSON.parse(raw) : null;
                if (draft && draft.version === draftVersion && draft.values) {
                    // Utamakan old() dari Laravel setelah submit gagal.
                    if (form.dataset.hasOld !== '1') {
                        fields.forEach(name => {
                            if (typeof draft.values[name] === 'string') {
                                form.elements[name].value = draft.values[name];
                            }
                        });
                    }
                    notice.textContent =
                        'Draft biodata tersedia. Isi kembali password dan pilih ulang foto bila diperlukan.';
                    notice.hidden = false;
                } else if (raw) {
                    clearDraft();
                }
            } catch (error) {
                clearDraft();
            }

            // Simpan juga old() agar tetap ada setelah refresh berikutnya.
            if (form.dataset.hasOld === '1') {
                saveDraft();
                notice.textContent =
                    'Biodata dipertahankan. Isi kembali password dan pilih ulang foto bila diperlukan.';
                notice.hidden = false;
            }
            form.addEventListener('input', event => {
                if (fields.includes(event.target.name)) saveDraft();
            });
            form.addEventListener('change', event => {
                if (fields.includes(event.target.name)) saveDraft();
            });
            form.addEventListener('submit', saveDraft);
            document.getElementById('cancelGuruDraft').addEventListener('click', clearDraft);
            // Jangan gunakan halaman formulir yang tersimpan di back-forward cache.
            window.addEventListener('pageshow', event => {
                if (event.persisted) window.location.reload();
            });

            const fotoInput = document.getElementById('foto');
            const photoPreview = document.getElementById('photoPreview');
            const photoPlaceholder = document.getElementById('photoPlaceholder');

            fotoInput.addEventListener('change', function(event) {
                const file = event.target.files[0];

                if (!file) {
                    photoPreview.src = '';
                    photoPreview.style.display = 'none';
                    photoPlaceholder.style.display = 'block';
                    return;
                }

                if (!file.type.startsWith('image/')) {
                    alert('File harus berupa gambar.');
                    fotoInput.value = '';
                    return;
                }

                if (file.size > 2 * 1024 * 1024) {
                    alert('Ukuran foto maksimal 2 MB.');
                    fotoInput.value = '';
                    return;
                }

                const reader = new FileReader();

                reader.onload = function(e) {
                    photoPreview.src = e.target.result;
                    photoPreview.style.display = 'block';
                    photoPlaceholder.style.display = 'none';
                };

                reader.readAsDataURL(file);
            });
        });
    </script>

@endsection
