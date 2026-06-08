<?php

namespace App\Livewire\MandibularDisorders;

use Livewire\Component;
use App\Models\MandibularDisorder;
use App\Models\Patient;

class Create extends Component
{
    public $patients = [];
    public $patient_id;
    public $tmj_pain = false;
    public $facial_pain = false;
    public $limitation_of_opening = false;
    public $tmj_noises = false;
    public $mandibular_deviations = false;
    public $observations;

    protected $rules = [
        'patient_id' => 'required|exists:patients,id',
        'tmj_pain' => 'boolean',
        'facial_pain' => 'boolean',
        'limitation_of_opening' => 'boolean',
        'tmj_noises' => 'boolean',
        'mandibular_deviations' => 'boolean',
        'observations' => 'nullable|string',
    ];

    public function mount()
    {
        $this->patients = Patient::all();
    }

    public function save()
    {
        $this->validate();

        MandibularDisorder::create([
            'patient_id' => $this->patient_id,
            'tmj_pain' => $this->tmj_pain,
            'facial_pain' => $this->facial_pain,
            'limitation_of_opening' => $this->limitation_of_opening,
            'tmj_noises' => $this->tmj_noises,
            'mandibular_deviations' => $this->mandibular_deviations,
            'observations' => $this->observations,
        ]);

        session()->flash('message', __(':name created successfully.', ['name' => __('Mandibular Disorder')]));

        return redirect()->route('mandibular-disorders.index');
    }

    public function render()
    {
        return view('livewire.mandibular-disorders.create');
    }
}