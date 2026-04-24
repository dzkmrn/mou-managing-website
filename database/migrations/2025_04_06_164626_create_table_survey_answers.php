<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        // Periksa apakah tabel sudah ada sebelum membuatnya
        if (!Schema::hasTable('survey_answers')) {
            Schema::create('survey_answers', function (Blueprint $table) {
                $table->id();
                $table->foreignId('survey_id')->constrained('satisfaction_surveys');
                $table->string('question');
                $table->integer('answer'); 
                $table->timestamps();
            });
        }
    }

    public function down()
    {
        // Tidak menghapus tabel yang sudah ada karena mungkin berisi data penting
    }
};
