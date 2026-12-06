<?php

namespace Database\Seeders;

use Illuminate\Support\Facades\DB;

class RaporSeeder extends SitakaSeeder
{
    public function run(): void
    {
        // if (app()->environment('production')) {
        //     throw new \RuntimeException('Seeder dummy hanya untuk development.');
        // }

        // for ($i = 1; $i <= 4; $i++) {
        //     $siswa = DB::table('siswas')->where('id', $this->id('siswas', [
        //         'nik_anak' => str_pad((string) $i, 16, '0', STR_PAD_LEFT),
        //     ]))->first();
        //     $guruId = DB::table('kelas')->where('id', $siswa->kelas_id)->value('wali_guru_id');

        //     $this->save('rapors', [
        //         'siswa_id' => $siswa->id,
        //         'tahun_ajaran_id' => $siswa->tahun_ajaran_id,
        //         'tanggal_rapor' => '2026-11-25',
        //     ], [
        //         'guru_id' => $guruId,
        //         'kelas_id' => $siswa->kelas_id,
        //         'catatan_guru' => 'Anak menunjukkan perkembangan positif dalam kegiatan belajar dan bermain.',
        //         'saran_orang_tua' => null,
        //         'status' => $i <= 2 ? 'published' : 'draft',
        //     ], true);
        // }
    }
}
