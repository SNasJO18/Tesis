<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PlaqueControl extends Model
{
    use HasFactory;

    protected $fillable = [
        'patient_id',
        'student_user_id',
        'teacher_user_id',
        'teacher_seal',
        'control_number',
        'control_date',
        'plaque_index',
        'previous_plaque_index',
        'observations',
    ];

    protected $casts = [
        'teacher_seal' => 'boolean',
        'control_date' => 'date',
        'plaque_index' => 'decimal:2',
        'previous_plaque_index' => 'decimal:2',
    ];

    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }

    public function student()
    {
        return $this->belongsTo(User::class, 'student_user_id');
    }

    public function teacher()
    {
        return $this->belongsTo(User::class, 'teacher_user_id');
    }

    public function teeth()
    {
        return $this->hasMany(PlaqueControlTooth::class);
    }

    public function bleedingRecords()
    {
        return $this->hasMany(BleedingRecord::class);
    }
}
