@php
    $formId = $periode ? (string) $periode->id : 'tambah';
    $modalId = $periode ? 'modalEditPeriode' . $periode->id : 'modalTambahPeriode';
    $pakaiOld = (string) old('form_id') === $formId;
    $terkunci = $periode && ($periode->is_active || $periode->kelas_count + $periode->siswa_count + $periode->rapor_count > 0);
    $tahunValue = $pakaiOld ? old('tahun_ajaran') : ($periode->tahun_ajaran ?? '');
    $semesterValue = $pakaiOld ? old('semester') : ($periode->semester ?? '');
    $mulaiValue = $pakaiOld ? old('tanggal_mulai') : ($periode?->tanggal_mulai?->format('Y-m-d') ?? '');
    $selesaiValue = $pakaiOld ? old('tanggal_selesai') : ($periode?->tanggal_selesai?->format('Y-m-d') ?? '');
@endphp

<div class="modal fade" id="{{ $modalId }}" tabindex="-1" aria-labelledby="{{ $modalId }}Label" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form class="modal-content border-0" method="POST"
            action="{{ $periode ? url('/super-admin/update-tahun-ajaran/' . $periode->id) : url('/super-admin/add-tahun-ajaran') }}">
            @csrf
            @if ($periode)
                @method('PUT')
            @endif
            <input type="hidden" name="form_id" value="{{ $formId }}">

            <div class="modal-header">
                <h5 class="modal-title fw-bold text-sitaka-dark" id="{{ $modalId }}Label">
                    <i class="bi bi-calendar-plus me-1"></i> {{ $periode ? 'Edit Periode' : 'Tambah Periode Baru' }}
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                @if ($pakaiOld && $errors->any())
                    <div class="alert alert-danger small" role="alert">
                        <ul class="mb-0 ps-3">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                @if ($terkunci)
                    <div class="alert alert-info small">Periode aktif atau yang sudah digunakan hanya dapat diperbarui tanggalnya.</div>
                @endif
                <div class="mb-3">
                    <label for="tahun-{{ $formId }}" class="form-label fw-bold">Tahun Pelajaran</label>
                    <input id="tahun-{{ $formId }}" name="tahun_ajaran" class="form-control" type="text"
                        value="{{ $terkunci ? $periode->tahun_ajaran : $tahunValue }}" placeholder="Contoh: 2026/2027"
                        maxlength="9" pattern="[0-9]{4}/[0-9]{4}" required @readonly($terkunci)>
                    <small class="text-muted">Gunakan format YYYY/YYYY, tanpa spasi.</small>
                </div>
                <div class="mb-3">
                    <label for="semester-{{ $formId }}" class="form-label fw-bold">Semester</label>
                    <select id="semester-{{ $formId }}" name="semester" class="form-select" required @disabled($terkunci)>
                        <option value="">Pilih semester</option>
                        <option value="ganjil" @selected(($terkunci ? $periode->semester : $semesterValue) === 'ganjil')>Ganjil</option>
                        <option value="genap" @selected(($terkunci ? $periode->semester : $semesterValue) === 'genap')>Genap</option>
                    </select>
                    @if ($terkunci)
                        <input type="hidden" name="semester" value="{{ $periode->semester }}">
                    @endif
                </div>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="mulai-{{ $formId }}" class="form-label fw-bold">Tanggal Mulai</label>
                        <input id="mulai-{{ $formId }}" type="date" name="tanggal_mulai" class="form-control" value="{{ $mulaiValue }}" required>
                    </div>
                    <div class="col-md-6">
                        <label for="selesai-{{ $formId }}" class="form-label fw-bold">Tanggal Selesai</label>
                        <input id="selesai-{{ $formId }}" type="date" name="tanggal_selesai" class="form-control" value="{{ $selesaiValue }}" required>
                    </div>
                </div>

                @unless ($periode)
                    <div class="alert alert-light border small mt-3 mb-0">
                        <i class="bi bi-info-circle me-1"></i> Periode baru disimpan sebagai nonaktif. Aktifkan melalui tabel ketika diperlukan.
                    </div>
                @endunless
            </div>
            <div class="modal-footer">
                <button type="button" data-bs-dismiss="modal" class="btn btn-light">Batal</button>
                <button type="submit" class="btn btn-sitaka-primary"><i class="bi bi-save me-1"></i> Simpan</button>
            </div>
        </form>
    </div>
</div>
