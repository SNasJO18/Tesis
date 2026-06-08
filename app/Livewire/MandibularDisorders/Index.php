<?php

namespace App\Livewire\MandibularDisorders;

use Livewire\Component;
use App\Models\MandibularDisorder;
use App\Models\Patient;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    public $search = '';
    public $confirmingDisorderDeletion = false;
    public $disorderIdBeingDeleted;

    public function render()
    {
        $disorders = MandibularDisorder::with('patient')
            ->whereHas('patient', function($query) {
                $query->where('first_name', 'like', '%'.$this->search.'%')
                      ->orWhere('last_name', 'like', '%'.$this->search.'%');
            })
            ->paginate(10);

        return view('livewire.mandibular-disorders.index', ['disorders' => $disorders]);
    }

    public function confirmDisorderDeletion($disorderId)
    {
        $this->confirmingDisorderDeletion = true;
        $this->disorderIdBeingDeleted = $disorderId;
    }

    public function deleteDisorder()
    {
        $disorder = MandibularDisorder::findOrFail($this->disorderIdBeingDeleted);
        $disorder->delete();
        $this->confirmingDisorderDeletion = false;
        $this->disorderIdBeingDeleted = null;

        session()->flash('message', __(':name deleted successfully.', ['name' => __('Mandibular Disorder')]));
    }
}