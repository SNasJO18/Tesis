<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use App\Models\Periodontogram;
use App\Models\PlaqueControl;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Date;

class PeriodontalPdfController extends Controller
{
    public function generatePdf(Patient $patient)
    {
        $latestPeriodontogram = Periodontogram::with('measurements')
            ->where('patient_id', $patient->id)
            ->latest()
            ->first();

        $plaqueControls = PlaqueControl::with(['teeth', 'bleedingRecords'])
            ->where('patient_id', $patient->id)
            ->orderBy('control_number', 'asc')
            ->get();

        $metrics = $this->calculateMetrics($latestPeriodontogram, $plaqueControls);

        $data = [
            'patient' => $patient,
            'latestPeriodontogram' => $latestPeriodontogram,
            'plaqueControls' => $plaqueControls,
            'metrics' => $metrics,
            'date' => Date::now()->format('d/m/Y'),
            'title' => 'REPORTE PERIODONTAL Y CONTROL DE PLACA',
            'university' => 'UNIVERSIDAD NACIONAL EXPERIMENTAL RÓMULO GALLEGOS',
            'area' => 'ÁREA DE CIENCIAS DE LA SALUD',
            'department' => 'DEPARTAMENTO DE ODONTOLOGÍA',
            'logo_unerg' => storage_path('app/public/unerg-logo.png'),
            'logo_odontologia' => storage_path('app/public/odontologia-logo.png'),
        ];

        $pdf = Pdf::loadView('livewire.pdf.periodontal-report', $data);

        return $pdf->setPaper('a4', 'portrait')
            ->setOption('isHtml5ParserEnabled', true)
            ->setOption('isRemoteEnabled', true)
            ->setOption('defaultFont', 'sans-serif')
            ->stream("reporte-periodontal-{$patient->medical_history}.pdf");
    }

    protected function calculateMetrics($periodontogram, $plaqueControls): array
    {
        $metrics = [
            'avg_ps' => 0, 'avg_nic' => 0, 'avg_mg' => 0, 'avg_ea' => 0,
            'active_pockets' => 0, 'severe_loss' => 0,
            'abscess_count' => 0, 'fistula_count' => 0,
            'mobility_count' => 0, 'furca_count' => 0,
            'missing_teeth' => 0, 'to_extract' => 0,
            'oleary_current' => 0, 'bleeding_percentage' => 0,
        ];

        if ($periodontogram) {
            $totalPS = $totalNIC = $totalMG = $totalEA = $count = 0;

            foreach ($periodontogram->measurements as $m) {
                $sd = $m->sites_data ?? [];
                if ($sd['absent'] ?? false) { $metrics['missing_teeth']++; continue; }
                if ($sd['to_extract'] ?? false) $metrics['to_extract']++;
                if ($m->abscess) $metrics['abscess_count']++;
                if ($m->fistula) $metrics['fistula_count']++;
                if (($sd['mobility'] ?? null) > 0) $metrics['mobility_count']++;
                if (($sd['furca'] ?? null) > 0) $metrics['furca_count']++;

                foreach (['vestibular', 'palatino'] as $face) {
                    foreach (['mesial', 'central', 'distal'] as $site) {
                        $s = $sd[$face][$site] ?? [];
                        if (!empty($s['ps']) && is_numeric($s['ps'])) {
                            $totalPS += (float) $s['ps'];
                            if ((float) $s['ps'] >= 4) $metrics['active_pockets']++;
                            $count++;
                        }
                        if (!empty($s['nic']) && is_numeric($s['nic'])) {
                            $totalNIC += (float) $s['nic'];
                            if ((float) $s['nic'] >= 5) $metrics['severe_loss']++;
                        }
                        if (!empty($s['mg']) && is_numeric($s['mg'])) $totalMG += (float) $s['mg'];
                        if (!empty($s['ea']) && is_numeric($s['ea'])) $totalEA += (float) $s['ea'];
                    }
                }
            }

            $metrics['avg_ps'] = $count > 0 ? round($totalPS / $count, 1) : 0;
            $metrics['avg_nic'] = $count > 0 ? round($totalNIC / $count, 1) : 0;
            $metrics['avg_mg'] = $count > 0 ? round($totalMG / $count, 1) : 0;
            $metrics['avg_ea'] = $count > 0 ? round($totalEA / $count, 1) : 0;
        }

        if ($plaqueControls->isNotEmpty()) {
            $metrics['oleary_current'] = (float) $plaqueControls->last()->plaque_index;

            $totalBleeding = 0;
            $totalFaces = 0;
            foreach ($plaqueControls->last()->bleedingRecords as $record) {
                if ($record->mesial) $totalFaces++;
                if ($record->distal) $totalFaces++;
                if ($record->vestibular) $totalFaces++;
                if ($record->lingual_palatal) $totalFaces++;
                if ($record->is_bleeding) $totalBleeding++;
            }
            $metrics['bleeding_percentage'] = $totalFaces > 0 ? round(($totalBleeding / $totalFaces) * 100, 1) : 0;
        }

        return $metrics;
    }
}
