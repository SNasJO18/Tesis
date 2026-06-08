<?php

namespace App\Livewire\PersonalHistoriesII;

use Livewire\Component;
use App\Models\PersonalHistoryII;
use App\Models\Patient;

class Create extends Component
{
    public $patients = [];
    public $nosebleeds = false;
    public $severe_wounds = false;
    public $bleeding_long_time = false;
    public $last_two_years = false;
    public $hospitalized = false;
    public $under_medical_treatment = false;
    public $antibiotics = false;
    public $anticoagulants = false;
    public $antidepressants = false;
    public $steroids = false;
    public $aspirin = false;
    public $anticonvulsant = false;
    public $antiglycemic = false;
    public $bisphosphonates = false;
    public $others_medications = false;
    public $patient_id;

    protected $rules = [
        'nosebleeds' => 'boolean',
        'severe_wounds' => 'boolean',
        'bleeding_long_time' => 'boolean',
        'last_two_years' => 'boolean',
        'hospitalized' => 'boolean',
        'under_medical_treatment' => 'boolean',
        'antibiotics' => 'boolean',
        'anticoagulants' => 'boolean',
        'antidepressants' => 'boolean',
        'steroids' => 'boolean',
        'aspirin' => 'boolean',
        'anticonvulsant' => 'boolean',
        'antiglycemic' => 'boolean',
        'bisphosphonates' => 'boolean',
        'others_medications' => 'boolean',
        'patient_id' => 'required|exists:patients,id',
    ];

    public function mount()
    {
        $this->patients = Patient::all();
    }

    public function save()
    {
        $this->validate();

        PersonalHistoryII::create([
            'nosebleeds' => $this->nosebleeds,
            'severe_wounds' => $this->severe_wounds,
            'bleeding_long_time' => $this->bleeding_long_time,
            'last_two_years' => $this->last_two_years,
            'hospitalized' => $this->hospitalized,
            'under_medical_treatment' => $this->under_medical_treatment,
            'antibiotics' => $this->antibiotics,
            'anticoagulants' => $this->anticoagulants,
            'antidepressants' => $this->antidepressants,
            'steroids' => $this->steroids,
            'aspirin' => $this->aspirin,
            'anticonvulsant' => $this->anticonvulsant,
            'antiglycemic' => $this->antiglycemic,
            'bisphosphonates' => $this->bisphosphonates,
            'others_medications' => $this->others_medications,
            'patient_id' => $this->patient_id,
        ]);

        session()->flash('message', __('Historia personal creada con éxito.'));

        return redirect()->route('personal-histories-ii.index');
    }

    public function render()
    {
        return view('livewire.personal-histories-ii.create');
    }
}