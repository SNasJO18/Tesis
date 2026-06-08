<?php

namespace App\Livewire\Evaluations;

use Livewire\Component;
use App\Models\Evaluation;
use Illuminate\Support\Facades\Auth;

class Create extends Component
{
    public $currentEvaluation = 1;
    public $dental_surgery_id;
    public $treatment_performed;
    public $date;
    public $unit;
    public $punctuality = 0;
    public $biosafety = 0;
    public $responsibility = 0;
    public $theoretical_knowledge = 0;
    public $instrumental = 0;
    public $procedure_decisions = 0;

    protected $rules = [
        'dental_surgery_id' => 'required|exists:dental_surgeries,id',
        'treatment_performed' => 'required|string|max:255',
        'date' => 'required|date',
        'unit' => 'nullable|string|max:50',
        'punctuality' => 'required|numeric|min:0|max:0.25',
        'biosafety' => 'required|numeric|min:0|max:0.5',
        'responsibility' => 'required|numeric|min:0|max:0.25',
        'theoretical_knowledge' => 'required|numeric|min:0|max:4',
        'instrumental' => 'required|numeric|min:0|max:1',
        'procedure_decisions' => 'required|numeric|min:0|max:4',
    ];

    public function mount($dental_surgery_id = null)
    {
        $this->dental_surgery_id = $dental_surgery_id;
    }

    public function save()
    {
        $this->validate();

        // Buscar evaluación existente para esta cirugía dental
        $evaluation = Evaluation::where('dental_surgery_id', $this->dental_surgery_id)
            ->where(function($query) {
                for ($i = 1; $i <= 10; $i++) {
                    $query->orWhereNull("treatment_performed_$i");
                }
            })->first();

        if (!$evaluation) {
            // Crear nueva evaluación asociada a esta cirugía
            $evaluation = new Evaluation();
            $evaluation->dental_surgery_id = $this->dental_surgery_id;
        }

        // Encontrar el primer slot vacío
        $emptySlot = null;
        for ($i = 1; $i <= 10; $i++) {
            if (empty($evaluation->{"treatment_performed_$i"})) {
                $emptySlot = $i;
                break;
            }
        }

        if ($emptySlot) {
            $evaluation->{"treatment_performed_$emptySlot"} = $this->treatment_performed;
            $evaluation->{"date_$emptySlot"} = $this->date;
            $evaluation->{"unit_$emptySlot"} = $this->unit;
            $evaluation->{"punctuality_$emptySlot"} = $this->punctuality;
            $evaluation->{"biosafety_$emptySlot"} = $this->biosafety;
            $evaluation->{"responsibility_$emptySlot"} = $this->responsibility;
            $evaluation->{"theoretical_knowledge_$emptySlot"} = $this->theoretical_knowledge;
            $evaluation->{"instrumental_$emptySlot"} = $this->instrumental;
            $evaluation->{"procedure_decisions_$emptySlot"} = $this->procedure_decisions;
            
            $evaluation->save();

            session()->flash('message', 'Evaluación creada exitosamente.');
            $this->resetForm();
        } else {
            session()->flash('error', 'No hay espacio disponible para más evaluaciones (máximo 10 por registro).');
        }

        return redirect()->route('evaluations.index');
    }

    private function resetForm()
    {
        $this->treatment_performed = '';
        $this->date = '';
        $this->unit = '';
        $this->punctuality = 0;
        $this->biosafety = 0;
        $this->responsibility = 0;
        $this->theoretical_knowledge = 0;
        $this->instrumental = 0;
        $this->procedure_decisions = 0;
    }

    public function calculateTotalScore()
    {
        return $this->punctuality + $this->biosafety + $this->responsibility + 
               $this->theoretical_knowledge + $this->instrumental + $this->procedure_decisions;
    }

    public function render()
    {
        return view('livewire.evaluations.create');
    }
}