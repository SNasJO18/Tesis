<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Usuario Administrador
        $userAdmin = User::create([
            'name' => 'admin',
            'last_name' => 'Administrador',
            'dni' => '12345678',
            'age' => 99,
            'gender' => 'male',
            'place_of_birth' => 'Lima',
            'birthdate' => '1990-01-01', // Cambiado de '' a una fecha válida
            'address' => 'Av. Principal 123',
            'phone' => '987654321',
            'academic_year' => '2025',
            'academic_section' => '48',
            'email' => 'admin@gmail.com',
            'password' => bcrypt('12345678'),
        ]);
        $userAdmin->assignRole('super-admin');

        // 2. Usuario Profesor
        $userProfesor = User::create([
            'name' => 'Vanesa',
            'last_name' => 'Luna',
            'dni' => '20234534',
            'age' => 99,
            'gender' => 'female', // Cambiado de 'male' a 'female'
            'place_of_birth' => 'Arequipa',
            'birthdate' => '1985-05-15', // Fecha válida
            'address' => 'Calle Los Olivos 456',
            'phone' => '987654322',
            'academic_year' => '1er Año',
            'academic_section' => '22',
            'email' => 'profesor@gmail.com',
            'password' => bcrypt('12345678'),
        ]);
        $userProfesor->assignRole('profesor');

        // 3. Usuario Profesor
        $userProfesor2 = User::create([
            'name' => 'Luis',
            'last_name' => 'Reyes',
            'dni' => '838534',
            'age' => 88,
            'gender' => 'male',
            'place_of_birth' => 'Trujillo',
            'birthdate' => '1978-11-20', // Fecha válida
            'address' => 'Av. Libertad 789',
            'phone' => '987654323',
            'academic_year' => '1er Año',
            'academic_section' => '3',
            'email' => 'profesor2@gmail.com',
            'password' => bcrypt('12345678'),
        ]);
        $userProfesor2->assignRole('profesor');

        // 4. Usuario Estudiante
        $userEstudiante = User::create([
            'name' => 'Daniela',
            'last_name' => 'Gomez',
            'dni' => '9765456',
            'age' => 34,
            'gender' => 'female', // Cambiado de 'male' a 'female'
            'place_of_birth' => 'Ica',
            'birthdate' => '2000-03-10', // Fecha válida
            'address' => 'Jr. Las Flores 321',
            'phone' => '987654324',
            'academic_year' => '1er Año',
            'academic_section' => '4',
            'email' => 'estudiante@gmail.com',
            'password' => bcrypt('12345678'),
        ]);
        $userEstudiante->assignRole('estudiante');

        // 5. Usuario Estudiante
        $userEstudiante2 = User::create([
            'name' => 'Manuel',
            'last_name' => 'Perez',
            'dni' => '23765234',
            'age' => 88,
            'gender' => 'male',
            'place_of_birth' => 'Piura',
            'birthdate' => '1995-07-25', // Fecha válida
            'address' => 'Av. Los Jardines 654',
            'phone' => '987654325',
            'academic_year' => '1er Año',
            'academic_section' => '33',
            'email' => 'estudiante2@gmail.com',
            'password' => bcrypt('12345678'),
        ]);
        $userEstudiante2->assignRole('estudiante');
    }
}