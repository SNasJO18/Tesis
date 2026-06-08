<?php

namespace App\Livewire\Evolutions;

use Livewire\Component;
use App\Models\Evolution;

class Show extends Component
{
    public $evolution;

    public function mount($evolution)
    {
        $this->evolution = Evolution::with([
            'dentalSurgery.patient', 
            'dentalSurgery.student', 
            'dentalSurgery.teacher'
        ])->findOrFail($evolution);

        // Asegurar que teeth_status sea un array
        if (is_string($this->evolution->teeth_status)) {
            $this->evolution->teeth_status = json_decode($this->evolution->teeth_status, true);
        } elseif (is_null($this->evolution->teeth_status)) {
            $this->evolution->teeth_status = [];
        }
    }

    protected function getImageName($state)
    {
        $mapping = [
            'Saludable' => 'Saludable',
            'Caries incipiente' => 'Caries_incipiente',
            'Caries moderada / avanzada' => 'Caries_moderada_avanzada',
            'Obturaciones provisionales' => 'Obturaciones_provisionales',
            'Fractura' => 'Fractura',
            'Abrasión / Erosión' => 'Abrasion_Erosion',
            'Atricción' => 'Atriccion',
            'Restauración en correctas condiciones' => 'Restauracion_en_correctas_condiciones',
            'Restauración defectuosa / Caries recidiva' => 'Restauracion_defectuosa_Caries_recidiva',
            'Sellante indicado' => 'Sellante_indicado',
            'Sellante realizado' => 'Sellante_realizado',
            'Endodoncia indicada' => 'Endodoncia_indicada',
            'Endodoncia realizada' => 'Endodoncia_realizada',
            'Exodoncia indicada' => 'Exodoncia_indicada',
            'Exodoncia realizada / diente ausente' => 'Exodoncia_realizada_o_diente_ausente',
            'Corona indicada' => 'Corona_indicada',
            'Corona realizada' => 'Corona_realizada',
            'Puente fijo indicado' => 'Puente_fijo_indicado',
            'Puente fijo realizado' => 'Puente_fijo_realizado',
            'PPR dentosoportada indicada' => 'PPR_dentosoportada_indicada',
            'PPR dentosoportada realizada' => 'PPR_dentosoportada_realizada',
            'PPR dentomucosoportada indicada' => 'PPR_dentomucosoportada_indicada',
            'PPR dentomucosoportada realizada' => 'PPR_dentomucosoportada_realizada',
            'Protesis total indicada' => 'Protesis_total_indicada',
            'Protesis total realizada' => 'Protesis_total_realizada',
            'Diastema derecha' => 'Diastema_derecha',
            'Diastema izquierda' => 'Diastema_izquierda',
            'Giroversión' => 'Giroversion',
            'Migración dentaria' => 'Migracion_dentaria',
            'Diente en erupción' => 'Diente_en_erupcion'
        ];

        return $mapping[$state] ?? 'Saludable';
    }

    public function render()
    {
        return view('livewire.evolutions.show');
    }
}