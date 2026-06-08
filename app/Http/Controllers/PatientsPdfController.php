<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class PatientsPdfController extends Controller
{
    public function generatePdf(Request $request)
    {
        $filters = $request->query();
        
        $query = Patient::query();
        
        // Aplicar filtros
        if (!empty($filters['dni'])) {
            $query->where('dni', 'like', '%'.$filters['dni'].'%');
        }
        
        if (!empty($filters['first_name'])) {
            $query->where('first_name', 'like', '%'.$filters['first_name'].'%');
        }
        
        if (!empty($filters['last_name'])) {
            $query->where('last_name', 'like', '%'.$filters['last_name'].'%');
        }
        
        if (!empty($filters['gender'])) {
            $query->where('gender', $filters['gender']);
        }
        
        if (!empty($filters['min_age']) && !empty($filters['max_age'])) {
            $query->whereBetween('age', [$filters['min_age'], $filters['max_age']]);
        }
        
        if (!empty($filters['created_from']) && !empty($filters['created_to'])) {
            $query->whereBetween('created_at', [$filters['created_from'], $filters['created_to']]);
        }
        
        $patients = $query->get();
        
        $data = [
            'patients' => $patients,
            'date' => now()->format('d/m/Y'),
            'title' => 'REPORTE DE PACIENTES FILTRADOS',
            'university' => 'UNIVERSIDAD NACIONAL EXPERIMENTAL RÓMULO GALLEGOS',
            'area' => 'ÁREA DE CIENCIAS DE LA SALUD',
            'department' => 'DEPARTAMENTO DE ODONTOLOGÍA',
        ];

        $pdf = Pdf::loadView('livewire.pdf.patients-filtered', $data);
        
        return $pdf->setPaper('a4', 'portrait')
               ->setOption('isHtml5ParserEnabled', true)
               ->setOption('isRemoteEnabled', true)
               ->setOption('defaultFont', 'sans-serif')
               ->stream("reporte-pacientes-".now()->format('Y-m-d').".pdf");
    }
}