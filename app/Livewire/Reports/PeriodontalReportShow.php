<?php

namespace App\Livewire\Reports;

use Livewire\Component;
use Livewire\Attributes\Locked;
use App\Models\Patient;
use App\Models\Periodontogram;
use App\Models\PlaqueControl;

class PeriodontalReportShow extends Component
{
    #[Locked]
    public $patient;

    #[Locked]
    public $latestPeriodontogram;

    #[Locked]
    public $plaqueControls = [];

    #[Locked]
    public $svgPaths = [];

    #[Locked]
    public $enrichedMeasurements = [];

    public $patientId;
    public $metrics = [];
    public $activeTab = 'summary';

    private const TEETH_UPPER = ['18','17','16','15','14','13','12','11','21','22','23','24','25','26','27','28'];
    private const TEETH_LOWER = ['48','47','46','45','44','43','42','41','31','32','33','34','35','36','37','38'];
    private const MULTIRADICULAR = ['14','16','17','18','24','26','27','28','36','37','38','46','47','48'];

    public function mount(Patient $patient)
    {
        $this->patient = $patient;
        $this->patientId = $patient->id;

        $this->latestPeriodontogram = Periodontogram::with('measurements')
            ->where('patient_id', $patient->id)
            ->latest()
            ->first();

        $this->plaqueControls = PlaqueControl::with(['teeth', 'bleedingRecords'])
            ->where('patient_id', $patient->id)
            ->orderBy('control_number', 'asc')
            ->get();

        if ($this->latestPeriodontogram) {
            $this->buildEnrichedMeasurements();
            $this->computeSvgPaths($this->enrichedMeasurements);
        }

        $this->calculateMetrics();
    }

    protected function buildEnrichedMeasurements(): void
    {
        $measurementsByTooth = $this->latestPeriodontogram->measurements->keyBy('tooth_number');
        $allTeeth = array_merge(self::TEETH_UPPER, self::TEETH_LOWER);

        foreach ($allTeeth as $tooth) {
            $m = $measurementsByTooth->get($tooth);
            $sd = $m ? ($m->sites_data ?? []) : [];
            $impType = $m ? $m->implant_type : null;
            $implantPaths = $this->getImplantPaths($tooth, $impType);

            $this->enrichedMeasurements[$tooth] = [
                'absent' => $sd['absent'] ?? false,
                'to_extract' => $sd['to_extract'] ?? false,
                'implant_type' => $impType,
                'implant_path_v' => $implantPaths['v'],
                'implant_path_l' => $implantPaths['l'],
                'root_canal_status' => $sd['root_canal_status'] ?? null,
                'mobility' => $sd['mobility'] ?? null,
                'abscess' => $m ? $m->abscess : false,
                'fistula' => $m ? $m->fistula : false,
                'furca' => $sd['furca'] ?? null,
                'vestibular' => [
                    'mesial' => $sd['vestibular']['mesial'] ?? ['mg'=>null,'ps'=>null,'nic'=>null,'ea'=>null],
                    'central' => $sd['vestibular']['central'] ?? ['mg'=>null,'ps'=>null,'nic'=>null,'ea'=>null],
                    'distal' => $sd['vestibular']['distal'] ?? ['mg'=>null,'ps'=>null,'nic'=>null,'ea'=>null],
                ],
                'palatino' => [
                    'mesial' => $sd['palatino']['mesial'] ?? ['mg'=>null,'ps'=>null,'nic'=>null,'ea'=>null],
                    'central' => $sd['palatino']['central'] ?? ['mg'=>null,'ps'=>null,'nic'=>null,'ea'=>null],
                    'distal' => $sd['palatino']['distal'] ?? ['mg'=>null,'ps'=>null,'nic'=>null,'ea'=>null],
                ],
            ];
        }
    }

