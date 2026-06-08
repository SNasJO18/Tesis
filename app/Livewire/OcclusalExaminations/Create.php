<?php

namespace App\Livewire\OcclusalExaminations;

use Livewire\Component;
use App\Models\OcclusalExamination;
use App\Models\Patient;

class Create extends Component
{
    public $patients = [];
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

    public function mount()
    {
        $this->patients = Patient::all();
    }

    public function save()
    {
        $this->validate();

        OcclusalExamination::create([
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

        session()->flash('message', __(':name created successfully.', ['name' => __('Occlusal Examination')]));

        return redirect()->route('occlusal-examinations.index');
    }

    public function render()
    {
        return view('livewire.occlusal-examinations.create');
    }
}