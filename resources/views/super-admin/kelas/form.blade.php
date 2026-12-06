@php
    $formId = $rombel ? (string) $rombel->id : 'Tambah';
    $modalId = 'modalKelas' . $formId;
    $pakaiOld = (string) old('form_kelas') === $formId;
    $digunakan = $rombel && ($rombel->siswa_count + $rombel->absensi_siswa_count + $rombel->rapor_count > 0);
    $nama = $pakaiOld ? old('nama_kelas') : ($rombel->nama_kelas ?? '');
    $tingkat = $pakaiOld ? old('tingkat') : ($rombel->tingkat ?? '');
    $wali = $pakaiOld ? old('wali_guru_id') : ($rombel->wali_guru_id ?? '');
    $periodeForm = $rombel ? $rombel->tahunAjaran : $periode;
@endphp

<div class="modal fade" id="{{ $modalId }}" tabindex="-1" aria-labelledby="{{ $modalId }}Label" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form class="modal-content border-0" method="POST"
            action="{{ $rombel ? url('/super-admin/update-kelas/' . $rombel->id) : url('/super-admin/add-kelas') }}">
            @csrf
            @if ($rombel)
                @method('PUT')
            @endif
            <input type="hidden" name="form_kelas" value="{{ $formId }}">

            <div class="modal-header">
                <h5 class="modal-title fw-bold text-sitaka-dark" id="{{ $modalId }}Label">
                    <i class="bi bi-door-open me-1"></i> {{ $rombel ? 'Edit Kelas' : 'Tambah Kelas Baru' }}
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                @if ($pakaiOld && $errors->any())
                    <div class="alert alert-danger small">
                        <ul class="mb-0 ps-3">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                <div class="mb-3">
                    <div class="form-label fw-bold">Tahun Ajaran & Semester</div>
                    <div class="bg-sitaka-light rounded-xl p-3 text-sitaka-dark fw-bold">
                        <i class="bi bi-calendar-check me-2"></i>{{ $periodeForm->tahun_ajaran }} — {{ ucfirst($periodeForm->semester) }}
                    </div>
                    @unless ($rombel)
                        <input type="hidden" name="thn_ajaran_id" value="{{ $periodeForm->id }}">
                    @endunless
                    <small class="text-muted">Periode kelas mengikuti pilihan periode pada halaman utama.</small>
                </div>
                <div class="mb-3">
                    <label for="nama-{{ $formId }}" class="form-label fw-bold">Nama Kelas</label>
                    <input id="nama-{{ $formId }}" class="form-control" type="text" name="nama_kelas" value="{{ $nama }}" maxlength="150" placeholder="Contoh: TK A-1" required>
                </div>
                <div class="mb-3">
                    <label for="tingkat-{{ $formId }}" class="form-label fw-bold">Tingkat</label>
                    <select id="tingkat-{{ $formId }}" class="form-select" name="tingkat" required @disabled($digunakan)>
                        <option value="">Pilih tingkat</option>
                        <option value="A" @selected(($digunakan ? $rombel->tingkat : $tingkat) === 'A')>TK A — Usia 4–5 tahun</option>
                        <option value="B" @selected(($digunakan ? $rombel->tingkat : $tingkat) === 'B')>TK B — Usia 5–6 tahun</option>
                    </select>
                    @if ($digunakan)
                        <input type="hidden" name="tingkat" value="{{ $rombel->tingkat }}">
                        <small class="text-muted">Tingkat tidak dapat diubah setelah kelas digunakan.</small>
                    @endif
                </div>
                <div class="mb-3">
                    <label for="wali-{{ $formId }}" class="form-label fw-bold">Wali Kelas</label>
                    <select id="wali-{{ $formId }}" class="form-select" name="wali_guru_id" required>
                        <option value="">Pilih wali kelas</option>
                        @if ($rombel && !$gurus->contains('id', $rombel->wali_guru_id))
                            <option value="{{ $rombel->wali_guru_id }}" @selected((string) $wali === (string) $rombel->wali_guru_id)>
                                {{ $rombel->waliGuru->nama_lengkap ?? 'Wali sebelumnya' }} (Nonaktif)
                            </option>
                        @endif
                        @foreach ($gurus as $guru)
                            <option value="{{ $guru->id }}" @selected((string) $wali === (string) $guru->id)>{{ $guru->nama_lengkap }}</option>
                        @endforeach
                    </select>
                    <small class="text-muted">Pilihan wali baru hanya untuk guru yang aktif.</small>
                </div>
                <div class="alert alert-light border small mb-0">
                    <i class="bi bi-info-circle me-1"></i>
                    Kuota sekolah: {{ $jumlahAktifSekolah }} / {{ $kuotaSekolah }} siswa aktif.
                    Kapasitas ideal kelas: {{ \App\Support\KuotaSekolah::IDEAL_PER_KELAS }} siswa.
                    Boleh melebihi kapasitas ideal selama kuota sekolah masih tersedia.
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-sitaka-primary"><i class="bi bi-save me-1"></i> Simpan</button>
            </div>
        </form>
    </div>
</div>
