<?php
namespace App\Support;

class PpdbForm
{
    public const BUNDLE = 'Berkas PPDB Gabungan';
    public const LEGACY = ['Akta Kelahiran', 'Kartu Keluarga', 'Pas Foto Anak', 'Bukti Pembayaran'];

    public static function requiredDocs($ppdb): array
    {
        return ($ppdb->format_berkas ?? null) === 'gabungan' ? [self::BUNDLE] : self::LEGACY;
    }

    public static function fields(): array
    {
        return [
            'nama_lengkap_anak' => ['label' => 'Nama Lengkap', 'type' => 'text', 'rules' => 'required|string|max:150', 'extra' => null],
            'jenis_kelamin' => ['label' => 'Jenis Kelamin', 'type' => 'select', 'rules' => 'required|in:Laki-laki,Perempuan', 'extra' => ['Laki-laki', 'Perempuan']],
            'kewarganegaraan' => ['label' => 'Kewarganegaraan', 'type' => 'select', 'rules' => 'required|in:WNI,WNA', 'extra' => ['WNI', 'WNA']],
            'nik_anak' => ['label' => 'NIK Anak', 'type' => 'text', 'rules' => 'nullable|required_if:kewarganegaraan,WNI|digits:16', 'extra' => null],
            'no_kitas' => ['label' => 'Nomor KITAS (WNA)', 'type' => 'text', 'rules' => 'nullable|required_if:kewarganegaraan,WNA|string|max:40', 'extra' => null],
            'no_kk' => ['label' => 'Nomor Kartu Keluarga', 'type' => 'text', 'rules' => 'nullable|required_if:kewarganegaraan,WNI|digits:16', 'extra' => null],
            'tempat_lahir' => ['label' => 'Tempat Lahir', 'type' => 'text', 'rules' => 'required|string|max:100', 'extra' => null],
            'tanggal_lahir' => ['label' => 'Tanggal Lahir', 'type' => 'date', 'rules' => 'required|date|before_or_equal:today', 'extra' => null],
            'no_registrasi_akta' => ['label' => 'Nomor Registrasi Akta', 'type' => 'text', 'rules' => 'nullable|string|max:100', 'extra' => null],
            'agama' => ['label' => 'Agama & Kepercayaan', 'type' => 'text', 'rules' => 'required|string|max:30', 'extra' => null],
            'berkebutuhan_khusus' => ['label' => 'Berkebutuhan Khusus', 'type' => 'text', 'rules' => 'nullable|string|max:150', 'extra' => null],
            'alamat_domisili' => ['label' => 'Alamat', 'type' => 'textarea', 'rules' => 'required|string|max:500', 'extra' => null],
            'kode_pos' => ['label' => 'Kode Pos', 'type' => 'text', 'rules' => 'nullable|digits:5', 'extra' => null],
            'lintang' => ['label' => 'Lintang', 'type' => 'number', 'rules' => 'nullable|numeric|decimal:0,6|between:-90,90', 'extra' => [-90, 90, '0.000001']],
            'bujur' => ['label' => 'Bujur', 'type' => 'number', 'rules' => 'nullable|numeric|decimal:0,6|between:-180,180', 'extra' => [-180, 180, '0.000001']],
            'tempat_tinggal' => ['label' => 'Tempat Tinggal (bersama siapa)', 'type' => 'text', 'rules' => 'nullable|string|max:100', 'extra' => null],
            'moda_transportasi' => ['label' => 'Moda Transportasi', 'type' => 'text', 'rules' => 'nullable|string|max:100', 'extra' => null],
            'anak_ke' => ['label' => 'Anak Ke-', 'type' => 'number', 'rules' => 'required|integer|min:1|max:30', 'extra' => [1, 30, 1]],
            'pekerjaan_anak' => ['label' => 'Pekerjaan (khusus warga belajar)', 'type' => 'text', 'rules' => 'nullable|string|max:100', 'extra' => null],
            'punya_kip' => ['label' => 'Apakah Punya KIP?', 'type' => 'select', 'rules' => 'nullable|in:Ya,Tidak', 'extra' => ['Ya', 'Tidak']],
            'akan_menerima_kip' => ['label' => 'Akan Menerima KIP?', 'type' => 'select', 'rules' => 'nullable|in:Ya,Tidak', 'extra' => ['Ya', 'Tidak']],
            'alasan_menolak_kip' => ['label' => 'Alasan Menolak KIP', 'type' => 'textarea', 'rules' => 'nullable|string|max:200', 'extra' => null],
            'ukuran_baju' => ['label' => 'Ukuran Baju Seragam', 'type' => 'select', 'rules' => 'required|in:S,M,L,XL,Jumbo', 'extra' => ['S', 'M', 'L', 'XL', 'Jumbo']],
            'nama_ayah' => ['label' => 'Nama Ayah', 'type' => 'text', 'rules' => 'required|string|max:150', 'extra' => null],
            'nik_ayah' => ['label' => 'NIK Ayah', 'type' => 'text', 'rules' => 'nullable|digits:16', 'extra' => null],
            'tahun_lahir_ayah' => ['label' => 'Tahun Lahir', 'type' => 'number', 'rules' => 'nullable|integer|min:1900|max:2100', 'extra' => [1900, 2100, 1]],
            'pendidikan_ayah' => ['label' => 'Pendidikan Terakhir', 'type' => 'text', 'rules' => 'nullable|string|max:100', 'extra' => null],
            'pekerjaan_ayah' => ['label' => 'Pekerjaan', 'type' => 'text', 'rules' => 'required|string|max:100', 'extra' => null],
            'penghasilan_ayah' => ['label' => 'Penghasilan Bulanan (Rp)', 'type' => 'number', 'rules' => 'nullable|integer|min:0|max:999999999999', 'extra' => [0, 999999999999, 1]],
            'berkebutuhan_khusus_ayah' => ['label' => 'Berkebutuhan Khusus', 'type' => 'text', 'rules' => 'nullable|string|max:150', 'extra' => null],
            'nama_ibu' => ['label' => 'Nama Ibu', 'type' => 'text', 'rules' => 'required|string|max:150', 'extra' => null],
            'nik_ibu' => ['label' => 'NIK Ibu', 'type' => 'text', 'rules' => 'nullable|digits:16', 'extra' => null],
            'tahun_lahir_ibu' => ['label' => 'Tahun Lahir', 'type' => 'number', 'rules' => 'nullable|integer|min:1900|max:2100', 'extra' => [1900, 2100, 1]],
            'pendidikan_ibu' => ['label' => 'Pendidikan Terakhir', 'type' => 'text', 'rules' => 'nullable|string|max:100', 'extra' => null],
            'pekerjaan_ibu' => ['label' => 'Pekerjaan', 'type' => 'text', 'rules' => 'required|string|max:100', 'extra' => null],
            'penghasilan_ibu' => ['label' => 'Penghasilan Bulanan (Rp)', 'type' => 'number', 'rules' => 'nullable|integer|min:0|max:999999999999', 'extra' => [0, 999999999999, 1]],
            'berkebutuhan_khusus_ibu' => ['label' => 'Berkebutuhan Khusus', 'type' => 'text', 'rules' => 'nullable|string|max:150', 'extra' => null],
            'nama_wali' => ['label' => 'Nama Wali', 'type' => 'text', 'rules' => 'nullable|string|max:150', 'extra' => null],
            'nik_wali' => ['label' => 'NIK Wali', 'type' => 'text', 'rules' => 'nullable|digits:16', 'extra' => null],
            'tahun_lahir_wali' => ['label' => 'Tahun Lahir', 'type' => 'number', 'rules' => 'nullable|integer|min:1900|max:2100', 'extra' => [1900, 2100, 1]],
            'pendidikan_wali' => ['label' => 'Pendidikan Terakhir', 'type' => 'text', 'rules' => 'nullable|string|max:100', 'extra' => null],
            'pekerjaan_wali' => ['label' => 'Pekerjaan', 'type' => 'text', 'rules' => 'nullable|string|max:100', 'extra' => null],
            'penghasilan_wali' => ['label' => 'Penghasilan Bulanan (Rp)', 'type' => 'number', 'rules' => 'nullable|integer|min:0|max:999999999999', 'extra' => [0, 999999999999, 1]],
            'berkebutuhan_khusus_wali' => ['label' => 'Berkebutuhan Khusus', 'type' => 'text', 'rules' => 'nullable|string|max:150', 'extra' => null],
            'no_telp_rumah' => ['label' => 'Nomor Telepon Rumah', 'type' => 'tel', 'rules' => 'nullable|string|max:20', 'extra' => null],
            'no_whatsapp' => ['label' => 'Nomor HP / WhatsApp', 'type' => 'tel', 'rules' => 'required|string|max:20', 'extra' => null],
            'email_ortu' => ['label' => 'Email', 'type' => 'email', 'rules' => 'nullable|email|max:150', 'extra' => null],
            'tinggi_badan' => ['label' => 'Tinggi Badan (cm)', 'type' => 'number', 'rules' => 'required|numeric|decimal:0,2|min:30|max:250', 'extra' => [30, 250, 0.01]],
            'berat_badan' => ['label' => 'Berat Badan (kg)', 'type' => 'number', 'rules' => 'required|numeric|decimal:0,2|min:1|max:300', 'extra' => [1, 300, 0.01]],
            'lingkar_kepala' => ['label' => 'Lingkar Kepala (cm)', 'type' => 'number', 'rules' => 'nullable|numeric|decimal:0,2|min:1|max:150', 'extra' => [1, 150, 0.01]],
            'jarak_sekolah_km' => ['label' => 'Jarak Tempat Tinggal ke Sekolah (km)', 'type' => 'number', 'rules' => 'nullable|numeric|decimal:0,2|min:0|max:9999', 'extra' => [0, 9999, 0.01]],
            'waktu_tempuh_menit' => ['label' => 'Waktu Tempuh ke Sekolah (menit)', 'type' => 'number', 'rules' => 'nullable|integer|min:0|max:1440', 'extra' => [0, 1440, 1]],
            'jumlah_saudara' => ['label' => 'Jumlah Saudara Kandung', 'type' => 'number', 'rules' => 'nullable|integer|min:0|max:30', 'extra' => [0, 30, 1]],
            'jenis_prestasi' => ['label' => 'Jenis Prestasi', 'type' => 'text', 'rules' => 'nullable|string|max:100', 'extra' => null],
            'tingkat_prestasi' => ['label' => 'Tingkat Prestasi', 'type' => 'text', 'rules' => 'nullable|string|max:100', 'extra' => null],
            'nama_prestasi' => ['label' => 'Nama Prestasi', 'type' => 'text', 'rules' => 'nullable|string|max:150', 'extra' => null],
            'tahun_prestasi' => ['label' => 'Tahun Prestasi', 'type' => 'number', 'rules' => 'nullable|integer|min:1900|max:2100', 'extra' => [1900, 2100, 1]],
            'penyelenggara_prestasi' => ['label' => 'Penyelenggara', 'type' => 'text', 'rules' => 'nullable|string|max:150', 'extra' => null],
            'jenis_beasiswa' => ['label' => 'Jenis Beasiswa', 'type' => 'text', 'rules' => 'nullable|string|max:100', 'extra' => null],
            'keterangan_beasiswa' => ['label' => 'Keterangan', 'type' => 'textarea', 'rules' => 'nullable|string|max:200', 'extra' => null],
            'tahun_mulai_beasiswa' => ['label' => 'Tahun Mulai', 'type' => 'number', 'rules' => 'nullable|integer|min:1900|max:2100', 'extra' => [1900, 2100, 1]],
            'tahun_selesai_beasiswa' => ['label' => 'Tahun Selesai', 'type' => 'number', 'rules' => 'nullable|integer|min:1900|max:2100', 'extra' => [1900, 2100, 1]],
            'jenis_pendaftaran' => ['label' => 'Jenis Pendaftaran', 'type' => 'select', 'rules' => 'required|in:baru,pindahan', 'extra' => ['baru', 'pindahan']],
            'tanggal_masuk_sekolah_asal' => ['label' => 'Tanggal Masuk Sekolah Asal', 'type' => 'date', 'rules' => 'nullable|required_if:jenis_pendaftaran,pindahan|date_format:Y-m-d|after_or_equal:tanggal_lahir|before_or_equal:today', 'extra' => null],
            'sekolah_asal' => ['label' => 'Sekolah Asal', 'type' => 'text', 'rules' => 'nullable|required_if:jenis_pendaftaran,pindahan|string|max:150', 'extra' => null],
        ];
    }

