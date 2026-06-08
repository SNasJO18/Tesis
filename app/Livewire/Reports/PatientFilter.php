<?php

namespace App\Livewire\Reports;

use Livewire\Component;
use Livewire\Attributes\Url;
use App\Models\Patient;

class PatientFilter extends Component
{
    #[Url] 
    public $dni = '';
    
    #[Url]
    public $first_name = '';
    
    #[Url]
    public $last_name = '';
    
    #[Url]
    public $gender = '';
    
    #[Url]
    public $min_age = '';
    
    #[Url]
    public $max_age = '';
    
    #[Url]
    public $created_from = '';
    
    #[Url]
    public $created_to = '';
    
    public function resetFilters()
    {
        $this->reset();
    }

    public function render()
    {
        $query = Patient::query()
            ->when($this->dni, fn($q) => $q->where('dni', 'like', '%'.$this->dni.'%'))
            ->when($this->first_name, fn($q) => $q->where('first_name', 'like', '%'.$this->first_name.'%'))
            ->when($this->last_name, fn($q) => $q->where('last_name', 'like', '%'.$this->last_name.'%'))
            ->when($this->gender, fn($q) => $q->where('gender', $this->gender))
            ->when($this->min_age && $this->max_age, 
                fn($q) => $q->whereBetween('age', [$this->min_age, $this->max_age]))
            ->when($this->created_from && $this->created_to, 
                fn($q) => $q->whereBetween('created_at', [$this->created_from, $this->created_to]));

        $patients = $query->paginate(10);

        return view('livewire.reports.patient-filter', [
            'patients' => $patients,
            'totalPatients' => $patients->total(),
            'maleCount' => Patient::where('gender', 'male')->count(),
            'femaleCount' => Patient::where('gender', 'female')->count(),
        ]);
    }
}