<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PersonalHistoryIII extends Model
{
    use HasFactory;

    protected $table = 'personal_histories_iii';

    protected $fillable = [
        'anesthetics_allergy',
        'penicillin_allergy',
        'sulfonamides_allergy',
        'sedatives_allergy',
        'aspirin_allergy',
        'others_allergy',
        'excessive_bleeding',
        'heart_failure',
        'tuberculosis',
        'heart_attack',
        'asthma',
        'covid_19',
        'high_blood_pressure',
        'arthritis',
        'venereal_diseases',
        'diabetes',
        'heart_valves',
        'thyroid_diseases',
        'pacemaker',
        'cancer',
        'rheumatic_fever',
        'adrenal_diseases',
        'heart_murmur',
        'radiotherapy',
        'anemia',
        'aids',
        'hepatitis',
        'chemotherapy',
        'patient_id'
    ];

    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }
}