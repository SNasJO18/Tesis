<?php

namespace App\Livewire\PersonalHistoriesIV;

use Livewire\Component;
use App\Models\PersonalHistoryIV;
use App\Models\Patient;

class Index extends Component
{
    public $search = '';
    public $confirmingPersonalHistoryIVDeletion = false;
    public $personalHistoryIVIdBeingDeleted;

    public function render()
    {
        $personalHistoriesIV = PersonalHistoryIV::with('patient')
            ->whereHas('patient', function($query) {
                $query->where('first_name', 'like', '%'.$this->search.'%')
                      ->orWhere('last_name', 'like', '%'.$this->search.'%');
            })
            ->paginate(10);

        return view('livewire.personal-histories-iv.index', ['personalHistoriesIV' => $personalHistoriesIV]);
    }

    public function confirmPersonalHistoryIVDeletion($personalHistoryIVId)
    {
        $this->confirmingPersonalHistoryIVDeletion = true;
        $this->personalHistoryIVIdBeingDeleted = $personalHistoryIVId;
    }

    public function deletePersonalHistoryIV()
    {
        $personalHistoryIV = PersonalHistoryIV::findOrFail($this->personalHistoryIVIdBeingDeleted);
        $personalHistoryIV->delete();
        $this->confirmingPersonalHistoryIVDeletion = false;
        $this->personalHistoryIVIdBeingDeleted = null;

        session()->flash('message', __(':name deleted successfully.', ['name' => __('Personal History IV')]));
    }
}