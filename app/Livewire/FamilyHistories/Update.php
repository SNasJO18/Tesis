<?php

namespace App\Livewire\FamilyHistories;

use Livewire\Component;
use App\Models\FamilyHistory;
use App\Models\Patient;

class Update extends Component
{
    public $patients = [];
    public $familyHistory;
    public $family_cardiovascular;
    public $family_hematologic;
    public $family_endocriner;
    public $family_tuberculosis;
    public $family_venereal;
    public $family_allergies;
    public $family_cancer;
    public $family_other;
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

    public function mount($familyHistory)
    {
        $this->patients = Patient::all();
        $familyHistory = FamilyHistory::findOrFail($familyHistory);
        $this->familyHistory = $familyHistory->id;
        $this->family_cardiovascular = $familyHistory->family_cardiovascular;
        $this->family_hematologic = $familyHistory->family_hematologic;
        $this->family_endocriner = $familyHistory->family_endocriner;
        $this->family_tuberculosis = $familyHistory->family_tuberculosis;
        $this->family_venereal = $familyHistory->family_venereal;
        $this->family_allergies = $familyHistory->family_allergies;
        $this->family_cancer = $familyHistory->family_cancer;
        $this->family_other = $familyHistory->family_other;
        $this->patient_id = $familyHistory->patient_id;
    }

    public function update()
    {
        $this->validate();

        $familyHistory = FamilyHistory::findOrFail($this->familyHistory);
        $familyHistory->update([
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

        session()->flash('message', __(':name updated successfully.', ['name' => __('Family History')]));

        return redirect()->route('personal-histories-i.update', $this->patient_id);
    }

    public function render()
    {
        return view('livewire.family-histories.update');
    }
}