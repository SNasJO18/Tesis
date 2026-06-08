<?php

namespace App\Livewire\GumEtiologicalFactors;

use Livewire\Component;
use App\Models\GumEtiologicalFactor;
use App\Models\Patient;

class Index extends Component
{
    public $search = '';
    public $confirmingGumEtiologicalFactorDeletion = false;
    public $gumEtiologicalFactorIdBeingDeleted;

    public function render()
    {
        $gumEtiologicalFactors = GumEtiologicalFactor::with('patient')
            ->whereHas('patient', function($query) {
                $query->where('first_name', 'like', '%'.$this->search.'%')
                      ->orWhere('last_name', 'like', '%'.$this->search.'%');
            })
            ->paginate(10);

        return view('livewire.gum-etiological-factors.index', ['gumEtiologicalFactors' => $gumEtiologicalFactors]);
    }

    public function confirmGumEtiologicalFactorDeletion($gumEtiologicalFactorId)
    {
        $this->confirmingGumEtiologicalFactorDeletion = true;
        $this->gumEtiologicalFactorIdBeingDeleted = $gumEtiologicalFactorId;
    }

    public function deleteGumEtiologicalFactor()
    {
        $gumEtiologicalFactor = GumEtiologicalFactor::findOrFail($this->gumEtiologicalFactorIdBeingDeleted);
        $gumEtiologicalFactor->delete();
        $this->confirmingGumEtiologicalFactorDeletion = false;
        $this->gumEtiologicalFactorIdBeingDeleted = null;

        session()->flash('message', __(':name deleted successfully.', ['name' => __('Gum Etiological Factor')]));
    }
}