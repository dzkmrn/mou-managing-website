<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('riset_kolaborasis', function (Blueprint $table) {
            // Add foreign key to mou
            $table->foreignId('legalitas_moupks_id')->nullable()->after('riset_potensial_id');
            $table->foreign('legalitas_moupks_id')->references('id')->on('legalitas_moupkss')->onDelete('set null');
            
            // Add status field
            $table->string('status_kerjasama')->nullable()->after('detail_rencana_kolaborasi');
        });
    }

    public function down(): void
    {
        Schema::table('riset_kolaborasis', function (Blueprint $table) {
            $table->dropForeign(['legalitas_moupks_id']);
            $table->dropColumn(['legalitas_moupks_id', 'status_kerjasama']);
        });
    }
}; 