<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('legalitas_ia', function (Blueprint $table) {
            $table->id();
            $table->string('nama_instansi');
            $table->string('divisi_instansi');
            $table->string('status_kerjasama');
            $table->integer('tahun_implementasi_kerjasama');
            $table->string('program_kerjasama');
            $table->string('batch_program');
            $table->string('nomor_surat_bcf');
            $table->string('nomor_surat_mitra');
            $table->string('nama_pihak_bcf');
            $table->string('nama_pihak_mitra');
            $table->string('link_file_ia')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('legalitas_ia');
    }
};