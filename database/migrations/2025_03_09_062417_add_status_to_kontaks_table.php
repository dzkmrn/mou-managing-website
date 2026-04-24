<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;


return new class extends Migration {
        public function up()
        {
            Schema::table('kontaks', function (Blueprint $table) {
                $table->string('status')->default('aktif')->after('email');
            });
        }
    
        public function down()
        {
            Schema::table('kontaks', function (Blueprint $table) {
                $table->dropColumn('status');
            });
        }
};
