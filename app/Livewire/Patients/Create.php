<?php

namespace App\Livewire\Patients;

use Livewire\Component;
use App\Models\Patient;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class Create extends Component
{
    public $students = [];
    public $teachers = [];
    public $dni, $medical_history, $first_name, $last_name, $age;
    public $gender = 'male', $place_of_birth, $birthdate;
    public $address, $phone, $job, $email;
    public $student_user_dni;
    public $teacher_user_name;
    public $isStudent = false;
    public $isTeacher = false;

     public function mount()
    {
        $this->students = User::role('estudiante')->get(['id', 'dni', 'name', 'last_name']);
        $this->teachers = User::role('profesor')->get(['id', 'name', 'last_name']);
        
     /** @var \App\Models\User $user */
        $user = Auth::user();
        
        // Verificación segura del rol
        $this->isStudent = $user && $user->hasRole('estudiante');
        $this->isTeacher = $user && $user->hasRole('profesor');
        
        if ($this->isStudent) {
            $this->student_user_dni = $user->dni;
        }

         if ($this->isTeacher) {
        $this->teacher_user_name = $user->name . ' ' . $user->last_name;
    }
    }

    protected function rules()
    {
        $rules = [
            'dni' => 'required|string|max:20|unique:patients,dni',
            'medical_history' => 'required|string|unique:patients,medical_history',
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'age' => 'required|integer|min:0',
            'gender' => 'required|in:male,female',
            'place_of_birth' => 'required|string|max:255',
            'birthdate' => 'required|date',
            'address' => 'required|string|max:500',
            'phone' => 'required|string|max:20',
            'job' => 'nullable|string|max:255',
            'email' => 'nullable|email|unique:patients,email',
            'teacher_user_name' => [
                'required',
                function ($attribute, $value, $fail) {
                    $teacher = User::role('profesor')
                        ->where(function ($q) use ($value) {
                            $parts = explode(' ', $value);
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
            ],
        ];
        
        if (!$this->isStudent) {
            $rules['student_user_dni'] = [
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
        
        return $rules;
    }

    public function save()
    {
        $this->validate();

        $user = Auth::user();
        
        if ($this->isStudent) {
            $student = $user;
        } else {
            $student = User::where('dni', $this->student_user_dni)->first();
        }
        
        $teacher = User::role('profesor')
            ->where(function ($q) {
                $parts = explode(' ', $this->teacher_user_name);
                foreach ($parts as $part) {
                    $q->where(function ($sub) use ($part) {
                        $sub->where('name', 'like', "%{$part}%")
                          ->orWhere('last_name', 'like', "%{$part}%");
                    });
                }
            })->first();

        $patient = Patient::create([
            'dni' => $this->dni,
            'medical_history' => $this->medical_history,
            'first_name' => $this->first_name,
            'last_name' => $this->last_name,
            'age' => $this->age,
            'gender' => $this->gender,
            'place_of_birth' => $this->place_of_birth,
            'birthdate' => $this->birthdate,
            'address' => $this->address,
            'phone' => $this->phone,
            'job' => $this->job,
            'email' => $this->email,
            'student_user_id' => $student->id,
            'teacher_user_id' => $teacher->id,
            'teacher_seal' => false
        ]);

        session()->flash('message', 'Paciente creado exitosamente.');
        return redirect()->route('clinical-datas.update', $patient->id);
    }

    public function render()
    {
        return view('livewire.patients.create');
    }
}