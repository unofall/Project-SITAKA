@extends('layouts.super-admin')
@section('title', 'Edit Siswa — SITAKA')
@section('content')
    @include('super-admin.siswa._style')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div><nav class="small mb-2"><a href="/super-admin/dashboard">Dashboard</a> / <a href="/super-admin/data-siswa">Data Siswa</a> / Edit</nav><h1 class="font-heading fs-3 fw-black text-sitaka-dark mb-1">Edit Data Siswa</h1><small class="text-muted">Perbarui biodata siswa dan kontak orang tua.</small></div>
        <a href="/super-admin/data-siswa" class="btn btn-light border"><i class="bi bi-arrow-left"></i> Kembali</a>
    </div>
    @if ($errors->any())<div class="alert alert-danger"><ul class="mb-0">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
    @php
        $sections = [
            'Identitas Siswa' => [
                ['nis','NIS / Nomor Induk Siswa','text',false,30], ['nisn','NISN','text',false,10], ['nama','Nama Lengkap','text',true,150], ['nik_anak','NIK Anak','text',false,16], ['tempat_lahir','Tempat Lahir','text',true,100], ['tanggal_lahir','Tanggal Lahir','date',true,null], ['jenis_kelamin','Jenis Kelamin','select',true,['Laki-laki','Perempuan']], ['agama','Agama','text',true,30], ['ukuran_baju','Ukuran Baju','select',false,['S','M','L','XL','Jumbo']], ['tinggi_badan','Tinggi Badan (cm)','number',false,[30,250,0.01]], ['berat_badan','Berat Badan (kg)','number',false,[1,300,0.01]], ['anak_ke','Anak Ke','number',false,[1,30]], ['jumlah_saudara','Jumlah Saudara','number',false,[0,30]],
            ],
            'Data Orang Tua / Wali' => [
                ['nama_ayah','Nama Ayah','text',false,150], ['pekerjaan_ayah','Pekerjaan Ayah','text',false,100], ['penghasilan_ayah','Penghasilan Ayah per Bulan (Rp)','number',false,[0,999999999999,1]], ['nama_ibu','Nama Ibu','text',false,150], ['pekerjaan_ibu','Pekerjaan Ibu','text',false,100], ['penghasilan_ibu','Penghasilan Ibu per Bulan (Rp)','number',false,[0,999999999999,1]], ['nama_wali','Nama Wali','text',false,150], ['no_hp_orang_tua','Nomor HP / WhatsApp','tel',true,20], ['email_orang_tua','Email Kontak Orang Tua','email',false,150], ['alamat','Alamat Domisili','textarea',true,2000],
            ],
        ];
    @endphp
    <form action="/super-admin/update-siswa/{{ $siswa->id }}" method="POST">
        @csrf
        @method('PUT')
        @foreach ($sections as $judul => $fields)
            <div class="siswa-form-card p-4 mb-4">
                <div class="siswa-section-title"><div class="siswa-section-icon"><i class="bi {{ $loop->first ? 'bi-person-vcard' : 'bi-people' }}"></i></div><h2 class="fs-6 fw-bold text-sitaka-dark mb-0">{{ $judul }}</h2></div>
                <div class="row g-3">
                    @foreach ($fields as [$name,$label,$type,$required,$extra])
                        @php
                            $value = old($name, $type === 'date' && $siswa->{$name} ? \Carbon\Carbon::parse($siswa->{$name})->format('Y-m-d') : $siswa->{$name});
                        @endphp
                        <div class="{{ $type === 'textarea' ? 'col-12' : 'col-md-6' }}">
                            <label for="{{ $name }}" class="siswa-form-label">{{ $label }} @if ($required)<span class="siswa-required">*</span>@endif</label>
                            @if ($type === 'select')
                                <select name="{{ $name }}" id="{{ $name }}" class="form-select siswa-form-control @error($name) is-invalid @enderror" @if($required) required @endif>
                                    <option value="">Pilih {{ $label }}</option>
                                    @foreach ($extra as $opt)<option value="{{ $opt }}" @selected((string)$value === (string)$opt)>{{ $opt }}</option>@endforeach
                                </select>
                            @elseif ($type === 'textarea')
                                <textarea name="{{ $name }}" id="{{ $name }}" class="form-control siswa-form-control @error($name) is-invalid @enderror" maxlength="{{ $extra }}" @if($required) required @endif>{{ $value }}</textarea>
                            @else
                                <input type="{{ $type }}" name="{{ $name }}" id="{{ $name }}" value="{{ $value }}" class="form-control siswa-form-control @error($name) is-invalid @enderror" @if($required) required @endif @if($type === 'number') min="{{ $extra[0] }}" max="{{ $extra[1] }}" step="{{ $extra[2] ?? 1 }}" @elseif($extra) maxlength="{{ $extra }}" @endif @if($name === 'nik_anak') inputmode="numeric" pattern="[0-9]{16}" @elseif($name === 'nisn') inputmode="numeric" pattern="[0-9]{10}" @endif>
                            @endif
                            @error($name)<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    @endforeach
                </div>
            </div>
        @endforeach
        @foreach(\App\Support\PpdbForm::pages() as $page)
            @foreach($page as $title=>$names)
                @php($extraNames = array_values(array_intersect($names, array_diff(\App\Support\PpdbForm::newColumns(), ['nama_wali']))))
                @if(count($extraNames))
                    <div class="siswa-form-card p-4 mb-4"><h2 class="fs-6 fw-bold mb-3">{{ $title }} — Data Tambahan</h2><div class="row g-3">
                    @foreach($extraNames as $name)
                        @include('auth._ppdb-field',['name'=>$name,'default'=>$name === 'tanggal_masuk_sekolah_asal' && $siswa->{$name} ? \Carbon\Carbon::parse($siswa->{$name})->toDateString() : $siswa->{$name},'optionalOverride'=>true])
                    @endforeach
                    </div></div>
                @endif
            @endforeach
        @endforeach
        <div class="siswa-form-card p-4 mb-4"><div class="siswa-section-title"><div class="siswa-section-icon"><i class="bi bi-shield-check"></i></div><h2 class="fs-6 fw-bold mb-0">Akademik & Akun Login</h2></div>
            <div class="row g-3">
                @foreach (['Kelas'=>$siswa->kelas?->nama_kelas,'Tahun Ajaran'=>$siswa->tahunAjaran?->tahun_ajaran,'Tanggal Masuk'=>$siswa->tanggal_masuk ? \Carbon\Carbon::parse($siswa->tanggal_masuk)->format('Y-m-d') : null,'Email Login'=>$siswa->user?->email,'Status Siswa'=>ucfirst($siswa->status),'Status Akun'=>(int)($siswa->user?->status ?? 0) === 1 ? 'Aktif' : 'Nonaktif'] as $label=>$value)
                    <div class="col-md-6"><label class="siswa-form-label">{{ $label }}</label><input class="form-control siswa-form-control" value="{{ $value ?? '-' }}" disabled></div>
                @endforeach
            </div><p class="small text-muted mt-3 mb-0">Perubahan email kontak tidak mengubah email login. Kelas, status dan password tidak diubah melalui form biodata.</p>
        </div>
        <div class="siswa-form-actions p-3 rounded-xl mb-4 d-flex justify-content-end gap-2"><a href="/super-admin/data-siswa" class="btn btn-light border">Batal</a><button type="submit" class="btn btn-sitaka-primary"><i class="bi bi-check-circle me-1"></i> Simpan Perubahan</button></div>
    </form>
@endsection
