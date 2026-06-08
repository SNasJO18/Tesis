<?php

namespace App\Livewire\ClinicalFindings;

use Livewire\Component;
use App\Models\ClinicalFinding;
use App\Models\Patient;

class Index extends Component
{
    public $search = '';
    public $confirmingClinicalFindingDeletion = false;
    public $clinicalFindingIdBeingDeleted;

    public function render()
    {
        $clinicalFindings = ClinicalFinding::with('patient')
            ->whereHas('patient', function($query) {
                $query->where('first_name', 'like', '%' . $this->search . '%')
                      ->orWhere('last_name', 'like', '%' . $this->search . '%');
            })
            ->orWhere('blood_pressure', 'like', '%' . $this->search . '%')
            ->orWhere('pulse', 'like', '%' . $this->search . '%')
            ->paginate(10);

        return view('livewire.clinical-findings.index', ['clinicalFindings' => $clinicalFindings]);
    }

    public function confirmClinicalFindingDeletion($clinicalFindingId)
    {
        $this->confirmingClinicalFindingDeletion = true;
        $this->clinicalFindingIdBeingDeleted = $clinicalFindingId;
    }

    public function deleteClinicalFinding()
    {
        $clinicalFinding = ClinicalFinding::findOrFail($this->clinicalFindingIdBeingDeleted);
        $clinicalFinding->delete();
        $this->confirmingClinicalFindingDeletion = false;
        $this->clinicalFindingIdBeingDeleted = null;

        session()->flash('message', __(':name deleted successfully.', ['name' => __('Clinical Finding')]));
    }
}