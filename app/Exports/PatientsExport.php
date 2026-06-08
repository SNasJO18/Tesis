<?php

namespace App\Exports;

use App\Models\Patient;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class PatientsExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize, WithStyles
{
    protected $patients;

    public function __construct($patients)
    {
        $this->patients = $patients;
    }

    public function collection()
    {
        return $this->patients;
    }

    public function headings(): array
    {
        return [
            'Cédula',
            'Historial Médico',
            'Nombre Completo',
            'Género',
            'Edad',
            'Fecha Nacimiento',
            'Lugar Nacimiento',
            'Dirección',
            'Teléfono',
            'Email',
            'Ocupación',
            'Estudiante',
            'Profesor',
            'Estado Aprobación',
            'Fecha Creación',
            'Fecha Actualización'
        ];
    }

    public function map($patient): array
    {
        return [
            $patient->dni,
            $patient->medical_history,
            $patient->first_name . ' ' . $patient->last_name,
            $patient->gender == 'male' ? 'Masculino' : 'Femenino',
            $patient->age,
            $patient->birthdate->format('d/m/Y'),
            $patient->place_of_birth,
            $patient->address,
            $patient->phone,
            $patient->email ?? 'N/A',
            $patient->job ?? 'N/A',
            $patient->student ? $patient->student->first_name . ' ' . $patient->student->last_name : 'N/A',
            $patient->teacher ? $patient->teacher->first_name . ' ' . $patient->teacher->last_name : 'N/A',
            $patient->teacher_seal ? 'Aprobado' : 'Pendiente',
            $patient->created_at->format('d/m/Y H:i'),
            $patient->updated_at->format('d/m/Y H:i')
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => [
                'font' => ['bold' => true],
                'fill' => ['fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID, 'startColor' => ['rgb' => 'D9D9D9']]
            ],
        ];
    }
}