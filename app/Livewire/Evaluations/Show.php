<?php

namespace App\Livewire\Evaluations;

use Livewire\Component;
use App\Models\Evaluation;
use Illuminate\Support\Facades\Auth;

class Show extends Component
{
    public Evaluation $evaluation;
    public $activeTab = 1;
    public $dentalSurgery;
    public $isAdmin = false;
    public $isTeacher = false;

    public function mount($evaluation)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        
        $this->isAdmin = $user && $user->hasRole('super-admin');
        $this->isTeacher = $user && $user->hasRole('profesor');

        if (is_numeric($evaluation)) {
            $this->evaluation = Evaluation::with([
                'dentalSurgery.patient',
                'dentalSurgery.student',
                'dentalSurgery.teacher'
            ])->findOrFail($evaluation);
        } else {
            $this->evaluation = $evaluation->load([
                'dentalSurgery.patient',
                'dentalSurgery.student',
                'dentalSurgery.teacher'
            ]);
        }
        
        $this->dentalSurgery = $this->evaluation->dentalSurgery;
    }

    public function toggleSeal($evalNumber)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        
        // Verificar si el usuario es admin o el profesor asignado
        if (!$user->hasRole('super-admin') && $user->id != $this->dentalSurgery->teacher->id) {
            session()->flash('error', 'No tienes permisos para realizar esta acción.');
            return;
        }

        $currentState = $this->evaluation->{"teacher_seal_$evalNumber"};
        $this->evaluation->{"teacher_seal_$evalNumber"} = !$currentState;
        $this->evaluation->save();

        $message = $currentState 
            ? "Evaluación $evalNumber ahora es editable" 
            : "Evaluación $evalNumber ha sido sellada y no es editable";
        
        session()->flash('message', $message);
    }

    public function deleteEvaluation($evalNumber)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        
        // Verificar permisos
        if (!$user->hasRole('super-admin')) {
            session()->flash('error', 'No tienes permisos para realizar esta acción.');
            return;
        }

        if ($this->evaluation->{"teacher_seal_$evalNumber"}) {
            session()->flash('error', 'No se puede eliminar una evaluación sellada.');
            return;
        }

        $this->evaluation->update([
            "treatment_performed_$evalNumber" => null,
            "date_$evalNumber" => null,
            "unit_$evalNumber" => null,
            "punctuality_$evalNumber" => 0,
            "biosafety_$evalNumber" => 0,
            "responsibility_$evalNumber" => 0,
            "theoretical_knowledge_$evalNumber" => 0,
            "instrumental_$evalNumber" => 0,
            "procedure_decisions_$evalNumber" => 0,
            "total_score_$evalNumber" => 0,
            "teacher_seal_$evalNumber" => false,
        ]);

        session()->flash('message', "Evaluación $evalNumber eliminada exitosamente.");
    }

    public function render()
    {
        return view('livewire.evaluations.show', [
            'dentalSurgery' => $this->dentalSurgery,
            'evaluation' => $this->evaluation,
            'isAdmin' => $this->isAdmin,
            'isTeacher' => $this->isTeacher
        ]);
    }
}