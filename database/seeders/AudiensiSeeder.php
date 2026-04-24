<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;

class AudiensiSeeder extends Seeder
{
    public function run()
    {
        DB::table('audiensis')->insert([
            [
                'riset_potensial_id' => 1, 
                'divisi_instansi' => 'Universitas',
                'tanggal' => '2025-03-20',
                'jam' => '10:00',
                'jenis_audiensi' => 'Online',
                'status_audiensi' => 'Terjadwal',
                'tempat_audiensi' => 'Zoom',
                'link_dokumentasi' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
                'catatan_tambahan' => 'Diskusi awal dengan UI.',
                'created_at' => now(),
                'updated_at' => now(),
                'user_id' => 1
            ],
            [
                'riset_potensial_id' => 2,
                'divisi_instansi' => 'Prodi Ilmu Komputer',
                'tanggal' => '2025-03-22',
                'jam' => '13:30',
                'jenis_audiensi' => 'Offline',
                'status_audiensi' => 'Selesai',
                'tempat_audiensi' => 'Kampus Pusat',
                'link_dokumentasi' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
                'catatan_tambahan' => 'Pertemuan dengan dekan.',
                'created_at' => now(),
                'updated_at' => now(),
                'user_id' => 1
            ],
            [
                'riset_potensial_id' => 3,
                'divisi_instansi' => 'FISIP',
                'tanggal' => '2025-03-25',
                'jam' => '09:00',
                'jenis_audiensi' => 'Online',
                'status_audiensi' => 'Terjadwal',
                'tempat_audiensi' => 'Google Meet',
                'link_dokumentasi' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
                'catatan_tambahan' => 'Diskusi kolaborasi penelitian.',
                'created_at' => now(),
                'updated_at' => now(),
                'user_id' => 1
            ],
            [
                'riset_potensial_id' => 4,
                'divisi_instansi' => 'Organisasi',
                'tanggal' => '2025-03-28',
                'jam' => '14:00',
                'jenis_audiensi' => 'Offline',
                'status_audiensi' => 'Menunggu Konfirmasi',
                'tempat_audiensi' => 'Kantor Pusat',
                'link_dokumentasi' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
                'catatan_tambahan' => 'Audiensi dengan NGO terkait kesehatan.',
                'created_at' => now(),
                'updated_at' => now(),
                'user_id' => 1
            ]
        ]);
    }
}
