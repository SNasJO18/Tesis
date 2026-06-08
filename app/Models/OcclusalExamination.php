<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OcclusalExamination extends Model
{
    use HasFactory;

    protected $fillable = [
        'midline',
        'right_canine',
        'left_canine',
        'anterior_guidance',
        'overjet_overbite',
        'right_molar',
        'left_molar',
        'bite_type',
        'profile',
        'crowding',
        'diastemas',
        'patient_id',
    ];

    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }
}