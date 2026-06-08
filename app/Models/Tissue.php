<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tissue extends Model
{
    use HasFactory;

    protected $fillable = [
        'face',
        'neck',
        'lymph_node',
        'skin',
        'facial_symmetry',
        'lips',
        'cheeks',
        'tongue',
        'palate',
        'floor_mouth',
        'oropharynx',
        'gum',
        'other_soft_tissue',
        'fracture',
        'calcified_ps',
        'size_alteration',
        'position',
        'shape',
        'number',
        'patient_id'
    ];

    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }
}