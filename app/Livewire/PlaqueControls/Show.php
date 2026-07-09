<?php

namespace App\Livewire\PlaqueControls;

use Livewire\Component;
use App\Models\PlaqueControl;

class Show extends Component
{
    public $plaqueControl;

    public function mount($plaqueControlId)
    {
        $this->plaqueControl = PlaqueControl::with([
            'patient', 'student', 'teacher', 'teeth', 'bleedingRecords'
        ])->findOrFail($plaqueControlId);
    }

    public function render()
    {
        $teethByTooth = $this->plaqueControl->teeth->keyBy('tooth_number');
        $bleedingByTooth = $this->plaqueControl->bleedingRecords->keyBy('tooth_number');

        $permanentUpper = ['18','17','16','15','14','13','12','11','21','22','23','24','25','26','27','28'];
        $permanentLower = ['48','47','46','45','44','43','42','41','31','32','33','34','35','36','37','38'];

        $historyControls = PlaqueControl::where('patient_id', $this->plaqueControl->patient_id)
            ->orderBy('control_number', 'asc')
            ->get(['id', 'control_number', 'plaque_index', 'control_date', 'teacher_seal']);

        return view('livewire.plaque-controls.show', [
            'teethByTooth' => $teethByTooth,
            'bleedingByTooth' => $bleedingByTooth,
            'permanentUpper' => $permanentUpper,
            'permanentLower' => $permanentLower,
            'historyControls' => $historyControls,
        ]);
    }
}
