<?php

namespace Database\Seeders;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends SitakaSeeder
{
    public function run(): void
    {
        if (app()->environment('production')) {
            throw new \RuntimeException('Seeder dummy hanya untuk development.');
        }

        $users = [
            ['Super Admin', 'superadmin@sitaka.test', 'super_admin'],
            ['Siti Aisyah (Demo)', 'guru1@sitaka.test', 'guru'],
            ['Dewi Lestari (Demo)', 'guru2@sitaka.test', 'guru'],
            ['Alya (Demo)', 'siswa1@sitaka.test', 'siswa'],
            ['Raka (Demo)', 'siswa2@sitaka.test', 'siswa'],
            ['Nadia (Demo)', 'siswa3@sitaka.test', 'siswa'],
            ['Fahri (Demo)', 'siswa4@sitaka.test', 'siswa'],
            ['Pendaftar Demo 1', 'ppdb1@sitaka.test', 'siswa'],
            ['Pendaftar Demo 2', 'ppdb2@sitaka.test', 'siswa'],
        ];

        foreach ($users as [$name, $email, $role]) {
            $data = [
                'name' => $name,
                'role' => $role,
                'status' => 1,
                'email_verified_at' => now(),
            ];

            // Password awal hanya diisi ketika akun dummy belum ada.
            if (!DB::table('users')->where('email', $email)->exists()) {
                $data['password'] = Hash::make('Sitaka123!');
            }

            $this->save('users', ['email' => $email], $data, true);
        }
    }
}
