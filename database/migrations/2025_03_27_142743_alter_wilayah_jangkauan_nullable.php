<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::table('riset_potensials', function (Blueprint $table) {
            $table->text('wilayah_jangkauan')->nullable()->change();
        });
    }

    public function down()
    {
        // Biarkan kolom tetap nullable untuk menghindari error data truncation
        // Tidak perlu mengubah kembali ke NOT NULL
    }
};
