<?php

namespace Database\Seeders;


class BeritaSeeder extends SitakaSeeder
{
    public function run(): void
    {
        if (app()->environment('production')) {
            throw new \RuntimeException('Seeder dummy hanya untuk development.');
        }

        $userId = $this->id('users', ['email' => 'superadmin@sitaka.test']);
        foreach ([
            ['Kegiatan Belajar Sambil Bermain', 'demo-belajar-sambil-bermain', 'Kegiatan', 'Anak-anak belajar mengenal warna dan bentuk melalui permainan.', 'published'],
            ['Informasi Pendaftaran Siswa Baru', 'demo-pendaftaran-siswa-baru', 'Pengumuman', 'Informasi pendaftaran dan persyaratan calon siswa baru.', 'published'],
            ['Persiapan Kegiatan Akhir Semester', 'demo-akhir-semester', 'Pengumuman', 'Rencana kegiatan bersama siswa dan orang tua.', 'draft'],
        ] as [$judul, $slug, $kategori, $konten, $status]) {
            $this->save('berita', ['slug' => $slug], [
                'user_id' => $userId,
                'judul' => $judul,
                'kategori' => $kategori,
                'konten' => $konten,
                'featured_image' => null,
                'status' => $status,
            ]);
        }
    }
}
