<?php

namespace Database\Seeders;


class PpdbSeeder extends SitakaSeeder
{
    public function run(): void
    {
        if (app()->environment('production')) {
            throw new \RuntimeException('Seeder dummy hanya untuk development.');
        }

        foreach ([
            ['ppdb1@sitaka.test', 'DEMO-PPDB-001', 'Bima (Demo)', 'Kelompok A', 'pending'],
            ['ppdb2@sitaka.test', 'DEMO-PPDB-002', 'Citra (Demo)', 'Kelompok B', 'diproses'],
        ] as [$email, $nomor, $nama, $program, $status]) {
            $this->save('ppdb', ['no_pendaftaran' => $nomor], [
                'user_id' => $this->id('users', ['email' => $email]),
                'nama_calon_siswa' => $nama,
                'pilihan_program' => $program,
                'status_daftar' => $status,
                'tgl_daftar' => '2026-11-20 09:00:00',
            ]);
        }
    }
}
