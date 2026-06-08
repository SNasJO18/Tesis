<?php

namespace App\Observers;

use App\Models\DentalSurgery;
use App\Models\Evaluation;
use App\Models\Evolution;
use Illuminate\Support\Facades\Schema;

class DentalSurgeryObserver
{
    /**
     * Handle the DentalSurgery "created" event.
     */
    public function created(DentalSurgery $dentalSurgery)
    {
        // Create the associated Evaluation
        $evaluation = new Evaluation();
        $evaluation->dental_surgery_id = $dentalSurgery->id;
        
        // Initialize all necessary fields
        for ($i = 1; $i <= 10; $i++) {
            $evaluation->{"treatment_performed_$i"} = null;
            $evaluation->{"date_$i"} = null;
            $evaluation->{"unit_$i"} = null;
            $evaluation->{"punctuality_$i"} = 0;
            $evaluation->{"biosafety_$i"} = 0;
            $evaluation->{"responsibility_$i"} = 0;
            $evaluation->{"theoretical_knowledge_$i"} = 0;
            $evaluation->{"instrumental_$i"} = 0;
            $evaluation->{"procedure_decisions_$i"} = 0;
            $evaluation->{"total_score_$i"} = 0;
            $evaluation->{"teacher_seal_$i"} = false;
        }
        
        $evaluation->save();

        // Create the associated Evolution with initial data
        $evolution = new Evolution();
        $evolution->dental_surgery_id = $dentalSurgery->id;
        $evolution->evolution_text = 'Evolución inicial creada automáticamente.';
        $evolution->teeth_status = 	[];
        $evolution->observations = 'Observaciones iniciales.';
        
        $evolution->save();
    }


    /**
     * Handle the DentalSurgery "updated" event.
     */
    public function updated(DentalSurgery $dentalSurgery): void
    {
        //
    }

    /**
     * Handle the DentalSurgery "deleted" event.
     */
    public function deleted(DentalSurgery $dentalSurgery): void
    {
        // Delete related records when DentalSurgery is deleted
        Evaluation::where('dental_surgery_id', $dentalSurgery->id)->delete();
        Evolution::where('dental_surgery_id', $dentalSurgery->id)->delete();
    }

    /**
     * Handle the DentalSurgery "restored" event.
     */
    public function restored(DentalSurgery $dentalSurgery): void
    {
        // Restore related records when DentalSurgery is restored
        Evaluation::withTrashed()
            ->where('dental_surgery_id', $dentalSurgery->id)
            ->restore();
            
        Evolution::withTrashed()
            ->where('dental_surgery_id', $dentalSurgery->id)
            ->restore();
    }

    /**
     * Handle the DentalSurgery "force deleted" event.
     */
    public function forceDeleted(DentalSurgery $dentalSurgery): void
    {
        // Permanently delete related records
        Evaluation::where('dental_surgery_id', $dentalSurgery->id)->forceDelete();
        Evolution::where('dental_surgery_id', $dentalSurgery->id)->forceDelete();
    }
}