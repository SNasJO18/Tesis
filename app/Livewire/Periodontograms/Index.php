<?php

namespace App\Livewire\Periodontograms;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Periodontogram;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class Index extends Component
{
    use WithPagination;

    public $search = '';
    public $sortField = 'created_at';
    public $sortDirection = 'desc';
    public $confirmingDelete = null;

    protected $queryString = ['search'];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function sortBy($field)
    {
        if ($this->sortField === $field) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortDirection = 'asc';
        }
        $this->sortField = $field;
    }

    public function confirmDelete($id)
    {
        $this->confirmingDelete = $id;
    }

    public function cancelDelete()
    {
        $this->confirmingDelete = null;
    }

    public function delete($id)
    {
        $periodontogram = Periodontogram::findOrFail($id);
        $periodontogram->delete();
        session()->flash('message', 'Periodontodiagrama eliminado exitosamente.');
        $this->confirmingDelete = null;
    }

    public function toggleSeal($id)
    {
        $user = Auth::user();
        if (!$user || !$user->hasRole('profesor') && !$user->hasRole('super-admin')) {
            session()->flash('error', 'Solo los profesores y administradores pueden verificar registros.');
            return;
        }

        $periodontogram = Periodontogram::findOrFail($id);
        $periodontogram->update([
            'teacher_seal' => !$periodontogram->teacher_seal,
        ]);

        session()->flash('message', $periodontogram->teacher_seal
            ? 'Periodontodiagrama verificado exitosamente.'
            : 'Verificación removida exitosamente.');
    }

    public function render()
    {
        $user = Auth::user();

        $query = Periodontogram::with(['patient', 'student', 'teacher', 'measurements']);

        if ($this->search) {
            $search = $this->search;
            $query->where(function ($q) use ($search) {
                $q->where('pd_history', 'like', "%{$search}%")
                  ->orWhereHas('patient', function ($q) use ($search) {
                      $q->where('dni', 'like', "%{$search}%")
                        ->orWhere('first_name', 'like', "%{$search}%")
                        ->orWhere('last_name', 'like', "%{$search}%");
                  });
            });
        }

        $periodontograms = $query->orderBy($this->sortField, $this->sortDirection)->paginate(10);

        return view('livewire.periodontograms.index', [
            'periodontograms' => $periodontograms,
        ]);
    }
}
