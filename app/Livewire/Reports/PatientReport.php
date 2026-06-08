<?php

namespace App\Livewire\Reports;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Patient;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\PatientsExport;

class PatientReport extends Component
{
    use WithPagination;

    public $filters = [
        'dni' => '',
        'first_name' => '',
        'last_name' => '',
        'gender' => '',
        'min_age' => null,
        'max_age' => null,
        'approved' => '',
        'created_from' => null,
        'created_to' => null,
        'updated_from' => null,
        'updated_to' => null,
    ];

    public function resetFilters()
    {
        $this->reset('filters');
        $this->resetPage();
    }

    public function exportExcel()
    {
        $patients = $this->getFilteredPatients()->get();
        return Excel::download(new PatientsExport($patients), 'reporte_pacientes_' . now()->format('Y-m-d_H-i-s') . '.xlsx');
    }

    public function getFilteredPatients()
    {
        return Patient::query()
            ->when($this->filters['dni'], fn($query, $dni) => $query->where('dni', 'like', "%{$dni}%"))
            ->when($this->filters['first_name'], fn($query, $firstName) => $query->where('first_name', 'like', "%{$firstName}%"))
            ->when($this->filters['last_name'], fn($query, $lastName) => $query->where('last_name', 'like', "%{$lastName}%"))
            ->when($this->filters['gender'], fn($query, $gender) => $query->where('gender', $gender))
            ->when($this->filters['min_age'], fn($query) => $query->where('age', '>=', $this->filters['min_age']))
            ->when($this->filters['max_age'], fn($query) => $query->where('age', '<=', $this->filters['max_age']))
            ->when($this->filters['approved'], fn($query, $approved) => $query->where('teacher_seal', $approved === 'approved'))
            ->when($this->filters['created_from'], fn($query) => $query->whereDate('created_at', '>=', $this->filters['created_from']))
            ->when($this->filters['created_to'], fn($query) => $query->whereDate('created_at', '<=', $this->filters['created_to']))
            ->when($this->filters['updated_from'], fn($query) => $query->whereDate('updated_at', '>=', $this->filters['updated_from']))
            ->when($this->filters['updated_to'], fn($query) => $query->whereDate('updated_at', '<=', $this->filters['updated_to']))
            ->with(['student', 'teacher'])
            ->orderBy('created_at', 'desc');
    }

    public function render()
    {
        $patients = $this->getFilteredPatients()->paginate(10);

        return view('livewire.reports.patient-report', [
            'patients' => $patients,
        ]);
    }
}