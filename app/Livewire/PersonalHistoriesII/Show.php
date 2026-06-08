<?php
namespace App\Livewire\PersonalHistoriesII;

use Livewire\Component;
use App\Models\PersonalHistoryII;

class Show extends Component
{
    public $history;

    public function mount($personalHistoryII)
    {
        $this->history = PersonalHistoryII::with('patient')->findOrFail($personalHistoryII);
    }

    public function render()
    {
        return view('livewire.personal-histories-ii.show');
    }
}