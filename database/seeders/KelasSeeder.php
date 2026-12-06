<?php

namespace Database\Seeders;


class KelasSeeder extends SitakaSeeder
{
    public function run(): void
    {
        // if (app()->environment('production')) {
        //     throw new \RuntimeException('Seeder dummy hanya untuk development.');
        // }

        // $tahunId = $this->id('tahun_ajaran', ['tahun_ajaran' => '2026/2027', 'semester' => 'ganjil']);

        // foreach ([['A1', 'A', 'DEMO-GURU-001'], ['B1', 'B', 'DEMO-GURU-002']] as [$nama, $tingkat, $nip]) {
        //     $this->save('kelas', [
        //         'thn_ajaran_id' => $tahunId,
        //         'nama_kelas' => $nama,
        //     ], [
        //         'wali_guru_id' => $this->id('guru', ['nip' => $nip]),
        //         'tingkat' => $tingkat,
        //         'kapasitas' => 15,
        //     ]);
        // }
    }
}
