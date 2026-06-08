<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GumEtiologicalFactor extends Model
{
    use HasFactory;

    protected $fillable = [
        'color_alteration',
        'consistency',
        'size',
        'appearance',
        'bleeding',
        'exudate',
        'pathological_pockets',
        'habits',
        'plaque',
        'calculus',
        'sialometry',
        'defective_restorations',
        'patient_id'
    ];

    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }
}