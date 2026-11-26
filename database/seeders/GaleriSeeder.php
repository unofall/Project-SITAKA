<?php

namespace Database\Seeders;


class GaleriSeeder extends SitakaSeeder
{
    public function run(): void
    {
        if (app()->environment('production')) {
            throw new \RuntimeException('Seeder dummy hanya untuk development.');
        }

        $userId = $this->id('users', ['email' => 'guru1@sitaka.test']);
        foreach ([
            ['Senam Pagi (Demo)', 'Olahraga', 'senam.jpg'],
            ['Kegiatan Mewarnai (Demo)', 'Pembelajaran', 'mewarnai.jpg'],
            ['Bermain Bersama (Demo)', 'Kegiatan', 'bermain.jpg'],
        ] as [$judul, $kategori, $file]) {
            $this->save('galeri', ['file_path' => 'demo/galeri/'.$file], [
                'user_id' => $userId,
                'judul' => $judul,
                'kategori' => $kategori,
                'deskripsi' => 'Contoh dokumentasi kegiatan sekolah.',
            ]);
        }
    }
}
