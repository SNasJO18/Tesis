<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Date;
use App\Models\ClinicalData;
use App\Models\FamilyHistory;
use App\Models\PersonalHistoryI;
use App\Models\PersonalHistoryII;
use App\Models\PersonalHistoryIII;
use App\Models\PersonalHistoryIV;
use App\Models\PersonalHistoryV;
use App\Models\ClinicalFinding;
use App\Models\Tissue;
use App\Models\GumEtiologicalFactor;
use App\Models\MandibularDisorder;
use App\Models\OcclusalExamination;
use App\Models\OtherRecord;





class PatientPdfController extends Controller
{
    public function __invoke(Patient $patient)
    {
        // Obtener todos los datos relacionados del paciente
        $clinicalData = ClinicalData::where('patient_id', $patient->id)->first();
        $familyHistory = FamilyHistory::where('patient_id', $patient->id)->first();
        $personalHistoryI = PersonalHistoryI::where('patient_id', $patient->id)->first();
        $personalHistoryII = PersonalHistoryII::where('patient_id', $patient->id)->first();
        $personalHistoryIII = PersonalHistoryIII::where('patient_id', $patient->id)->first();
        $personalHistoryIV = PersonalHistoryIV::where('patient_id', $patient->id)->first();
        $personalHistoryV = PersonalHistoryV::where('patient_id', $patient->id)->first();
        $clinicalFinding = ClinicalFinding::where('patient_id', $patient->id)->first();
        $tissueRecord = Tissue::where('patient_id', $patient->id)->first();
        $gumEtiologicalFactors = GumEtiologicalFactor::where('patient_id', $patient->id)->first();
        $mandibularDisorder = MandibularDisorder::where('patient_id', $patient->id)->first();
        $occlusalExamination = OcclusalExamination::where('patient_id', $patient->id)->first();
        $otherRecord = OtherRecord::where('patient_id', $patient->id)->first();


        $data = [
            'patient' => $patient,
            'clinicalData' => $clinicalData,
            'familyHistory' => $familyHistory,
            'personalHistoryI' => $personalHistoryI,
            'personalHistoryII' => $personalHistoryII,
            'personalHistoryIII' => $personalHistoryIII,
            'personalHistoryIV' => $personalHistoryIV,
            'personalHistoryV' => $personalHistoryV,
            'clinicalFinding' => $clinicalFinding,
            'tissueRecord' => $tissueRecord,
            'gumEtiologicalFactors' => $gumEtiologicalFactors,
            'mandibularDisorder' => $mandibularDisorder,
            'occlusalExamination' => $occlusalExamination,
            'otherRecord' => $otherRecord,
            'date' => Date::now()->format('d/m/Y'),
            'title' => 'HISTORIA CLÍNICA GENERAL DEL PACIENTE', 
            'university' => 'UNIVERSIDAD NACIONAL EXPERIMENTAL RÓMULO GALLEGOS',
            'area' => 'ÁREA DE CIENCIAS DE LA SALUD',
            'department' => 'DEPARTAMENTO DE ODONTOLOGÍA',
            'logo_unerg' => storage_path('app/public/unerg-logo.png'),
            'logo_odontologia' => storage_path('app/public/odontologia-logo.png')
        ];

        // Generar el PDF
        $pdf = Pdf::loadView('livewire.pdf.patient', $data);
        
        return $pdf->setPaper('a4', 'portrait')
               ->setOption('isHtml5ParserEnabled', true)
               ->setOption('isRemoteEnabled', true)
               ->setOption('defaultFont', 'sans-serif')
               ->stream("historia-paciente-{$patient->medical_history}.pdf");
    }
}