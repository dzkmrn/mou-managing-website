<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class LegalitasSpktorSeeder extends Seeder
{
    public function run()
    {
        DB::table('legalitas_spktors')->insert([
            [
                'jenis_form' => 'Pribadi',
                'jenis_legalitas' => 'MoU',
                'jenis_instansi' => 'Universitas',
                'nama_instansi' => 'Universitas Indonesia',
                'divisi_instansi' => 'Fakultas Teknik',
                'program_kerjasama' => 'Penelitian dan Pengabdian Masyarakat',
                'detail_kerjasama' => 'Kerjasama dalam bidang penelitian AI.',
                'status_spktor' => 'Selesai',
                'nomor_surat_bcf' => 'BCF-001/2024',
                'nomor_surat_mitra' => 'UI-002/2024',
                'nama_pihak_bcf' => 'Dr. Budi Santoso',
                'nama_pihak_mitra' => 'Prof. Andi Wijaya',
                'tanggal_ttd' => Carbon::now()->subDays(10),
                'jangka_waktu' => 5,
                'jatuh_tempo' => Carbon::now()->addYears(5),
                'link_file_spktor' => 'https://example.com/mou-ui.pdf',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'jenis_form' => 'Instansi',
                'jenis_legalitas' => 'PKS',
                'jenis_instansi' => 'Perusahaan',
                'nama_instansi' => 'PT Teknologi Indonesia',
                'divisi_instansi' => 'R&D',
                'program_kerjasama' => 'Pengembangan Produk Teknologi',
                'detail_kerjasama' => 'Kerjasama dalam pengembangan IoT.',
                'status_spktor' => 'Perlu Follow Up',
                'nomor_surat_bcf' => 'BCF-002/2024',
                'nomor_surat_mitra' => 'PTI-003/2024',
                'nama_pihak_bcf' => 'Dr. Siti Aminah',
                'nama_pihak_mitra' => 'Bapak Joko Prasetyo',
                'tanggal_ttd' => Carbon::now()->subDays(30),
                'jangka_waktu' => 3,
                'jatuh_tempo' => Carbon::now()->addYears(3),
                'link_file_spktor' => 'https://example.com/mou-pti.pdf',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}

