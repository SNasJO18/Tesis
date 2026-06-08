<?php

namespace App\Livewire\PersonalHistoriesIII;

use Livewire\Component;
use App\Models\PersonalHistoryIII;

class Show extends Component
{
    public $history;

    public function mount($personalHistoryIII)
    {
        $this->history = PersonalHistoryIII::with('patient')->findOrFail($personalHistoryIII);
    }

    public function render()
    {
        return view('livewire.personal-histories-iii.show');
    }
}