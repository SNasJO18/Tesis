<?php

namespace App\Livewire\PersonalHistoriesIII;

use Livewire\Component;
use App\Models\PersonalHistoryIII;
use App\Models\Patient;

class Update extends Component
{
    public $patients = [];
    public $history;
    public $anesthetics_allergy;
    public $penicillin_allergy;
    public $sulfonamides_allergy;
    public $sedatives_allergy;
    public $aspirin_allergy;
    public $others_allergy;
    public $indicate_medication;
    public $excessive_bleeding;
    public $heart_failure;
    public $tuberculosis;
    public $heart_attack;
    public $asthma;
    public $covid_19;
    public $high_blood_pressure;
    public $arthritis;
    public $venereal_diseases;
    public $diabetes;
    public $heart_valves;
    public $thyroid_diseases;
    public $pacemaker;
    public $cancer;
    public $rheumatic_fever;
    public $adrenal_diseases;
    public $heart_murmur;
    public $radiotherapy;
    public $anemia;
    public $aids;
    public $hepatitis;
    public $chemotherapy;
    public $patient_id;

    protected $rules = [
        'anesthetics_allergy' => 'boolean',
        'penicillin_allergy' => 'boolean',
        'sulfonamides_allergy' => 'boolean',
        'sedatives_allergy' => 'boolean',
        'aspirin_allergy' => 'boolean',
        'others_allergy' => 'boolean',
        'excessive_bleeding' => 'boolean',
        'heart_failure' => 'boolean',
        'tuberculosis' => 'boolean',
        'heart_attack' => 'boolean',
        'asthma' => 'boolean',
        'covid_19' => 'boolean',
        'high_blood_pressure' => 'boolean',
        'arthritis' => 'boolean',
        'venereal_diseases' => 'boolean',
        'diabetes' => 'boolean',
        'heart_valves' => 'boolean',
        'thyroid_diseases' => 'boolean',
        'pacemaker' => 'boolean',
        'cancer' => 'boolean',
        'rheumatic_fever' => 'boolean',
        'adrenal_diseases' => 'boolean',
        'heart_murmur' => 'boolean',
        'radiotherapy' => 'boolean',
        'anemia' => 'boolean',
        'aids' => 'boolean',
        'hepatitis' => 'boolean',
        'chemotherapy' => 'boolean',
        'patient_id' => 'required|exists:patients,id',
    ];

    public function mount($personalHistoryIII)
    {
        $this->patients = Patient::all();
        $history = PersonalHistoryIII::findOrFail($personalHistoryIII);
        $this->history = $history->id;
        
        $this->anesthetics_allergy = $history->anesthetics_allergy;
        $this->penicillin_allergy = $history->penicillin_allergy;
        $this->sulfonamides_allergy = $history->sulfonamides_allergy;
        $this->sedatives_allergy = $history->sedatives_allergy;
        $this->aspirin_allergy = $history->aspirin_allergy;
        $this->others_allergy = $history->others_allergy;
        $this->indicate_medication = $history->indicate_medication;
        $this->excessive_bleeding = $history->excessive_bleeding;
        $this->heart_failure = $history->heart_failure;
        $this->tuberculosis = $history->tuberculosis;
        $this->heart_attack = $history->heart_attack;
        $this->asthma = $history->asthma;
        $this->covid_19 = $history->covid_19;
        $this->high_blood_pressure = $history->high_blood_pressure;
        $this->arthritis = $history->arthritis;
        $this->venereal_diseases = $history->venereal_diseases;
        $this->diabetes = $history->diabetes;
        $this->heart_valves = $history->heart_valves;
        $this->thyroid_diseases = $history->thyroid_diseases;
        $this->pacemaker = $history->pacemaker;
        $this->cancer = $history->cancer;
        $this->rheumatic_fever = $history->rheumatic_fever;
        $this->adrenal_diseases = $history->adrenal_diseases;
        $this->heart_murmur = $history->heart_murmur;
        $this->radiotherapy = $history->radiotherapy;
        $this->anemia = $history->anemia;
        $this->aids = $history->aids;
        $this->hepatitis = $history->hepatitis;
        $this->chemotherapy = $history->chemotherapy;
        $this->patient_id = $history->patient_id;
    }

    public function update()
    {
        $this->validate();

        $history = PersonalHistoryIII::findOrFail($this->history);
        $history->update([
            'anesthetics_allergy' => $this->anesthetics_allergy,
            'penicillin_allergy' => $this->penicillin_allergy,
            'sulfonamides_allergy' => $this->sulfonamides_allergy,
            'sedatives_allergy' => $this->sedatives_allergy,
            'aspirin_allergy' => $this->aspirin_allergy,
            'others_allergy' => $this->others_allergy,
            'excessive_bleeding' => $this->excessive_bleeding,
            'heart_failure' => $this->heart_failure,
            'tuberculosis' => $this->tuberculosis,
            'heart_attack' => $this->heart_attack,
            'asthma' => $this->asthma,
            'covid_19' => $this->covid_19,
            'high_blood_pressure' => $this->high_blood_pressure,
            'arthritis' => $this->arthritis,
            'venereal_diseases' => $this->venereal_diseases,
            'diabetes' => $this->diabetes,
            'heart_valves' => $this->heart_valves,
            'thyroid_diseases' => $this->thyroid_diseases,
            'pacemaker' => $this->pacemaker,
            'cancer' => $this->cancer,
            'rheumatic_fever' => $this->rheumatic_fever,
            'adrenal_diseases' => $this->adrenal_diseases,
            'heart_murmur' => $this->heart_murmur,
            'radiotherapy' => $this->radiotherapy,
            'anemia' => $this->anemia,
            'aids' => $this->aids,
            'hepatitis' => $this->hepatitis,
            'chemotherapy' => $this->chemotherapy,
            'patient_id' => $this->patient_id,
        ]);

        session()->flash('message', __('Historia personal actualizada con éxito.'));
        
        return redirect()->route('personal-histories-iv.update', $this->patient_id);
    }

    public function render()
    {
        return view('livewire.personal-histories-iii.update');
    }
}