<?php

namespace App\Models;

use App\Models\Patient;


use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ClinicalData extends Model
{
    use HasFactory;

    protected $fillable = [
        'reason_visit',
        'history_present',
        'patient_id',
    ];

    // Relación con Patient
    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }
}