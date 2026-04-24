<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class NotifikasiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('notifikasis')->insert([
            [
                'kategori' => 'Audiensi',
                'user_id' => 1,
                'deskripsi' => 'Pembaruan sistem terbaru telah diterapkan.',
                'status_dibaca' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'kategori' => 'MoU',
                'user_id' => 1,
                'deskripsi' => 'Kerja sama dengan polinema akan segera berakhir, perbarui segera',
                'status_dibaca' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'kategori' => 'MoU',
                'user_id' => 1,
                'deskripsi' => 'Kerja sama dengan UB akan segera berakhir, perbarui segera',
                'status_dibaca' => false,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
