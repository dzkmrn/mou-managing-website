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
        Schema::table('satisfaction_surveys', function (Blueprint $table) {
            // Hapus field yang tidak diperlukan
            $table->dropColumn([
                'email',
                'no_wa', 
                'kategori_mitra',
                'jabatan',
                'nama_mitra'
            ]);
            
            // Ubah field yang diperlukan menjadi required (tidak nullable)
            $table->string('nama_responden')->nullable(false)->change();
            $table->string('asal_provinsi_mitra')->nullable(false)->change();
            $table->integer('tahun_kerjasama')->nullable(false)->change();
            
            // Field lainnya tetap nullable
            $table->string('program_kerjasama')->nullable()->change();
            $table->unsignedBigInteger('user_id')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('satisfaction_surveys', function (Blueprint $table) {
            // Kembalikan field yang dihapus
            $table->string('email')->nullable();
            $table->string('no_wa')->nullable();
            $table->string('kategori_mitra')->nullable();
            $table->string('jabatan')->nullable();
            $table->string('nama_mitra')->nullable();
            
            // Kembalikan field yang diubah
            $table->string('nama_responden')->nullable()->change();
            $table->string('asal_provinsi_mitra')->nullable()->change();
            $table->integer('tahun_kerjasama')->nullable()->change();
            $table->string('program_kerjasama')->nullable()->change();
            $table->unsignedBigInteger('user_id')->nullable()->change();
        });
    }
};
