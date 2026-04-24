<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('analisis_programs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('id_riset_potensials'); 
            $table->text('strength');
            $table->text('weakness');
            $table->text('opportunities');
            $table->text('challenges');
            $table->timestamps();

            $table->foreign('id_riset_potensials')
            ->references('id')
            ->on('riset_potensials')
            ->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('analisis_programs');
    }
};
