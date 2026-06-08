<?php

namespace Database\Factories;

use App\Models\Patient;
use Illuminate\Database\Eloquent\Factories\Factory;

class PatientFactory extends Factory
{
    protected $model = Patient::class;

    public function definition()
    {
        return [
            'dni' => $this->faker->unique()->numerify('########'), // Cambiado de document_id a dni
            'medical_history' => $this->faker->unique()->bothify('MH-###'), // Se mantiene igual
            
         
                'first_name' => $this->faker->firstName,
                'last_name' => $this->faker->lastName,
                'age' => $this->faker->numberBetween(18, 80),
                'gender' => $this->faker->randomElement(['male', 'female']),
                'place_of_birth' => $this->faker->city, // Cambiado de birthdate a place_of_birth
                'birthdate' => $this->faker->date(),
                'address' => $this->faker->address,
                'phone' => $this->faker->phoneNumber,
                'job' => $this->faker->word, // Añadido Job
                'email' => $this->faker->unique()->safeEmail,
             
          
            
           /*
             'clinical_data' => json_encode([
                'reason_for_visit' => $this->faker->sentence,
                'history_of_present_illness' => $this->faker->sentence,
            ]),

            'family_history' => json_encode([
                'cardiovascular_diseases' => $this->faker->boolean,
                'hematologic_diseases' => $this->faker->boolean,
                'venereal_diseases' => $this->faker->boolean,
                'endocriner_diseases' => $this->faker->boolean,
                'Allergies' => $this->faker->boolean,
                'cancer' => $this->faker->boolean,
                'others' => $this->faker->sentence,
            ]),

            'personal_history_i' => json_encode([
                'nervous' => $this->faker->boolean,
                'oral_pain' => $this->faker->boolean,
                'tooth_pain' => $this->faker->boolean,
                'tooth_sensitivity' => $this->faker->boolean,
                'bleeding_gums' => $this->faker->boolean,
                'orthopedic_or_orthodontic' => $this->faker->boolean,
                'inflammation_or_ulcer' => $this->faker->boolean,
                'surgical_treatment_or_rx' => $this->faker->boolean,
                'difficulty_chewing' => $this->faker->boolean,
                'difficulty_opening_mouth' => $this->faker->boolean,
                'jaw_clicking' => $this->faker->boolean,
                'sinusitis' => $this->faker->boolean,
            ]),

            'personal_history_ii' => json_encode([
                'nosebleeds' => $this->faker->boolean,
                'severe_wounds' => $this->faker->boolean,
                'bleeding_long_time' => $this->faker->boolean,
                'last_two_years' => $this->faker->boolean,
                'hospitalized' => $this->faker->boolean,
                'reason_hospitalization' => $this->faker->sentence,
                'under_medical_treatment' => $this->faker->boolean,
                'antibiotics' => $this->faker->boolean,
                'anticoagulants' => $this->faker->boolean,
                'antidepressants' => $this->faker->boolean,
                'steroids' => $this->faker->boolean,
                'aspirin' => $this->faker->boolean,
                'anticonvulsant' => $this->faker->boolean,
                'antiglycemic' => $this->faker->boolean,
                'bisphosphonates' => $this->faker->boolean,
                'others' => $this->faker->sentence,
            ]),

            'personal_history_iii' => json_encode([
                'anesthetics_allergy' => $this->faker->boolean,
                'penicillin_allergy' => $this->faker->boolean,
                'sulfonamides_allergy' => $this->faker->boolean,
                'sedatives_allergy' => $this->faker->boolean,
                'aspirin_allergy' => $this->faker->boolean,
                'others_allergy' => $this->faker->boolean,
                'excessive_bleeding' => $this->faker->boolean,
                'heart_failure' => $this->faker->boolean,
                'tuberculosis' => $this->faker->boolean,
                'heart_attack' => $this->faker->boolean,
                'asthma' => $this->faker->boolean,
                'covid_19' => $this->faker->boolean,
                'high_blood_pressure' => $this->faker->boolean,
                'arthritis' => $this->faker->boolean,
                'venereal_diseases' => $this->faker->boolean,
                'diabetes' => $this->faker->boolean,
                'heart_valves' => $this->faker->boolean,
                'thyroid_diseases' => $this->faker->boolean,
                'pacemaker' => $this->faker->boolean,
                'cancer' => $this->faker->boolean,
                'rheumatic_fever' => $this->faker->boolean,
                'adrenal_diseases' => $this->faker->boolean,
                'heart_murmur' => $this->faker->boolean,
                'radiotherapy' => $this->faker->boolean,
                'anemia' => $this->faker->boolean,
                'aids' => $this->faker->boolean,
                'hepatitis' => $this->faker->boolean,
                'chemotherapy' => $this->faker->boolean,
            ]),

            'personal_history_iv' => json_encode([
                'blood_transfusion' => $this->faker->boolean,
                'hives' => $this->faker->boolean,
                'bruises' => $this->faker->boolean,
                'seizures' => $this->faker->boolean,
                'urinating_six_times_a_day' => $this->faker->boolean,
                'thirsty' => $this->faker->boolean,
                'chest_pain' => $this->faker->boolean,
                'swollen_ankles' => $this->faker->boolean,
                'weight_gain_five_kg' => $this->faker->boolean,
                'shortness_of_breath' => $this->faker->boolean,
                'special_diet' => $this->faker->boolean,
                'smokes' => $this->faker->boolean,
            ]),

     'personal_history_v' => json_encode([
                'pregnant' => $this->faker->boolean,
                'birth_control_pill' => $this->faker->boolean,
                'menstrual_irregularities' => $this->faker->boolean,
                'menopause' => $this->faker->boolean,
            ]),

            'personal_history_vi' => json_encode([
                'nail_biting' => $this->faker->boolean,
                'cheek_biting' => $this->faker->boolean,
                'digital_sucking' => $this->faker->boolean,
                'dental_hooks' => $this->faker->boolean,
                'mouth_breather' => $this->faker->boolean,
                'others' => $this->faker->sentence,
                'conclusions' => $this->faker->paragraph,
            ]),

       

            'clinical_findings' => json_encode([
                'blood_pressure' => $this->faker->word,
                'pulse' => $this->faker->word,
                'heart_rate' => $this->faker->word,
                'temperature' => $this->faker->word,
            ]),

            'soft_tissues' => json_encode([
                'face' => $this->faker->boolean,
                'neck' => $this->faker->boolean,
                'lymph_node' => $this->faker->boolean,
                'skin' => $this->faker->boolean,
                'facial_symmetry' => $this->faker->boolean,
                'lips' => $this->faker->boolean,
                'cheeks' => $this->faker->boolean,
                'tongue' => $this->faker->boolean,
                'palate' => $this->faker->boolean,
                'floor_mouth' => $this->faker->boolean,
                'oropharynx' => $this->faker->boolean,
                'gum' => $this->faker->boolean,
                'other' => $this->faker->sentence,
            ]),

            'hard_tissues' => json_encode([
                'fracture' => $this->faker->word,
                'calcified_ps' => $this->faker->word,
                'size_alteration' => $this->faker->word,
                'position' => $this->faker->word,
                'shape' => $this->faker->word,
                'number' => $this->faker->word,
            ]),

            'gums' => json_encode([
                'color_alteration' => $this->faker->word,
                'consistency' => $this->faker->word,
                'size' => $this->faker->word,
                'appearance' => $this->faker->word,
                'bleeding' => $this->faker->word,
                'exudate' => $this->faker->word,
                'pathological_pockets' => $this->faker->word,
            ]),

            'etiological_factors' => json_encode([
                'habits' => $this->faker->word,
                'plaque' => $this->faker->word,
                'calculus' => $this->faker->word,
                'sialometry' => $this->faker->word,
                'defective_restorations' => $this->faker->word,
            ]),

            'musculoskeletal_disorders' => json_encode([
                'tmj_pain' => $this->faker->boolean,
                'facial_pain' => $this->faker->boolean,
                'limitation_of_opening' => $this->faker->boolean,
                'tmj_noises' => $this->faker->boolean,
                'mandibular_deviations' => $this->faker->boolean,
                'observations' => $this->faker->sentence,
            ]),

            'occlusal_examination' => json_encode([
                'midline' => $this->faker->word,
                'right_canine' => $this->faker->word,
                'left_canine' => $this->faker->word,
                'anterior_guidance' => $this->faker->word,
                'overjet' => $this->faker->word,
                'overbite' => $this->faker->word,
                'right_molar' => $this->faker->word,
                'left_molar' => $this->faker->word,
                'overjet_overbite' => $this->faker->word,
                'profile' => $this->faker->word,
                'crowding' => $this->faker->word,
                'diastemas' => $this->faker->word,
            ]),

            'diagnosis' => json_encode([
                'presumptive_diagnosis' => $this->faker->word,
                'complementary_examinations' => $this->faker->word,
                'definitive_diagnosis' => $this->faker->word,
                'prognosis' => $this->faker->word,
                'treatment_plan' => $this->faker->word,
                'recommendations' => $this->faker->word,
                'conclusions' => $this->faker->word,
            ]),
 */
            'created_at' => now(),
            'updated_at' => now(),
        ];
    }
}