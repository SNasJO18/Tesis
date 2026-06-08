<?php

namespace App\Livewire\PersonalHistoriesII;

use Livewire\Component;
use App\Models\PersonalHistoryII;
use App\Models\Patient;

class Update extends Component
{
    public $patients = [];
    public $history;
    public $nosebleeds;
    public $severe_wounds;
    public $bleeding_long_time;
    public $last_two_years;
    public $hospitalized;
    public $under_medical_treatment;
    public $antibiotics;
    public $anticoagulants;
    public $antidepressants;
    public $steroids;
    public $aspirin;
    public $anticonvulsant;
    public $antiglycemic;
    public $bisphosphonates;
    public $others_medications;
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

    public function mount($personalHistoryII)
    {
        $this->patients = Patient::all();
        $history = PersonalHistoryII::findOrFail($personalHistoryII);
        $this->history = $history->id;
        
        $this->nosebleeds = $history->nosebleeds;
        $this->severe_wounds = $history->severe_wounds;
        $this->bleeding_long_time = $history->bleeding_long_time;
        $this->last_two_years = $history->last_two_years;
        $this->hospitalized = $history->hospitalized;
        $this->under_medical_treatment = $history->under_medical_treatment;
        $this->antibiotics = $history->antibiotics;
        $this->anticoagulants = $history->anticoagulants;
        $this->antidepressants = $history->antidepressants;
        $this->steroids = $history->steroids;
        $this->aspirin = $history->aspirin;
        $this->anticonvulsant = $history->anticonvulsant;
        $this->antiglycemic = $history->antiglycemic;
        $this->bisphosphonates = $history->bisphosphonates;
        $this->others_medications = $history->others_medications;
        $this->patient_id = $history->patient_id;
    }

    public function update()
    {
        $this->validate();

        $history = PersonalHistoryII::findOrFail($this->history);
        $history->update([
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

        session()->flash('message', __('Historia personal actualizada con éxito.'));
        
        return redirect()->route('personal-histories-iii.update', $this->patient_id);

    }

    public function render()
    {
        return view('livewire.personal-histories-ii.update');
    }
}