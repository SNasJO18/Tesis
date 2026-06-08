<?php

namespace App\Livewire\Evolutions;

use Livewire\Component;
use App\Models\Evolution;
use App\Models\DentalSurgery;
use Illuminate\Support\Facades\Auth;

class Update extends Component
{
    public $evolution;
    public $dental_surgery_id;
    public $evolution_text;
    public $teeth_status = [];
    public $observations;
    
    public $selectedTooth = null;
    public $selectedState = 'Saludable';
    public $temporaryStates = [];

    protected function rules()
    {
        return [
            'dental_surgery_id' => 'required|exists:dental_surgeries,id',
            'evolution_text' => 'required|string',
            'observations' => 'nullable|string',
        ];
    }

    public function mount($evolution)
    {
        $this->evolution = Evolution::findOrFail($evolution);
        $this->dental_surgery_id = $this->evolution->dental_surgery_id;
        $this->evolution_text = $this->evolution->evolution_text;
        $this->teeth_status = $this->evolution->teeth_status ?? [];
        $this->observations = $this->evolution->observations;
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
    
    public function selectTooth($toothNumber)
    {
        $this->selectedTooth = $toothNumber;
        $this->selectedState = $this->teeth_status[$toothNumber] ?? 'Saludable';
    }
    
    public function updateToothState()
    {
        if ($this->selectedTooth) {
            $this->teeth_status[$this->selectedTooth] = $this->selectedState;
            $this->temporaryStates[$this->selectedTooth] = $this->selectedState;
            $this->selectedTooth = null;
        }
    }
    
    public function update()
    {
        $this->validate();
        
        foreach ($this->temporaryStates as $tooth => $state) {
            $this->teeth_status[$tooth] = $state;
        }

        $this->evolution->update([
            'dental_surgery_id' => $this->dental_surgery_id,
            'evolution_text' => $this->evolution_text,
            'teeth_status' => $this->teeth_status,
            'observations' => $this->observations,
        ]);

        session()->flash('message', 'Evolución actualizada correctamente.');
        
        return redirect()->route('dental-surgeries.show', $this->evolution->id);
    }

    public function render()
    {
        $surgeries = DentalSurgery::with(['patient'])
            ->where('teacher_seal', false)
            ->get();
            
        return view('livewire.evolutions.update', [
            'surgeries' => $surgeries,
        ]);
    }
}