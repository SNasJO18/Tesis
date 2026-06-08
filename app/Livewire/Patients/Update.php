<?php

namespace App\Livewire\Patients;

use Livewire\Component;
use App\Models\Patient;
use App\Models\User;

class Update extends Component
{
    public $patientId;
    public $dni, $medical_history, $first_name, $last_name, $age;
    public $gender = 'male', $place_of_birth, $birthdate;
    public $address, $phone, $job, $email;
    public $student_user_dni;
    public $teacher_user_name;
    public $teacher_seal;

    public function mount($patient)
    {
        $patient = Patient::with(['student', 'teacher'])->findOrFail($patient);
        $this->patientId = $patient->id;
        
        $this->dni = $patient->dni;
        $this->medical_history = $patient->medical_history;
        $this->first_name = $patient->first_name;
        $this->last_name = $patient->last_name;
        $this->age = $patient->age;
        $this->gender = $patient->gender;
        $this->place_of_birth = $patient->place_of_birth;
        $this->birthdate = $patient->birthdate->format('Y-m-d');
        $this->address = $patient->address;
        $this->phone = $patient->phone;
        $this->job = $patient->job;
        $this->email = $patient->email;
        $this->student_user_dni = $patient->student->dni ?? null;
        $this->teacher_user_name = $patient->teacher ? $patient->teacher->name.' '.$patient->teacher->last_name : null;
        $this->teacher_seal = $patient->teacher_seal;
    }

    protected function rules()
    {
        return [
            'dni' => 'required|string|max:20|unique:patients,dni,'.$this->patientId,
            'medical_history' => 'required|string|unique:patients,medical_history,'.$this->patientId,
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'age' => 'required|integer|min:0',
            'gender' => 'required|in:male,female',
            'place_of_birth' => 'required|string|max:255',
            'birthdate' => 'required|date',
            'address' => 'required|string|max:500',
            'phone' => 'required|string|max:20',
            'job' => 'nullable|string|max:255',
            'email' => 'nullable|email|unique:patients,email,'.$this->patientId,
            'student_user_dni' => [
                'required',
                'exists:users,dni',
                function ($attribute, $value, $fail) {
                    $student = User::where('dni', $value)->role('estudiante')->first();
                    if (!$student) {
                        $fail('No se encontró un estudiante con esta cédula o no tiene el rol correcto.');
                    }
                },
            ],
            'teacher_user_name' => [
                'required',
                function ($attribute, $value, $fail) {
                    $teacher = User::role('profesor')->where(function ($q) use ($value) {
                        $parts = explode(' ', $value);
                        foreach ($parts as $part) {
                            $q->where(function ($sub) use ($part) {
                                $sub->where('name', 'like', "%{$part}%")->orWhere('last_name', 'like', "%{$part}%");
                            });
                        }
                    })->first();
                    if (!$teacher) {
                        $fail('No se encontró un profesor con este nombre o no tiene el rol correcto.');
                    }
                },
            ],
        ];
    }

    public function update()
    {
        $this->validate();

        $student = User::where('dni', $this->student_user_dni)->first();
        $teacher = User::role('profesor')->where(function ($q) {
            $parts = explode(' ', $this->teacher_user_name);
            foreach ($parts as $part) {
                $q->where(function ($sub) use ($part) {
                    $sub->where('name', 'like', "%{$part}%")->orWhere('last_name', 'like', "%{$part}%");
                });
            }
        })->first();

        $patient = Patient::findOrFail($this->patientId);
        $patient->update([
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
            'teacher_seal' => $this->teacher_seal
        ]);

        session()->flash('message', 'Paciente actualizado exitosamente.');

        return redirect()->route('clinical-datas.update', $this->patientId);
    }

    public function render()
    {
        $students = User::role('estudiante')->get(['id', 'dni', 'name', 'last_name']);
        $teachers = User::role('profesor')->get(['id', 'name', 'last_name']);
        
        return view('livewire.patients.update', [
            'students' => $students,
            'teachers' => $teachers
        ]);
    }
}