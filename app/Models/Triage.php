<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Triage extends Model
{
    use HasFactory;

    protected $fillable = [
        'triage_history',
        'patient_id',
        'reason_visit',
        'history_present',
        'treatment',
        'oral_pathology',
        'description_oral_pathology',
        'periodontology',
        'dx_periodontology',
        'oral_surgery',
        'observations_oral_surgery',
        'endodontic',
        'observations_endodontic',
        'prosthetic_rehabilitation',
        'observations_prosthetic_rehabilitation',
        'X_ray_request',
        'teeth_data',
        'periapical',
        'coronal',
        'occlusal',
        'extraoral',
        'dx_odontogram',
        'student_user_id',
        'teacher_user_id',
        'teacher_seal'
    ];

    protected $casts = [
        'teeth_data' => 'json',
        'periapical' => 'boolean',
        'coronal' => 'boolean',
        'occlusal' => 'boolean',
        'extraoral' => 'boolean',
        'oral_pathology' => 'boolean',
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
}