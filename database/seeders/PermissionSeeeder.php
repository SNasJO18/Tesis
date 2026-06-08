<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class PermissionSeeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $permissions = [
            'show users', 'create users', 'edit users', 'delete users',
            'show roles', 'create roles', 'edit roles', 'delete roles',
            'show permissions', 'create permissions', 'edit permissions', 'delete permissions',
            'show patients', 'create patients', 'edit patients', 'delete patients',
            'show triages', 'create triages', 'edit triages', 'delete triages',
            'show rx_images', 'create rx_images', 'edit rx_images', 'delete rx_images',
            'show dental_surgeries', 'create dental_surgeries', 'edit dental_surgeries', 'delete dental_surgeries',
            'show evaluations', 'create evaluations', 'edit evaluations', 'delete evaluations',
            'show evolutions', 'create evolutions', 'edit evolutions', 'delete evolutions',
            'show reports', 'show report_patient', 'show report_patients',
            'show periodontograms', 'create periodontograms', 'edit periodontograms', 'delete periodontograms',
            'show plaque_controls', 'create plaque_controls', 'edit plaque_controls', 'delete plaque_controls',
        ];

        foreach ($permissions as $name) {
            Permission::firstOrCreate(['name' => $name, 'guard_name' => 'web']);
        }
    }
}
