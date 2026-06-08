<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DentalSurgery extends Model
{
    use HasFactory;

    protected $fillable = [
        'surgeries_history',
        'patient_id',
        'teeth_data',
        'observations',
        'evaluation',
        'student_user_id',
        'teacher_user_id',
        'teacher_seal'
    ];

    protected $casts = [
        'teeth_data' => 'json',
        'teacher_seal' => 'boolean'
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

    public function evaluation()
    {
        return $this->hasOne(Evaluation::class);
    }

    // Nuevo método para obtener datos completos
    public function getFullDataAttribute()
    {
        return [
            'patient' => $this->patient,
            'student' => $this->student,
            'teacher' => $this->teacher,
            'surgeries_history' => $this->surgeries_history,
            'teacher_seal' => $this->teacher_seal,
            'teeth_data' => $this->teeth_data
        ];
    }
}