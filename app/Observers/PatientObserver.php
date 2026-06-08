<?php

namespace App\Observers;

use App\Models\Patient;
use App\Models\ClinicalData;
use App\Models\FamilyHistory;
use App\Models\PersonalHistoryI;
use App\Models\PersonalHistoryII;
use App\Models\PersonalHistoryIII;
use App\Models\PersonalHistoryIV;
use App\Models\PersonalHistoryV;
use App\Models\ClinicalFinding;
use App\Models\Tissue;
use App\Models\GumEtiologicalFactor;
use App\Models\MandibularDisorder;
use App\Models\OcclusalExamination;
use App\Models\OtherRecord;



class PatientObserver
{
    /**
     * Handle the Patient "created" event.
     */
    public function created(Patient $patient): void
    {
        ClinicalData::create([
            'patient_id' => $patient->id,
            'reason_visit' => 'Consulta inicial',
            'history_present' => 'Sin historial previo registrado',
        ]);

        FamilyHistory::create([
            'patient_id' => $patient->id,
            'family_cardiovascular' => 0,
            'family_hematologic' => 0,
            'family_endocriner' => 0,
            'family_tuberculosis' => 0,
            'family_venereal' => 0,
            'family_allergies' => 0,
            'family_cancer' => 0,
            'family_other' => 0,
        ]);

        PersonalHistoryI::create([
            'patient_id' => $patient->id,
            'nervous' => 0,
            'oral_pain' => 0,
            'tooth_pain' => 0,
            'tooth_sensitivity' => 0,
            'bleeding_gums' => 0,
            'orthopedic_or_orthodontic' => 0,
            'inflammation_or_ulcer' => 0,
            'surgical_treatment_or_rx' => 0,
            'difficulty_chewing' => 0,
            'difficulty_opening_mouth'  => 0,
            'jaw_clicking' => 0,
            'sinusitis' => 0,
        ]);

        PersonalHistoryII::create([
            'patient_id' => $patient->id,
            'nosebleeds' => 0,
            'severe_wounds' => 0,
            'bleeding_long_time' => 0,
            'last_two_years' => 0,
            'hospitalized' => 0,
            'under_medical_treatment' => 0,
            'antibiotics' => 0,
            'anticoagulants' => 0,
            'antidepressants' => 0,
            'steroids' => 0,
            'aspirin' => 0,
            'anticonvulsant' => 0,
            'antiglycemic' => 0,
            'bisphosphonates' => 0,
            'others_medications' => 0,
        ]);

        PersonalHistoryIII::create([
            'patient_id' => $patient->id,
            'anesthetics_allergy' => 0,
            'penicillin_allergy' => 0,
            'sulfonamides_allergy' => 0,
            'sedatives_allergy' => 0,
            'aspirin_allergy' => 0,
            'others_allergy' => 0,
            'excessive_bleeding' => 0,
            'heart_failure' => 0,
            'tuberculosis' => 0,
            'heart_attack' => 0,
            'asthma' => 0,
            'covid_19' => 0,
            'high_blood_pressure' => 0,
            'arthritis' => 0,
            'venereal_diseases' => 0,
            'diabetes' => 0,
            'heart_valves' => 0,
            'thyroid_diseases' => 0,
            'pacemaker' => 0,
            'cancer' => 0,
            'rheumatic_fever' => 0,
            'adrenal_diseases' => 0,
            'heart_murmur' => 0,
            'radiotherapy' => 0,
            'anemia' => 0,
            'aids' => 0,
            'hepatitis' => 0,
            'chemotherapy' => 0,
        ]);

        PersonalHistoryIV::create([
            'patient_id' => $patient->id,
            'blood_transfusion' => 0,
            'hives' => 0,
            'bruises' => 0,
            'seizures' => 0,
            'urinating_six_times_a_day' => 0,
            'thirsty' => 0,
            'chest_pain' => 0,
            'swollen_ankles' => 0,
            'weight_gain_five_kg' => 0,
            'shortness_of_breath' => 0,
            'special_diet' => 0,
            'smokes' => 0,
            'nail_biting' => 0,
            'cheek_biting' => 0,
            'digital_sucking' => 0,
            'dental_hooks' => 0,
            'mouth_breather' => 0,
            'others_habits' => 0,
            'pregnant' => 0,
            'birth_control_pill' => 0,
            'menstrual_irregularities' => 0,
            'menopause' => 0,
        ]);

        PersonalHistoryV::create([
            'patient_id' => $patient->id,
            'conclusions' => '',
        ]);

        ClinicalFinding::create([
            'patient_id' => $patient->id,
            'blood_pressure' => '',
            'pulse' => '',
            'heart_rate' => '',
            'temperature' => '',
        ]);

        Tissue::create([
            'patient_id' => $patient->id,
            'face' => '',
            'neck' => '',
            'lymph_node' => '',
            'skin' => '',
            'facial_symmetry' => '',
            'lips' => '',
            'cheeks' => '',
            'tongue' => '',
            'palate' => '',
            'floor_mouth' => '',
            'oropharynx' => '',
            'gum' => '',
            'other_soft_tissue' => '',
            'fracture' => '',
            'calcified_ps' => '',
            'size_alteration' => '',
            'position' => '',
            'shape' => '',
            'number' => '',
        ]);

        GumEtiologicalFactor::create([
            'patient_id' => $patient->id,
            'color_alteration' => '',
            'consistency' => '',
            'size' => '',
            'appearance' => '',
            'bleeding' => '',
            'exudate' => '',
            'pathological_pockets' => '',
            'habits' => '',
            'plaque' => '',
            'calculus' => '',
            'sialometry' => '',
            'defective_restorations' => '',
        ]);

        MandibularDisorder::create([
            'patient_id' => $patient->id,
            'tmj_pain' => 0,
            'facial_pain' => 0,
            'limitation_of_opening' => 0,
            'tmj_noises' => 0,
            'mandibular_deviations' => 0,
            'observations'=> '',

        ]);

        OcclusalExamination::create([
            'patient_id' => $patient->id,
            'midline' => '',
            'right_canine' => '',
            'left_canine' => '',
            'anterior_guidance' => '',
            'overjet_overbite' => '',
            'right_molar' => '',
            'left_molar' => '',
            'bite_type' => '',
            'profile' => '',
            'crowding' => '',
            'diastemas' => '',
        ]);

        OtherRecord::create([
            'patient_id' => $patient->id,
            'presumptive_diagnosis' => '',
            'complementary_examinations' => '',
            'definitive_diagnosis' => '',
            'prognosis' => '',
            'treatment_plan' => '',
            'recommendations' => '',
            'conclusions' => '',
        ]);

       
    }

