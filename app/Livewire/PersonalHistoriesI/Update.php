<?php

namespace App\Livewire\PersonalHistoriesI;

use Livewire\Component;
use App\Models\PersonalHistoryI;
use App\Models\Patient;

class Update extends Component
{
    public $patients = [];
    public $personalHistoryI;
    public $patient_id;
    public $nervous = false;
    public $oral_pain = false;
    public $tooth_pain = false;
    public $tooth_sensitivity = false;
    public $bleeding_gums = false;
    public $orthopedic_or_orthodontic = false;
    public $inflammation_or_ulcer = false;
    public $surgical_treatment_or_rx = false;
    public $difficulty_chewing = false;
    public $difficulty_opening_mouth = false;
    public $jaw_clicking = false;
    public $sinusitis = false;

    protected $rules = [
        'patient_id' => 'required|exists:patients,id',
        'nervous' => 'boolean',
        'oral_pain' => 'boolean',
        'tooth_pain' => 'boolean',
        'tooth_sensitivity' => 'boolean',
        'bleeding_gums' => 'boolean',
        'orthopedic_or_orthodontic' => 'boolean',
        'inflammation_or_ulcer' => 'boolean',
        'surgical_treatment_or_rx' => 'boolean',
        'difficulty_chewing' => 'boolean',
        'difficulty_opening_mouth' => 'boolean',
        'jaw_clicking' => 'boolean',
        'sinusitis' => 'boolean',
    ];

    public function mount($personalHistoryI)
    {
        $this->patients = Patient::all();
        $personalHistory = PersonalHistoryI::findOrFail($personalHistoryI);
        $this->personalHistoryI = $personalHistory->id;
        $this->patient_id = $personalHistory->patient_id;
        $this->nervous = $personalHistory->nervous;
        $this->oral_pain = $personalHistory->oral_pain;
        $this->tooth_pain = $personalHistory->tooth_pain;
        $this->tooth_sensitivity = $personalHistory->tooth_sensitivity;
        $this->bleeding_gums = $personalHistory->bleeding_gums;
        $this->orthopedic_or_orthodontic = $personalHistory->orthopedic_or_orthodontic;
        $this->inflammation_or_ulcer = $personalHistory->inflammation_or_ulcer;
        $this->surgical_treatment_or_rx = $personalHistory->surgical_treatment_or_rx;
        $this->difficulty_chewing = $personalHistory->difficulty_chewing;
        $this->difficulty_opening_mouth = $personalHistory->difficulty_opening_mouth;
        $this->jaw_clicking = $personalHistory->jaw_clicking;
        $this->sinusitis = $personalHistory->sinusitis;
    }

    public function update()
    {
        $this->validate();

        $personalHistory = PersonalHistoryI::findOrFail($this->personalHistoryI);
        $personalHistory->update([
            'patient_id' => $this->patient_id,
            'nervous' => $this->nervous,
            'oral_pain' => $this->oral_pain,
            'tooth_pain' => $this->tooth_pain,
            'tooth_sensitivity' => $this->tooth_sensitivity,
            'bleeding_gums' => $this->bleeding_gums,
            'orthopedic_or_orthodontic' => $this->orthopedic_or_orthodontic,
            'inflammation_or_ulcer' => $this->inflammation_or_ulcer,
            'surgical_treatment_or_rx' => $this->surgical_treatment_or_rx,
            'difficulty_chewing' => $this->difficulty_chewing,
            'difficulty_opening_mouth' => $this->difficulty_opening_mouth,
            'jaw_clicking' => $this->jaw_clicking,
            'sinusitis' => $this->sinusitis,
        ]);

        session()->flash('message', __(':name updated successfully.', ['name' => __('Personal History I')]));

        return redirect()->route('personal-histories-ii.update', $this->patient_id);
    }

    public function render()
    {
        return view('livewire.personal-histories-i.update');
    }
}