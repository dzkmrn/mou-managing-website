<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('analisis_kolaborasi_programs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('riset_kolaborasi_id')->constrained('riset_kolaborasis');
            $table->text('strength');
            $table->text('weakness');
            $table->text('opportunities');
            $table->text('challenges');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('analisis_kolaborasi_programs');
    }
};
