<?php

namespace App\Livewire\PersonalHistoriesI;

use Livewire\Component;
use App\Models\PersonalHistoryI;
use App\Models\Patient;

class Index extends Component
{
    public $search = '';
    public $confirmingPersonalHistoryDeletion = false;
    public $personalHistoryIdBeingDeleted;

    public function render()
    {
        $personalHistories = PersonalHistoryI::with('patient')
            ->whereHas('patient', function($query) {
                $query->where('first_name', 'like', '%'.$this->search.'%')
                      ->orWhere('last_name', 'like', '%'.$this->search.'%');
            })
            ->paginate(10);

        return view('livewire.personal-histories-i.index', ['personalHistories' => $personalHistories]);
    }

    public function confirmPersonalHistoryDeletion($personalHistoryId)
    {
        $this->confirmingPersonalHistoryDeletion = true;
        $this->personalHistoryIdBeingDeleted = $personalHistoryId;
    }

    public function deletePersonalHistory()
    {
        $personalHistory = PersonalHistoryI::findOrFail($this->personalHistoryIdBeingDeleted);
        $personalHistory->delete();
        $this->confirmingPersonalHistoryDeletion = false;
        $this->personalHistoryIdBeingDeleted = null;

        session()->flash('message', __(':name deleted successfully.', ['name' => __('Personal History I')]));
    }
}