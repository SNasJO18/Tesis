<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OtherRecord extends Model
{
    use HasFactory;

    protected $fillable = [
        'presumptive_diagnosis',
        'complementary_examinations',
        'definitive_diagnosis',
        'prognosis',
        'treatment_plan',
        'recommendations',
        'conclusions',
        'patient_id'
    ];

    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }
}