<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PersonalHistoryI extends Model
{
    use HasFactory;

    protected $table = 'personal_histories_i';

    protected $fillable = [
        'nervous',
        'oral_pain',
        'tooth_pain',
        'tooth_sensitivity',
        'bleeding_gums',
        'orthopedic_or_orthodontic',
        'inflammation_or_ulcer',
        'surgical_treatment_or_rx',
        'difficulty_chewing',
        'difficulty_opening_mouth',
        'jaw_clicking',
        'sinusitis',
        'patient_id'
    ];


    protected $casts = [
        'nervous' => 'boolean',
        'oral_pain' => 'boolean',
        'tooth_pain' => 'boolean',
        'tooth_sensitivity' => 'boolean',
        'bleeding_gums' => 'boolean',
        'orthopedic_or_orthodontic' => 'boolean',
        'inflammation_or_ulcer' => 'boolean',
        'surgical_treatment_or_rx' => 'boolean',
        'difficulty_chewing' => 'boolean',
        'difficulty_opening_mouth' => 'boolean',
        'jaw_clicking' => 'boolean',
        'sinusitis' => 'boolean',
    ];

    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }
}