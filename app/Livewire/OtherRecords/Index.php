<?php

namespace App\Livewire\OtherRecords;

use Livewire\Component;
use App\Models\OtherRecord;
use App\Models\Patient;

class Index extends Component
{
    public $search = '';
    public $confirmingOtherRecordDeletion = false;
    public $otherRecordIdBeingDeleted;

    public function render()
    {
        $otherRecords = OtherRecord::with('patient')
            ->whereHas('patient', function($query) {
                $query->where('first_name', 'like', '%'.$this->search.'%')
                      ->orWhere('last_name', 'like', '%'.$this->search.'%');
            })
            ->orWhere('presumptive_diagnosis', 'like', '%'.$this->search.'%')
            ->orWhere('definitive_diagnosis', 'like', '%'.$this->search.'%')
            ->paginate(10);

        return view('livewire.other-records.index', ['otherRecords' => $otherRecords]);
    }

    public function confirmOtherRecordDeletion($otherRecordId)
    {
        $this->confirmingOtherRecordDeletion = true;
        $this->otherRecordIdBeingDeleted = $otherRecordId;
    }

    public function deleteOtherRecord()
    {
        $otherRecord = OtherRecord::findOrFail($this->otherRecordIdBeingDeleted);
        $otherRecord->delete();
        $this->confirmingOtherRecordDeletion = false;
        $this->otherRecordIdBeingDeleted = null;

        session()->flash('message', __(':name deleted successfully.', ['name' => __('Other Record')]));
    }
}