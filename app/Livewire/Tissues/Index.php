<?php

namespace App\Livewire\Tissues;

use Livewire\Component;
use App\Models\Tissue;
use App\Models\Patient;

class Index extends Component
{
    public $search = '';
    public $confirmingTissueDeletion = false;
    public $tissueIdBeingDeleted;

    public function render()
    {
        $tissues = Tissue::with('patient')
            ->whereHas('patient', function($query) {
                $query->where('first_name', 'like', '%' . $this->search . '%')
                      ->orWhere('last_name', 'like', '%' . $this->search . '%');
            })
            ->orWhere('face', 'like', '%' . $this->search . '%')
            ->orWhere('neck', 'like', '%' . $this->search . '%')
            ->paginate(10);

        return view('livewire.tissues.index', ['tissues' => $tissues]);
    }

    public function confirmTissueDeletion($tissueId)
    {
        $this->confirmingTissueDeletion = true;
        $this->tissueIdBeingDeleted = $tissueId;
    }

    public function deleteTissue()
    {
        $tissue = Tissue::findOrFail($this->tissueIdBeingDeleted);
        $tissue->delete();
        $this->confirmingTissueDeletion = false;
        $this->tissueIdBeingDeleted = null;

        session()->flash('message', __(':name deleted successfully.', ['name' => __('Tissue')]));
    }
}