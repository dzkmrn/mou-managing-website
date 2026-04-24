<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        // Periksa apakah tabel sudah ada sebelum membuatnya
        if (!Schema::hasTable('satisfaction_surveys')) {
            Schema::create('satisfaction_surveys', function (Blueprint $table) {
                $table->id();
                $table->string('nama_responden');
                $table->string('email');
                $table->string('no_wa');
                $table->string('kategori_mitra');
                $table->string('jabatan');
                $table->string('nama_mitra');
                $table->enum('program_kerjasama', ['LEAD', 'CLP', 'HOL']);
                $table->string('asal_provinsi_mitra');
                $table->string('tahun_kerjasama');
                $table->timestamps();
            });
        }
    }

    public function down()
    {
        // Tidak menghapus tabel yang sudah ada karena mungkin berisi data penting
    }
};
