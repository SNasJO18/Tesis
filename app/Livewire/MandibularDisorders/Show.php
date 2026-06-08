<?php

namespace App\Livewire\MandibularDisorders;

use Livewire\Component;
use App\Models\MandibularDisorder;

class Show extends Component
{
    public $disorder;

    public function mount($mandibularDisorder)
    {
        $this->disorder = MandibularDisorder::with('patient')->findOrFail($mandibularDisorder);
    }

    public function render()
    {
        return view('livewire.mandibular-disorders.show');
    }
}