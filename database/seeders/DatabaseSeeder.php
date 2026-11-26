<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        if (app()->environment('production')) {
            throw new \RuntimeException('Seeder dummy SITAKA hanya untuk development.');
        }

        DB::transaction(function () {
            $this->call([
                UserSeeder::class,
                TahunAjaranSeeder::class,
                GuruSeeder::class,
                KelasSeeder::class,
                SiswaSeeder::class,
                AbsensiGuruSeeder::class,
                AbsensiSiswaSeeder::class,
                PpdbSeeder::class,
                DokumenPpdbSeeder::class,
                BeritaSeeder::class,
                GaleriSeeder::class,
                RaporSeeder::class,
                DetailRaporSeeder::class,
                KebiasaanSiswaSeeder::class,
            ]);
        });
    }
}
