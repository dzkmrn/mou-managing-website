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
        // These columns already exist, so we do nothing here.
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('riset_potensials', function (Blueprint $table) {
            $table->dropColumn('lsd_kolaborasi');
            $table->dropColumn('detail_rencana_kolaborasi');
        });
    }
}; 