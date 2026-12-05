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
        Schema::table('tahun_ajaran', function (Blueprint $table) {
            $table->date('tanggal_mulai')
                ->nullable()
                ->after('semester');

            $table->date('tanggal_selesai')
                ->nullable()
                ->after('tanggal_mulai');

            $table->unique(
                ['tahun_ajaran', 'semester'],
                'tahun_ajaran_periode_unique'
            );
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tahun_ajaran', function (Blueprint $table) {
            $table->dropUnique('tahun_ajaran_periode_unique');

            $table->dropColumn([
                'tanggal_mulai',
                'tanggal_selesai',
            ]);
        });
    }
};
