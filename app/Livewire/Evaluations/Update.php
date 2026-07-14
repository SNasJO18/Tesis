<?php

namespace App\Livewire\Evaluations;

use Livewire\Component;
use App\Models\Evaluation;
use Illuminate\Support\Facades\Auth;

class Update extends Component
{
    public Evaluation $evaluation;
    public $evaluationId;
    public $evalNumber;
    public $treatment_performed;
    public $date;
    public $unit;
    public $punctuality = 0;
    public $biosafety = 0;
    public $responsibility = 0;
    public $theoretical_knowledge = 0;
    public $instrumental = 0;
    public $procedure_decisions = 0;

        public $isStudent = false;
    public $isTeacher = false;
    public $isAdmin = false;

    protected $rules = [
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

    public function mount($evaluation, $evalNumber = 1)
    {

              /** @var \App\Models\User $user */
        $user = Auth::user();
        
        $this->isStudent = $user && $user->hasRole('estudiante');
        $this->isTeacher = $user && $user->hasRole('profesor');
        $this->isAdmin = $user && $user->hasRole('super-admin');

        $this->evaluation = is_numeric($evaluation) 
            ? Evaluation::findOrFail($evaluation) 
            : $evaluation;
            
        $this->evaluationId = $this->evaluation->id;
        $this->evalNumber = $evalNumber;
        
        // Cargar datos de la evaluación específica
        $this->treatment_performed = $this->evaluation->{"treatment_performed_$this->evalNumber"} ?? '';
        $this->date = $this->evaluation->{"date_$this->evalNumber"}?->format('Y-m-d') ?? '';
        $this->unit = $this->evaluation->{"unit_$this->evalNumber"} ?? '';
        $this->punctuality = $this->evaluation->{"punctuality_$this->evalNumber"} ?? 0;
        $this->biosafety = $this->evaluation->{"biosafety_$this->evalNumber"} ?? 0;
        $this->responsibility = $this->evaluation->{"responsibility_$this->evalNumber"} ?? 0;
        $this->theoretical_knowledge = $this->evaluation->{"theoretical_knowledge_$this->evalNumber"} ?? 0;
        $this->instrumental = $this->evaluation->{"instrumental_$this->evalNumber"} ?? 0;
        $this->procedure_decisions = $this->evaluation->{"procedure_decisions_$this->evalNumber"} ?? 0;
    }

    public function update()
    {
        // Verificar si la evaluación está sellada por el profesor
        if ($this->evaluation->{"teacher_seal_$this->evalNumber"}) {
            session()->flash('error', 'Esta evaluación ha sido sellada por el profesor y no puede modificarse.');
            return;
        }

        $this->validate();

        // Actualizar solo la evaluación específica
        $this->evaluation->update([
            "treatment_performed_$this->evalNumber" => $this->treatment_performed,
            "date_$this->evalNumber" => $this->date,
            "unit_$this->evalNumber" => $this->unit,
            "punctuality_$this->evalNumber" => $this->punctuality,
            "biosafety_$this->evalNumber" => $this->biosafety,
            "responsibility_$this->evalNumber" => $this->responsibility,
            "theoretical_knowledge_$this->evalNumber" => $this->theoretical_knowledge,
            "instrumental_$this->evalNumber" => $this->instrumental,
            "procedure_decisions_$this->evalNumber" => $this->procedure_decisions,
            "total_score_$this->evalNumber" => $this->calculateTotalScore(),
        ]);

        session()->flash('message', "Evaluación {$this->evalNumber} actualizada exitosamente.");

        return redirect()->route('evaluations.show', $this->evaluationId);
    }

    public function calculateTotalScore()
    {
        return $this->punctuality + $this->biosafety + $this->responsibility + 
               $this->theoretical_knowledge + $this->instrumental + $this->procedure_decisions;
    }

    public function render()
    {
        return view('livewire.evaluations.update');
    }
}