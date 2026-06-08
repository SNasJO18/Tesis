<?php

namespace App\Livewire\GumEtiologicalFactors;

use Livewire\Component;
use App\Models\GumEtiologicalFactor;
use App\Models\Patient;

class Create extends Component
{
    public $patients = [];
    public $color_alteration;
    public $consistency;
    public $size;
    public $appearance;
    public $bleeding;
    public $exudate;
    public $pathological_pockets;
    public $habits;
    public $plaque;
    public $calculus;
    public $sialometry;
    public $defective_restorations;
    public $patient_id;

    protected $rules = [
        'color_alteration' => 'nullable|string|max:255',
        'consistency' => 'nullable|string|max:255',
        'size' => 'nullable|string|max:255',
        'appearance' => 'nullable|string|max:255',
        'bleeding' => 'nullable|string|max:255',
        'exudate' => 'nullable|string|max:255',
        'pathological_pockets' => 'nullable|string|max:255',
        'habits' => 'nullable|string|max:255',
        'plaque' => 'nullable|string|max:255',
        'calculus' => 'nullable|string|max:255',
        'sialometry' => 'nullable|string|max:255',
        'defective_restorations' => 'nullable|string|max:255',
        'patient_id' => 'required|exists:patients,id',
    ];

    public function mount()
    {
        $this->patients = Patient::all();
    }

    public function save()
    {
        $this->validate();

        GumEtiologicalFactor::create([
            'color_alteration' => $this->color_alteration,
            'consistency' => $this->consistency,
            'size' => $this->size,
            'appearance' => $this->appearance,
            'bleeding' => $this->bleeding,
            'exudate' => $this->exudate,
            'pathological_pockets' => $this->pathological_pockets,
            'habits' => $this->habits,
            'plaque' => $this->plaque,
            'calculus' => $this->calculus,
            'sialometry' => $this->sialometry,
            'defective_restorations' => $this->defective_restorations,
            'patient_id' => $this->patient_id,
        ]);

        session()->flash('message', __(':name created successfully.', ['name' => __('Gum Etiological Factor')]));

        return redirect()->route('gum-etiological-factors.index');
    }

    public function render()
    {
        return view('livewire.gum-etiological-factors.create');
    }
}