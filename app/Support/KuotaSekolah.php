<?php

namespace App\Support;

use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use LogicException;

class KuotaSekolah
{
    public const MAKSIMAL = 50;
    public const IDEAL_PER_KELAS = 15;

    // Indikator tampilan saja; bukan validasi penerimaan.
    public static function statusKelas(int $jumlah): string
    {
        if ($jumlah > self::IDEAL_PER_KELAS) {
            return 'Melebihi kapasitas ideal';
        }

        return $jumlah === self::IDEAL_PER_KELAS
            ? 'Kapasitas ideal tercapai'
            : 'Di bawah kapasitas ideal';
    }

    public static function jumlahAktif(): int
    {
        return DB::table('siswas')->where('status', 'aktif')->count();
    }

    public static function sisa(int $jumlahAktif): int
    {
        return max(0, self::MAKSIMAL - $jumlahAktif);
    }

    // Wajib dipanggil di DALAM transaksi sebelum menambah siswa aktif.
    // Periode aktif tunggal menjadi lock bersama untuk semua kelas.
    public static function kunciPeriodeAktif($periodeId, string $field = 'kelas_id'): object
    {
        if (DB::transactionLevel() < 1) {
            throw new LogicException('Pemeriksaan kuota harus di dalam transaksi.');
        }

        $periode = DB::table('tahun_ajaran')->where('is_active', true)
            ->orderBy('id')->lockForUpdate()->get();

        if ($periode->count() !== 1 || (int) $periode->first()->id !== (int) $periodeId) {
            throw ValidationException::withMessages([
                $field => 'Pastikan hanya ada satu tahun ajaran aktif dan kelas berada pada periode tersebut.',
            ]);
        }

        return $periode->first();
    }

    public static function pastikanTersedia(string $field = 'kelas_id', int $tambahan = 1): void
    {
        if (DB::transactionLevel() < 1) {
            throw new LogicException('Pemeriksaan kuota harus di dalam transaksi.');
        }

        // Locking read: membaca jumlah terbaru walaupun transaksi sudah
        // melakukan query lain sebelumnya. Jangan filter kelas atau semester.
        // Panggil setelah kunciPeriodeAktif() dan sebelum insert/aktivasi.
        $jumlah = DB::table('siswas')->where('status', 'aktif')
            ->orderBy('id')->lockForUpdate()->pluck('id')->count();

        if ($tambahan > self::sisa($jumlah)) {
            throw ValidationException::withMessages([
                $field => 'Kuota TK sudah penuh atau tidak mencukupi. Maksimal ' . self::MAKSIMAL . ' siswa aktif, sisa ' . self::sisa($jumlah) . ' tempat.',
            ]);
        }
    }
}
