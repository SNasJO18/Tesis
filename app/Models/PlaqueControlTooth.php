<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PlaqueControlTooth extends Model
{
    use HasFactory;

    protected $fillable = [
        'plaque_control_id',
        'tooth_number',
        'mesial',
        'distal',
        'vestibular',
        'lingual_palatal',
    ];

    protected $casts = [
        'mesial' => 'boolean',
        'distal' => 'boolean',
        'vestibular' => 'boolean',
        'lingual_palatal' => 'boolean',
    ];

    public function plaqueControl()
    {
        return $this->belongsTo(PlaqueControl::class);
    }
}
