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
        Schema::table('legalitas_ia', function (Blueprint $table) {
            $table->string('nama_pembimbing_mahasiswa')->nullable()->after('nama_pihak_bcf');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('legalitas_ia', function (Blueprint $table) {
            $table->dropColumn('nama_pembimbing_mahasiswa');
        });
    }
}; 