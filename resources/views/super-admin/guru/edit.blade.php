@extends('layouts.super-admin')

@section('title', 'Edit Data Guru — SITAKA')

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
                        <a href="/super-admin/data-guru" data-clear-guru-draft
                            class="text-decoration-none text-sitaka-primary">Data Guru</a>
                    </li>
                    <li class="breadcrumb-item active text-muted" aria-current="page">Edit Guru</li>
                </ol>
            </nav>
            <h1 class="font-heading fs-3 fw-black text-sitaka-dark mb-1">Edit Data Guru</h1>
            <small class="text-muted">Perbarui informasi guru dan tenaga kependidikan TK Ade Irma.</small>
        </div>
        <a href="/super-admin/data-guru" data-clear-guru-draft class="btn btn-light border rounded-xl px-3">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
    </div>

    @if (session('error'))
        <div class="alert alert-danger border-0 rounded-xl mb-4" role="alert">{{ session('error') }}</div>
    @endif
    <div id="guruEditDraftNotice" class="alert alert-info border-0 rounded-xl mb-4" role="status" hidden></div>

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

    {{-- FORM EDIT GURU --}}
    <form id="guruEditForm" action="/super-admin/update-guru/{{ $guru->id }}" method="POST"
        enctype="multipart/form-data" data-draft-key="sitaka-guru-edit:{{ auth()->id() }}:{{ $guru->id }}"
        data-draft-version="{{ $draftVersion }}" data-has-old="{{ session()->hasOldInput() ? '1' : '0' }}">
        @csrf
        @method('PUT')
        <input type="hidden" name="draft_version" value="{{ $draftVersion }}">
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
                    <input type="text" name="nama" id="nama"
                        class="form-control guru-form-control @error('nama') is-invalid @enderror"
                        value="{{ old('nama', $guru->nama_lengkap ?? $guru->nama) }}" placeholder="Masukkan nama lengkap"
                        required>
                    @error('nama')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label for="nip" class="guru-form-label">NIP</label>
                    <input type="text" name="nip" id="nip"
                        class="form-control guru-form-control @error('nip') is-invalid @enderror"
                        value="{{ old('nip', $guru->nip) }}" placeholder="Masukkan NIP jika ada">
                    @error('nip')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label for="tempat_lahir" class="guru-form-label">Tempat Lahir</label>
                    <input type="text" name="tempat_lahir" id="tempat_lahir"
                        class="form-control guru-form-control @error('tempat_lahir') is-invalid @enderror"
                        value="{{ old('tempat_lahir', $guru->tempat_lahir) }}" placeholder="Contoh: Tasikmalaya">
                    @error('tempat_lahir')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label for="tanggal_lahir" class="guru-form-label">Tanggal Lahir</label>
                    <input type="date" name="tanggal_lahir" id="tanggal_lahir"
                        class="form-control guru-form-control @error('tanggal_lahir') is-invalid @enderror"
                        value="{{ old('tanggal_lahir', $guru->tanggal_lahir ? \Carbon\Carbon::parse($guru->tanggal_lahir)->format('Y-m-d') : '') }}">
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
                        <option value="Laki-laki"
                            {{ old('jenis_kelamin', $guru->jenis_kelamin) == 'Laki-laki' ? 'selected' : '' }}>Laki-laki
                        </option>
                        <option value="Perempuan"
                            {{ old('jenis_kelamin', $guru->jenis_kelamin) == 'Perempuan' ? 'selected' : '' }}>Perempuan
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
                            <option value="{{ $pendidikan }}"
                                {{ old('pendidikan', $guru->pendidikan) == $pendidikan ? 'selected' : '' }}>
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
                        @foreach (['Kepala Sekolah', 'Guru Kelas TK A', 'Guru Kelas TK B', 'Guru Pendamping', 'Tenaga Kependidikan', 'Operator Sekolah'] as $jabatan)
                            <option value="{{ $jabatan }}"
                                {{ old('jabatan', $guru->jabatan) == $jabatan ? 'selected' : '' }}>
                                {{ $jabatan }}
                            </option>
                        @endforeach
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
                        <option value="aktif" {{ old('status', $guru->status) == 'aktif' ? 'selected' : '' }}>Aktif
                        </option>
                        <option value="nonaktif" {{ old('status', $guru->status) == 'nonaktif' ? 'selected' : '' }}>
                            Nonaktif</option>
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
                    <input type="text" name="no_hp" id="no_hp"
                        class="form-control guru-form-control @error('no_hp') is-invalid @enderror"
                        value="{{ old('no_hp', $guru->no_hp) }}" placeholder="Contoh: 081234567890">
                    @error('no_hp')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-12">
                    <label for="alamat" class="guru-form-label">Alamat Lengkap</label>
                    <textarea name="alamat" id="alamat" class="form-control guru-form-control @error('alamat') is-invalid @enderror"
                        placeholder="Masukkan alamat lengkap">{{ old('alamat', $guru->alamat) }}</textarea>
                    @error('alamat')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        </div>

        {{-- INFORMASI AKUN (hanya informasi, tidak dapat diubah dari sini) --}}
        <div class="guru-form-card p-4 mb-4">
            <div class="guru-section-title">
                <div class="guru-section-icon"><i class="bi bi-shield-lock"></i></div>
                <div>
                    <h5 class="fw-bold text-sitaka-dark mb-1">Informasi Akun Login</h5>
                    <small class="text-muted">Status akun mengikuti perubahan status kepegawaian.</small>
                </div>
            </div>
            <div class="row g-3">
                <div class="col-md-6">
                    <label for="email_login" class="guru-form-label">Email Login</label>
                    <input type="text" id="email_login" class="form-control guru-form-control"
                        value="{{ $guru->user?->email ?? 'Belum tersedia' }}" disabled>
                </div>
                <div class="col-md-6">
                    <label for="role_login" class="guru-form-label">Role</label>
                    <input type="text" id="role_login" class="form-control guru-form-control"
                        value="{{ $guru->user?->role ?? '-' }}" disabled>
                </div>
            </div>
            <small class="text-muted d-block mt-2">Password tidak diubah melalui halaman ini.</small>
        </div>

        {{-- FOTO GURU --}}
        <div class="guru-form-card p-4 mb-4">
            <div class="guru-section-title">
                <div class="guru-section-icon">
                    <i class="bi bi-camera"></i>
                </div>
                <div>
                    <h5 class="fw-bold text-sitaka-dark mb-1">Foto Guru</h5>
                    <small class="text-muted">Ganti foto profil jika diperlukan.</small>
                </div>
            </div>

            <div class="d-flex flex-column flex-sm-row align-items-start gap-4">
                <div class="guru-photo-preview">
                    @if ($guru->foto)
                        <img src="{{ asset('storage/fotoguru/' . $guru->foto) }}"
                            alt="Foto {{ $guru->nama_lengkap ?? $guru->nama }}" id="photoPreview">
                    @else
                        <i class="bi bi-person-fill" id="photoPlaceholder"></i>
                        <img src="" alt="Preview Foto Guru" id="photoPreview" style="display:none;">
                    @endif
                </div>

                <div class="flex-grow-1 w-100">
                    <div class="guru-upload-area">
                        <label for="foto" class="guru-form-label">Pilih Foto Baru</label>
                        <input type="file" name="foto" id="foto"
                            class="form-control guru-form-control @error('foto') is-invalid @enderror"
                            accept="image/jpeg,image/png,image/jpg">
                        <small class="text-muted d-block mt-2">
                            Format JPG, JPEG, atau PNG. Ukuran maksimal 2 MB. Kosongkan jika tidak ingin mengganti foto.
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
                <a href="/super-admin/data-guru" data-clear-guru-draft class="btn btn-light border rounded-xl px-4 py-2">
                    <i class="bi bi-x-circle me-1"></i> Batal
                </a>
                <button type="submit" class="btn btn-sitaka-primary rounded-xl px-4 py-2 fw-bold">
                    <i class="bi bi-check-circle me-1"></i> Simpan Perubahan
                </button>
            </div>
        </div>
    </form>

    {{-- DRAFT & PREVIEW FOTO --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('guruEditForm');
            const key = form.dataset.draftKey;
            const version = form.dataset.draftVersion;
            const notice = document.getElementById('guruEditDraftNotice');
            const fields = ['nama', 'nip', 'tempat_lahir', 'tanggal_lahir', 'jenis_kelamin',
                'pendidikan', 'jabatan', 'status', 'no_hp', 'alamat'
            ];

            function clearDraft() {
                try {
                    sessionStorage.removeItem(key);
                } catch (e) {}
            }

            function saveDraft() {
                try {
                    const values = {};
                    fields.forEach(name => {
                        values[name] = form.elements[name].value;
                    });
                    sessionStorage.setItem(key, JSON.stringify({
                        version,
                        values
                    }));
                } catch (e) {}
            }

            function showNotice() {
                notice.textContent = 'Draft perubahan dipertahankan. Pilih ulang foto baru jika diperlukan.';
                notice.hidden = false;
            }
            try {
                const raw = sessionStorage.getItem(key);
                const draft = raw ? JSON.parse(raw) : null;
                if (draft && draft.version === version && draft.values) {
                    if (form.dataset.hasOld !== '1') {
                        fields.forEach(name => {
                            if (typeof draft.values[name] === 'string') form.elements[name].value = draft
                                .values[name];
                        });
                    }
                    showNotice();
                } else if (raw) {
                    clearDraft();
                }
            } catch (e) {
                clearDraft();
            }
            if (form.dataset.hasOld === '1') {
                saveDraft();
                showNotice();
            }
            ['input', 'change'].forEach(type => form.addEventListener(type, event => {
                if (fields.includes(event.target.name)) saveDraft();
            }));
            form.addEventListener('submit', saveDraft);
            document.querySelectorAll('[data-clear-guru-draft]').forEach(link => link.addEventListener('click',
                clearDraft));
            window.addEventListener('pageshow', event => {
                if (event.persisted) window.location.reload();
            });

            const fotoInput = document.getElementById('foto');
            const photoPreview = document.getElementById('photoPreview');
            const photoPlaceholder = document.getElementById('photoPlaceholder');
            const originalSrc = photoPreview.getAttribute('src') || '';
            let objectUrl = null;

            function restorePhoto() {
                if (objectUrl) {
                    URL.revokeObjectURL(objectUrl);
                    objectUrl = null;
                }
                photoPreview.setAttribute('src', originalSrc);
                photoPreview.style.display = originalSrc ? 'block' : 'none';
                if (photoPlaceholder) photoPlaceholder.style.display = originalSrc ? 'none' : 'block';
            }
            fotoInput.addEventListener('change', function() {
                const file = fotoInput.files[0];
                restorePhoto();
                if (!file) return;
                if (!['image/jpeg', 'image/png'].includes(file.type) || file.size > 2 * 1024 * 1024) {
                    alert('Foto harus JPG, JPEG, atau PNG dan maksimal 2 MB.');
                    fotoInput.value = '';
                    return;
                }
                objectUrl = URL.createObjectURL(file);
                photoPreview.src = objectUrl;
                photoPreview.style.display = 'block';
                if (photoPlaceholder) photoPlaceholder.style.display = 'none';
            });
        });
    </script>

@endsection
