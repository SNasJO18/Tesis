<?php

namespace App\Livewire\PlaqueControls;

use Livewire\Component;
use App\Models\PlaqueControl;
use App\Models\PlaqueControlTooth;
use App\Models\BleedingRecord;
use App\Models\Patient;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class Create extends Component
{
    public $patients = [];
    public $students = [];
    public $teachers = [];
    public $patient_dni;
    public $control_number;
    public $control_date;
    public $observations;
    public $showBleeding = false;

    public $student_user_dni;
    public $teacher_user_name;
    public $isStudent = false;
    public $isTeacher = false;

    public $teeth = [];
    public $bleeding = [];
    public $previousPlaqueControl = null;
    public $plaqueIndex = 0;
    public $historyControls = [];

    public $toothFaces = ['mesial', 'distal', 'vestibular', 'lingual_palatal'];

    protected function rules()
    {
        $rules = [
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
            'control_number' => 'required|integer|min:1|max:10',
            'control_date' => 'required|date',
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
        $this->patients = Patient::all(['id', 'dni', 'first_name', 'last_name', 'medical_history']);
        $this->students = User::role('estudiante')->get(['id', 'dni', 'name', 'last_name']);
        $this->teachers = User::role('profesor')->get(['id', 'name', 'last_name']);
        
        $user = Auth::user();
        $this->isStudent = $user && $user->hasRole('estudiante');
        $this->isTeacher = $user && $user->hasRole('profesor');

        if ($this->isStudent) {
            $this->student_user_dni = $user->dni;
        }
        if ($this->isTeacher) {
            $this->teacher_user_name = $user->name . ' ' . $user->last_name;
        }

        $this->control_date = now()->format('Y-m-d');
        $this->initializeTeeth();
    }

    protected function initializeTeeth()
    {
        $allTeeth = ['18','17','16','15','14','13','12','11','21','22','23','24','25','26','27','28','48','47','46','45','44','43','42','41','31','32','33','34','35','36','37','38','55','54','53','52','51','61','62','63','64','65','85','84','83','82','81','71','72','73','74','75'];

        foreach ($allTeeth as $tooth) {
            $this->teeth[$tooth] = [
                'mesial' => false,
                'distal' => false,
                'vestibular' => false,
                'lingual_palatal' => false,
            ];
            $this->bleeding[$tooth] = [
                'mesial' => false,
                'distal' => false,
                'vestibular' => false,
                'lingual_palatal' => false,
            ];
        }
    }

    public function updatedPatientDni()
    {
        if (!$this->patient_dni) return;

        $patient = Patient::where('dni', $this->patient_dni)->first();
        if (!$patient) return;

        $this->loadHistoryControls($patient->id);

        $lastControl = PlaqueControl::where('patient_id', $patient->id)
            ->orderBy('control_number', 'desc')
            ->first();

        if ($lastControl) {
            $this->previousPlaqueControl = $lastControl;
            $this->control_number = $lastControl->control_number + 1;

            foreach ($lastControl->teeth as $toothData) {
                if (isset($this->teeth[$toothData->tooth_number])) {
                    $this->teeth[$toothData->tooth_number] = [
                        'mesial' => $toothData->mesial,
                        'distal' => $toothData->distal,
                        'vestibular' => $toothData->vestibular,
                        'lingual_palatal' => $toothData->lingual_palatal,
                    ];
                }
            }
        } else {
            $this->control_number = 1;
        }

        $this->plaqueIndex = $this->calculatePlaqueIndex();
    }

    protected function loadHistoryControls($patientId)
    {
        $this->historyControls = PlaqueControl::where('patient_id', $patientId)
            ->orderBy('control_number', 'asc')
            ->get(['control_number', 'plaque_index', 'control_date'])
            ->map(fn($c) => [
                'control_number' => (int) $c->control_number,
                'plaque_index' => (float) $c->plaque_index,
                'control_date' => $c->control_date ? $c->control_date->format('d/m/Y') : null,
            ])->toArray();
    }

    public function toggleToothFace($tooth, $face)
    {
        $this->teeth[$tooth][$face] = !$this->teeth[$tooth][$face];
        $this->plaqueIndex = $this->calculatePlaqueIndex();
    }

    public function toggleBleedingFace($tooth, $face)
    {
        $this->bleeding[$tooth][$face] = !$this->bleeding[$tooth][$face];
    }

    public function markAllFaces()
    {
        foreach ($this->teeth as $tooth => $faces) {
            $this->teeth[$tooth] = array_fill_keys(array_keys($faces), true);
        }
        $this->plaqueIndex = $this->calculatePlaqueIndex();
    }

    public function clearAllFaces()
    {
        foreach ($this->teeth as $tooth => $faces) {
            $this->teeth[$tooth] = array_fill_keys(array_keys($faces), false);
        }
        $this->plaqueIndex = $this->calculatePlaqueIndex();
    }

    protected function calculatePlaqueIndex()
    {
        $totalSurfaces = 0;
        $plaqueSurfaces = 0;

        foreach ($this->teeth as $tooth => $faces) {
            foreach ($faces as $face => $hasPlaque) {
                $totalSurfaces++;
                if ($hasPlaque) $plaqueSurfaces++;
            }
        }

        if ($totalSurfaces === 0) return 0;
        return round(($plaqueSurfaces / $totalSurfaces) * 100, 2);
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

        $plaqueIndex = $this->calculatePlaqueIndex();
        $previousIndex = $this->previousPlaqueControl ? $this->previousPlaqueControl->plaque_index : null;

        $plaqueControl = PlaqueControl::create([
            'patient_id' => $patient->id,
            'student_user_id' => $student->id,
            'teacher_user_id' => $teacher->id,
            'teacher_seal' => false,
            'control_number' => $this->control_number,
            'control_date' => $this->control_date,
            'plaque_index' => $plaqueIndex,
            'previous_plaque_index' => $previousIndex,
            'observations' => $this->observations,
        ]);

        foreach ($this->teeth as $tooth => $faces) {
            $hasPlaque = array_filter($faces);
            if (!empty($hasPlaque)) {
                PlaqueControlTooth::create([
                    'plaque_control_id' => $plaqueControl->id,
                    'tooth_number' => $tooth,
                    'mesial' => $faces['mesial'],
                    'distal' => $faces['distal'],
                    'vestibular' => $faces['vestibular'],
                    'lingual_palatal' => $faces['lingual_palatal'],
                ]);
            }

            $hasBleeding = array_filter($this->bleeding[$tooth]);
            if (!empty($hasBleeding)) {
                BleedingRecord::create([
                    'plaque_control_id' => $plaqueControl->id,
                    'tooth_number' => $tooth,
                    'mesial' => $this->bleeding[$tooth]['mesial'],
                    'distal' => $this->bleeding[$tooth]['distal'],
                    'vestibular' => $this->bleeding[$tooth]['vestibular'],
                    'lingual_palatal' => $this->bleeding[$tooth]['lingual_palatal'],
                    'is_bleeding' => true,
                ]);
            }
        }

        session()->flash('message', 'Control de placa #' . $this->control_number . ' creado exitosamente. Índice O\'Leary: ' . $plaqueIndex . '%');
        return redirect()->route('plaque-controls.index');
    }

    public function render()
    {
        $permanentUpper = ['18','17','16','15','14','13','12','11','21','22','23','24','25','26','27','28'];
        $permanentLower = ['48','47','46','45','44','43','42','41','31','32','33','34','35','36','37','38'];
        $temporaryUpper = ['55','54','53','52','51','61','62','63','64','65'];
        $temporaryLower = ['85','84','83','82','81','71','72','73','74','75'];
        $allTeeth = array_merge($permanentUpper, $permanentLower, $temporaryUpper, $temporaryLower);

        return view('livewire.plaque-controls.create', [
            'permanentUpper' => $permanentUpper,
            'permanentLower' => $permanentLower,
            'temporaryUpper' => $temporaryUpper,
            'temporaryLower' => $temporaryLower,
            'allTeeth' => $allTeeth,
            'plaqueIndex' => $this->plaqueIndex,
        ]);
    }
}
