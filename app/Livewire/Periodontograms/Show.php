<?php

namespace App\Livewire\Periodontograms;

use Livewire\Component;
use App\Models\Periodontogram;

class Show extends Component
{
    public $periodontogram;

    public function mount($periodontogram_id)
    {
        $this->periodontogram = Periodontogram::with([
            'patient', 'student', 'teacher', 'measurements'
        ])->findOrFail($periodontogram_id);
    }

    public function render()
    {
        $measurementsByTooth = $this->periodontogram->measurements->keyBy('tooth_number');

        $permanentUpper = ['18','17','16','15','14','13','12','11','21','22','23','24','25','26','27','28'];
        $permanentLower = ['48','47','46','45','44','43','42','41','31','32','33','34','35','36','37','38'];
        $temporaryUpper = ['55','54','53','52','51','61','62','63','64','65'];
        $temporaryLower = ['85','84','83','82','81','71','72','73','74','75'];

        return view('livewire.periodontograms.show', [
            'measurementsByTooth' => $measurementsByTooth,
            'permanentUpper' => $permanentUpper,
            'permanentLower' => $permanentLower,
            'temporaryUpper' => $temporaryUpper,
            'temporaryLower' => $temporaryLower,
        ]);
    }
}