    /**
     * Handle the Patient "updated" event.
     */
    public function updated(Patient $patient): void
    {
        //
    }

    /**
     * Handle the Patient "deleted" event.
     */
    public function deleted(Patient $patient): void
    {
           // Eliminar todos los registros relacionados
    ClinicalData::where('patient_id', $patient->id)->delete();
    FamilyHistory::where('patient_id', $patient->id)->delete();
    PersonalHistoryI::where('patient_id', $patient->id)->delete();
    PersonalHistoryII::where('patient_id', $patient->id)->delete();
    PersonalHistoryIII::where('patient_id', $patient->id)->delete();
    PersonalHistoryIV::where('patient_id', $patient->id)->delete();
    PersonalHistoryV::where('patient_id', $patient->id)->delete();
    ClinicalFinding::where('patient_id', $patient->id)->delete();
    Tissue::where('patient_id', $patient->id)->delete();
    GumEtiologicalFactor::where('patient_id', $patient->id)->delete();
    MandibularDisorder::where('patient_id', $patient->id)->delete();
    OcclusalExamination::where('patient_id', $patient->id)->delete();
    OtherRecord::where('patient_id', $patient->id)->delete();
    }

    /**
     * Handle the Patient "restored" event.
     */
    public function restored(Patient $patient): void
    {
        //
    }

    /**
     * Handle the Patient "force deleted" event.
     */
    public function forceDeleted(Patient $patient): void
    {
        //
    }
}
