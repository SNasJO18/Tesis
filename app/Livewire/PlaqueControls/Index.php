<?php

namespace App\Livewire\PlaqueControls;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\PlaqueControl;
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
        $control = PlaqueControl::findOrFail($id);
        $control->delete();
        session()->flash('message', 'Control de placa eliminado exitosamente.');
        $this->confirmingDelete = null;
    }

    public function toggleSeal($id)
    {
        $user = Auth::user();
        if (!$user || !$user->hasRole('profesor') && !$user->hasRole('super-admin')) {
            session()->flash('error', 'Solo los profesores y administradores pueden verificar registros.');
            return;
        }

        $control = PlaqueControl::findOrFail($id);
        $control->update([
            'teacher_seal' => !$control->teacher_seal,
        ]);

        session()->flash('message', $control->teacher_seal
            ? 'Control verificado exitosamente.'
            : 'Verificación removida exitosamente.');
    }

    public function render()
    {
        $query = PlaqueControl::with(['patient', 'student', 'teacher']);

        if ($this->search) {
            $search = $this->search;
            $query->where(function ($q) use ($search) {
                $q->where('control_number', 'like', "%{$search}%")
                  ->orWhere('control_date', 'like', "%{$search}%")
                  ->orWhereHas('patient', function ($q) use ($search) {
                      $q->where('dni', 'like', "%{$search}%")
                        ->orWhere('first_name', 'like', "%{$search}%")
                        ->orWhere('last_name', 'like', "%{$search}%");
                  });
            });
        }

        $controls = $query->orderBy($this->sortField, $this->sortDirection)->paginate(10);

        return view('livewire.plaque-controls.index', [
            'controls' => $controls,
        ]);
    }
}
