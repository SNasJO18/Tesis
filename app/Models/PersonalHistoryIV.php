<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PersonalHistoryIV extends Model
{
    use HasFactory;

    protected $table = 'personal_histories_iv';

    protected $fillable = [
        'blood_transfusion',
        'hives',
        'bruises',
        'seizures',
        'urinating_six_times_a_day',
        'thirsty',
        'chest_pain',
        'swollen_ankles',
        'weight_gain_five_kg',
        'shortness_of_breath',
        'special_diet',
        'smokes',
        'nail_biting',
        'cheek_biting',
        'digital_sucking',
        'dental_hooks',
        'mouth_breather',
        'others_habits',
        'pregnant',
        'birth_control_pill',
        'menstrual_irregularities',
        'menopause',
        'patient_id'
    ];

    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }
}