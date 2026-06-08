<?php

namespace App\Livewire\FamilyHistories;

use Livewire\Component;
use App\Models\FamilyHistory;
use App\Models\Patient;

class Create extends Component
{
    public $patients = [];
    public $family_cardiovascular = false;
    public $family_hematologic = false;
    public $family_endocriner = false;
    public $family_tuberculosis = false;
    public $family_venereal = false;
    public $family_allergies = false;
    public $family_cancer = false;
    public $family_other = false;
    public $patient_id;

    protected $rules = [
        'family_cardiovascular' => 'required|boolean',
        'family_hematologic' => 'required|boolean',
        'family_endocriner' => 'required|boolean',
        'family_tuberculosis' => 'required|boolean',
        'family_venereal' => 'required|boolean',
        'family_allergies' => 'required|boolean',
        'family_cancer' => 'required|boolean',
        'family_other' => 'required|boolean',
        'patient_id' => 'required|exists:patients,id',
    ];

    public function mount()
    {
        $this->patients = Patient::all();
    }

    public function save()
    {
        $this->validate();

        FamilyHistory::create([
            'family_cardiovascular' => $this->family_cardiovascular,
            'family_hematologic' => $this->family_hematologic,
            'family_endocriner' => $this->family_endocriner,
            'family_tuberculosis' => $this->family_tuberculosis,
            'family_venereal' => $this->family_venereal,
            'family_allergies' => $this->family_allergies,
            'family_cancer' => $this->family_cancer,
            'family_other' => $this->family_other,
            'patient_id' => $this->patient_id,
        ]);

        session()->flash('message', __(':name created successfully.', ['name' => __('Family History')]));

        return redirect()->route('family-histories.index');
    }

    public function render()
    {
        return view('livewire.family-histories.create');
    }
}