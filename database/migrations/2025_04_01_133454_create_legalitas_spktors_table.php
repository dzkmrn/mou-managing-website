<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('legalitas_spktors', function (Blueprint $table) {
            $table->id();
            $table->string('jenis_form')->default('spk');
            $table->string('jenis_legalitas');
            $table->string('jenis_instansi');
            $table->string('nama_instansi');
            $table->string('divisi_instansi');
            $table->string('program_kerjasama');
            $table->text('detail_kerjasama');
            $table->string('status_spktor');
            $table->string('nomor_surat_bcf')->nullable();
            $table->string('nomor_surat_mitra')->nullable();
            $table->string('nama_pihak_bcf');
            $table->string('nama_pihak_mitra');
            $table->date('tanggal_ttd');
            $table->integer('jangka_waktu');
            $table->date('jatuh_tempo');
            $table->string('link_file_spktor')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('legalitas_spktors');
    }
};
