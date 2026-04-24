<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('kontak_risets', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('id_riset_potensials'); 
            $table->string('nama');
            $table->string('jabatan');
            $table->string('no_telp');
            $table->string('email');
            $table->timestamps();

            $table->foreign('id_riset_potensials')
                ->references('id')
                ->on('riset_potensials')
                ->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('kontak_risets');
    }
};
