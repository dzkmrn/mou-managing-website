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
        Schema::table('riset_kolaborasis', function (Blueprint $table) {
            // Hapus kolom-kolom yang tidak diperlukan karena akan diambil dari riset_potensial
            $table->dropColumn([
                'nama_instansi',
                'jenis_instansi',
                'program_lsd',
                'region',
                'status_kontrak',
                'cluster',
                'sub_cluster',
                'peran',
                'profil',
                'wilayah_jangkauan',
                'kebutuhan'
            ]);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('riset_kolaborasis', function (Blueprint $table) {
            // Kembalikan kolom-kolom jika rollback
            $table->string('nama_instansi')->after('riset_potensial_id');
            $table->string('jenis_instansi')->after('nama_instansi');
            $table->string('program_lsd')->after('jenis_instansi');
            $table->string('region')->after('program_lsd');
            $table->string('status_kontrak')->after('region');
            $table->string('cluster')->nullable()->after('status_kontrak');
            $table->string('sub_cluster')->nullable()->after('cluster');
            $table->string('peran')->nullable()->after('sub_cluster');
            $table->text('profil')->after('peran');
            $table->string('wilayah_jangkauan')->nullable()->after('profil');
            $table->string('kebutuhan')->nullable()->after('wilayah_jangkauan');
        });
    }
};
