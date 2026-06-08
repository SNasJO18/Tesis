<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PersonalHistoryII extends Model
{
    use HasFactory;

    protected $table = 'personal_histories_ii';

    protected $fillable = [
        'nosebleeds',
        'severe_wounds',
        'bleeding_long_time',
        'last_two_years',
        'hospitalized',
        'under_medical_treatment',
        'antibiotics',
        'anticoagulants',
        'antidepressants',
        'steroids',
        'aspirin',
        'anticonvulsant',
        'antiglycemic',
        'bisphosphonates',
        'others_medications',
        'patient_id'
    ];

    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }
}