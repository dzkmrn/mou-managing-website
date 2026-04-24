<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Bikin role
        $poRole = Role::firstOrCreate(['name' => 'po']);
        $mitraRole = Role::firstOrCreate(['name' => 'mitra']);

        // Bikin user PO jika belum ada
        $po = User::where('email', 'programofficer@gmail.com')->first();
        if (!$po) {
            $po = User::create([
                'name' => 'Program Officer',
                'username' => 'programofficerbcf',
                'email' => 'programofficer@gmail.com',
                'password' => Hash::make('programofficerbcf12345'),
            ]);
            $po->assignRole($poRole);
        }

        // Bikin user Mitra jika belum ada
        $mitra = User::where('email', 'mitrabcf@gmail.com')->first();
        if (!$mitra) {
            $mitra = User::create([
                'name' => 'Mitra',
                'username' => 'mitrabcf',
                'email' => 'mitrabcf@gmail.com',
                'password' => Hash::make('mitrabcf12345'),
            ]);
            $mitra->assignRole($mitraRole);
        }
    }
}
