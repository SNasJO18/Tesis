<?php

namespace App\Livewire\PersonalHistoriesII;

use Livewire\Component;
use App\Models\PersonalHistoryII;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    public $search = '';
    public $confirmingDeletion = false;
    public $historyIdBeingDeleted;

    public function render()
    {
        $histories = PersonalHistoryII::whereHas('patient', function($query) {
            $query->where('first_name', 'like', '%'.$this->search.'%')
                  ->orWhere('last_name', 'like', '%'.$this->search.'%');
        })->paginate(10);

        return view('livewire.personal-histories-ii.index', ['histories' => $histories]);
    }

    public function confirmDeletion($historyId)
    {
        $this->confirmingDeletion = true;
        $this->historyIdBeingDeleted = $historyId;
    }

    public function deleteHistory()
    {
        $history = PersonalHistoryII::findOrFail($this->historyIdBeingDeleted);
        $history->delete();
        
        $this->confirmingDeletion = false;
        $this->historyIdBeingDeleted = null;
        
        session()->flash('message', __('Historia personal eliminada con éxito.'));
    }
}