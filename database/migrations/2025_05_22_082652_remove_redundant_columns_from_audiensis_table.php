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
        Schema::table('audiensis', function (Blueprint $table) {
            $table->dropColumn('nama_instansi');
            $table->dropColumn('jenis_instansi');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('audiensis', function (Blueprint $table) {
            $table->string('nama_instansi')->after('id_grup_koordinasis');
            $table->string('jenis_instansi')->after('nama_instansi');
        });
    }
};
