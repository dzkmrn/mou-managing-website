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
            $table->unsignedBigInteger('legalitas_moupks_id')->nullable()->after('id');
            $table->foreign('legalitas_moupks_id')->references('id')->on('legalitas_moupkss')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('legalitas_ia', function (Blueprint $table) {
            $table->dropForeign(['legalitas_moupks_id']);
            $table->dropColumn('legalitas_moupks_id');
        });
    }
}; 