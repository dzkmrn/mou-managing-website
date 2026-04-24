<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('riset_potensials', function (Blueprint $table) {
            $table->id();
            $table->string('nama_instansi');
            $table->string('jenis_instansi');
            $table->string('program_lsd');
            $table->string('region');
            $table->string('status_kontrak');
            $table->string('cluster')->nullable();
            $table->string('sub_cluster')->nullable();
            $table->string('peran')->nullable();
            $table->text('profil');
            $table->string('wilayah_jangkauan')->nullable();
            $table->text('kebutuhan');
            $table->string('link_dokumen')->nullable();
            $table->string('lsd_kolaborasi')->nullable();
            $table->text('detail_rencana_kolaborasi')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('riset_potensials');
    }
};