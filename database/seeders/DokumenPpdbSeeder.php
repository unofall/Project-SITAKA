<?php

namespace Database\Seeders;


class DokumenPpdbSeeder extends SitakaSeeder
{
    public function run(): void
    {
        if (app()->environment('production')) {
            throw new \RuntimeException('Seeder dummy hanya untuk development.');
        }

        foreach (['DEMO-PPDB-001', 'DEMO-PPDB-002'] as $nomor) {
            $ppdbId = $this->id('ppdb', ['no_pendaftaran' => $nomor]);

            foreach (['Akta Kelahiran' => 'akta.pdf', 'Kartu Keluarga' => 'kk.pdf'] as $jenis => $file) {
                $status = $nomor === 'DEMO-PPDB-001' ? 'pending' : ($file === 'akta.pdf' ? 'valid' : 'revisi');
                $this->save('dokumen_ppdb', ['ppdb_id' => $ppdbId, 'jenis_dokumen' => $jenis], [
                    'file_path' => 'demo/ppdb/'.$nomor.'/'.$file,
                    'status_verifikasi' => $status,
                    'catatan_revisi' => $status === 'revisi' ? 'Unggah dokumen yang lebih jelas (demo).' : null,
                ]);
            }
        }
    }
}
