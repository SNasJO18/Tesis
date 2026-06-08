<?php

namespace App\Livewire\ClinicalDatas;

use Livewire\Component;
use App\Models\ClinicalData;
use App\Models\Patient;

class Update extends Component
{
    public $patients = [];
    public $clinicalData;
    public $reason_visit;
    public $history_present;
    public $patient_id;

    protected $rules = [
        'reason_visit' => 'required|string|max:255',
        'history_present' => 'required|string|max:255',
        'patient_id' => 'required|exists:patients,id',
    ];

    public function mount($clinicalData)
    {
        $this->patients = Patient::all();
        $clinicalData = ClinicalData::findOrFail($clinicalData);
        $this->clinicalData = $clinicalData->id;
        $this->reason_visit = $clinicalData->reason_visit;
        $this->history_present = $clinicalData->history_present;
        $this->patient_id = $clinicalData->patient_id;
    }

    public function update()
    {
        $this->validate();

        $clinicalData = ClinicalData::findOrFail($this->clinicalData);
        $clinicalData->update([
            'reason_visit' => $this->reason_visit,
            'history_present' => $this->history_present,
            'patient_id' => $this->patient_id,
        ]);

        session()->flash('message', __(':name updated successfully.', ['name' => __('Clinical Data')]));

        return redirect()->route('clinical-datas.index');
    }

    public function render()
    {
        return view('livewire.clinical-datas.update');
    }
}