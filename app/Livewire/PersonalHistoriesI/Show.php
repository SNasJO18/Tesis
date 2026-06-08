<?php

namespace App\Livewire\PersonalHistoriesI;

use Livewire\Component;
use App\Models\PersonalHistoryI;

class Show extends Component
{
    public $personalHistoryI;

    public function mount($personalHistoryI)
    {
        $this->personalHistoryI = PersonalHistoryI::with('patient')->findOrFail($personalHistoryI);
    }

    public function render()
    {
        return view('livewire.personal-histories-i.show', ['personalHistory' => $this->personalHistoryI]);
    }
}