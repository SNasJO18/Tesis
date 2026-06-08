<?php

namespace App\Livewire\RxImages;

use Livewire\Component;
use App\Models\RxImage;
use App\Models\Patient;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Storage;

class Update extends Component
{
    use WithFileUploads;

    public $patients = [];
    public $students = [];
    public $teachers = [];
    public $rxImage;
    public $rx_images_history;
    public $patient_dni;
    public $teeth_data = [];
    public $periapical;
    public $coronal;
    public $occlusal;
    public $extraoral;
    public $rx_panoramic;
    public $new_rx_panoramic;
    public $rx_periapical;
    public $new_rx_periapical;
    public $interpretation;
    public $interpretation_special;
    public $evaluation;
    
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
            'rx_images_history' => 'required|string|max:255|unique:rx_images,rx_images_history,'.$this->rxImage->id,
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
            'periapical' => 'boolean',
            'coronal' => 'boolean',
            'occlusal' => 'boolean',
            'extraoral' => 'boolean',
            'new_rx_panoramic' => 'nullable|image|max:10240',
            'new_rx_periapical' => 'nullable|image|max:10240',
            'interpretation' => 'nullable|string',
            'interpretation_special' => 'nullable|string',
            'evaluation' => 'nullable|string',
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

    public function mount($rxImage)
    {
        $this->patients = Patient::all(['id', 'dni', 'first_name', 'last_name', 'medical_history']);
        $this->students = User::role('estudiante')->get(['id', 'dni', 'name', 'last_name']);
        $this->teachers = User::role('profesor')->get(['id', 'name', 'last_name']);
        
        $this->rxImage = RxImage::with(['patient', 'student', 'teacher'])->findOrFail($rxImage);
        $this->rx_images_history = $this->rxImage->rx_images_history;
        $this->patient_dni = $this->rxImage->patient->dni;
        $this->teeth_data = $this->rxImage->teeth_data ?? [];
        $this->periapical = $this->rxImage->periapical;
        $this->coronal = $this->rxImage->coronal;
        $this->occlusal = $this->rxImage->occlusal;
        $this->extraoral = $this->rxImage->extraoral;
        $this->rx_panoramic = $this->rxImage->rx_panoramic;
        $this->rx_periapical = $this->rxImage->rx_periapical;
        $this->interpretation = $this->rxImage->interpretation;
        $this->interpretation_special = $this->rxImage->interpretation_special;
        $this->evaluation = $this->rxImage->evaluation;
        $this->student_user_dni = $this->rxImage->student->dni ?? null;
        $this->teacher_user_name = $this->rxImage->teacher ? $this->rxImage->teacher->name.' '.$this->rxImage->teacher->last_name : null;
        $this->teacher_seal = $this->rxImage->teacher_seal;
        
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

    public function removePanoramic()
    {
        if ($this->rx_panoramic) {
            Storage::disk('public')->delete($this->rx_panoramic);
            $this->rx_panoramic = null;
        }
        $this->new_rx_panoramic = null;
    }

    public function removePeriapical()
    {
        if ($this->rx_periapical) {
            Storage::disk('public')->delete($this->rx_periapical);
            $this->rx_periapical = null;
        }
        $this->new_rx_periapical = null;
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

        // Panoramic Image
        $panoramicPath = $this->rx_panoramic;
        if ($this->new_rx_panoramic) {
            if ($this->rx_panoramic) {
                Storage::disk('public')->delete($this->rx_panoramic);
            }
            $panoramicPath = $this->new_rx_panoramic->store('panoramic', 'public');
        }
        
        // Periapical Image
        $periapicalPath = $this->rx_periapical;
        if ($this->new_rx_periapical) {
            if ($this->rx_periapical) {
                Storage::disk('public')->delete($this->rx_periapical);
            }
            $periapicalPath = $this->new_rx_periapical->store('periapical', 'public');
        }

        $this->rxImage->update([
            'rx_images_history' => $this->rx_images_history,
            'patient_id' => $patient->id,
            'teeth_data' => $this->teeth_data,
            'periapical' => $this->periapical,
            'coronal' => $this->coronal,
            'occlusal' => $this->occlusal,
            'extraoral' => $this->extraoral,
            'rx_panoramic' => $panoramicPath,
            'rx_periapical' => $periapicalPath,
            'interpretation' => $this->interpretation,
            'interpretation_special' => $this->interpretation_special,
            'evaluation' => $this->evaluation,
            'student_user_id' => $student->id,
            'teacher_user_id' => $teacher->id,
            'teacher_seal' => $this->teacher_seal
        ]);

        session()->flash('message', 'Imagenología actualizada correctamente.');
        
        return redirect()->route('rx-images.show', $this->rxImage->id);
    }

    public function render()
    {
        return view('livewire.rx-images.update');
    }
}