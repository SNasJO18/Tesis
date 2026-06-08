<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RoleSeeeder extends Seeder
{
    public function run(): void
    {
        $roleAdmin = Role::firstOrCreate(['name' => 'super-admin', 'guard_name' => 'web']);
        $roleAdmin->syncPermissions(Permission::all());

        $roleProfesor = Role::firstOrCreate(['name' => 'profesor', 'guard_name' => 'web']);
        $roleProfesor->syncPermissions([
            'show patients', 'create patients', 'edit patients', 'delete patients',
            'show triages', 'create triages', 'edit triages', 'delete triages',
            'show rx_images', 'create rx_images', 'edit rx_images', 'delete rx_images',
            'show dental_surgeries', 'create dental_surgeries', 'edit dental_surgeries', 'delete dental_surgeries',
            'show evaluations', 'create evaluations', 'edit evaluations', 'delete evaluations',
            'show evolutions', 'create evolutions', 'edit evolutions', 'delete evolutions',
            'show reports', 'show report_patient', 'show report_patients',
            'show periodontograms', 'create periodontograms', 'edit periodontograms', 'delete periodontograms',
            'show plaque_controls', 'create plaque_controls', 'edit plaque_controls', 'delete plaque_controls',
        ]);

        $roleEstudiante = Role::firstOrCreate(['name' => 'estudiante', 'guard_name' => 'web']);
        $roleEstudiante->syncPermissions([
            'show patients', 'create patients', 'edit patients', 'delete patients',
            'show triages', 'create triages', 'edit triages', 'delete triages',
            'show rx_images', 'create rx_images', 'edit rx_images', 'delete rx_images',
            'show dental_surgeries', 'create dental_surgeries', 'edit dental_surgeries', 'delete dental_surgeries',
            'show evaluations', 'create evaluations', 'edit evaluations', 'delete evaluations',
            'show evolutions', 'create evolutions', 'edit evolutions', 'delete evolutions',
            'show periodontograms', 'create periodontograms', 'edit periodontograms', 'delete periodontograms',
            'show plaque_controls', 'create plaque_controls', 'edit plaque_controls', 'delete plaque_controls',
        ]);
    }
}
