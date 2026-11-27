
<div class="receipt-heading">
    <div class="school">TK ADE IRMA</div>
    <h1>BUKTI PENDAFTARAN SISWA BARU</h1>
    {{-- <div class="subheading">SITAKA &middot; Penerimaan Peserta Didik Baru</div> --}}
</div>
<div class="receipt-meta">
    <table class="data-table">
        <tr><th>Nomor pendaftaran</th><td><strong>{{ $ppdb->no_pendaftaran }}</strong></td></tr>
        <tr><th>Tanggal daftar</th><td>{{ \Carbon\Carbon::parse($ppdb->tgl_daftar)->format('d/m/Y H:i') }}</td></tr>
        <tr><th>Status pendaftaran</th><td>{{ ['pending'=>'Menunggu verifikasi', 'diproses'=>'Dalam proses', 'diterima'=>'Diterima', 'ditolak'=>'Ditolak'][$ppdb->status_daftar] ?? $ppdb->status_daftar }}</td></tr>
    </table>
</div>
<h2>A. Data Calon Siswa</h2>
<table class="data-table">
    <tr><th>NIK Anak</th><td>{{ $ppdb->nik_anak ?? '-' }}</td></tr>
    <tr><th>Nama lengkap</th><td>{{ $ppdb->nama_calon_siswa }}</td></tr>
    <tr><th>Tempat, tanggal lahir</th><td>{{ $ppdb->tempat_lahir ?? '-' }}, {{ $ppdb->tanggal_lahir ? \Carbon\Carbon::parse($ppdb->tanggal_lahir)->format('d/m/Y') : '-' }}</td></tr>
    <tr><th>Jenis kelamin</th><td>{{ $ppdb->jenis_kelamin ?? '-' }}</td></tr>
    <tr><th>Agama</th><td>{{ $ppdb->agama ?? '-' }}</td></tr>
    <tr><th>Ukuran baju</th><td>{{ $ppdb->ukuran_baju ?? '-' }}</td></tr>
    <tr><th>Anak ke- / jumlah saudara</th><td>{{ $ppdb->anak_ke ?? '-' }} / {{ $ppdb->jumlah_saudara ?? '-' }}</td></tr>
    <tr><th>Kelompok kelas</th><td>{{ $ppdb->pilihan_program ?? 'Belum ditentukan' }}</td></tr>
</table>
<h2>B. Data Orang Tua / Wali</h2>
<table class="data-table">
    <tr><th>Nama ayah</th><td>{{ $ppdb->nama_ayah ?? '-' }}</td></tr>
    <tr><th>Pekerjaan ayah</th><td>{{ $ppdb->pekerjaan_ayah ?? '-' }}</td></tr>
    <tr><th>Nama ibu</th><td>{{ $ppdb->nama_ibu ?? '-' }}</td></tr>
    <tr><th>Pekerjaan ibu</th><td>{{ $ppdb->pekerjaan_ibu ?? '-' }}</td></tr>
    <tr><th>Nomor WhatsApp</th><td>{{ $ppdb->no_whatsapp ?? '-' }}</td></tr>
    <tr><th>Email</th><td>{{ $ppdb->email_ortu ?? '-' }}</td></tr>
    <tr><th>Alamat domisili</th><td>{{ $ppdb->alamat_domisili ?? '-' }}</td></tr>
    <tr><th>Pernyataan orang tua</th><td>{{ $ppdb->pernyataan_ortu ? 'Disetujui' : 'Belum disetujui' }}</td></tr>
</table>
<h2>C. Berkas dan Pembayaran</h2>
<table class="data-table">
    @foreach (['Akta Kelahiran', 'Kartu Keluarga', 'Pas Foto Anak', 'Bukti Pembayaran'] as $jenis)
        @php($berkas = $dokumen->firstWhere('jenis_dokumen', $jenis))
        <tr><th>{{ $jenis }}</th><td>{{ $berkas ? ('Diunggah — ' . (['pending'=>'Menunggu verifikasi', 'valid'=>'Terverifikasi', 'revisi'=>'Perlu revisi'][$berkas->status_verifikasi] ?? $berkas->status_verifikasi)) : 'Belum diunggah' }}</td></tr>
    @endforeach
</table>
<p class="receipt-note">Dokumen ini merupakan bukti pengiriman formulir, bukan bukti kelulusan atau kuitansi pembayaran. Pembayaran dan penerimaan dinyatakan sah setelah konfirmasi sekolah. Simpan dokumen ini dan jaga kerahasiaan data pribadi.</p>
<table class="signature"><tr><td>Orang Tua / Wali<br><br><br><span>( ........................................ )</span></td></tr></table>
