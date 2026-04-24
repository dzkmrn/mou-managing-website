<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('kontaks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_grup_koordinasis')->constrained('grup_koordinasis')->onDelete('cascade');
            $table->string('nama_kontak');
            $table->string('jabatan');
            $table->string('no_hp');
            $table->string('email')->unique();
            $table->string('status_grup');
            $table->boolean('status_aktif')->default(true);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('kontaks');
    }
};
