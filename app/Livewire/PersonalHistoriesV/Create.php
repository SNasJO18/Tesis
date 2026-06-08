<?php

namespace App\Livewire\PersonalHistoriesV;

use Livewire\Component;
use App\Models\PersonalHistoryV;
use App\Models\Patient;

class Create extends Component
{
    public $patients = [];
    public $conclusions;
    public $patient_id;

    protected $rules = [
        'conclusions' => 'required|string|max:800',
        'patient_id' => 'required|exists:patients,id'
    ];

    public function mount()
    {
        $this->patients = Patient::orderBy('first_name')->get();
    }

    public function save()
    {
        $this->validate();

        PersonalHistoryV::create([
            'conclusions' => $this->conclusions,
            'patient_id' => $this->patient_id,
        ]);

        session()->flash('message', __('Historia personal V creada exitosamente.'));

        return redirect()->route('personal-histories-v.index');
    }

    public function render()
    {
        return view('livewire.personal-histories-v.create');
    }
}