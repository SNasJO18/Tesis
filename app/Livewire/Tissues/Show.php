<?php

namespace App\Livewire\Tissues;

use Livewire\Component;
use App\Models\Tissue;

class Show extends Component
{
    public $tissue;

    public function mount($tissue)
    {
        $this->tissue = Tissue::with('patient')->findOrFail($tissue);
    }

    public function render()
    {
        return view('livewire.tissues.show', ['tissue' => $this->tissue]);
    }
}