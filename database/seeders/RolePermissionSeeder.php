<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Periksa apakah role sudah ada sebelum membuatnya
        $po = Role::where('name', 'po')->first();
        if (!$po) {
            $po = Role::create(['name' => 'po']);
        }
        
        $mitra = Role::where('name', 'mitra')->first();
        if (!$mitra) {
            $mitra = Role::create(['name' => 'mitra']);
        }

        // Periksa apakah permission sudah ada sebelum membuatnya
        if (!Permission::where('name', 'kelola_crud')->exists()) {
            Permission::create(['name' => 'kelola_crud']);
        }
        
        if (!Permission::where('name', 'isi_satisfaction_survey')->exists()) {
            Permission::create(['name' => 'isi_satisfaction_survey']);
        }

        // Berikan permission ke role
        if (!$po->hasPermissionTo('kelola_crud', 'web')) {
            $po->givePermissionTo(['kelola_crud']);
        }
        
        if (!$mitra->hasPermissionTo('isi_satisfaction_survey', 'web')) {
            $mitra->givePermissionTo('isi_satisfaction_survey');
        }
    }
}
