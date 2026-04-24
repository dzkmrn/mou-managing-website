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
            // Mengubah kolom jenis_instansi agar memiliki nilai default
            $table->string('jenis_instansi')->default('Perguruan Tinggi')->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('legalitas_ia', function (Blueprint $table) {
            $table->string('jenis_instansi')->change();
        });
    }
};
