<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Evolution extends Model
{
    use HasFactory;

    protected $fillable = [
        'evolution_text',
        'teeth_status',
        'observations',
        'dental_surgery_id'
    ];

    protected $casts = [
        'teeth_status' => 'json'
    ];

    public function dentalSurgery()
    {
        return $this->belongsTo(DentalSurgery::class);
    }

    public function patient()
    {
        return $this->hasOneThrough(Patient::class, DentalSurgery::class, 'id', 'id', 'dental_surgery_id', 'patient_id');
    }
}