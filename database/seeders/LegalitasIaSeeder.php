<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\LegalitasIa;

class LegalitasIaSeeder extends Seeder
{
    public function run()
    {
        LegalitasIa::insert([
            [
                'nama_instansi' => 'Instansi A',
                'jenis_instansi' => 'Instansi B',
                'divisi_instansi' => 'Divisi 1',
                'status_kerjasama' => 'Aktif',
                'tahun_implementasi_kerjasama' => 2023,
                'program_kerjasama' => 'Program X',
                'batch_program' => 'Batch 1',
                'nomor_surat_bcf' => 'BCF-001-2023',
                'nomor_surat_mitra' => 'MITRA-001-2023',
                'nama_pihak_bcf' => 'John Doe',
                'nama_pihak_mitra' => 'Jane Doe',
                'link_file_ia' => 'https://example.com/file1.pdf',
            ],
            [
                'nama_instansi' => 'Instansi B',
                'jenis_instansi' => 'Instansi B',
                'divisi_instansi' => 'Divisi 2',
                'status_kerjasama' => 'Tidak Aktif',
                'tahun_implementasi_kerjasama' => 2022,
                'program_kerjasama' => 'Program Y',
                'batch_program' => 'Batch 2',
                'nomor_surat_bcf' => 'BCF-002-2022',
                'nomor_surat_mitra' => 'MITRA-002-2022',
                'nama_pihak_bcf' => 'Alice Smith',
                'nama_pihak_mitra' => 'Bob Brown',
                'link_file_ia' => 'https://example.com/file2.pdf',
            ],
        ]);
    }
}
