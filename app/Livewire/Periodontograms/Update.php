<?php

namespace App\Livewire\Periodontograms;

use Livewire\Component;
use App\Models\Periodontogram;
use App\Models\PeriodontalMeasurement;
use App\Models\Patient;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class Update extends Component
{
    public $patients = [];
    public $students = [];
    public $teachers = [];
    public $periodontogram;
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
    public $selectedTooth = null;

    protected function rules()
    {
        $rules = [
            'pd_history' => 'required|string|max:255|unique:periodontograms,pd_history,' . $this->periodontogram->id,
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

    public function mount($periodontogram_id)
    {
        $this->patients = Patient::all(['id', 'dni', 'first_name', 'last_name', 'medical_history']);
        $this->students = User::role('estudiante')->get(['id', 'dni', 'name', 'last_name']);
        $this->teachers = User::role('profesor')->get(['id', 'name', 'last_name']);
        
        $this->periodontogram = Periodontogram::with('measurements')->findOrFail($periodontogram_id);

        $this->pd_history = $this->periodontogram->pd_history;
        $this->patient_dni = $this->periodontogram->patient->dni;
        $this->classification_seibert = $this->periodontogram->classification_seibert;
        $this->biotype_gingival = $this->periodontogram->biotype_gingival;
        $this->observations = $this->periodontogram->observations;

        $user = Auth::user();
        $this->isStudent = $user && $user->hasRole('estudiante');
        $this->isTeacher = $user && $user->hasRole('profesor');

        if ($this->isStudent) {
            $this->student_user_dni = $user->dni;
        } else {
            $this->student_user_dni = $this->periodontogram->student->dni;
        }

        if ($this->isTeacher) {
            $this->teacher_user_name = $user->name . ' ' . $user->last_name;
        } else {
            $this->teacher_user_name = $this->periodontogram->teacher->name . ' ' . $this->periodontogram->teacher->last_name;
        }

        $this->initializeMeasurements();
    }

    protected function initializeMeasurements()
    {
        $permanentTeeth = ['18','17','16','15','14','13','12','11','21','22','23','24','25','26','27','28','48','47','46','45','44','43','42','41','31','32','33','34','35','36','37','38'];
        $temporaryTeeth = ['55','54','53','52','51','61','62','63','64','65','85','84','83','82','81','71','72','73','74','75'];

        foreach (array_merge($permanentTeeth, $temporaryTeeth) as $tooth) {
            $existing = $this->periodontogram->measurements->where('tooth_number', $tooth)->first();
            $labels = [];
            if ($this->periodontogram->teeth_labels && isset($this->periodontogram->teeth_labels[$tooth])) {
                $labels = $this->periodontogram->teeth_labels[$tooth];
            }

            $this->measurements[$tooth] = [
                'ps' => $existing ? $existing->ps : null,
                'mg' => $existing ? $existing->mg : null,
                'nic' => $existing ? $existing->nic : null,
                'ea' => $existing ? $existing->ea : null,
                'abscess' => in_array('abscess', $labels),
                'fistula' => in_array('fistula', $labels),
                'diastema' => in_array('diastema', $labels),
                'implant' => in_array('implant', $labels),
                'prosthesis' => in_array('prosthesis', $labels),
                'extraction' => in_array('extraction', $labels),
                'absent' => !$existing,
                'mobility' => null,
                'furcation' => null,
                'labels' => [],
            ];

            foreach ($labels as $label) {
                if (str_starts_with($label, 'M')) $this->measurements[$tooth]['mobility'] = substr($label, 1);
                elseif (str_starts_with($label, 'F')) $this->measurements[$tooth]['furcation'] = substr($label, 1);
                elseif (!in_array($label, ['abscess','fistula','diastema','implant','prosthesis','extraction'])) {
                    $this->measurements[$tooth]['labels'][] = $label;
                }
            }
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

    public function update()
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

        $this->periodontogram->update([
            'pd_history' => $this->pd_history,
            'patient_id' => $patient->id,
            'classification_seibert' => $this->classification_seibert,
            'biotype_gingival' => $this->biotype_gingival,
            'observations' => $this->observations,
            'student_user_id' => $student->id,
            'teacher_user_id' => $teacher->id,
        ]);

        $this->periodontogram->measurements()->delete();

        foreach ($this->measurements as $tooth => $data) {
            if ($data['absent']) continue;
            PeriodontalMeasurement::create([
                'periodontogram_id' => $this->periodontogram->id,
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

        $this->periodontogram->update(['teeth_labels' => !empty($labels) ? $labels : null]);

        session()->flash('message', 'Periodontograma actualizado exitosamente.');
        return redirect()->route('periodontograms.index');
    }

    public function render()
    {
        $permanentUpper = ['18','17','16','15','14','13','12','11','21','22','23','24','25','26','27','28'];
        $permanentLower = ['48','47','46','45','44','43','42','41','31','32','33','34','35','36','37','38'];
        $temporaryUpper = ['55','54','53','52','51','61','62','63','64','65'];
        $temporaryLower = ['85','84','83','82','81','71','72','73','74','75'];

        return view('livewire.periodontograms.update', [
            'permanentUpper' => $permanentUpper,
            'permanentLower' => $permanentLower,
            'temporaryUpper' => $temporaryUpper,
            'temporaryLower' => $temporaryLower,
        ]);
    }
}
