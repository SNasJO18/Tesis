<?php

namespace App\Livewire\Periodontograms;

use Livewire\Component;
use App\Models\Periodontogram;
use App\Models\PeriodontalMeasurement;
use App\Models\Patient;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class Create extends Component
{
    public $pd_history;
    public $patient_dni;
    public $classification_seibert;
    public $biotype_gingival;
    public $observations;

    public $student_user_dni;
    public $teacher_user_name;
    public $isStudent = false;
    public $isTeacher = false;

    public $measurements = [];
    public $selectedFace = 'vestibular';

    public $patients = [];
    public $students = [];
    public $teachers = [];

    protected function rules()
    {
        $rules = [
            'pd_history' => 'required|string|max:255|unique:periodontograms,pd_history',
            'patient_dni' => [
                'required',
                'exists:patients,dni',
                function ($attribute, $value, $fail) {
                    $patient = Patient::where('dni', $value)->first();
                    if (!$patient) {
                        $fail('No se encontró un paciente con este DNI.');
                    }
                },
            ],
            'classification_seibert' => 'nullable|in:Clase I,Clase II,Clase III',
            'biotype_gingival' => 'nullable|in:Delgado,Medio,Grueso',
            'observations' => 'nullable|string',
            'teacher_user_name' => [
                $this->isTeacher ? 'nullable' : 'required',
                function ($attribute, $value, $fail) {
                    if ($this->isTeacher) return;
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

    public function mount()
    {
        $this->initializeMeasurements();

        $user = Auth::user();
        $this->isStudent = $user && $user->hasRole('estudiante');
        $this->isTeacher = $user && $user->hasRole('profesor');

        if ($this->isStudent) {
            $this->student_user_dni = $user->dni;
        }
        if ($this->isTeacher) {
            $this->teacher_user_name = $user->name . ' ' . $user->last_name;
        }

        $this->patients = Patient::all(['id', 'dni', 'first_name', 'last_name', 'medical_history']);
        $this->students = User::role('estudiante')->get(['id', 'dni', 'name', 'last_name']);
        $this->teachers = User::role('profesor')->get(['id', 'name', 'last_name']);
    }

    protected function initializeMeasurements()
    {
        $permanentTeeth = ['18','17','16','15','14','13','12','11','21','22','23','24','25','26','27','28','48','47','46','45','44','43','42','41','31','32','33','34','35','36','37','38'];
        $temporaryTeeth = ['55','54','53','52','51','61','62','63','64','65','85','84','83','82','81','71','72','73','74','75'];

        foreach (array_merge($permanentTeeth, $temporaryTeeth) as $tooth) {
            $this->measurements[$tooth] = [
                'ps' => null,
                'mg' => null,
                'nic' => null,
                'ea' => null,
                'abscess' => false,
                'fistula' => false,
                'diastema' => false,
                'implant' => false,
                'prosthesis' => false,
                'extraction' => false,
                'absent' => false,
                'mobility' => null,
                'furcation' => null,
                'labels' => [],
            ];
        }
    }

    public function updated($propertyName)
    {
        if (str_starts_with($propertyName, 'measurements.')) {
            $parts = explode('.', $propertyName);
            $tooth = $parts[1];
            $field = $parts[2] ?? null;

            if ($field === 'absent' && $this->measurements[$tooth]['absent']) {
                $this->measurements[$tooth]['ps'] = null;
                $this->measurements[$tooth]['mg'] = null;
                $this->measurements[$tooth]['nic'] = null;
                $this->measurements[$tooth]['ea'] = null;
                return;
            }

            // Calcular NIC automáticamente: NIC = PS + MG
            if (in_array($field, ['ps', 'mg'])) {
                $ps = is_numeric($this->measurements[$tooth]['ps']) ? (float) $this->measurements[$tooth]['ps'] : null;
                $mg = is_numeric($this->measurements[$tooth]['mg']) ? (float) $this->measurements[$tooth]['mg'] : null;
                $this->measurements[$tooth]['nic'] = ($ps !== null && $mg !== null) ? round($ps + $mg, 1) : null;
            }
        }
    }

    public function save()
    {
        $this->validate();

        // Calcular NIC para todos los dientes antes de guardar
        foreach ($this->measurements as $tooth => &$data) {
            if ($data['absent']) continue;
            $ps = is_numeric($data['ps']) ? (float) $data['ps'] : null;
            $mg = is_numeric($data['mg']) ? (float) $data['mg'] : null;
            $data['nic'] = ($ps !== null && $mg !== null) ? round($ps + $mg, 1) : null;
        }

        $user = Auth::user();

        if ($this->isStudent) {
            $student = $user;
        } else {
            $student = User::where('dni', $this->student_user_dni)->first();
        }

        if ($this->isTeacher) {
            $teacher = $user;
        } else {
            $teacher = User::role('profesor')->where(function ($q) {
                $parts = explode(' ', $this->teacher_user_name);
                foreach ($parts as $part) {
                    $q->where(function ($sub) use ($part) {
                        $sub->where('name', 'like', "%{$part}%")->orWhere('last_name', 'like', "%{$part}%");
                    });
                }
            })->first();
        }

        $patient = Patient::where('dni', $this->patient_dni)->first();

        $periodontogram = Periodontogram::create([
            'pd_history' => $this->pd_history,
            'patient_id' => $patient->id,
            'classification_seibert' => $this->classification_seibert,
            'biotype_gingival' => $this->biotype_gingival,
            'observations' => $this->observations,
            'student_user_id' => $student->id,
            'teacher_user_id' => $teacher->id,
            'teacher_seal' => false,
        ]);

        foreach ($this->measurements as $tooth => $data) {
            if ($data['absent']) continue;
            PeriodontalMeasurement::create([
                'periodontogram_id' => $periodontogram->id,
                'tooth_number' => $tooth,
                'ps' => $data['ps'],
                'mg' => $data['mg'],
                'nic' => $data['nic'],
                'ea' => $data['ea'],
            ]);
        }

        $labels = [];
        foreach ($this->measurements as $tooth => $data) {
            $toothLabels = [];
            if ($data['abscess']) $toothLabels[] = 'abscess';
            if ($data['fistula']) $toothLabels[] = 'fistula';
            if ($data['diastema']) $toothLabels[] = 'diastema';
            if ($data['implant']) $toothLabels[] = 'implant';
            if ($data['prosthesis']) $toothLabels[] = 'prosthesis';
            if ($data['extraction']) $toothLabels[] = 'extraction';
            if ($data['mobility']) $toothLabels[] = 'M' . $data['mobility'];
            if ($data['furcation']) $toothLabels[] = 'F' . $data['furcation'];
            if (!empty($data['labels'])) $toothLabels = array_merge($toothLabels, $data['labels']);
            if (!empty($toothLabels)) $labels[$tooth] = $toothLabels;
        }

        if (!empty($labels)) {
            $periodontogram->update(['teeth_labels' => $labels]);
        }

        session()->flash('message', 'Periodontograma creado exitosamente.');
        return redirect()->route('periodontograms.index');
    }

    public function render()
    {
        $permanentUpper = ['18','17','16','15','14','13','12','11','21','22','23','24','25','26','27','28'];
        $permanentLower = ['48','47','46','45','44','43','42','41','31','32','33','34','35','36','37','38'];
        $temporaryUpper = ['55','54','53','52','51','61','62','63','64','65'];
        $temporaryLower = ['85','84','83','82','81','71','72','73','74','75'];
        $allTeeth = array_merge($permanentUpper, $permanentLower, $temporaryUpper, $temporaryLower);

        return view('livewire.periodontograms.create', [
            'isStudent' => $this->isStudent,
            'isTeacher' => $this->isTeacher,
            'permanentUpper' => $permanentUpper,
            'permanentLower' => $permanentLower,
            'temporaryUpper' => $temporaryUpper,
            'temporaryLower' => $temporaryLower,
            'allTeeth' => $allTeeth,
        ]);
    }
}
