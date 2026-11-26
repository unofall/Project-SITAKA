<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use RuntimeException;

abstract class SitakaSeeder extends Seeder
{
    // Ambil ID berdasarkan data unik, bukan berdasarkan urutan auto increment.
    protected function id(string $table, array $where): int
    {
        $id = DB::table($table)->where($where)->value('id');

        if ($id === null) {
            throw new RuntimeException('Data induk belum tersedia: '.$table.' '.json_encode($where));
        }

        return (int) $id;
    }

    // Data dummy dapat dijalankan kembali tanpa membuat record yang sama.
    protected function save(string $table, array $key, array $data, bool $timestamps = false): void
    {
        if ($timestamps) {
            $data['updated_at'] = now();
            if (!DB::table($table)->where($key)->exists()) {
                $data['created_at'] = now();
            }
        }

        DB::table($table)->updateOrInsert($key, $data);
    }
}
