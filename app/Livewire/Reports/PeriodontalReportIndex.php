<?php

namespace App\Livewire\Reports;

use Livewire\Component;
use Livewire\Attributes\Url;
use App\Models\Patient;

class PeriodontalReportIndex extends Component
{
    #[Url]
    public $dni = '';

    #[Url]
    public $first_name = '';

    #[Url]
    public $last_name = '';

    public function resetFilters()
    {
        $this->reset();
    }

    public function render()
    {
        $query = Patient::query()
            ->when($this->dni, fn($q) => $q->where('dni', 'like', '%'.$this->dni.'%'))
            ->when($this->first_name, fn($q) => $q->where('first_name', 'like', '%'.$this->first_name.'%'))
            ->when($this->last_name, fn($q) => $q->where('last_name', 'like', '%'.$this->last_name.'%'));

        $patients = $query->paginate(10);

        return view('livewire.reports.periodontal-report-index', [
            'patients' => $patients,
        ]);
    }
}
