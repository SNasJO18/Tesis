<?php

// app/Models/PersonalHistoryV.php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PersonalHistoryV extends Model
{
    use HasFactory;

    protected $table = 'personal_histories_v';

    protected $fillable = [
        'conclusions',
        'patient_id'
    ];

    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }
}