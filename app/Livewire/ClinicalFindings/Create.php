<?php

namespace App\Livewire\ClinicalFindings;

use Livewire\Component;
use App\Models\ClinicalFinding;
use App\Models\Patient;

class Create extends Component
{
    public $patients = [];
    public $blood_pressure;
    public $pulse;
    public $heart_rate;
    public $temperature;
    public $patient_id;

    protected $rules = [
        'blood_pressure' => 'required|string|max:255',
        'pulse' => 'required|string|max:255',
        'heart_rate' => 'required|string|max:255',
        'temperature' => 'required|string|max:255',
        'patient_id' => 'required|exists:patients,id',
    ];

    public function mount()
    {
        $this->patients = Patient::all();
    }

    public function save()
    {
        $this->validate();

        ClinicalFinding::create([
            'blood_pressure' => $this->blood_pressure,
            'pulse' => $this->pulse,
            'heart_rate' => $this->heart_rate,
            'temperature' => $this->temperature,
            'patient_id' => $this->patient_id,
        ]);

        session()->flash('message', __(':name created successfully.', ['name' => __('Clinical Finding')]));

        return redirect()->route('clinical-findings.index');
    }

    public function render()
    {
        return view('livewire.clinical-findings.create');
    }
}