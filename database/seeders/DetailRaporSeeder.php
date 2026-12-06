<?php

namespace Database\Seeders;


class DetailRaporSeeder extends SitakaSeeder
{
    public function run(): void
    {
        // if (app()->environment('production')) {
        //     throw new \RuntimeException('Seeder dummy hanya untuk development.');
        // }

        // $aspek = [
        //     ['Nilai Agama dan Budi Pekerti', 'Membiasakan berdoa sebelum kegiatan', 'BSH', 'Mampu mengikuti doa bersama.'],
        //     ['Jati Diri', 'Berinteraksi dengan teman secara positif', 'BSB', 'Aktif bermain dan bekerja sama.'],
        //     ['Dasar Literasi dan STEAM', 'Mengenal warna, bentuk, dan angka sederhana', 'MB', 'Perlu latihan melalui permainan.'],
        // ];

        // for ($i = 1; $i <= 4; $i++) {
        //     $siswaId = $this->id('siswas', ['nik_anak' => str_pad((string) $i, 16, '0', STR_PAD_LEFT)]);
        //     $tahunId = $this->id('tahun_ajaran', ['tahun_ajaran' => '2026/2027', 'semester' => 'ganjil']);
        //     $raporId = $this->id('rapors', ['siswa_id' => $siswaId, 'tahun_ajaran_id' => $tahunId, 'tanggal_rapor' => '2026-11-25']);

        //     foreach ($aspek as [$nama, $indikator, $nilai, $deskripsi]) {
        //         $this->save('detail_rapors', ['rapor_id' => $raporId, 'aspek_penilaian' => $nama, 'indikator' => $indikator], [
        //             'nilai' => $i === 4 && $nilai === 'MB' ? 'BB' : $nilai,
        //             'deskripsi' => $deskripsi,
        //         ], true);
        //     }
        // }
    }
}
