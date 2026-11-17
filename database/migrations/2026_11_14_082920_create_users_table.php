<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('nama', 150);
            $table->string('username', 30)->unique();
            $table->string('email', 150)->nullable()->unique();
            $table->string('password');

            // Hak akses pengguna
            $table->enum('role', [
                'super_admin',
                'guru',
                'orang_tua'
            ])->default('orang_tua');

            // Relasi profil pengguna
            $table->foreignId('guru_id')
                ->nullable()
                ->unique()
                ->constrained('gurus')
                ->restrictOnDelete();

            $table->foreignId('siswa_id')
                ->nullable()
                ->unique()
                ->constrained('siswas')
                ->restrictOnDelete();

            // Status akun
            $table->boolean('is_active')->default(true);
            $table->boolean('must_change_password')->default(false);

            $table->rememberToken();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
