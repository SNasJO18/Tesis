<?php

namespace App\Livewire\ClinicalDatas;

use Livewire\Component;
use App\Models\ClinicalData;
use App\Models\Patient;

class Create extends Component
{
    public $patients = [];
    public $reason_visit;
    public $history_present;
    public $patient_id;

    protected $rules = [
        'reason_visit' => 'required|string|max:255',
        'history_present' => 'required|string',
        'patient_id' => 'required|exists:patients,id',
    ];

    public function mount()
    {
        $this->patients = Patient::all();
    }

    public function save()
    {
        $this->validate();

        ClinicalData::create([
            'reason_visit' => $this->reason_visit,
            'history_present' => $this->history_present,
            'patient_id' => $this->patient_id,
        ]);

        session()->flash('message', __(':name created successfully.', ['name' => __('Clinical Data')]));

        return redirect()->route('clinical-datas.index');
    }

    public function render()
    {
        return view('livewire.clinical-datas.create');
    }
}