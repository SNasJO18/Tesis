<?php

namespace App\Traits;

use App\Models\User;

trait ResolvesUsers
{
    protected function resolveStudent(): User
    {
        $user = auth()->user();

        if ($this->isStudent) {
            return $user;
        }

        return User::where('dni', $this->student_user_dni)->first();
    }

    protected function resolveTeacher(): User
    {
        $user = auth()->user();

        if ($this->isTeacher) {
            return $user;
        }

        $parts = explode(' ', $this->teacher_user_name);

        return User::role('profesor')->where(function ($q) use ($parts) {
            foreach ($parts as $part) {
                $q->where(function ($sub) use ($part) {
                    $sub->where('name', 'like', "%{$part}%")
                        ->orWhere('last_name', 'like', "%{$part}%");
                });
            }
        })->first();
    }

    protected function teacherValidationRule(): array
    {
        return [
            $this->isTeacher ? 'nullable' : 'required',
            function ($attribute, $value, $fail) {
                if ($this->isTeacher) {
                    return;
                }
                $parts = explode(' ', $value);
                $teacher = User::role('profesor')->where(function ($q) use ($parts) {
                    foreach ($parts as $part) {
                        $q->where(function ($sub) use ($part) {
                            $sub->where('name', 'like', "%{$part}%")
                                ->orWhere('last_name', 'like', "%{$part}%");
                        });
                    }
                })->first();
                if (!$teacher) {
                    $fail('No se encontró un profesor con este nombre o no tiene el rol correcto.');
                }
            },
        ];
    }

    protected function studentValidationRule(): array
    {
        return [
            'required',
            'exists:users,dni',
            function ($attribute, $value, $fail) {
                $student = User::where('dni', $value)->role('estudiante')->first();
                if (!$student) {
                    $fail('No se encontró un estudiante con esta cédula o no tiene el rol correcto.');
                }
            },
        ];
    }
}
