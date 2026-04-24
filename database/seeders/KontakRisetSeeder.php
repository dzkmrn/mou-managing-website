<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\KontakRiset;
use App\Models\RisetPotensial;

class KontakRisetSeeder extends Seeder
{
    public function run()
    {
        $riset = RisetPotensial::first();

        if ($riset) {
            KontakRiset::create([
                'id_riset_potensials' => $riset->id,
                'nama' => 'Dr. Budi Santoso',
                'jabatan' => 'Ketua Peneliti',
                'no_telp' => '08123456789',
                'email' => 'budi@example.com',
            ]);

            KontakRiset::create([
                'id_riset_potensials' => $riset->id,
                'nama' => 'Siti Aminah',
                'jabatan' => 'Asisten Peneliti',
                'no_telp' => '08129876543',
                'email' => 'siti@example.com',
            ]);
        }
    }
}
