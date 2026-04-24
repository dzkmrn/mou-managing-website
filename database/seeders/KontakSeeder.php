<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class KontakSeeder extends Seeder
{
    public function run()
    {
        DB::table('kontaks')->insert([
            [
                'id_grup_koordinasis' => 1, 
                'nama_kontak' => 'Andi Saputra',
                'jabatan' => 'Koordinator',
                'no_hp' => '081234567890',
                'email' => 'andi@example.com',
                'status' => 'Sudah Join Grup',
                'status_aktif' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id_grup_koordinasis' => 2, 
                'nama_kontak' => 'Budi Santoso',
                'jabatan' => 'Anggota',
                'no_hp' => '081298765432',
                'email' => 'budi@example.com',
                'status' => 'Sudah Join Grup',
                'status_aktif' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
