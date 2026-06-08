<?php

namespace App\Livewire\Evolutions;

use Livewire\Component;
use App\Models\Evolution;
use Livewire\WithPagination;
use Illuminate\Support\Facades\Auth;

class Index extends Component
{
    use WithPagination;

    public $search = '';
    public $confirmingEvolutionDeletion = false;
    public $evolutionIdBeingDeleted;
    protected $paginationTheme = 'bootstrap';

    public function render()
    {
        $query = Evolution::query()
            ->where(function($q) {
                $q->where('evolution_text', 'like', '%'.$this->search.'%')
                  ->orWhereHas('dentalSurgery', function($query) {
                      $query->whereHas('patient', function($q) {
                          $q->where('first_name', 'like', '%'.$this->search.'%')
                            ->orWhere('last_name', 'like', '%'.$this->search.'%');
                      });
                  });
            })
            ->with(['dentalSurgery.patient', 'dentalSurgery.student', 'dentalSurgery.teacher']);

        $evolutions = $query->paginate(10);

        return view('livewire.evolutions.index', ['evolutions' => $evolutions]);
    }

    public function confirmEvolutionDeletion($evolutionId)
    {
        $this->confirmingEvolutionDeletion = true;
        $this->evolutionIdBeingDeleted = $evolutionId;
    }

    public function deleteEvolution()
    {
        $evolution = Evolution::findOrFail($this->evolutionIdBeingDeleted);
        $evolution->delete();
        
        $this->confirmingEvolutionDeletion = false;
        $this->evolutionIdBeingDeleted = null;

        session()->flash('message', __('Evolución eliminada correctamente.'));
    }
}