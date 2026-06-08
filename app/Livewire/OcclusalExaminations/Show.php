<?php

namespace App\Livewire\OcclusalExaminations;

use Livewire\Component;
use App\Models\OcclusalExamination;

class Show extends Component
{
    public $occlusalExamination;

    public function mount($occlusalExamination)
    {
        $this->occlusalExamination = OcclusalExamination::with('patient')->findOrFail($occlusalExamination);
    }

    public function render()
    {
        return view('livewire.occlusal-examinations.show');
    }
}