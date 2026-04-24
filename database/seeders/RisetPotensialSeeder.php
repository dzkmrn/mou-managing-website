<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\RisetPotensial;

class RisetPotensialSeeder extends Seeder
{
    public function run()
    {
        RisetPotensial::create([
            'nama_instansi' => 'Institut Teknologi ABC',
            'jenis_instansi' => 'Universitas',
            'program_lsd' => 'Penelitian AI',
            'region' => 'Jawa Barat',
            'status_kontrak' => 'Aktif',
            'profil' => 'Institut Teknologi ABC berfokus pada pengembangan AI...',
            'kebutuhan' => 'Pendanaan tambahan untuk riset AI',
            'wilayah_jangkauan' => 'Nasional',
            'link_dokumen' => 'https://example.com/dokumen.pdf',
        ]);
        
        RisetPotensial::create([
            'nama_instansi' => 'Universitas DEF',
            'jenis_instansi' => 'Universitas',
            'program_lsd' => 'Pengembangan Software',
            'region' => 'Jawa Tengah',
            'status_kontrak' => 'Aktif',
            'profil' => 'Universitas DEF spesialisasi dalam pengembangan software...',
            'kebutuhan' => 'Kolaborasi penelitian',
            'wilayah_jangkauan' => 'Nasional',
            'link_dokumen' => 'https://example.com/dokumen2.pdf',
        ]);
        
        RisetPotensial::create([
            'nama_instansi' => 'Institut GHI',
            'jenis_instansi' => 'Universitas',
            'program_lsd' => 'Data Science',
            'region' => 'Jawa Timur',
            'status_kontrak' => 'Aktif',
            'profil' => 'Institut GHI berfokus pada data science dan analytics...',
            'kebutuhan' => 'Infrastruktur komputasi',
            'wilayah_jangkauan' => 'Nasional',
            'link_dokumen' => 'https://example.com/dokumen3.pdf',
        ]);
        
        RisetPotensial::create([
            'nama_instansi' => 'Organisasi JKL',
            'jenis_instansi' => 'Organisasi',
            'program_lsd' => 'Kesehatan Masyarakat',
            'region' => 'Jakarta',
            'status_kontrak' => 'Aktif',
            'profil' => 'Organisasi JKL bekerja di bidang kesehatan masyarakat...',
            'kebutuhan' => 'Pendanaan program kesehatan',
            'wilayah_jangkauan' => 'Nasional',
            'link_dokumen' => 'https://example.com/dokumen4.pdf',
        ]);
    }
}