    protected function computeSvgPaths(array $enrichedMeasurements): void
    {
        $pxPerMm = 3;

        $compute = function($teeth, $face, $direction = 1, $baseY = 110) use ($enrichedMeasurements, $pxPerMm) {
            $mgPoints = []; $psPoints = [];
            $firstIdx = $lastIdx = null;
            $mgFirstY = $mgLastY = $psFirstY = $psLastY = null;

            foreach ($teeth as $i => $tooth) {
                $data = $enrichedMeasurements[$tooth] ?? null;
                if (!$data || ($data['absent'] ?? false)) continue;
                $site = $data[$face] ?? null;
                if (!$site) continue;

                $x = $i < 8 ? (58 + $i * 36) : (356 + ($i - 8) * 36);

                $mgAvg = (((float) ($site['mesial']['mg'] ?? 0)) + ((float) ($site['central']['mg'] ?? 0)) + ((float) ($site['distal']['mg'] ?? 0))) / 3;
                $mgY = $baseY + $direction * ($mgAvg * $pxPerMm);
                $mgPoints[] = "{$x},{$mgY}";

                $psAvg = (((float) ($site['mesial']['ps'] ?? 0)) + ((float) ($site['central']['ps'] ?? 0)) + ((float) ($site['distal']['ps'] ?? 0))) / 3;
                $psY = $baseY + $direction * (($mgAvg * $pxPerMm) + ($psAvg * $pxPerMm));
                $psPoints[] = "{$x},{$psY}";

                if ($firstIdx === null) {
                    $firstIdx = $i; $mgFirstY = $mgY; $psFirstY = $psY;
                }
                $lastIdx = $i; $mgLastY = $mgY; $psLastY = $psY;
            }

            $extend = 35;
            $mgPath = ''; $psPath = '';
            if (!empty($mgPoints) && $firstIdx !== null) {
                $firstX = ($firstIdx < 8 ? (58 + $firstIdx * 36) : (356 + ($firstIdx - 8) * 36)) - $extend;
                $lastX  = ($lastIdx  < 8 ? (58 + $lastIdx  * 36) : (356 + ($lastIdx  - 8) * 36)) + $extend;
                array_unshift($mgPoints, "{$firstX},{$mgFirstY}");
                $mgPoints[] = "{$lastX},{$mgLastY}";
                $mgPath = 'M ' . implode(' L ', $mgPoints);
            }
            if (!empty($psPoints) && $firstIdx !== null) {
                $firstX = ($firstIdx < 8 ? (58 + $firstIdx * 36) : (356 + ($firstIdx - 8) * 36)) - $extend;
                $lastX  = ($lastIdx  < 8 ? (58 + $lastIdx  * 36) : (356 + ($lastIdx  - 8) * 36)) + $extend;
                array_unshift($psPoints, "{$firstX},{$psFirstY}");
                $psPoints[] = "{$lastX},{$psLastY}";
                $psPath = 'M ' . implode(' L ', $psPoints);
            }

            return [$mgPath, $psPath];
        };

        [$this->svgPaths['mg_upper_v'], $this->svgPaths['ps_upper_v']] = $compute(self::TEETH_UPPER, 'vestibular', -1);
        [$this->svgPaths['mg_upper_p'], $this->svgPaths['ps_upper_p']] = $compute(self::TEETH_UPPER, 'palatino', -1);
        [$this->svgPaths['mg_lower_v'], $this->svgPaths['ps_lower_v']] = $compute(self::TEETH_LOWER, 'vestibular', 1, 100);
        [$this->svgPaths['mg_lower_l'], $this->svgPaths['ps_lower_l']] = $compute(self::TEETH_LOWER, 'palatino', 1, 100);
    }

    protected function getImplantPaths($tooth, $implantType): array
    {
        if (!$implantType) return ['v' => null, 'l' => null];
        $n = (int) $tooth;
        $upper = ($n >= 11 && $n <= 18) || ($n >= 21 && $n <= 28);
        $pathV = "/implantes/gris/i{$tooth}" . ($upper ? '' : 'b') . ".png";
        $pathL = "/implantes/gris/i{$tooth}" . ($upper ? 'b' : '') . ".png";
        return ['v' => $pathV, 'l' => $pathL];
    }

