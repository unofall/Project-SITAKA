<?php

namespace Database\Seeders;

use Illuminate\Support\Facades\DB;

class GuruSeeder extends SitakaSeeder
{
    public function run(): void
    {
        $gurus = [
            [
                'email' => 'guru1@sitaka.test',
                'nip' => 'DEMO-GURU-001',
                'nama_lengkap' => 'Siti Aisyah (Demo)',
                'tempat_lahir' => 'Tasikmalaya',
                'tanggal_lahir' => '1995-05-12',
                'jenis_kelamin' => 'Perempuan',
                'pendidikan' => 'S1 PG-PAUD',
                'jabatan' => 'Wali Kelas',
                'no_hp' => null,
                'alamat' => 'Tasikmalaya',
                'foto' => null,
                'status' => 'aktif',
            ],
            [
                'email' => 'guru2@sitaka.test',
                'nip' => 'DEMO-GURU-002',
                'nama_lengkap' => 'Dewi Lestari (Demo)',
                'tempat_lahir' => 'Tasikmalaya',
                'tanggal_lahir' => '1997-08-20',
                'jenis_kelamin' => 'Perempuan',
                'pendidikan' => 'S1 PG-PAUD',
                'jabatan' => 'Wali Kelas',
                'no_hp' => null,
                'alamat' => 'Tasikmalaya',
                'foto' => null,
                'status' => 'aktif',
            ],
        ];

        foreach ($gurus as $guru) {
            $userId = DB::table('users')
                ->where('email', $guru['email'])
                ->value('id');

            if (!$userId) {
                throw new \RuntimeException(
                    'Akun guru tidak ditemukan: ' . $guru['email']
                );
            }

            unset($guru['email']);

            $this->save(
                'guru',
                ['user_id' => $userId],
                $guru,
                true
            );
        }
    }
}
