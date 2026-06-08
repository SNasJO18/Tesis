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

        if ($this->plaqueControl->plaque_index !== null && $this->plaqueControl->plaque_index <= 100) {
            $totalTeethWithPlaque = $this->plaqueControl->teeth->sum(function ($tooth) {
                return ($tooth->mesial ? 1 : 0) + ($tooth->distal ? 1 : 0) + ($tooth->vestibular ? 1 : 0) + ($tooth->lingual_palatal ? 1 : 0);
            });

            $this->plaqueControl->total_surfaces_with_plaque = $totalTeethWithPlaque;
        }
    }

    public function render()
    {
        $teethByTooth = $this->plaqueControl->teeth->keyBy('tooth_number');
        $bleedingByTooth = $this->plaqueControl->bleedingRecords->keyBy('tooth_number');

        $permanentUpper = ['18','17','16','15','14','13','12','11','21','22','23','24','25','26','27','28'];
        $permanentLower = ['48','47','46','45','44','43','42','41','31','32','33','34','35','36','37','38'];
        $temporaryUpper = ['55','54','53','52','51','61','62','63','64','65'];
        $temporaryLower = ['85','84','83','82','81','71','72','73','74','75'];
        $allTeeth = array_merge($permanentUpper, $permanentLower, $temporaryUpper, $temporaryLower);

        // Histórico de controles del paciente para la gráfica
        $historyControls = PlaqueControl::where('patient_id', $this->plaqueControl->patient_id)
            ->orderBy('control_number', 'asc')
            ->get(['id', 'control_number', 'plaque_index', 'control_date', 'teacher_seal']);

        return view('livewire.plaque-controls.show', [
            'teethByTooth' => $teethByTooth,
            'bleedingByTooth' => $bleedingByTooth,
            'permanentUpper' => $permanentUpper,
            'permanentLower' => $permanentLower,
            'temporaryUpper' => $temporaryUpper,
            'temporaryLower' => $temporaryLower,
            'allTeeth' => $allTeeth,
            'historyControls' => $historyControls,
        ]);
    }
}
