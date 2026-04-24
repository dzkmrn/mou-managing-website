<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class GrupKoordinasiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('grup_koordinasis')->insert([
            [
                'nama_instansi' => 'Universitas Indonesia',
                'jenis_instansi' => 'Universitas',
                'divisi_instansi' => 'Universitas',
                'link_grup' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
            ],
            [
                'nama_instansi' => 'Universitas Jakarta',
                'jenis_instansi' => 'Universitas',
                'divisi_instansi' => 'Prodi Ilmu Komputer',
                'link_grup' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
            ],
            [
                'nama_instansi' => 'Universitas Sriwijaya',
                'jenis_instansi' => 'Universitas',
                'divisi_instansi' => 'FISIP',
                'link_grup' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
            ],
            [
                'nama_instansi' => 'Universitas Gunadarma',
                'jenis_instansi' => 'Universitas',
                'divisi_instansi' => 'Prodi Farmasi',
                'link_grup' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
            ],
            [
                'nama_instansi' => 'Universitas Telkom',
                'jenis_instansi' => 'Universitas',
                'divisi_instansi' => 'Fakultas Ilmu Komputer',
                'link_grup' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
            ],
            [
                'nama_instansi' => 'STPI Penabulu',
                'jenis_instansi' => 'Lembaga Sosial',
                'divisi_instansi' => 'Organisasi',
                'link_grup' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
            ],
            [
                'nama_instansi' => 'Gerakan TBC',
                'jenis_instansi' => 'Lembaga Sosial',
                'divisi_instansi' => 'Organisasi',
                'link_grup' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
            ],
        ]);
    }
}
