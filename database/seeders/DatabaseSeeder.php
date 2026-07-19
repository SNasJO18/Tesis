<?php

namespace Database\Seeders;

use App\Models\Patient;
use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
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
        $roleEstudiante->syncPermissions($roleProfesor->permissions);

        $admin = User::create([
            'name' => 'Admin',
            'last_name' => 'Sistema',
            'dni' => '12345678',
            'age' => 30,
            'gender' => 'male',
            'place_of_birth' => 'Lima',
            'birthdate' => '1995-01-01',
            'address' => 'Av. Principal 123',
            'phone' => '987654321',
            'email' => 'admin@gmail.com',
            'password' => bcrypt('12345678'),
        ]);
        $admin->assignRole('super-admin');

        $profesor = User::create([
            'name' => 'Vanesa',
            'last_name' => 'Luna',
            'dni' => '20234534',
            'age' => 40,
            'gender' => 'female',
            'place_of_birth' => 'Arequipa',
            'birthdate' => '1985-05-15',
            'address' => 'Calle Los Olivos 456',
            'phone' => '987654322',
            'email' => 'profesor@gmail.com',
            'password' => bcrypt('12345678'),
        ]);
        $profesor->assignRole('profesor');

        $estudiante = User::create([
            'name' => 'Daniela',
            'last_name' => 'Gomez',
            'dni' => '97654567',
            'age' => 25,
            'gender' => 'female',
            'place_of_birth' => 'Ica',
            'birthdate' => '2000-03-10',
            'address' => 'Jr. Las Flores 321',
            'phone' => '987654324',
            'email' => 'estudiante@gmail.com',
            'password' => bcrypt('12345678'),
        ]);
        $estudiante->assignRole('estudiante');

        Patient::factory(5)->create();

        $this->call(PeriodontalReportSeeder::class);
    }
}
