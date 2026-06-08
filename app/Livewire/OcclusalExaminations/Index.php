<?php

namespace App\Livewire\OcclusalExaminations;

use Livewire\Component;
use App\Models\OcclusalExamination;
use App\Models\Patient;

class Index extends Component
{
    public $search = '';
    public $confirmingOcclusalExaminationDeletion = false;
    public $occlusalExaminationIdBeingDeleted;

    public function render()
    {
        $occlusalExaminations = OcclusalExamination::with('patient')
            ->whereHas('patient', function($query) {
                $query->where('first_name', 'like', '%'.$this->search.'%')
                      ->orWhere('last_name', 'like', '%'.$this->search.'%');
            })
            ->paginate(10);

        return view('livewire.occlusal-examinations.index', ['occlusalExaminations' => $occlusalExaminations]);
    }

    public function confirmOcclusalExaminationDeletion($occlusalExaminationId)
    {
        $this->confirmingOcclusalExaminationDeletion = true;
        $this->occlusalExaminationIdBeingDeleted = $occlusalExaminationId;
    }

    public function deleteOcclusalExamination()
    {
        $occlusalExamination = OcclusalExamination::findOrFail($this->occlusalExaminationIdBeingDeleted);
        $occlusalExamination->delete();
        $this->confirmingOcclusalExaminationDeletion = false;
        $this->occlusalExaminationIdBeingDeleted = null;

        session()->flash('message', __(':name deleted successfully.', ['name' => __('Occlusal Examination')]));
    }
}