    public static function pages(): array
    {
        return [
            ['Data Pribadi' => ['nama_lengkap_anak', 'jenis_kelamin', 'kewarganegaraan', 'nik_anak', 'no_kitas', 'no_kk', 'tempat_lahir', 'tanggal_lahir', 'no_registrasi_akta', 'agama', 'berkebutuhan_khusus', 'alamat_domisili', 'kode_pos', 'lintang', 'bujur', 'tempat_tinggal', 'moda_transportasi', 'anak_ke', 'pekerjaan_anak', 'punya_kip', 'akan_menerima_kip', 'alasan_menolak_kip', 'ukuran_baju']],
            ['Data Ayah Kandung' => ['nama_ayah', 'nik_ayah', 'tahun_lahir_ayah', 'pendidikan_ayah', 'pekerjaan_ayah', 'penghasilan_ayah', 'berkebutuhan_khusus_ayah'], 'Data Ibu Kandung' => ['nama_ibu', 'nik_ibu', 'tahun_lahir_ibu', 'pendidikan_ibu', 'pekerjaan_ibu', 'penghasilan_ibu', 'berkebutuhan_khusus_ibu'], 'Data Wali Kandung (Opsional)' => ['nama_wali', 'nik_wali', 'tahun_lahir_wali', 'pendidikan_wali', 'pekerjaan_wali', 'penghasilan_wali', 'berkebutuhan_khusus_wali'], 'Kontak' => ['no_telp_rumah', 'no_whatsapp', 'email_ortu'], 'Data Periodik' => ['tinggi_badan', 'berat_badan', 'lingkar_kepala', 'jarak_sekolah_km', 'waktu_tempuh_menit', 'jumlah_saudara']],
            ['Prestasi (Opsional)' => ['jenis_prestasi', 'tingkat_prestasi', 'nama_prestasi', 'tahun_prestasi', 'penyelenggara_prestasi'], 'Beasiswa (Opsional)' => ['jenis_beasiswa', 'keterangan_beasiswa', 'tahun_mulai_beasiswa', 'tahun_selesai_beasiswa'], 'Register Peserta Didik' => ['jenis_pendaftaran', 'tanggal_masuk_sekolah_asal', 'sekolah_asal']],
        ];
    }

