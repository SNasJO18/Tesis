<?php

namespace App\Livewire\DentalSurgeries;

use Livewire\Component;
use App\Models\DentalSurgery;
use Livewire\WithPagination;
use Illuminate\Support\Facades\Auth;

class Index extends Component
{
    use WithPagination;

    public $search = '';
    public $confirmingDentalSurgeryDeletion = false;
    public $dentalSurgeryIdBeingDeleted;
    protected $paginationTheme = 'bootstrap';

    public function render()
    {
        $query = DentalSurgery::query()
            ->where(function($q) {
                $q->where('surgeries_history', 'like', '%'.$this->search.'%')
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
        // Super admin ve todo sin filtro adicional

        $dentalSurgeries = $query->paginate(10);

        return view('livewire.dental-surgeries.index', ['dentalSurgeries' => $dentalSurgeries]);
    }

    public function confirmDentalSurgeryDeletion($dentalSurgeryId)
    {
        $this->confirmingDentalSurgeryDeletion = true;
        $this->dentalSurgeryIdBeingDeleted = $dentalSurgeryId;
    }

    public function deleteDentalSurgery()
    {
        $dentalSurgery = DentalSurgery::findOrFail($this->dentalSurgeryIdBeingDeleted);
        
        // Verificar permisos antes de eliminar
        /** @var \App\Models\User $user */
        $user = Auth::user();
        
        if (!$user->hasRole('super-admin') && 
            !($user->hasRole('profesor') && $dentalSurgery->teacher_user_id == $user->id) && 
            !($user->hasRole('estudiante') && $dentalSurgery->student_user_id == $user->id)) {
            abort(403, 'No tienes permiso para eliminar esta cirugía dental');
        }

        $dentalSurgery->delete();
        $this->confirmingDentalSurgeryDeletion = false;
        $this->dentalSurgeryIdBeingDeleted = null;

        session()->flash('message', __(':name eliminada correctamente.', ['name' => __('Cirugía Dental')]));
    }

    public function toggleTeacherSeal($dentalSurgeryId)
    {
        $dentalSurgery = DentalSurgery::findOrFail($dentalSurgeryId);
        
        // Solo profesores y super-admin pueden sellar
        /** @var \App\Models\User $user */
        $user = Auth::user();
        
        if (!$user->hasRole('super-admin') && !$user->hasRole('profesor')) {
            abort(403, 'No tienes permiso para realizar esta acción');
        }

        $dentalSurgery->update(['teacher_seal' => !$dentalSurgery->teacher_seal]);
        
        session()->flash('message', 'Sello del profesor actualizado correctamente.');
    }
}