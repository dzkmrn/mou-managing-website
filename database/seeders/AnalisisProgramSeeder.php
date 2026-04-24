<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\AnalisisProgram;
use App\Models\RisetPotensial;

class AnalisisProgramSeeder extends Seeder
{
    public function run()
    {
        $riset = RisetPotensial::first(); 

        if ($riset) {
            AnalisisProgram::create([
                'id_riset_potensials' => $riset->id,
                'strength' => 'Dukungan pendanaan dari pemerintah',
                'weakness' => 'Kurangnya SDM yang ahli di bidang AI',
                'opportunities' => 'Perkembangan AI di Indonesia semakin pesat',
                'challenges' => 'Persaingan dengan lembaga riset internasional',
            ]);
        }
    }
}
