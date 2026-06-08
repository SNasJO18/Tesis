<?php

namespace App\Livewire\ClinicalDatas;

use Livewire\Component;
use App\Models\ClinicalData;
use App\Models\Patient;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    public $search = '';
    public $confirmingClinicalDataDeletion = false;
    public $clinicalDataIdBeingDeleted;

    public function render()
    {
        $clinicalDatas = ClinicalData::with('patient')
            ->whereHas('patient', function($query) {
                $query->where('dni', 'like', '%' . $this->search . '%')
                      ->orWhere('medical_history', 'like', '%' . $this->search . '%');
            })
            ->orWhere('reason_visit', 'like', '%' . $this->search . '%')
            ->orWhere('history_present', 'like', '%' . $this->search . '%')
            ->paginate(10);

        return view('livewire.clinical-datas.index', ['clinicalDatas' => $clinicalDatas]);
    }

    public function confirmClinicalDataDeletion($clinicalDataId)
    {
        $this->confirmingClinicalDataDeletion = true;
        $this->clinicalDataIdBeingDeleted = $clinicalDataId;
    }

    public function deleteClinicalData()
    {
        $clinicalData = ClinicalData::findOrFail($this->clinicalDataIdBeingDeleted);
        $clinicalData->delete();
        $this->confirmingClinicalDataDeletion = false;
        $this->clinicalDataIdBeingDeleted = null;

        session()->flash('message', __(':name deleted successfully.', ['name' => __('Clinical Data')]));
    }
}