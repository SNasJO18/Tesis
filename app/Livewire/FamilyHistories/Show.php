<?php

namespace App\Livewire\FamilyHistories;

use Livewire\Component;
use App\Models\FamilyHistory;

class Show extends Component
{
    public $familyHistory;

    public function mount($familyHistory)
    {
        $this->familyHistory = FamilyHistory::with('patient')->findOrFail($familyHistory);
    }

    public function render()
    {
        return view('livewire.family-histories.show', ['familyHistory' => $this->familyHistory]);
    }
}