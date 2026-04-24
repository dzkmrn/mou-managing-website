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
        Schema::table('legalitas_spktors', function (Blueprint $table) {
            $table->text('detail_rencana_kolaborasi')->nullable()->after('detail_kerjasama');
        });

        Schema::table('legalitas_moupkss', function (Blueprint $table) {
            $table->text('detail_rencana_kolaborasi')->nullable()->after('detail_kerjasama');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('legalitas_spktors', function (Blueprint $table) {
            $table->dropColumn('detail_rencana_kolaborasi');
        });

        Schema::table('legalitas_moupkss', function (Blueprint $table) {
            $table->dropColumn('detail_rencana_kolaborasi');
        });
    }
}; 