    protected function calculateMetrics(): void
    {
        $metrics = [
            'avg_ps' => 0,
            'avg_nic' => 0,
            'avg_mg' => 0,
            'avg_ea' => 0,
            'active_pockets' => 0,
            'severe_loss' => 0,
            'abscess_count' => 0,
            'fistula_count' => 0,
            'mobility_count' => 0,
            'furca_count' => 0,
            'missing_teeth' => 0,
            'to_extract' => 0,
            'oleary_history' => [],
            'oleary_current' => 0,
            'bleeding_percentage' => 0,
            'quadrant_oleary' => [
                'upper_right' => 0,
                'upper_left' => 0,
                'lower_right' => 0,
                'lower_left' => 0,
            ],
        ];

        if ($this->latestPeriodontogram) {
            $totalPS = $totalNIC = $totalMG = $totalEA = $count = 0;

            foreach ($this->latestPeriodontogram->measurements as $m) {
                $sd = $m->sites_data ?? [];

                if ($sd['absent'] ?? false) {
                    $metrics['missing_teeth']++;
                    continue;
                }

                if ($sd['to_extract'] ?? false) {
                    $metrics['to_extract']++;
                }

                if ($m->abscess) $metrics['abscess_count']++;
                if ($m->fistula) $metrics['fistula_count']++;

                $mobility = $sd['mobility'] ?? null;
                if ($mobility && $mobility > 0) $metrics['mobility_count']++;

                $furca = $sd['furca'] ?? null;
                if ($furca && $furca > 0) $metrics['furca_count']++;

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
                        if (!empty($s['mg']) && is_numeric($s['mg'])) {
                            $totalMG += (float) $s['mg'];
                        }
                        if (!empty($s['ea']) && is_numeric($s['ea'])) {
                            $totalEA += (float) $s['ea'];
                        }
                    }
                }
            }

            $metrics['avg_ps'] = $count > 0 ? round($totalPS / $count, 1) : 0;
            $metrics['avg_nic'] = $count > 0 ? round($totalNIC / $count, 1) : 0;
            $metrics['avg_mg'] = $count > 0 ? round($totalMG / $count, 1) : 0;
            $metrics['avg_ea'] = $count > 0 ? round($totalEA / $count, 1) : 0;
        }

        if ($this->plaqueControls->isNotEmpty()) {
            $latestControl = $this->plaqueControls->last();
            $metrics['oleary_current'] = (float) $latestControl->plaque_index;

            foreach ($this->plaqueControls as $control) {
                $metrics['oleary_history'][] = [
                    'control_number' => $control->control_number,
                    'plaque_index' => (float) $control->plaque_index,
                    'date' => $control->control_date->format('d/m/Y'),
                ];
            }

            $totalBleeding = 0;
            $totalFaces = 0;
            foreach ($latestControl->bleedingRecords as $record) {
                if ($record->mesial) $totalFaces++;
                if ($record->distal) $totalFaces++;
                if ($record->vestibular) $totalFaces++;
                if ($record->lingual_palatal) $totalFaces++;
                if ($record->is_bleeding) $totalBleeding++;
            }
            $metrics['bleeding_percentage'] = $totalFaces > 0 ? round(($totalBleeding / $totalFaces) * 100, 1) : 0;

            $quadrantCounts = [
                'upper_right' => ['total' => 0, 'plaque' => 0],
                'upper_left' => ['total' => 0, 'plaque' => 0],
                'lower_right' => ['total' => 0, 'plaque' => 0],
                'lower_left' => ['total' => 0, 'plaque' => 0],
            ];

            foreach ($latestControl->teeth as $tooth) {
                $num = (int) $tooth->tooth_number;
                $quadrant = match(true) {
                    $num >= 11 && $num <= 18 => 'upper_right',
                    $num >= 21 && $num <= 28 => 'upper_left',
                    $num >= 41 && $num <= 48 => 'lower_right',
                    $num >= 31 && $num <= 38 => 'lower_left',
                    default => 'upper_right',
                };

                $faces = [$tooth->mesial, $tooth->distal, $tooth->vestibular, $tooth->lingual_palatal];
                $quadrantCounts[$quadrant]['total'] += count($faces);
                $quadrantCounts[$quadrant]['plaque'] += count(array_filter($faces));
            }

            foreach ($quadrantCounts as $q => $data) {
                $metrics['quadrant_oleary'][$q] = $data['total'] > 0
                    ? round(($data['plaque'] / $data['total']) * 100, 1)
                    : 0;
            }
        }

        $this->metrics = $metrics;
    }

    public function render()
    {
        $upperQ1 = array_slice(self::TEETH_UPPER, 0, 8);
        $upperQ2 = array_slice(self::TEETH_UPPER, 8, 8);
        $lowerQ4 = array_slice(self::TEETH_LOWER, 0, 8);
        $lowerQ3 = array_slice(self::TEETH_LOWER, 8, 8);

        return view('livewire.reports.periodontal-report-show', [
            'metrics' => $this->metrics,
            'enrichedMeasurements' => $this->enrichedMeasurements,
            'svgPaths' => $this->svgPaths,
            'upperQ1' => $upperQ1,
            'upperQ2' => $upperQ2,
            'lowerQ4' => $lowerQ4,
            'lowerQ3' => $lowerQ3,
        ]);
    }
}
