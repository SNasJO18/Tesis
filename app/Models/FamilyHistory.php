<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FamilyHistory extends Model
{
    use HasFactory;

    protected $fillable = [
        'family_cardiovascular',
        'family_hematologic',
        'family_endocriner',
        'family_tuberculosis',
        'family_venereal',
        'family_allergies',
        'family_cancer',
        'family_other',
        'patient_id'
    ];

    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }
}