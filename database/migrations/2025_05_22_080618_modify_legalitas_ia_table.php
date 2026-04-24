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
            // Tambahkan kolom riset_potensial_id
            $table->foreignId('riset_potensial_id')->nullable()->after('id');
            $table->foreign('riset_potensial_id')->references('id')->on('riset_potensials')->onDelete('set null');
            
            // Ubah kolom nama_instansi dan jenis_instansi menjadi nullable karena akan diambil dari riset_potensial
            $table->string('nama_instansi')->nullable()->change();
            
            // Ubah kolom batch_program menjadi nullable
            $table->string('batch_program')->nullable()->change();
            
            // Tambahkan kolom tanggal_ttd dan jatuh_tempo jika belum ada
            if (!Schema::hasColumn('legalitas_ia', 'tanggal_ttd')) {
                $table->date('tanggal_ttd')->nullable();
            }
            
            if (!Schema::hasColumn('legalitas_ia', 'jatuh_tempo')) {
                $table->date('jatuh_tempo')->nullable();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('legalitas_ia', function (Blueprint $table) {
            // Hapus foreign key dan kolom riset_potensial_id
            $table->dropForeign(['riset_potensial_id']);
            $table->dropColumn('riset_potensial_id');
            
            // Kembalikan kolom nama_instansi menjadi required
            $table->string('nama_instansi')->nullable(false)->change();
            
            // Hapus kolom tanggal_ttd dan jatuh_tempo jika ditambahkan di up()
            if (Schema::hasColumn('legalitas_ia', 'tanggal_ttd') && !Schema::hasColumn('legalitas_ia', 'tanggal_ttd_original')) {
                $table->dropColumn('tanggal_ttd');
            }
            
            if (Schema::hasColumn('legalitas_ia', 'jatuh_tempo') && !Schema::hasColumn('legalitas_ia', 'jatuh_tempo_original')) {
                $table->dropColumn('jatuh_tempo');
            }
        });
    }
};
