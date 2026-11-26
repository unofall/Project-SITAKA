<?php

namespace Database\Seeders;


class AbsensiGuruSeeder extends SitakaSeeder
{
    public function run(): void
    {
        if (app()->environment('production')) {
            throw new \RuntimeException('Seeder dummy hanya untuk development.');
        }

        foreach (['DEMO-GURU-001', 'DEMO-GURU-002'] as $nip) {
            $guruId = $this->id('guru', ['nip' => $nip]);

            foreach (['2026-11-23', '2026-11-24', '2026-11-25'] as $tanggal) {
                $izin = $nip === 'DEMO-GURU-002' && $tanggal === '2026-11-24';
                $this->save('absensi_guru', ['guru_id' => $guruId, 'tanggal' => $tanggal], [
                    'jam_masuk' => $izin ? null : '07:00:00',
                    'jam_pulang' => $izin ? null : '12:00:00',
                    'status' => $izin ? 'izin' : 'hadir',
                    'keterangan' => $izin ? 'Keperluan keluarga (demo)' : null,
                ]);
            }
        }
    }
}
