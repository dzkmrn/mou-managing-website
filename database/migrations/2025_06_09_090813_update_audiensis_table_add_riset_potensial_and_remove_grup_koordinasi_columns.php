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
            // Drop foreign key first if it exists
            $table->dropForeign(['id_grup_koordinasis']);
            $table->dropColumn('id_grup_koordinasis');
            
            // Add new foreign key column
            $table->foreignId('riset_potensial_id')->constrained('riset_potensials')->onDelete('cascade')->after('user_id');

            // Drop nama_instansi and jenis_instansi if they still exist
            if (Schema::hasColumn('audiensis', 'nama_instansi')) {
                $table->dropColumn('nama_instansi');
            }
            if (Schema::hasColumn('audiensis', 'jenis_instansi')) {
                $table->dropColumn('jenis_instansi');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('audiensis', function (Blueprint $table) {
            // Re-add removed columns in reverse order of removal
            $table->string('jenis_instansi')->after('divisi_instansi')->nullable(); // Re-add with nullable to match previous state if applicable
            $table->string('nama_instansi')->after('id_grup_koordinasis')->nullable(); // Re-add with nullable

            // Drop riset_potensial_id and re-add id_grup_koordinasis
            $table->dropForeign(['riset_potensial_id']);
            $table->dropColumn('riset_potensial_id');
            $table->foreignId('id_grup_koordinasis')->constrained('grup_koordinasis')->onDelete('cascade')->after('user_id');
        });
    }
};
