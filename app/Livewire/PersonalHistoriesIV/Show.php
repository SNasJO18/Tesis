<?php

namespace App\Livewire\PersonalHistoriesIV;

use Livewire\Component;
use App\Models\PersonalHistoryIV;

class Show extends Component
{
    public $personalHistoryIV;

    public function mount($personalHistoryIV)
    {
        $this->personalHistoryIV = PersonalHistoryIV::with('patient')->findOrFail($personalHistoryIV);
    }

    public function render()
    {
        return view('livewire.personal-histories-iv.show');
    }
}