    public static function newColumns(): array
    {
        return ['kewarganegaraan', 'no_kitas', 'no_kk', 'no_registrasi_akta', 'berkebutuhan_khusus', 'kode_pos', 'lintang', 'bujur', 'tempat_tinggal', 'moda_transportasi', 'pekerjaan_anak', 'punya_kip', 'akan_menerima_kip', 'alasan_menolak_kip', 'nik_ayah', 'tahun_lahir_ayah', 'pendidikan_ayah', 'berkebutuhan_khusus_ayah', 'nik_ibu', 'tahun_lahir_ibu', 'pendidikan_ibu', 'berkebutuhan_khusus_ibu', 'nama_wali', 'nik_wali', 'tahun_lahir_wali', 'pendidikan_wali', 'pekerjaan_wali', 'penghasilan_wali', 'berkebutuhan_khusus_wali', 'no_telp_rumah', 'lingkar_kepala', 'jarak_sekolah_km', 'waktu_tempuh_menit', 'jenis_prestasi', 'tingkat_prestasi', 'nama_prestasi', 'tahun_prestasi', 'penyelenggara_prestasi', 'jenis_beasiswa', 'keterangan_beasiswa', 'tahun_mulai_beasiswa', 'tahun_selesai_beasiswa', 'jenis_pendaftaran', 'sekolah_asal', 'tanggal_masuk_sekolah_asal'];
    }

