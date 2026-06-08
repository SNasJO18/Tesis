<?php

namespace App\Livewire\PersonalHistoriesIII;

use Livewire\Component;
use App\Models\PersonalHistoryIII;
use App\Models\Patient;

class Create extends Component
{
    public $patients = [];
    public $anesthetics_allergy = false;
    public $penicillin_allergy = false;
    public $sulfonamides_allergy = false;
    public $sedatives_allergy = false;
    public $aspirin_allergy = false;
    public $others_allergy = false;
    public $indicate_medication = false;
    public $excessive_bleeding = false;
    public $heart_failure = false;
    public $tuberculosis = false;
    public $heart_attack = false;
    public $asthma = false;
    public $covid_19 = false;
    public $high_blood_pressure = false;
    public $arthritis = false;
    public $venereal_diseases = false;
    public $diabetes = false;
    public $heart_valves = false;
    public $thyroid_diseases = false;
    public $pacemaker = false;
    public $cancer = false;
    public $rheumatic_fever = false;
    public $adrenal_diseases = false;
    public $heart_murmur = false;
    public $radiotherapy = false;
    public $anemia = false;
    public $aids = false;
    public $hepatitis = false;
    public $chemotherapy = false;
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

    public function mount()
    {
        $this->patients = Patient::all();
    }

    public function save()
    {
        $this->validate();

        PersonalHistoryIII::create([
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

        session()->flash('message', __('Historia personal creada con éxito.'));

        return redirect()->route('personal-histories-iii.index');
    }

    public function render()
    {
        return view('livewire.personal-histories-iii.create');
    }
}