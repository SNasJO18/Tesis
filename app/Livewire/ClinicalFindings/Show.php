<?php

namespace App\Livewire\ClinicalFindings;

use Livewire\Component;
use App\Models\ClinicalFinding;

class Show extends Component
{
    public $clinicalFinding;

    public function mount($clinicalFinding)
    {
        $this->clinicalFinding = ClinicalFinding::with('patient')->findOrFail($clinicalFinding);
    }

    public function render()
    {
        return view('livewire.clinical-findings.show', ['clinicalFinding' => $this->clinicalFinding]);
    }
}