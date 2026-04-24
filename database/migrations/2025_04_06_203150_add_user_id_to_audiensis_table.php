<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up()
    {
        // Periksa apakah kolom user_id sudah ada di tabel audiensis
        if (!Schema::hasColumn('audiensis', 'user_id')) {
            Schema::table('audiensis', function (Blueprint $table) {
                $table->unsignedBigInteger('user_id')->nullable()->after('id');
            });
            
            // Update nilai user_id setelah kolom dibuat
            if (Schema::hasColumn('audiensis', 'user_id')) {
                DB::table('audiensis')->update(['user_id' => 1]);
                
                // Ubah kolom menjadi tidak nullable dan tambahkan foreign key
                Schema::table('audiensis', function (Blueprint $table) {
                    $table->unsignedBigInteger('user_id')->nullable(false)->change();
                    
                    $table->foreign('user_id')
                        ->references('id')
                        ->on('users')
                        ->onDelete('cascade');
                });
            }
        }
    }

    public function down()
    {
        // Periksa apakah kolom user_id ada sebelum menghapusnya
        if (Schema::hasColumn('audiensis', 'user_id')) {
            // Cek apakah constraint ada dengan query langsung ke information_schema
            $constraintExists = DB::select(
                "SELECT * FROM information_schema.TABLE_CONSTRAINTS 
                WHERE CONSTRAINT_SCHEMA = DATABASE() 
                AND TABLE_NAME = 'audiensis' 
                AND CONSTRAINT_NAME = 'audiensis_user_id_foreign'"
            );
            
            if (!empty($constraintExists)) {
                Schema::table('audiensis', function (Blueprint $table) {
                    $table->dropForeign(['user_id']);
                });
            }
            
            Schema::table('audiensis', function (Blueprint $table) {
                $table->dropColumn('user_id');
            });
        }
    }
};
