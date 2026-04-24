<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::table('kontaks', function (Blueprint $table) {
            $table->dropUnique('kontaks_email_unique'); // Hapus constraint UNIQUE
            $table->string('email')->change(); // Pastikan tetap bertipe string
        });
    }

    public function down()
    {
        Schema::table('kontaks', function (Blueprint $table) {
            $table->unique('email'); // Tambahkan kembali UNIQUE jika rollback
        });
    }
};
