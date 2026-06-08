<?php

namespace App\Livewire\Patients;

use Livewire\Component;
use App\Models\Patient;
use Livewire\WithPagination;
use Illuminate\Support\Facades\Auth;

class Index extends Component
{
    use WithPagination;
    
    public $search = '';
    public $confirmingPatientDeletion = false;
    public $patientIdBeingDeleted;
    protected $paginationTheme = 'bootstrap';

    public function render()
    {
        $query = Patient::query()
            ->where(function($q) {
                $q->where('first_name', 'like', '%'.$this->search.'%')
                  ->orWhere('last_name', 'like', '%'.$this->search.'%')
                  ->orWhere('dni', 'like', '%'.$this->search.'%')
                  ->orWhere('medical_history', 'like', '%'.$this->search.'%')
                  ->orWhereHas('student', function($query) {
                      $query->where('name', 'like', '%'.$this->search.'%')
                            ->orWhere('last_name', 'like', '%'.$this->search.'%')
                            ->orWhere('dni', 'like', '%'.$this->search.'%');
                  });
            })
            ->with(['student', 'teacher']);

        // Filtrado por rol
                         /** @var \App\Models\User $user */
        $user = Auth::user();
        
        if ($user->hasRole('profesor')) {
            $query->where('teacher_user_id', $user->id);
        } elseif ($user->hasRole('estudiante')) {
            $query->where('student_user_id', $user->id);
        }
        // Super admin ve todo sin filtro adicional

        $patients = $query->orderBy('created_at', 'desc')->paginate(10);

        return view('livewire.patients.index', ['patients' => $patients]);
    }

    public function toggleTeacherSeal($patientId)
    {
        $patient = Patient::findOrFail($patientId);
        
        // Solo profesores y super-admin pueden sellar
                         /** @var \App\Models\User $user */
        $user = Auth::user();
        
        if (!$user->hasRole('super-admin') && !$user->hasRole('profesor')) {
            abort(403, 'No tienes permiso para realizar esta acción');
        }

        $patient->update(['teacher_seal' => !$patient->teacher_seal]);
        
        session()->flash('message', 'Sello del profesor actualizado correctamente.');
    }

    public function confirmPatientDeletion($patientId)
    {
        $this->confirmingPatientDeletion = true;
        $this->patientIdBeingDeleted = $patientId;
    }

    public function deletePatient()
    {
        $patient = Patient::findOrFail($this->patientIdBeingDeleted);
        
        // Verificar permisos antes de eliminar
                         /** @var \App\Models\User $user */
        $user = Auth::user();

        
        if (!$user->hasRole('super-admin') && 
            !($user->hasRole('profesor') && $patient->teacher_user_id == $user->id) && 
            !($user->hasRole('estudiante') && $patient->student_user_id == $user->id)) {
            abort(403, 'No tienes permiso para eliminar este paciente');
        }

        $patient->delete();
        $this->confirmingPatientDeletion = false;
        $this->patientIdBeingDeleted = null;

        session()->flash('message', 'Paciente eliminado exitosamente.');
    }
}