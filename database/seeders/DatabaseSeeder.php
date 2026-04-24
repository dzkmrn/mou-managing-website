<?php

namespace Database\Seeders;

use App\Models\GrupKoordinasi;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        $this->call([
            RoleSeeder::class,
            RolePermissionSeeder::class,
            UserSeeder::class,
            GrupKoordinasiSeeder::class,
            RisetPotensialSeeder::class,
            AudiensiSeeder::class,
            KontakSeeder::class,
            // Seeder berikut belum dibuat, jadi kita komentari dulu
            // LegalitasMoupksSeeder::class,
            // LegalitasIaSeeder::class,
            // SatisfactionSurveySeeder::class,      
        ]);
    }
}
