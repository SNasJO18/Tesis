<?php

namespace App\Livewire\PersonalHistoriesI;

use Livewire\Component;
use App\Models\PersonalHistoryI;
use App\Models\Patient;

class Create extends Component
{
    public $patients = [];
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

    public function mount()
    {
        $this->patients = Patient::all();
    }

    public function save()
    {
        $this->validate();

        PersonalHistoryI::create([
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

        session()->flash('message', __(':name created successfully.', ['name' => __('Personal History I')]));

        return redirect()->route('personal-histories-i.index');
    }

    public function render()
    {
        return view('livewire.personal-histories-i.create');
    }
}