<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('riset_kolaborasis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('riset_potensial_id')->constrained('riset_potensials');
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
            $table->string('kebutuhan')->nullable();
            $table->string('lsd_kolaborasi');
            $table->text('detail_rencana_kolaborasi');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('riset_kolaborasis');
    }
};
