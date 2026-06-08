<?php

namespace App\Livewire\PersonalHistoriesV;

use Livewire\Component;
use App\Models\PersonalHistoryV;

class Index extends Component
{
    public $search = '';
    public $confirmingHistoryDeletion = false;
    public $historyIdBeingDeleted;
    public $sortField = 'patients.first_name';
    public $sortDirection = 'asc';

    public function sortBy($field)
    {
        if ($this->sortField === $field) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortDirection = 'asc';
        }
        
        $this->sortField = $field;
    }

    public function render()
    {
        $histories = PersonalHistoryV::query()
            ->select('personal_histories_v.*')
            ->join('patients', 'personal_histories_v.patient_id', '=', 'patients.id')
            ->where(function($query) {
                $query->where('patients.first_name', 'like', '%' . $this->search . '%')
                      ->orWhere('patients.last_name', 'like', '%' . $this->search . '%')
                      ->orWhere('patients.dni', 'like', '%' . $this->search . '%')
                      ->orWhere('patients.medical_history', 'like', '%' . $this->search . '%');
            })
            ->orderBy($this->sortField, $this->sortDirection)
            ->with('patient')
            ->paginate(10);

        return view('livewire.personal-histories-v.index', ['histories' => $histories]);
    }

    public function confirmHistoryDeletion($historyId)
    {
        $this->confirmingHistoryDeletion = true;
        $this->historyIdBeingDeleted = $historyId;
    }

    public function deleteHistory()
    {
        $history = PersonalHistoryV::findOrFail($this->historyIdBeingDeleted);
        $history->delete();
        $this->confirmingHistoryDeletion = false;
        $this->historyIdBeingDeleted = null;

        session()->flash('message', __('Historia personal V eliminada exitosamente.'));
    }
}