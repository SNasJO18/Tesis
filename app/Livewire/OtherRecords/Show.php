<?php

namespace App\Livewire\OtherRecords;

use Livewire\Component;
use App\Models\OtherRecord;

class Show extends Component
{
    public $otherRecord;

    public function mount($otherRecord)
    {
        $this->otherRecord = OtherRecord::with('patient')->findOrFail($otherRecord);
    }

    public function render()
    {
        return view('livewire.other-records.show', ['otherRecord' => $this->otherRecord]);
    }
}