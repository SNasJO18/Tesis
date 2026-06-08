<?php

namespace App\Livewire\OcclusalExaminations;

use Livewire\Component;
use App\Models\OcclusalExamination;
use App\Models\Patient;

class Update extends Component
{
    public $patients = [];
    public $occlusalExamination;
    public $midline;
    public $right_canine;
    public $left_canine;
    public $anterior_guidance;
    public $overjet_overbite;
    public $right_molar;
    public $left_molar;
    public $bite_type;
    public $profile;
    public $crowding;
    public $diastemas;
    public $patient_id;

    protected $rules = [
        'midline' => 'nullable|string|max:255',
        'right_canine' => 'nullable|string|max:255',
        'left_canine' => 'nullable|string|max:255',
        'anterior_guidance' => 'nullable|string|max:255',
        'overjet_overbite' => 'nullable|string|max:255',
        'right_molar' => 'nullable|string|max:255',
        'left_molar' => 'nullable|string|max:255',
        'bite_type' => 'nullable|string|max:255',
        'profile' => 'nullable|string|max:255',
        'crowding' => 'nullable|string|max:255',
        'diastemas' => 'nullable|string|max:255',
        'patient_id' => 'required|exists:patients,id',
    ];

    public function mount($occlusalExamination)
    {
        $this->patients = Patient::all();
        $occlusalExamination = OcclusalExamination::findOrFail($occlusalExamination);
        $this->occlusalExamination = $occlusalExamination->id;
        $this->midline = $occlusalExamination->midline;
        $this->right_canine = $occlusalExamination->right_canine;
        $this->left_canine = $occlusalExamination->left_canine;
        $this->anterior_guidance = $occlusalExamination->anterior_guidance;
        $this->overjet_overbite = $occlusalExamination->overjet_overbite;
        $this->right_molar = $occlusalExamination->right_molar;
        $this->left_molar = $occlusalExamination->left_molar;
        $this->bite_type = $occlusalExamination->bite_type;
        $this->profile = $occlusalExamination->profile;
        $this->crowding = $occlusalExamination->crowding;
        $this->diastemas = $occlusalExamination->diastemas;
        $this->patient_id = $occlusalExamination->patient_id;
    }

    public function update()
    {
        $this->validate();

        $occlusalExamination = OcclusalExamination::findOrFail($this->occlusalExamination);
        $occlusalExamination->update([
            'midline' => $this->midline,
            'right_canine' => $this->right_canine,
            'left_canine' => $this->left_canine,
            'anterior_guidance' => $this->anterior_guidance,
            'overjet_overbite' => $this->overjet_overbite,
            'right_molar' => $this->right_molar,
            'left_molar' => $this->left_molar,
            'bite_type' => $this->bite_type,
            'profile' => $this->profile,
            'crowding' => $this->crowding,
            'diastemas' => $this->diastemas,
            'patient_id' => $this->patient_id,
        ]);

        session()->flash('message', __(':name updated successfully.', ['name' => __('Occlusal Examination')]));

        
        return redirect()->route('other-records.update', $this->patient_id);

        
    }

    public function render()
    {
        return view('livewire.occlusal-examinations.update');
    }
}