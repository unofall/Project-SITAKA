<?php

namespace Database\Seeders;

use Illuminate\Support\Facades\DB;

class AbsensiSiswaSeeder extends SitakaSeeder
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
        //     $userId = DB::table('guru')->where('id', $guruId)->value('user_id');

        //     foreach (['2026-11-23', '2026-11-24', '2026-11-25'] as $index => $tanggal) {
        //         $status = match (true) {
        //             $i === 2 && $index === 1 => 'sakit',
        //             $i === 3 && $index === 2 => 'izin',
        //             $i === 4 && $index === 0 => 'alpa',
        //             default => 'hadir',
        //         };
        //         $this->save('absensi_siswa', ['siswa_id' => $siswa->id, 'tanggal' => $tanggal], [
        //             'kelas_id' => $siswa->kelas_id,
        //             'status' => $status,
        //             'keterangan' => $status === 'hadir' ? null : 'Keterangan '.$status.' (demo)',
        //             'dicatat_oleh' => $userId,
        //         ]);
        //     }
        // }
    }
}
