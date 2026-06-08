<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BleedingRecord extends Model
{
    use HasFactory;

    protected $fillable = [
        'plaque_control_id',
        'tooth_number',
        'mesial',
        'distal',
        'vestibular',
        'lingual_palatal',
        'is_bleeding',
    ];

    protected $casts = [
        'mesial' => 'boolean',
        'distal' => 'boolean',
        'vestibular' => 'boolean',
        'lingual_palatal' => 'boolean',
        'is_bleeding' => 'boolean',
    ];

    public function plaqueControl()
    {
        return $this->belongsTo(PlaqueControl::class);
    }
}
