<?php

namespace App\Livewire\Evaluations;

use Livewire\Component;
use App\Models\Evaluation;
use Livewire\WithPagination;
use Illuminate\Support\Facades\Auth;

class Index extends Component
{
    use WithPagination;

    public $search = '';
    public $confirmingEvaluationDeletion = false;
    public $evaluationIdBeingDeleted;
    public $isStudent = false;
    public $isTeacher = false;
    public $isAdmin = false;

    public function mount()
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        
        $this->isStudent = $user && $user->hasRole('estudiante');
        $this->isTeacher = $user && $user->hasRole('profesor');
        $this->isAdmin = $user && $user->hasRole('super-admin');
    }

    public function render()
    {
        $query = Evaluation::query()
            ->with(['dentalSurgery.student', 'dentalSurgery.teacher']);

        // Filtrado por rol
        if ($this->isStudent) {
            $query->whereHas('dentalSurgery', function($q) {
                $q->where('student_user_id', Auth::id());
            });
        } elseif ($this->isTeacher) {
            $query->whereHas('dentalSurgery', function($q) {
                $q->where('teacher_user_id', Auth::id());
            });
        }
        // Admin no necesita filtro

        // Búsqueda
        if ($this->search) {
            $query->where(function($q) {
                for ($i = 1; $i <= 10; $i++) {
                    $q->orWhere("treatment_performed_$i", 'like', '%'.$this->search.'%');
                }
            });
        }

        $evaluations = $query->orderBy('created_at', 'desc')->paginate(10);

        return view('livewire.evaluations.index', [
            'evaluations' => $evaluations
        ]);
    }

    public function confirmEvaluationDeletion($evaluationId)
    {
        $this->confirmingEvaluationDeletion = true;
        $this->evaluationIdBeingDeleted = $evaluationId;
    }

    public function deleteEvaluation()
    {
        if (!$this->isAdmin) {
            abort(403, 'No tienes permiso para esta acción');
        }

        $evaluation = Evaluation::findOrFail($this->evaluationIdBeingDeleted);
        $evaluation->delete();
        
        $this->confirmingEvaluationDeletion = false;
        $this->evaluationIdBeingDeleted = null;
        
        session()->flash('message', 'Evaluación eliminada exitosamente.');
    }
}