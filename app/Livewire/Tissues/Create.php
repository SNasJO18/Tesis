<?php

namespace App\Livewire\Tissues;

use Livewire\Component;
use App\Models\Tissue;
use App\Models\Patient;

class Create extends Component
{
    public $face, $neck, $lymph_node, $skin, $facial_symmetry, $lips, $cheeks, $tongue, $palate, $floor_mouth, $oropharynx, $gum, $other_soft_tissue;
    public $fracture, $calcified_ps, $size_alteration, $position, $shape, $number;
    public $patient_id;
    public $patients = [];

    protected $rules = [
        'face' => 'nullable|string|max:255',
        'neck' => 'nullable|string|max:255',
        'lymph_node' => 'nullable|string|max:255',
        'skin' => 'nullable|string|max:255',
        'facial_symmetry' => 'nullable|string|max:255',
        'lips' => 'nullable|string|max:255',
        'cheeks' => 'nullable|string|max:255',
        'tongue' => 'nullable|string|max:255',
        'palate' => 'nullable|string|max:255',
        'floor_mouth' => 'nullable|string|max:255',
        'oropharynx' => 'nullable|string|max:255',
        'gum' => 'nullable|string|max:255',
        'other_soft_tissue' => 'nullable|string|max:255',
        'fracture' => 'nullable|string|max:255',
        'calcified_ps' => 'nullable|string|max:255',
        'size_alteration' => 'nullable|string|max:255',
        'position' => 'nullable|string|max:255',
        'shape' => 'nullable|string|max:255',
        'number' => 'nullable|string|max:255',
        'patient_id' => 'required|exists:patients,id',
    ];

    public function mount()
    {
        $this->patients = Patient::all();
    }

    public function save()
    {
        $this->validate();

        Tissue::create([
            'face' => $this->face,
            'neck' => $this->neck,
            'lymph_node' => $this->lymph_node,
            'skin' => $this->skin,
            'facial_symmetry' => $this->facial_symmetry,
            'lips' => $this->lips,
            'cheeks' => $this->cheeks,
            'tongue' => $this->tongue,
            'palate' => $this->palate,
            'floor_mouth' => $this->floor_mouth,
            'oropharynx' => $this->oropharynx,
            'gum' => $this->gum,
            'other_soft_tissue' => $this->other_soft_tissue,
            'fracture' => $this->fracture,
            'calcified_ps' => $this->calcified_ps,
            'size_alteration' => $this->size_alteration,
            'position' => $this->position,
            'shape' => $this->shape,
            'number' => $this->number,
            'patient_id' => $this->patient_id,
        ]);

        session()->flash('message', __(':name created successfully.', ['name' => __('Tissue')]));

        return redirect()->route('tissues.index');
    }

    public function render()
    {
        return view('livewire.tissues.create');
    }
}