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
        Schema::table('legalitas_moupkss', function (Blueprint $table) {
            // Tambahkan kolom riset_potensial_id
            $table->foreignId('riset_potensial_id')->nullable()->after('id');
            $table->foreign('riset_potensial_id')->references('id')->on('riset_potensials')->onDelete('set null');
            
            // Ubah kolom nama_instansi dan jenis_instansi menjadi nullable karena akan diambil dari riset_potensial
            $table->string('nama_instansi')->nullable()->change();
            $table->string('jenis_instansi')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('legalitas_moupkss', function (Blueprint $table) {
            // Hapus foreign key dan kolom riset_potensial_id
            $table->dropForeign(['riset_potensial_id']);
            $table->dropColumn('riset_potensial_id');
            
            // Kembalikan kolom nama_instansi dan jenis_instansi menjadi required
            $table->string('nama_instansi')->nullable(false)->change();
            $table->string('jenis_instansi')->nullable(false)->change();
        });
    }
};
