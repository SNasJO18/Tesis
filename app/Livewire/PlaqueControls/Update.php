<?php

namespace App\Livewire\PlaqueControls;

use Livewire\Component;
use App\Models\PlaqueControl;
use App\Models\PlaqueControlTooth;
use App\Models\BleedingRecord;
use App\Models\Patient;
use App\Models\User;
use App\Traits\ResolvesUsers;
use Illuminate\Support\Facades\Auth;

class Update extends Component
{
    use ResolvesUsers;
    public $plaqueControl;
    public $patient_dni;
    public $control_number;
    public $control_date;
    public $observations;

    public $student_user_dni;
    public $teacher_user_name;
    public $isStudent = false;
    public $isTeacher = false;

    public $teeth = [];
    public $bleeding = [];
    public $plaqueIndex = 0;
    public $historyControls = [];
    public $showBleeding = false;

    public $patients = [];
    public $students = [];
    public $teachers = [];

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
            'teacher_user_name' => $this->teacherValidationRule(),
        ];

        if (!$this->isStudent) {
            $rules['student_user_dni'] = $this->studentValidationRule();
        }

        return $rules;
    }

    public function mount($plaqueControlId)
    {
        $this->plaqueControl = PlaqueControl::with(['teeth', 'bleedingRecords'])->findOrFail($plaqueControlId);

        $this->patient_dni = $this->plaqueControl->patient->dni;
        $this->control_number = $this->plaqueControl->control_number;
        $this->control_date = $this->plaqueControl->control_date->format('Y-m-d');
        $this->observations = $this->plaqueControl->observations;

        $user = Auth::user();
        $this->isStudent = $user && $user->hasRole('estudiante');
        $this->isTeacher = $user && $user->hasRole('profesor');

        if ($this->isStudent) {
            $this->student_user_dni = $user->dni;
        } else {
            $this->student_user_dni = $this->plaqueControl->student->dni;
        }
        if ($this->isTeacher) {
            $this->teacher_user_name = $user->name . ' ' . $user->last_name;
        } else {
            $this->teacher_user_name = $this->plaqueControl->teacher->name . ' ' . $this->plaqueControl->teacher->last_name;
        }

        $this->initializeTeeth();
        $this->plaqueIndex = $this->calculatePlaqueIndex();
        $this->loadHistoryControls($this->plaqueControl->patient_id);

        $this->showBleeding = $this->plaqueControl->bleedingRecords->count() > 0;

        $this->patients = Patient::all(['id', 'dni', 'first_name', 'last_name', 'medical_history']);
        $this->students = User::role('estudiante')->get(['id', 'dni', 'name', 'last_name']);
        $this->teachers = User::role('profesor')->get(['id', 'name', 'last_name']);
    }

    protected function loadHistoryControls($patientId)
    {
        $this->historyControls = PlaqueControl::where('patient_id', $patientId)
            ->orderBy('control_number', 'asc')
            ->get(['id', 'control_number', 'plaque_index', 'control_date'])
            ->map(fn($c) => [
                'id' => $c->id,
                'control_number' => (int) $c->control_number,
                'plaque_index' => (float) $c->plaque_index,
                'control_date' => $c->control_date ? $c->control_date->format('d/m/Y') : null,
            ])->toArray();
    }

    protected function initializeTeeth()
    {
        $permanentTeeth = ['18','17','16','15','14','13','12','11','21','22','23','24','25','26','27','28','48','47','46','45','44','43','42','41','31','32','33','34','35','36','37','38'];

        $existingTeeth = $this->plaqueControl->teeth->keyBy('tooth_number');
        $existingBleeding = $this->plaqueControl->bleedingRecords->keyBy('tooth_number');

        foreach ($permanentTeeth as $tooth) {
            $t = $existingTeeth->get($tooth);
            $this->teeth[$tooth] = [
                'mesial' => $t ? $t->mesial : false,
                'distal' => $t ? $t->distal : false,
                'vestibular' => $t ? $t->vestibular : false,
                'lingual_palatal' => $t ? $t->lingual_palatal : false,
            ];

            $b = $existingBleeding->get($tooth);
            $this->bleeding[$tooth] = [
                'mesial' => $b ? $b->mesial : false,
                'distal' => $b ? $b->distal : false,
                'vestibular' => $b ? $b->vestibular : false,
                'lingual_palatal' => $b ? $b->lingual_palatal : false,
            ];
        }
    }

    public function updatedPatientDni()
    {
        if (!$this->patient_dni) return;

        $patient = Patient::where('dni', $this->patient_dni)->first();
        if (!$patient) return;

        $this->loadHistoryControls($patient->id);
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

        foreach ($this->teeth as $faces) {
            foreach ($faces as $hasPlaque) {
                $totalSurfaces++;
                if ($hasPlaque) $plaqueSurfaces++;
            }
        }

        if ($totalSurfaces === 0) return 0;
        return round(($plaqueSurfaces / $totalSurfaces) * 100, 2);
    }

    public function update()
    {
        $this->validate();

        $student = $this->resolveStudent();
        $teacher = $this->resolveTeacher();
        $patient = Patient::where('dni', $this->patient_dni)->first();
        $plaqueIndex = $this->calculatePlaqueIndex();

        $this->plaqueControl->update([
            'patient_id' => $patient->id,
            'student_user_id' => $student->id,
            'teacher_user_id' => $teacher->id,
            'control_number' => $this->control_number,
            'control_date' => $this->control_date,
            'plaque_index' => $plaqueIndex,
            'observations' => $this->observations,
        ]);

        $this->plaqueControl->teeth()->delete();
        $this->plaqueControl->bleedingRecords()->delete();

        foreach ($this->teeth as $tooth => $faces) {
            $hasPlaque = array_filter($faces);
            if (!empty($hasPlaque)) {
                PlaqueControlTooth::create([
                    'plaque_control_id' => $this->plaqueControl->id,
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
                    'plaque_control_id' => $this->plaqueControl->id,
                    'tooth_number' => $tooth,
                    'mesial' => $this->bleeding[$tooth]['mesial'],
                    'distal' => $this->bleeding[$tooth]['distal'],
                    'vestibular' => $this->bleeding[$tooth]['vestibular'],
                    'lingual_palatal' => $this->bleeding[$tooth]['lingual_palatal'],
                    'is_bleeding' => true,
                ]);
            }
        }

        session()->flash('message', 'Control de placa #' . $this->control_number . ' actualizado exitosamente.');
        return redirect()->route('plaque-controls.index');
    }

    public function render()
    {
        $permanentUpper = ['18','17','16','15','14','13','12','11','21','22','23','24','25','26','27','28'];
        $permanentLower = ['48','47','46','45','44','43','42','41','31','32','33','34','35','36','37','38'];

        return view('livewire.plaque-controls.update', [
            'isStudent' => $this->isStudent,
            'isTeacher' => $this->isTeacher,
            'permanentUpper' => $permanentUpper,
            'permanentLower' => $permanentLower,
            'plaqueIndex' => $this->plaqueIndex,
        ]);
    }
}
