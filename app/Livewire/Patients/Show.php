<?php

namespace App\Livewire\Patients;

use Livewire\Component;
use App\Models\Patient;

class Show extends Component
{
    public $patient;

    public function mount($patient)
    {
        $this->patient = Patient::with(['student', 'teacher'])->findOrFail($patient);
    }

    public function render()
    {
        return view('livewire.patients.show');
    }
}