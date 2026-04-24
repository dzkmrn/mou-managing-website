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
        Schema::create('penomoran_surats', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('grup_koordinasi_id')->unsigned();
            $table->string('jenis_surat');
            $table->string('nomor_surat');
            $table->string('tujuan_perihal_surat');
            $table->timestamps();
        });
        Schema::table('penomoran_surats', function(Blueprint $table)
        {
            $table->foreign('grup_koordinasi_id')->references('id')->on('grup_koordinasis')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('penomoran_surats');
    }
};
