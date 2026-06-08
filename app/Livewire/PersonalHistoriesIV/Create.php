<?php

namespace App\Livewire\PersonalHistoriesIV;

use Livewire\Component;
use App\Models\PersonalHistoryIV;
use App\Models\Patient;

class Create extends Component
{
    public $patients = [];
    public $patient_id;
    public $blood_transfusion = false;
    public $hives = false;
    public $bruises = false;
    public $seizures = false;
    public $urinating_six_times_a_day = false;
    public $thirsty = false;
    public $chest_pain = false;
    public $swollen_ankles = false;
    public $weight_gain_five_kg = false;
    public $shortness_of_breath = false;
    public $special_diet = false;
    public $smokes = false;
    public $nail_biting = false;
    public $cheek_biting = false;
    public $digital_sucking = false;
    public $dental_hooks = false;
    public $mouth_breather = false;
    public $others_habits = false;
    public $pregnant = false;
    public $birth_control_pill = false;
    public $menstrual_irregularities = false;
    public $menopause = false;

    protected $rules = [
        'patient_id' => 'required|exists:patients,id',
        'blood_transfusion' => 'boolean',
        'hives' => 'boolean',
        'bruises' => 'boolean',
        'seizures' => 'boolean',
        'urinating_six_times_a_day' => 'boolean',
        'thirsty' => 'boolean',
        'chest_pain' => 'boolean',
        'swollen_ankles' => 'boolean',
        'weight_gain_five_kg' => 'boolean',
        'shortness_of_breath' => 'boolean',
        'special_diet' => 'boolean',
        'smokes' => 'boolean',
        'nail_biting' => 'boolean',
        'cheek_biting' => 'boolean',
        'digital_sucking' => 'boolean',
        'dental_hooks' => 'boolean',
        'mouth_breather' => 'boolean',
        'others_habits' => 'boolean',
        'pregnant' => 'boolean',
        'birth_control_pill' => 'boolean',
        'menstrual_irregularities' => 'boolean',
        'menopause' => 'boolean',
    ];

    public function mount()
    {
        $this->patients = Patient::all();
    }

    public function save()
    {
        $this->validate();

        PersonalHistoryIV::create([
            'patient_id' => $this->patient_id,
            'blood_transfusion' => $this->blood_transfusion,
            'hives' => $this->hives,
            'bruises' => $this->bruises,
            'seizures' => $this->seizures,
            'urinating_six_times_a_day' => $this->urinating_six_times_a_day,
            'thirsty' => $this->thirsty,
            'chest_pain' => $this->chest_pain,
            'swollen_ankles' => $this->swollen_ankles,
            'weight_gain_five_kg' => $this->weight_gain_five_kg,
            'shortness_of_breath' => $this->shortness_of_breath,
            'special_diet' => $this->special_diet,
            'smokes' => $this->smokes,
            'nail_biting' => $this->nail_biting,
            'cheek_biting' => $this->cheek_biting,
            'digital_sucking' => $this->digital_sucking,
            'dental_hooks' => $this->dental_hooks,
            'mouth_breather' => $this->mouth_breather,
            'others_habits' => $this->others_habits,
            'pregnant' => $this->pregnant,
            'birth_control_pill' => $this->birth_control_pill,
            'menstrual_irregularities' => $this->menstrual_irregularities,
            'menopause' => $this->menopause,
        ]);

        session()->flash('message', __(':name created successfully.', ['name' => __('Personal History IV')]));

        return redirect()->route('personal-histories-iv.index');
    }

    public function render()
    {
        return view('livewire.personal-histories-iv.create');
    }
}