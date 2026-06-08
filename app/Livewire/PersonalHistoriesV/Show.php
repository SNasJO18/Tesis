<?php

namespace App\Livewire\PersonalHistoriesV;

use Livewire\Component;
use App\Models\PersonalHistoryV;

class Show extends Component
{
    public $history;

    public function mount($personalHistoryV)
    {
        $this->history = PersonalHistoryV::with('patient')->findOrFail($personalHistoryV);
    }

    public function render()
    {
        return view('livewire.personal-histories-v.show');
    }
}