    public static function rules(): array
    {
        $rules = array_map(fn($f) => $f['rules'], self::fields());
        $rules['no_whatsapp'] = ['required', 'string', 'max:20', 'regex:/^\+?[0-9]{8,19}$/'];
        return $rules;
    }

    // Nama kolom yang sudah ada pada tabel siswa berbeda dari form PPDB.
    public static function value($row, string $name, bool $siswa = false)
    {
        $map = $siswa ? ['nama_lengkap_anak' => 'nama', 'alamat_domisili' => 'alamat', 'no_whatsapp' => 'no_hp_orang_tua', 'email_ortu' => 'email_orang_tua'] : ['nama_lengkap_anak' => 'nama_calon_siswa'];
        return $row->{$map[$name] ?? $name} ?? null;
    }

    public static function display($value, string $key): string
    {
        if ($value === null || $value === '') {
            return '-';
        }
        if (in_array($key, ['tanggal_lahir', 'tanggal_masuk_sekolah_asal', 'tanggal_masuk'], true)) {
            return \Carbon\Carbon::parse($value)->locale('id')->translatedFormat('d F Y');
        }
        if (str_starts_with($key, 'penghasilan_')) {
            return 'Rp ' . number_format((float) $value, 0, ',', '.');
        }
        if ($key === 'jenis_pendaftaran') {
            return $value === 'pindahan' ? 'Pindahan' : 'Peserta baru';
        }
        return (string) $value;
    }

    public static function sections($row, bool $siswa = false): array
    {
        $out = [];
        foreach (self::pages() as $page) {
            foreach ($page as $title => $names) {
                foreach ($names as $name) {
                    $out[$title][self::fields()[$name]['label']] = self::display(self::value($row, $name, $siswa), $name);
                }
            }
        }
        return $out;
    }
}
