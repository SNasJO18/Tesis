<?php

namespace App\Livewire\FamilyHistories;

use Livewire\Component;
use App\Models\FamilyHistory;

class Index extends Component
{
    public $search = '';
    public $confirmingFamilyHistoryDeletion = false;
    public $familyHistoryIdBeingDeleted;

    public function render()
    {
        $familyHistories = FamilyHistory::whereHas('patient', function($query) {
            $query->where('first_name', 'like', '%' . $this->search . '%')
                  ->orWhere('last_name', 'like', '%' . $this->search . '%');
        })->with('patient')->paginate(10);

        return view('livewire.family-histories.index', ['familyHistories' => $familyHistories]);
    }

    public function confirmFamilyHistoryDeletion($familyHistoryId)
    {
        $this->confirmingFamilyHistoryDeletion = true;
        $this->familyHistoryIdBeingDeleted = $familyHistoryId;
    }

    public function deleteFamilyHistory()
    {
        $familyHistory = FamilyHistory::findOrFail($this->familyHistoryIdBeingDeleted);
        $familyHistory->delete();
        $this->confirmingFamilyHistoryDeletion = false;
        $this->familyHistoryIdBeingDeleted = null;

        session()->flash('message', __(':name deleted successfully.', ['name' => __('Family History')]));
    }
}