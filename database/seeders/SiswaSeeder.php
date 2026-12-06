<?php

namespace Database\Seeders;


class SiswaSeeder extends SitakaSeeder
{
    public function run(): void
    {
        // if (app()->environment('production')) {
        //     throw new \RuntimeException('Seeder dummy hanya untuk development.');
        // }

        // $tahunId = $this->id('tahun_ajaran', ['tahun_ajaran' => '2026/2027', 'semester' => 'ganjil']);
        // $siswas = [
        //     ['siswa1@sitaka.test', '0000000000000001', 'Alya (Demo)', '2022-02-14', 'Perempuan', 'A1', 'S'],
        //     ['siswa2@sitaka.test', '0000000000000002', 'Raka (Demo)', '2022-01-20', 'Laki-laki', 'A1', 'S'],
        //     ['siswa3@sitaka.test', '0000000000000003', 'Nadia (Demo)', '2021-04-12', 'Perempuan', 'B1', 'M'],
        //     ['siswa4@sitaka.test', '0000000000000004', 'Fahri (Demo)', '2021-03-08', 'Laki-laki', 'B1', 'M'],
        // ];

        // foreach ($siswas as $i => [$email, $nik, $nama, $lahir, $jk, $kelas, $ukuran]) {
        //     $this->save('siswas', [
        //         'user_id' => $this->id('users', ['email' => $email]),
        //     ], [
        //         'nik_anak' => $nik,
        //         'nama' => $nama,
        //         'tempat_lahir' => 'Tasikmalaya',
        //         'tanggal_lahir' => $lahir,
        //         'jenis_kelamin' => $jk,
        //         'agama' => 'Islam',
        //         'ukuran_baju' => $ukuran,
        //         'nama_ayah' => 'Ayah Demo '.($i + 1),
        //         'nama_ibu' => 'Ibu Demo '.($i + 1),
        //         'nama_wali' => null,
        //         'pekerjaan_ayah' => 'Wiraswasta',
        //         'pekerjaan_ibu' => 'Ibu Rumah Tangga',
        //         'no_hp_orang_tua' => '00000000000'.($i + 1),
        //         'email_orang_tua' => 'ortu'.($i + 1).'@sitaka.test',
        //         'alamat' => 'Alamat fiktif untuk testing SITAKA',
        //         'kelas_id' => $this->id('kelas', ['thn_ajaran_id' => $tahunId, 'nama_kelas' => $kelas]),
        //         'tahun_ajaran_id' => $tahunId,
        //         'tanggal_masuk' => '2026-07-13',
        //         'foto' => null,
        //         'status' => 'aktif',
        //     ], true);
        // }
    }
}
