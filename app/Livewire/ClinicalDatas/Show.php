<?php

namespace App\Livewire\ClinicalDatas;

use Livewire\Component;
use App\Models\ClinicalData;

class Show extends Component
{
    public $clinicalData;

    public function mount($clinicalData)
    {
        $this->clinicalData = ClinicalData::with('patient')->findOrFail($clinicalData);
    }

    public function render()
    {
        return view('livewire.clinical-datas.show', ['clinicalData' => $this->clinicalData]);
    }
}