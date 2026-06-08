<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ClinicalFinding extends Model
{
    use HasFactory;

    protected $table = 'clinical_findings';


    protected $fillable = [
        'blood_pressure',
        'pulse',
        'heart_rate',
        'temperature',
        'patient_id',
    ];

    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }
}