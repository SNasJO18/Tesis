<?php

namespace Database\Factories;

use App\Models\Patient;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class PatientFactory extends Factory
{
    protected $model = Patient::class;

    public function definition()
    {
        // Obtener usuarios estudiantes y profesores existentes o crear nuevos si no existen
        $student = User::role('estudiante')->inRandomOrder()->first() ?? 
                  User::factory()->create()->assignRole('estudiante');
        
        $teacher = User::role('profesor')->inRandomOrder()->first() ?? 
                  User::factory()->create()->assignRole('profesor');

        return [
            'dni' => $this->faker->unique()->numerify('########'),
            'medical_history' => $this->faker->unique()->bothify('############'),
            'first_name' => $this->faker->firstName,
            'last_name' => $this->faker->lastName,
            'age' => $this->faker->numberBetween(4, 80),
            'gender' => $this->faker->randomElement(['male', 'female']),
            'place_of_birth' => $this->faker->city,
            'birthdate' => $this->faker->date(),
            'address' => $this->faker->address,
            'phone' => $this->faker->numerify('###########'),
            'job' => $this->faker->jobTitle, // Cambiado a jobTitle para más realismo
            'email' => $this->faker->unique()->safeEmail,
            'student_user_id' => $student->id, // Cambiado para usar la relación correcta
            'teacher_user_id' => $teacher->id, // Cambiado para usar la relación correcta
            'teacher_seal' => $this->faker->boolean(45), // 45% de probabilidad de true
            'created_at' => now(),
            'updated_at' => now(),
        ];
    }
}