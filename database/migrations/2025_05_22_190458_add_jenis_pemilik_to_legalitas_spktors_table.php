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
        Schema::table("legalitas_spktors", function (Blueprint $table) {
            $table->string("jenis_pemilik")->default("instansi")->after("jenis_legalitas");
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table("legalitas_spktors", function (Blueprint $table) {
            $table->dropColumn("jenis_pemilik");
        });
    }
};
