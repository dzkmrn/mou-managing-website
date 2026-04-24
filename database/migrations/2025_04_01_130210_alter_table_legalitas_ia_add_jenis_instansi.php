<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('legalitas_ia', function (Blueprint $table) {
            $table->string('jenis_instansi')->after('nama_instansi');
        });
    }

    public function down(): void
    {
        Schema::table('legalitas_ia', function (Blueprint $table) {
            $table->dropColumn('jenis_instansi');
        });
    }
};