<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MandibularDisorder extends Model
{
    use HasFactory;

    protected $fillable = [
        'tmj_pain',
        'facial_pain',
        'limitation_of_opening',
        'tmj_noises',
        'mandibular_deviations',
        'observations',
        'patient_id'
    ];

    protected $casts = [
        'tmj_pain' => 'boolean',
        'facial_pain' => 'boolean',
        'limitation_of_opening' => 'boolean',
        'tmj_noises' => 'boolean',
        'mandibular_deviations' => 'boolean',
    ];

    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }
}