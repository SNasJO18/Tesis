<?php

namespace App\Livewire\OtherRecords;

use Livewire\Component;
use App\Models\OtherRecord;
use App\Models\Patient;

class Update extends Component
{
    public $patients = [];
    public $otherRecord;
    public $presumptive_diagnosis;
    public $complementary_examinations;
    public $definitive_diagnosis;
    public $prognosis;
    public $treatment_plan;
    public $recommendations;
    public $conclusions;
    public $patient_id;

    protected $rules = [
        'presumptive_diagnosis' => 'nullable|string',
        'complementary_examinations' => 'nullable|string',
        'definitive_diagnosis' => 'nullable|string',
        'prognosis' => 'nullable|string',
        'treatment_plan' => 'nullable|string',
        'recommendations' => 'nullable|string',
        'conclusions' => 'nullable|string',
        'patient_id' => 'required|exists:patients,id',
    ];

    public function mount($otherRecord)
    {
        $this->patients = Patient::all();
        $otherRecord = OtherRecord::findOrFail($otherRecord);
        $this->otherRecord = $otherRecord->id;
        $this->presumptive_diagnosis = $otherRecord->presumptive_diagnosis;
        $this->complementary_examinations = $otherRecord->complementary_examinations;
        $this->definitive_diagnosis = $otherRecord->definitive_diagnosis;
        $this->prognosis = $otherRecord->prognosis;
        $this->treatment_plan = $otherRecord->treatment_plan;
        $this->recommendations = $otherRecord->recommendations;
        $this->conclusions = $otherRecord->conclusions;
        $this->patient_id = $otherRecord->patient_id;
    }

    public function update()
    {
        $this->validate();

        $otherRecord = OtherRecord::findOrFail($this->otherRecord);
        $otherRecord->update([
            'presumptive_diagnosis' => $this->presumptive_diagnosis,
            'complementary_examinations' => $this->complementary_examinations,
            'definitive_diagnosis' => $this->definitive_diagnosis,
            'prognosis' => $this->prognosis,
            'treatment_plan' => $this->treatment_plan,
            'recommendations' => $this->recommendations,
            'conclusions' => $this->conclusions,
            'patient_id' => $this->patient_id,
        ]);


        session()->flash('message', __(':name created successfully.', ['name' => __('Patient')]));

        return redirect()->route('patients.index');

    }

    public function render()
    {
        return view('livewire.other-records.update');
    }
}