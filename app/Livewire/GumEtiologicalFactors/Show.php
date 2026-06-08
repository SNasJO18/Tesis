<?php

namespace App\Livewire\GumEtiologicalFactors;

use Livewire\Component;
use App\Models\GumEtiologicalFactor;

class Show extends Component
{
    public $gumEtiologicalFactor;

    public function mount($gumEtiologicalFactor)
    {
        $this->gumEtiologicalFactor = GumEtiologicalFactor::with('patient')->findOrFail($gumEtiologicalFactor);
    }

    public function render()
    {
        return view('livewire.gum-etiological-factors.show');
    }
}