<?php

namespace App\Livewire\Triages;

use Livewire\Component;
use App\Models\Triage;
use App\Models\Patient;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class Update extends Component
{
    public $patients = [];
    public $students = [];
    public $teachers = [];
    public $triage;
    public $triage_history;
    public $patient_dni;
    public $reason_visit;
    public $history_present;
    public $treatment = 'emergency';
    public $oral_pathology = false;
    public $description_oral_pathology;
    public $periodontology = 'none';
    public $dx_periodontology;
    public $oral_surgery = 'none';
    public $observations_oral_surgery;
    public $endodontic = 'none';
    public $observations_endodontic;
    public $prosthetic_rehabilitation = 'none';
    public $observations_prosthetic_rehabilitation;
    public $X_ray_request;
    public $teeth_data = [];
    public $periapical = false;
    public $coronal = false;
    public $occlusal = false;
    public $extraoral = false;
    public $dx_odontogram;
    
    public $student_user_dni;
    public $teacher_user_name;
    public $teacher_seal;
    public $isStudent = false;
    
    public $selectedTooth = null;
    public $selectedState = 'Saludable';
    public $temporaryStates = [];

    protected function rules()
    {
        return [
            'triage_history' => 'required|string|max:255|unique:triages,triage_history,'.$this->triage->id,
            'patient_dni' => [
                'required',
                'exists:patients,dni',
                function ($attribute, $value, $fail) {
                    $patient = Patient::where('dni', $value)->first();
                    if (!$patient) {
                        $fail('No se encontró un paciente con esta Cédula de Identidad.');
                    }
                },
            ],
            'reason_visit' => 'required|string',
            'history_present' => 'required|string',
            'treatment' => 'required|in:emergency,consecutive',
            'oral_pathology' => 'boolean',
            'description_oral_pathology' => 'nullable|string',
            'periodontology' => 'required|in:none,low_complexity,high_complexity',
            'dx_periodontology' => 'nullable|string',
            'oral_surgery' => 'required|in:none,simple,complex,biopsy',
            'observations_oral_surgery' => 'nullable|string',
            'endodontic' => 'required|in:none,single_root,multi_root,double_root',
            'observations_endodontic' => 'nullable|string',
            'prosthetic_rehabilitation' => 'required|in:none,total_bimaxillary,total_unimaxillary,removable_tooth_supported,tooth_supported,crown,fixed_abutment',
            'observations_prosthetic_rehabilitation' => 'nullable|string',
            'X_ray_request' => 'nullable|string',
            'periapical' => 'boolean',
            'coronal' => 'boolean',
            'occlusal' => 'boolean',
            'extraoral' => 'boolean',
            'dx_odontogram' => 'nullable|string',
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
        ];
    }

    public function mount($triage)
    {
        $this->patients = Patient::all(['id', 'dni', 'first_name', 'last_name', 'medical_history']);
        $this->students = User::role('estudiante')->get(['id', 'dni', 'name', 'last_name']);
        $this->teachers = User::role('profesor')->get(['id', 'name', 'last_name']);
        
        $this->triage = Triage::with(['patient', 'student', 'teacher'])->findOrFail($triage);
        $this->triage_history = $this->triage->triage_history;
        $this->patient_dni = $this->triage->patient->dni;
        $this->reason_visit = $this->triage->reason_visit;
        $this->history_present = $this->triage->history_present;
        $this->treatment = $this->triage->treatment;
        $this->oral_pathology = $this->triage->oral_pathology;
        $this->description_oral_pathology = $this->triage->description_oral_pathology;
        $this->periodontology = $this->triage->periodontology;
        $this->dx_periodontology = $this->triage->dx_periodontology;
        $this->oral_surgery = $this->triage->oral_surgery;
        $this->observations_oral_surgery = $this->triage->observations_oral_surgery;
        $this->endodontic = $this->triage->endodontic;
        $this->observations_endodontic = $this->triage->observations_endodontic;
        $this->prosthetic_rehabilitation = $this->triage->prosthetic_rehabilitation;
        $this->observations_prosthetic_rehabilitation = $this->triage->observations_prosthetic_rehabilitation;
        $this->X_ray_request = $this->triage->X_ray_request;
        $this->teeth_data = $this->triage->teeth_data ?? [];
        $this->periapical = $this->triage->periapical;
        $this->coronal = $this->triage->coronal;
        $this->occlusal = $this->triage->occlusal;
        $this->extraoral = $this->triage->extraoral;
        $this->dx_odontogram = $this->triage->dx_odontogram;
        $this->student_user_dni = $this->triage->student->dni ?? null;
        $this->teacher_user_name = $this->triage->teacher ? $this->triage->teacher->name.' '.$this->triage->teacher->last_name : null;
        $this->teacher_seal = $this->triage->teacher_seal;
        
         /** @var \App\Models\User $user */
        $user = Auth::user();
        $this->isStudent = $user && $user->hasRole('estudiante');
        
        if (empty($this->teeth_data)) {
            $this->initializeTeethData();
        }
    }
    
    protected function initializeTeethData()
    {
        $permanentTeeth = ['18','17','16','15','14','13','12','11','21','22','23','24','25','26','27','28','48','47','46','45','44','43','42','41','31','32','33','34','35','36','37','38'];
        $temporaryTeeth = ['55','54','53','52','51','61','62','63','64','65','85','84','83','82','81','71','72','73','74','75'];
        
        foreach (array_merge($permanentTeeth, $temporaryTeeth) as $tooth) {
            $this->teeth_data[$tooth] = 'Saludable';
        }
    }
    
    protected function getImageName($state)
    {
        $mapping = [
            'Saludable' => 'Saludable',
            'Caries incipiente' => 'Caries_incipiente',
            'Caries moderada / avanzada' => 'Caries_moderada_avanzada',
            'Obturaciones provisionales' => 'Obturaciones_provisionales',
            'Fractura' => 'Fractura',
            'Abrasión / Erosión' => 'Abrasion_Erosion',
            'Atricción' => 'Atriccion',
            'Restauración en correctas condiciones' => 'Restauracion_en_correctas_condiciones',
            'Restauración defectuosa / Caries recidiva' => 'Restauracion_defectuosa_Caries_recidiva',
            'Sellante indicado' => 'Sellante_indicado',
            'Sellante realizado' => 'Sellante_realizado',
            'Endodoncia indicada' => 'Endodoncia_indicada',
            'Endodoncia realizada' => 'Endodoncia_realizada',
            'Exodoncia indicada' => 'Exodoncia_indicada',
            'Exodoncia realizada / diente ausente' => 'Exodoncia_realizada_o_diente_ausente',
            'Corona indicada' => 'Corona_indicada',
            'Corona realizada' => 'Corona_realizada',
            'Puente fijo indicado' => 'Puente_fijo_indicado',
            'Puente fijo realizado' => 'Puente_fijo_realizado',
            'PPR dentosoportada indicada' => 'PPR_dentosoportada_indicada',
            'PPR dentosoportada realizada' => 'PPR_dentosoportada_realizada',
            'PPR dentomucosoportada indicada' => 'PPR_dentomucosoportada_indicada',
            'PPR dentomucosoportada realizada' => 'PPR_dentomucosoportada_realizada',
            'Protesis total indicada' => 'Protesis_total_indicada',
            'Protesis total realizada' => 'Protesis_total_realizada',
            'Diastema derecha' => 'Diastema_derecha',
            'Diastema izquierda' => 'Diastema_izquierda',
            'Giroversión' => 'Giroversion',
            'Migración dentaria' => 'Migracion_dentaria',
            'Diente en erupción' => 'Diente_en_erupcion'
        ];

        return $mapping[$state] ?? 'Saludable';
    }
    
    public function selectTooth($toothNumber)
    {
        $this->selectedTooth = $toothNumber;
        $this->selectedState = $this->teeth_data[$toothNumber] ?? 'Saludable';
    }
    
    public function updateToothState()
    {
        if ($this->selectedTooth) {
            $this->teeth_data[$this->selectedTooth] = $this->selectedState;
            $this->temporaryStates[$this->selectedTooth] = $this->selectedState;
            $this->selectedTooth = null;
        }
    }
    
    public function update()
    {
        $this->validate();
        
        foreach ($this->temporaryStates as $tooth => $state) {
            $this->teeth_data[$tooth] = $state;
        }
        
        $user = Auth::user();
        
        if ($this->isStudent) {
            $student = $user;
        } else {
            $student = User::where('dni', $this->student_user_dni)->first();
        }
        
        $teacher = User::role('profesor')->where(function ($q) {
            $parts = explode(' ', $this->teacher_user_name);
            foreach ($parts as $part) {
                $q->where(function ($sub) use ($part) {
                    $sub->where('name', 'like', "%{$part}%")->orWhere('last_name', 'like', "%{$part}%");
                });
            }
        })->first();

        $patient = Patient::where('dni', $this->patient_dni)->first();

        $this->triage->update([
            'triage_history' => $this->triage_history,
            'patient_id' => $patient->id,
            'reason_visit' => $this->reason_visit,
            'history_present' => $this->history_present,
            'treatment' => $this->treatment,
            'oral_pathology' => $this->oral_pathology,
            'description_oral_pathology' => $this->description_oral_pathology,
            'periodontology' => $this->periodontology,
            'dx_periodontology' => $this->dx_periodontology,
            'oral_surgery' => $this->oral_surgery,
            'observations_oral_surgery' => $this->observations_oral_surgery,
            'endodontic' => $this->endodontic,
            'observations_endodontic' => $this->observations_endodontic,
            'prosthetic_rehabilitation' => $this->prosthetic_rehabilitation,
            'observations_prosthetic_rehabilitation' => $this->observations_prosthetic_rehabilitation,
            'X_ray_request' => $this->X_ray_request,
            'teeth_data' => $this->teeth_data,
            'periapical' => $this->periapical,
            'coronal' => $this->coronal,
            'occlusal' => $this->occlusal,
            'extraoral' => $this->extraoral,
            'dx_odontogram' => $this->dx_odontogram,
            'student_user_id' => $student->id,
            'teacher_user_id' => $teacher->id,
            'teacher_seal' => $this->teacher_seal
        ]);

        session()->flash('message', __('Triaje actualizado exitosamente.'));
        
        return redirect()->route('triages.show', $this->triage->id);
    }

    public function render()
    {
        return view('livewire.triages.update');
    }
}