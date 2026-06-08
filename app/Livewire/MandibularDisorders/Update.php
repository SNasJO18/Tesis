<?php

namespace App\Livewire\MandibularDisorders;

use Livewire\Component;
use App\Models\MandibularDisorder;
use App\Models\Patient;

class Update extends Component
{
    public $patients = [];
    public $disorder;
    public $patient_id;
    public $tmj_pain;
    public $facial_pain;
    public $limitation_of_opening;
    public $tmj_noises;
    public $mandibular_deviations;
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

    public function mount($mandibularDisorder)
    {
        $this->patients = Patient::all();
        $disorder = MandibularDisorder::findOrFail($mandibularDisorder);
        $this->disorder = $disorder->id;
        $this->patient_id = $disorder->patient_id;
        $this->tmj_pain = $disorder->tmj_pain;
        $this->facial_pain = $disorder->facial_pain;
        $this->limitation_of_opening = $disorder->limitation_of_opening;
        $this->tmj_noises = $disorder->tmj_noises;
        $this->mandibular_deviations = $disorder->mandibular_deviations;
        $this->observations = $disorder->observations;
    }

    public function update()
    {
        $this->validate();

        $disorder = MandibularDisorder::findOrFail($this->disorder);
        $disorder->update([
            'patient_id' => $this->patient_id,
            'tmj_pain' => $this->tmj_pain,
            'facial_pain' => $this->facial_pain,
            'limitation_of_opening' => $this->limitation_of_opening,
            'tmj_noises' => $this->tmj_noises,
            'mandibular_deviations' => $this->mandibular_deviations,
            'observations' => $this->observations,
        ]);

        session()->flash('message', __(':name updated successfully.', ['name' => __('Mandibular Disorder')]));

        return redirect()->route('occlusal-examinations.update', $this->patient_id);

    }

    public function render()
    {
        return view('livewire.mandibular-disorders.update');
    }
}