<?php

namespace App\Livewire\PersonalHistoriesIV;

use Livewire\Component;
use App\Models\PersonalHistoryIV;
use App\Models\Patient;

class Update extends Component
{
    public $patients = [];
    public $personalHistoryIV;
    public $patient_id;
    public $blood_transfusion;
    public $hives;
    public $bruises;
    public $seizures;
    public $urinating_six_times_a_day;
    public $thirsty;
    public $chest_pain;
    public $swollen_ankles;
    public $weight_gain_five_kg;
    public $shortness_of_breath;
    public $special_diet;
    public $smokes;
    public $nail_biting;
    public $cheek_biting;
    public $digital_sucking;
    public $dental_hooks;
    public $mouth_breather;
    public $others_habits;
    public $pregnant;
    public $birth_control_pill;
    public $menstrual_irregularities;
    public $menopause;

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

    public function mount($personalHistoryIV)
    {
        $this->patients = Patient::all();
        $personalHistoryIV = PersonalHistoryIV::findOrFail($personalHistoryIV);
        $this->personalHistoryIV = $personalHistoryIV->id;
        $this->patient_id = $personalHistoryIV->patient_id;
        $this->blood_transfusion = $personalHistoryIV->blood_transfusion;
        $this->hives = $personalHistoryIV->hives;
        $this->bruises = $personalHistoryIV->bruises;
        $this->seizures = $personalHistoryIV->seizures;
        $this->urinating_six_times_a_day = $personalHistoryIV->urinating_six_times_a_day;
        $this->thirsty = $personalHistoryIV->thirsty;
        $this->chest_pain = $personalHistoryIV->chest_pain;
        $this->swollen_ankles = $personalHistoryIV->swollen_ankles;
        $this->weight_gain_five_kg = $personalHistoryIV->weight_gain_five_kg;
        $this->shortness_of_breath = $personalHistoryIV->shortness_of_breath;
        $this->special_diet = $personalHistoryIV->special_diet;
        $this->smokes = $personalHistoryIV->smokes;
        $this->nail_biting = $personalHistoryIV->nail_biting;
        $this->cheek_biting = $personalHistoryIV->cheek_biting;
        $this->digital_sucking = $personalHistoryIV->digital_sucking;
        $this->dental_hooks = $personalHistoryIV->dental_hooks;
        $this->mouth_breather = $personalHistoryIV->mouth_breather;
        $this->others_habits = $personalHistoryIV->others_habits;
        $this->pregnant = $personalHistoryIV->pregnant;
        $this->birth_control_pill = $personalHistoryIV->birth_control_pill;
        $this->menstrual_irregularities = $personalHistoryIV->menstrual_irregularities;
        $this->menopause = $personalHistoryIV->menopause;
    }

    public function update()
    {
        $this->validate();

        $personalHistoryIV = PersonalHistoryIV::findOrFail($this->personalHistoryIV);
        $personalHistoryIV->update([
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

        session()->flash('message', __(':name updated successfully.', ['name' => __('Personal History IV')]));

        return redirect()->route('personal-histories-v.update', $this->patient_id);

    }

    public function render()
    {
        return view('livewire.personal-histories-iv.update');
    }
}