<?php

namespace App\Livewire\Triages;

use Livewire\Component;
use App\Models\Triage;
use Livewire\WithPagination;
use Illuminate\Support\Facades\Auth;

class Index extends Component
{
    use WithPagination;

    public $search = '';
    public $confirmingTriageDeletion = false;
    public $triageIdBeingDeleted;
    protected $paginationTheme = 'bootstrap';

    public function render()
    {
        $query = Triage::query()
            ->where(function($q) {
                $q->where('triage_history', 'like', '%'.$this->search.'%')
                  ->orWhereHas('patient', function($query) {
                      $query->where('first_name', 'like', '%'.$this->search.'%')
                            ->orWhere('last_name', 'like', '%'.$this->search.'%');
                  });
            })
            ->with(['patient', 'student', 'teacher']);

        // Filtrado por rol
        /** @var \App\Models\User $user */
        $user = Auth::user();
        
        if ($user->hasRole('profesor')) {
            $query->where('teacher_user_id', $user->id);
        } elseif ($user->hasRole('estudiante')) {
            $query->where('student_user_id', $user->id);
        }

        $triages = $query->paginate(10);

        return view('livewire.triages.index', ['triages' => $triages]);
    }

    public function confirmTriageDeletion($triageId)
    {
        $this->confirmingTriageDeletion = true;
        $this->triageIdBeingDeleted = $triageId;
    }

    public function deleteTriage()
    {
        $triage = Triage::findOrFail($this->triageIdBeingDeleted);
        
        // Verificar permisos antes de eliminar
         /** @var \App\Models\User $user */
        $user = Auth::user();
        
        if (!$user->hasRole('super-admin') && 
            !($user->hasRole('profesor') && $triage->teacher_user_id == $user->id) && 
            !($user->hasRole('estudiante') && $triage->student_user_id == $user->id)) {
            abort(403, 'No tienes permiso para eliminar este triaje');
        }

        $triage->delete();
        $this->confirmingTriageDeletion = false;
        $this->triageIdBeingDeleted = null;

        session()->flash('message', __('Triaje eliminado correctamente.'));
    }

    public function toggleTeacherSeal($triageId)
    {
        $triage = Triage::findOrFail($triageId);
        
        // Solo profesores y super-admin pueden sellar
        /** @var \App\Models\User $user */
        $user = Auth::user();
        
        if (!$user->hasRole('super-admin') && !$user->hasRole('profesor')) {
            abort(403, 'No tienes permiso para realizar esta acción');
        }

        $triage->update(['teacher_seal' => !$triage->teacher_seal]);
        
        session()->flash('message', 'Sello del profesor actualizado correctamente.');
    }
}