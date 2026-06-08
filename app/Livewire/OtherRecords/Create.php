<?php

namespace App\Livewire\OtherRecords;

use Livewire\Component;
use App\Models\OtherRecord;
use App\Models\Patient;

class Create extends Component
{
    public $patients = [];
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

    public function mount()
    {
        $this->patients = Patient::all();
    }

    public function save()
    {
        $this->validate();

        OtherRecord::create([
            'presumptive_diagnosis' => $this->presumptive_diagnosis,
            'complementary_examinations' => $this->complementary_examinations,
            'definitive_diagnosis' => $this->definitive_diagnosis,
            'prognosis' => $this->prognosis,
            'treatment_plan' => $this->treatment_plan,
            'recommendations' => $this->recommendations,
            'conclusions' => $this->conclusions,
            'patient_id' => $this->patient_id,
        ]);

        session()->flash('message', __(':name created successfully.', ['name' => __('Other Record')]));

        return redirect()->route('other-records.index');
    }

    public function render()
    {
        return view('livewire.other-records.create');
    }
}