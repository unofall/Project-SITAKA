<?php

namespace Database\Seeders;


class KebiasaanSiswaSeeder extends SitakaSeeder
{
    public function run(): void
    {
        // if (app()->environment('production')) {
        //     throw new \RuntimeException('Seeder dummy hanya untuk development.');
        // }

        // for ($i = 1; $i <= 4; $i++) {
        //     $siswaId = $this->id('siswas', ['nik_anak' => str_pad((string) $i, 16, '0', STR_PAD_LEFT)]);

        //     foreach (['2026-11-23', '2026-11-24', '2026-11-25'] as $tanggal) {
        //         $this->save('kebiasaan_siswas', ['siswa_id' => $siswaId, 'tanggal' => $tanggal], [
        //             'bangun_pagi' => '05:30:00',
        //             'makan_sehat' => '07:00:00',
        //             'berolahraga' => '08:00:00',
        //             'beribadah' => '12:00:00',
        //             'gemar_belajar' => '15:00:00',
        //             'bermasyarakat' => '16:30:00',
        //             'tidur_cepat' => '20:00:00',
        //             'foto_kolase' => 'demo/kebiasaan/siswa-'.$i.'/'.$tanggal.'.jpg',
        //         ], true);
        //     }
        // }
    }
}
