@php
    $getLogo = function ($file) {
        $path = public_path('assets/img/'.$file);
        return is_file($path) && is_readable($path) ? 'data:image/png;base64,'.base64_encode(file_get_contents($path)) : null;
    };
    $logoKiri=$getLogo('logo_tk_biru.png'); $logoKanan=$getLogo('logo-tk1.png');
    $all = \App\Support\PpdbForm::sections($ppdb);
    $siswa = $siswa ?? null;
    $formatDate=fn($v)=>$v ? \Carbon\Carbon::parse($v)->locale('id')->translatedFormat('d F Y') : '-';
    $statusDaftar=['pending'=>'Menunggu verifikasi','diproses'=>'Dalam proses','diterima'=>'Diterima','ditolak'=>'Ditolak'];
    $statusDokumen=['pending'=>'Menunggu verifikasi','valid'=>'Terverifikasi','revisi'=>'Perlu revisi'];
    $p = [
        'Nama Lengkap'=>$ppdb->nama_calon_siswa,
        'Jenis Kelamin'=>$ppdb->jenis_kelamin,
        'NISN'=>$siswa->nisn ?? '-',
        'NIK / No KITAS'=>$ppdb->nik_anak ?? $ppdb->no_kitas ?? '-',
        'Nomor KK'=>$ppdb->no_kk ?? '-',
        'Tempat, Tanggal Lahir'=>($ppdb->tempat_lahir ?? '-').', '.$formatDate($ppdb->tanggal_lahir),
        'Nomor Registrasi Akta'=>$ppdb->no_registrasi_akta ?? '-',
        'Agama & Kepercayaan'=>$ppdb->agama,
        'Kewarganegaraan'=>$ppdb->kewarganegaraan ?? '-',
        'Berkebutuhan Khusus'=>$ppdb->berkebutuhan_khusus ?? '-',
        'Alamat'=>$ppdb->alamat_domisili,
        'Kode Pos'=>$ppdb->kode_pos ?? '-',
        'Lintang'=>$ppdb->lintang ?? '-', 'Bujur'=>$ppdb->bujur ?? '-',
        'Tempat Tinggal'=>$ppdb->tempat_tinggal ?? '-',
        'Moda Transportasi'=>$ppdb->moda_transportasi ?? '-',
        'Anak Ke-'=>$ppdb->anak_ke,
        'Pekerjaan (khusus warga belajar)'=>$ppdb->pekerjaan_anak ?? '-',
        'Apakah Punya KIP?'=>$ppdb->punya_kip ?? '-',
        'Akan Menerima KIP?'=>$ppdb->akan_menerima_kip ?? '-',
        'Alasan Menolak KIP'=>$ppdb->alasan_menolak_kip ?? '-',
        'Ukuran Baju Seragam'=>$ppdb->ukuran_baju,
    ];
@endphp
<div class="receipt-document">
<section class="receipt-page">
    <div class="receipt-heading"><table class="receipt-header-table"><tr>
        <td class="receipt-logo">@if($logoKiri)<img src="{{ $logoKiri }}" alt="Logo kiri">@endif</td>
        <td class="receipt-title"><h1>TAMAN ANAK-ANAK<br>ADE IRMA / KARTIKA XIX-27</h1><div>Jl. Tentara Pelajar No. 02 Ciamis</div><div>ciamis.tkadeirma19@gmail.com · IG: @tk.adeirma</div><div class="school">FORMULIR PESERTA DIDIK (F-PD)</div></td>
        <td class="receipt-logo">@if($logoKanan)<img src="{{ $logoKanan }}" alt="Logo kanan">@endif</td>
    </tr></table></div>
    @include('auth._bukti-rows',['rows'=>['Nomor Pendaftaran'=>$ppdb->no_pendaftaran,'Tanggal'=>$formatDate($ppdb->tgl_daftar),'Status'=>$statusDaftar[$ppdb->status_daftar] ?? $ppdb->status_daftar]])
    <h2>DATA PRIBADI</h2>
    @include('auth._bukti-rows',['rows'=>$p])
</section>
<section class="receipt-page receipt-break" @if(!empty($isPdf)) style="page-break-before:always" @endif>
    @foreach(['Data Ayah Kandung','Data Ibu Kandung','Data Wali Kandung (Opsional)','Kontak','Data Periodik'] as $title)
        <h2>{{ mb_strtoupper($title) }}</h2>
        @include('auth._bukti-rows',['rows'=>$all[$title]])
    @endforeach
</section>
<section class="receipt-page receipt-break" @if(!empty($isPdf)) style="page-break-before:always" @endif>
    @foreach(['Prestasi (Opsional)','Beasiswa (Opsional)'] as $title)
        <h2>{{ mb_strtoupper($title) }}</h2>
        @include('auth._bukti-rows',['rows'=>$all[$title]])
    @endforeach
    <h2>REGISTER PESERTA DIDIK</h2>
    @include('auth._bukti-rows',['rows'=>['Jenis Pendaftaran'=>\App\Support\PpdbForm::display($ppdb->jenis_pendaftaran ?? null,'jenis_pendaftaran'),'NIS / Nomor Induk PD'=>$siswa->nis ?? '-', 'Tanggal Masuk Sekolah Asal'=>$formatDate($ppdb->jenis_pendaftaran === 'pindahan' ? $ppdb->tanggal_masuk_sekolah_asal : null), 'Tanggal Masuk TK Ade Irma'=>$formatDate($siswa->tanggal_masuk ?? null),'Sekolah Asal'=>$ppdb->jenis_pendaftaran === 'pindahan' ? $ppdb->sekolah_asal : '-', 'Kelompok Kelas'=>$ppdb->pilihan_program ?? '-']])
    <h2>PENDAFTARAN KELUAR (DIISI SEKOLAH JIKA SUDAH KELUAR)</h2>
    @include('auth._bukti-rows',['rows'=>['Keluar Karena'=>'-','Tanggal Keluar'=>'-','Alasan'=>'-']])
    <h2>BERKAS WAJIB</h2>
    @php
        $rows=[];
        foreach (\App\Support\PpdbForm::requiredDocs($ppdb) as $jenis) {
            $doc=$dokumen->firstWhere('jenis_dokumen',$jenis);
            $rows[$jenis]=$doc ? ($statusDokumen[$doc->status_verifikasi] ?? $doc->status_verifikasi) : 'Belum diunggah';
        }
        if (($ppdb->format_berkas ?? null)==='gabungan') $rows['Isi PDF wajib']='Akta Kelahiran, KK, Pas Foto Anak, Bukti Pembayaran';
        $rows['Pernyataan Orang Tua']=$ppdb->pernyataan_ortu?'Disetujui':'Belum disetujui';
    @endphp
    @include('auth._bukti-rows',['rows'=>$rows])
    <p class="receipt-note">Bukti pengiriman formulir, bukan bukti kelulusan atau kuitansi pembayaran. Jaga kerahasiaan data pribadi.</p>
    <table class="signature"><tr><td>Wali Kelas<div class="signature-space"></div>( ........................................ )</td><td>Orang Tua / Wali Siswa<div class="signature-space"></div>( ........................................ )</td></tr></table>
</section>
</div>
