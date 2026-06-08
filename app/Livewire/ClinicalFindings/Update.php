<?php

namespace App\Livewire\ClinicalFindings;

use Livewire\Component;
use App\Models\ClinicalFinding;
use App\Models\Patient;

class Update extends Component
{
    public $patients = [];
    public $clinicalFinding;
    public $blood_pressure;
    public $pulse;
    public $heart_rate;
    public $temperature;
    public $patient_id;

    protected $rules = [
        'blood_pressure' => 'string|max:255',
        'pulse' => 'string|max:255',
        'heart_rate' => 'string|max:255',
        'temperature' => 'string|max:255',
        'patient_id' => 'required|exists:patients,id',
    ];

    public function mount($clinicalFinding)
    {
        $this->patients = Patient::all();
        $clinicalFinding = ClinicalFinding::findOrFail($clinicalFinding);
        $this->clinicalFinding = $clinicalFinding->id;
        $this->blood_pressure = $clinicalFinding->blood_pressure;
        $this->pulse = $clinicalFinding->pulse;
        $this->heart_rate = $clinicalFinding->heart_rate;
        $this->temperature = $clinicalFinding->temperature;
        $this->patient_id = $clinicalFinding->patient_id;
    }

    public function update()
    {
        $this->validate();

        $clinicalFinding = ClinicalFinding::findOrFail($this->clinicalFinding);
        $clinicalFinding->update([
            'blood_pressure' => $this->blood_pressure,
            'pulse' => $this->pulse,
            'heart_rate' => $this->heart_rate,
            'temperature' => $this->temperature,
            'patient_id' => $this->patient_id,
        ]);

        session()->flash('message', __(':name updated successfully.', ['name' => __('Clinical Finding')]));


        return redirect()->route('tissues.update', $this->patient_id);


    }

    public function render()
    {
        return view('livewire.clinical-findings.update');
    }
}