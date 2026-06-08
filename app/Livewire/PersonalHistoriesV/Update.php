<?php

namespace App\Livewire\PersonalHistoriesV;

use Livewire\Component;
use App\Models\PersonalHistoryV;
use App\Models\Patient;
use App\Models\PersonalHistoryI;
use App\Models\PersonalHistoryII;
use App\Models\PersonalHistoryIII;
use App\Models\PersonalHistoryIV;

class Update extends Component
{
    public $patients = [];
    public $history;
    public $conclusions;
    public $patient_id;
    
    public $allQuestions = [];
    public $positiveResponses = [];

    protected $rules = [
        'conclusions' => 'required|string|max:800',
        'patient_id' => 'required|exists:patients,id'
    ];

    public function mount($personalHistoryV)
    {
        $this->patients = Patient::orderBy('first_name')->get();
        $history = PersonalHistoryV::findOrFail($personalHistoryV);
        $this->history = $history->id;
        $this->conclusions = $history->conclusions;
        $this->patient_id = $history->patient_id;
        
        $this->loadAllQuestions();
        $this->loadPositiveResponses();
    }
    
    protected function loadAllQuestions()
    {
        $this->allQuestions = [
            'historyI' => [
                'nervous' => '¿Se siente nervioso al tener al odontólogo?',
                'oral_pain' => '¿Tiene actualmente dolor o molestias en la boca?',
                'tooth_pain' => '¿Ha tenido recientemente dolor en su dentadura?',
                'tooth_sensitivity' => '¿Tiene usted algunos dientes sensibles?',
                'bleeding_gums' => '¿Le sangran a usted las encías?',
                'orthopedic_or_orthodontic' => '¿Ha llevado aparato ortopédico u ortodóncico en boca?',
                'inflammation_or_ulcer' => '¿Ha tenido alguna ulceración o inflamación en boca o mandíbula?',
                'surgical_treatment_or_rx' => '¿Le han realizado algún tratamiento quirúrgico o RX en la boca o mandíbula?',
                'difficulty_chewing' => '¿Tiene usted dificultad para masticar alimentos?',
                'difficulty_opening_mouth' => '¿Se le hace difícil abrir la boca tanto como le gustaría?',
                'jaw_clicking' => '¿Le suena la mandíbula cuando mastica?',
                'sinusitis' => '¿Tiene usted problemas con los senos de la cabeza o de la cara (Sinusitis)?'
            ],
            'historyII' => [
                'nosebleeds' => '¿Sufre de hemorragias nasales?',
                'severe_wounds' => '¿Ha tenido usted alguna herida grave?',
                'bleeding_long_time' => '¿Sangra usted por un largo periodo cuando se corta?',
                'last_two_years' => '¿Le ha tratado algún medico en los últimos dos años?',
                'hospitalized' => '¿Ha estado hospitalizado alguna vez?',
                'under_medical_treatment' => '¿Está actualmente bajo tratamiento médico?',
                'antibiotics' => 'Antibióticos',
                'anticoagulants' => 'Anticoagulantes',
                'antidepressants' => 'Antidepresivos',
                'steroids' => 'Esteroides (Cortisona)',
                'aspirin' => 'Aspirina',
                'anticonvulsant' => 'Dilantin u otro anticonvulsivo',
                'antiglycemic' => 'Antiglicemiante (Dabinese, Euglucon)',
                'bisphosphonates' => 'Bifosfonatos',
                'others_medications' => 'Otros medicamentos'
            ],
            'historyIII' => [
                'anesthetics_allergy' => 'Anestésicos locales',
                'penicillin_allergy' => 'Penicilina u otro antibiótico',
                'sulfonamides_allergy' => 'Sulfamidas',
                'sedatives_allergy' => 'Barbitúricos sedantes o pastillas para dormir',
                'aspirin_allergy' => 'Aspirina',
                'others_allergy' => 'Otros',
                'excessive_bleeding' => '¿Ha experimentado alguna vez una hemorragia excesiva que haya requerido tratamiento especial?',
                'heart_failure' => 'Insuficiencia cardiaca',
                'tuberculosis' => 'Tuberculosis',
                'heart_attack' => 'Ataque al corazón',
                'asthma' => 'Asma',
                'covid_19' => 'COVID-19',
                'high_blood_pressure' => 'Hipertensión arterial',
                'arthritis' => 'Artritis',
                'venereal_diseases' => 'Enfermedades venéreas',
                'diabetes' => 'Diabetes',
                'heart_valves' => 'Enfermedades de las válvulas cardiacas',
                'thyroid_diseases' => 'Enfermedades de la tiroides',
                'pacemaker' => 'Marcapasos',
                'cancer' => 'Cáncer',
                'rheumatic_fever' => 'Fiebre reumática',
                'adrenal_diseases' => 'Enfermedades de las glándulas suprarrenales',
                'heart_murmur' => 'Soplo cardíaco',
                'radiotherapy' => 'Radioterapia',
                'anemia' => 'Anemia',
                'aids' => 'SIDA',
                'hepatitis' => 'Hepatitis, ictericia o enfermedad del hígado',
                'chemotherapy' => 'Quimioterapia'
            ],
            'historyIV' => [
                'blood_transfusion' => '¿Le han realizado alguna transfusión sanguínea?',
                'hives' => '¿Ha sufrido urticaria o de alguna erupción en la piel?',
                'bruises' => '¿Se le producen hematomas o magulladuras con facilidad?',
                'seizures' => '¿Le han dado a usted ataques o convulsiones alguna vez?',
                'urinating_six_times_a_day' => '¿Orina más de seis veces al día?',
                'thirsty' => '¿Está siempre usted sediento?',
                'chest_pain' => '¿Ha sentido dolor en el pecho o le ha faltado el aire al realizar esfuerzos?',
                'swollen_ankles' => '¿Se le hinchan los tobillos durante el día?',
                'weight_gain_five_kg' => '¿Ha ganado o ha perdido mas de 5 kg en el último año?',
                'shortness_of_breath' => '¿Se ha despertado alguna vez porque le ha faltado el aire?',
                'special_diet' => '¿Sigue alguna dieta especial por orden médica?',
                'smokes' => '¿Fuma tabaco, cigarrillo u otros?',
                'nail_biting' => 'Onicofagia',
                'cheek_biting' => 'Queilofagia',
                'digital_sucking' => 'Succión digital',
                'dental_hooks' => 'Abrir ganchos con los dientes',
                'mouth_breather' => 'Respirador bucal',
                'others_habits' => 'Otros',
                'pregnant' => '¿Está embazada?',
                'birth_control_pill' => '¿Toma pastillas anticonceptivas?',
                'menstrual_irregularities' => '¿Sufre de desarreglos mestruales?',
                'menopause' => '¿Tiene Menopausia?'
            ]
        ];
    }
    
    protected function loadPositiveResponses()
    {
        $this->positiveResponses = [
            'historyI' => PersonalHistoryI::where('patient_id', $this->patient_id)
                ->first()
                ->only(array_keys($this->allQuestions['historyI'])),
                
            'historyII' => PersonalHistoryII::where('patient_id', $this->patient_id)
                ->first()
                ->only(array_keys($this->allQuestions['historyII'])),
                
            'historyIII' => PersonalHistoryIII::where('patient_id', $this->patient_id)
                ->first()
                ->only(array_keys($this->allQuestions['historyIII'])),
                
            'historyIV' => PersonalHistoryIV::where('patient_id', $this->patient_id)
                ->first()
                ->only(array_keys($this->allQuestions['historyIV']))
        ];
    }

    public function update()
    {
        $this->validate();

        $history = PersonalHistoryV::findOrFail($this->history);
        $history->update([
            'conclusions' => $this->conclusions,
            'patient_id' => $this->patient_id,
        ]);

        session()->flash('message', __('Historia personal V actualizada exitosamente.'));
        return redirect()->route('clinical-findings.update', $this->patient_id);
    }

    public function render()
    {
        return view('livewire.personal-histories-v.update');
    }
}