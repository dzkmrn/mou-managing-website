<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('audiensis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_grup_koordinasis')->constrained('grup_koordinasis')->onDelete('cascade');
            $table->string('nama_instansi');
            $table->string('jenis_instansi');
            $table->string('divisi_instansi');
            $table->date('tanggal');
            $table->time('jam');
            $table->string('jenis_audiensi');
            $table->string('status_audiensi');
            $table->string('tempat_audiensi')->nullable();
            $table->string('link_dokumentasi')->nullable();
            $table->text('catatan_tambahan')->nullable();
            $table->timestamps();
        });        
    }

    public function down()
    {
        Schema::dropIfExists('audiensis');
    }
};
