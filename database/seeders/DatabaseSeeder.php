<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;

use App\Models\Guru;
use App\Models\Siswa;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {

            // ==========================================
            // 1. DATA GURU
            // ==========================================

            $guru = Guru::updateOrCreate(
                ['nip' => '1987654321'],
                [
                    'nama' => 'Siti Aminah',
                    'tempat_lahir' => 'Tasikmalaya',
                    'tanggal_lahir' => '1985-05-12',
                    'jenis_kelamin' => 'Perempuan',
                    'pendidikan' => 'S1 PGPAUD',
                    'jabatan' => 'Kepala Sekolah',
                    'no_hp' => '081234567890',
                    'alamat' => 'Tasikmalaya',
                    'status' => 'aktif',
                ]
            );

            // ==========================================
            // 2. DATA SISWA
            // ==========================================

            $siswa = Siswa::updateOrCreate(
                ['nik_anak' => '3278999900010001'],
                [
                    'nis' => '2026001',
                    'nama' => 'Alya Putri',
                    'tempat_lahir' => 'Tasikmalaya',
                    'tanggal_lahir' => '2021-03-15',
                    'jenis_kelamin' => 'Perempuan',
                    'agama' => 'Islam',
                    'nama_ayah' => 'Andi Saputra',
                    'nama_ibu' => 'Dewi Lestari',
                    'nama_wali' => null,
                    'pekerjaan_ayah' => 'Wiraswasta',
                    'pekerjaan_ibu' => 'Ibu Rumah Tangga',
                    'no_hp_orang_tua' => '081234567891',
                    'email_orang_tua' => 'andi@gmail.com',
                    'alamat' => 'Tasikmalaya',
                    'tanggal_masuk' => '2026-07-15',
                    'status' => 'aktif',
                ]
            );

            // ==========================================
            // 3. AKUN SUPER ADMIN
            // ==========================================

            User::updateOrCreate(
                ['username' => 'admin'],
                [
                    'nama' => 'Administrator',
                    'email' => 'admin@tkadeirma.sch.id',
                    'password' => Hash::make('Admin123!'),
                    'role' => 'super_admin',
                    'guru_id' => null,
                    'siswa_id' => null,
                    'is_active' => true,
                    'must_change_password' => false,
                ]
            );

            // ==========================================
            // 4. AKUN GURU
            // ==========================================

            User::updateOrCreate(
                ['username' => 'siti@gmail.com'],
                [
                    'nama' => 'Siti Aminah',
                    'email' => 'siti@gmail.com',
                    'password' => Hash::make('Guru123!'),
                    'role' => 'guru',
                    'guru_id' => $guru->id,
                    'siswa_id' => null,
                    'is_active' => true,
                    'must_change_password' => false,
                ]
            );

            // ==========================================
            // 5. AKUN ORANG TUA
            // ==========================================

            User::updateOrCreate(
                ['username' => $siswa->nik_anak],
                [
                    'nama' => $siswa->nama,
                    'email' => $siswa->email_orang_tua,
                    'password' => Hash::make('15032021'),
                    'role' => 'orang_tua',
                    'guru_id' => null,
                    'siswa_id' => $siswa->id,
                    'is_active' => true,
                    'must_change_password' => true,
                ]
            );
        });
    }
}
