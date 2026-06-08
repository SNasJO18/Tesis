<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Periodontogram extends Model
{
    use HasFactory;

    protected $fillable = [
        'pd_history',
        'patient_id',
        'classification_seibert',
        'biotype_gingival',
        'observations',
        'teeth_labels',
        'student_user_id',
        'teacher_user_id',
        'teacher_seal',
    ];

    protected $casts = [
        'teacher_seal' => 'boolean',
        'teeth_labels' => 'json',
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

    public function measurements()
    {
        return $this->hasMany(PeriodontalMeasurement::class);
    }
}
