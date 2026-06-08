<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Patient extends Model
{
    use HasFactory;

    protected $fillable = [
        'dni',
        'medical_history',
        'first_name',
        'last_name',
        'age',
        'gender',
        'place_of_birth',
        'birthdate',
        'address',
        'phone',
        'job',
        'email',
        'student_user_id',
        'teacher_user_id',
        'teacher_seal'
    ];

    protected $casts = [
        'birthdate' => 'date',
        'teacher_seal' => 'boolean'
    ];

    public function student()
    {
        return $this->belongsTo(User::class, 'student_user_id');
    }

    public function teacher()
    {
        return $this->belongsTo(User::class, 'teacher_user_id');
    }

    public function clinicalDatas()
    {
        return $this->hasMany(ClinicalData::class);
    }

    public function clinicalFindings()
    {
        return $this->hasMany(ClinicalFinding::class);
    }

    public function dentalSurgeries()
    {
        return $this->hasMany(DentalSurgery::class);
    }

    public function familyHistories()
    {
        return $this->hasMany(FamilyHistory::class);
    }

    public function gumEtiologicalFactors()
    {
        return $this->hasMany(GumEtiologicalFactor::class);
    }

    public function mandibularDisorders()
    {
        return $this->hasMany(MandibularDisorder::class);
    }

    public function occlusalExaminations()
    {
        return $this->hasMany(OcclusalExamination::class);
    }

    public function otherRecords()
    {
        return $this->hasMany(OtherRecord::class);
    }

    public function personalHistoryI()
    {
        return $this->hasMany(PersonalHistoryI::class);
    }

    public function personalHistoryII()
    {
        return $this->hasMany(PersonalHistoryII::class);
    }

    public function personalHistoryIII()
    {
        return $this->hasMany(PersonalHistoryIII::class);
    }

    public function personalHistoryIV()
    {
        return $this->hasMany(PersonalHistoryIV::class);
    }

    public function personalHistoryV()
    {
        return $this->hasMany(PersonalHistoryV::class);
    }

    public function rxImages()
    {
        return $this->hasMany(RxImage::class);
    }

    public function tissues()
    {
        return $this->hasMany(Tissue::class);
    }

    public function triages()
    {
        return $this->hasMany(Triage::class);
    }

    public function periodontograms()
    {
        return $this->hasMany(Periodontogram::class);
    }

    public function plaqueControls()
    {
        return $this->hasMany(PlaqueControl::class);
    }
}