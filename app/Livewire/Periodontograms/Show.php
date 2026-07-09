<?php

namespace App\Livewire\Periodontograms;

use Livewire\Component;
use Livewire\Attributes\Locked;
use App\Models\Periodontogram;

class Show extends Component
{
    public $periodontogram;

    #[Locked]
    public $svgPaths = [];
    #[Locked]
    public $teethMeta = [];

    private const TEETH_UPPER = ['18','17','16','15','14','13','12','11','21','22','23','24','25','26','27','28'];
    private const TEETH_LOWER = ['48','47','46','45','44','43','42','41','31','32','33','34','35','36','37','38'];
    private const MULTIRADICULAR = ['14','16','17','18','24','26','27','28','36','37','38','46','47','48'];

    public function mount($periodontogram_id)
    {
        $this->periodontogram = Periodontogram::with([
            'patient', 'student', 'teacher', 'measurements'
        ])->findOrFail($periodontogram_id);

        $this->buildTeethMeta();
    }

    protected function buildTeethMeta(): void
    {
        foreach (self::TEETH_UPPER as $i => $tooth) {
            $this->teethMeta[$tooth] = [
                'idx' => $i,
                'x' => $i < 8 ? (43 + $i * 36) : (341 + ($i - 8) * 36),
                'xCenter' => $i < 8 ? (58 + $i * 36) : (356 + ($i - 8) * 36),
                'multiradicular' => in_array($tooth, self::MULTIRADICULAR),
                'isUpper' => true,
            ];
        }
        foreach (self::TEETH_LOWER as $i => $tooth) {
            $this->teethMeta[$tooth] = [
                'idx' => $i,
                'x' => $i < 8 ? (43 + $i * 36) : (341 + ($i - 8) * 36),
                'xCenter' => $i < 8 ? (58 + $i * 36) : (356 + ($i - 8) * 36),
                'multiradicular' => in_array($tooth, self::MULTIRADICULAR),
                'isUpper' => false,
            ];
        }
    }

    public function render()
    {
        $measurementsByTooth = $this->periodontogram->measurements->keyBy('tooth_number');
        $allTeeth = array_merge(self::TEETH_UPPER, self::TEETH_LOWER);

        $enrichedMeasurements = [];
        foreach ($allTeeth as $tooth) {
            $m = $measurementsByTooth->get($tooth);
            $sd = $m ? ($m->sites_data ?? []) : [];

            $enrichedMeasurements[$tooth] = [
                'absent' => $sd['absent'] ?? false,
                'to_extract' => $sd['to_extract'] ?? false,
                'implant_type' => $m ? $m->implant_type : null,
                'root_canal_status' => $sd['root_canal_status'] ?? null,
                'intraradicular_post' => $sd['intraradicular_post'] ?? false,
                'indications' => $sd['indications'] ?? null,
                'mobility' => $sd['mobility'] ?? null,
                'abscess' => $m ? $m->abscess : false,
                'fistula' => $m ? $m->fistula : false,
                'abrasion' => $sd['abrasion'] ?? false,
                'erosion' => $sd['erosion'] ?? false,
                'attrition' => $sd['attrition'] ?? false,
                'fracture' => $sd['fracture'] ?? false,
                'food_impaction' => $sd['food_impaction'] ?? false,
                'malposition' => $sd['malposition'] ?? null,
                'furca' => $sd['furca'] ?? null,
                'seibert_class' => $sd['seibert_class'] ?? null,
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
                'ps' => $m ? $m->ps : null,
                'mg' => $m ? $m->mg : null,
                'nic' => $m ? $m->nic : null,
                'ea' => $m ? $m->ea : null,
            ];
        }

        $this->computeSvgPaths($enrichedMeasurements);

        $averages = $this->calculateAverages($enrichedMeasurements);

        $upperQ1 = array_slice(self::TEETH_UPPER, 0, 8);
        $upperQ2 = array_slice(self::TEETH_UPPER, 8, 8);
        $lowerQ4 = array_slice(self::TEETH_LOWER, 0, 8);
        $lowerQ3 = array_slice(self::TEETH_LOWER, 8, 8);

        return view('livewire.periodontograms.show', [
            'enrichedMeasurements' => $enrichedMeasurements,
            'averages' => $averages,
            'permanentUpper' => self::TEETH_UPPER,
            'permanentLower' => self::TEETH_LOWER,
            'upperQ1' => $upperQ1,
            'upperQ2' => $upperQ2,
            'lowerQ4' => $lowerQ4,
            'lowerQ3' => $lowerQ3,
            'upperTableTeeth' => array_merge($upperQ1, ['gap'], $upperQ2),
            'lowerTableTeeth' => array_merge($lowerQ4, ['gap'], $lowerQ3),
        ]);
    }

    protected function computeSvgPaths(array $enrichedMeasurements): void
    {
        $pxPerMm = 3; $baseY = 110;

        $compute = function($teeth, $face) use ($enrichedMeasurements, $pxPerMm, $baseY) {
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
                $mgY = $baseY + ($mgAvg * $pxPerMm);
                $mgPoints[] = "{$x},{$mgY}";

                $psAvg = (((float) ($site['mesial']['ps'] ?? 0)) + ((float) ($site['central']['ps'] ?? 0)) + ((float) ($site['distal']['ps'] ?? 0))) / 3;
                $psY = $baseY + ($mgAvg * $pxPerMm) + ($psAvg * $pxPerMm);
                $psPoints[] = "{$x},{$psY}";

                if ($firstIdx === null) {
                    $firstIdx = $i;
                    $mgFirstY = $mgY; $psFirstY = $psY;
                }
                $lastIdx = $i;
                $mgLastY = $mgY; $psLastY = $psY;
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

        [$this->svgPaths['mg_upper_v'], $this->svgPaths['ps_upper_v']] = $compute(self::TEETH_UPPER, 'vestibular');
        [$this->svgPaths['mg_upper_p'], $this->svgPaths['ps_upper_p']] = $compute(self::TEETH_UPPER, 'palatino');
        [$this->svgPaths['mg_lower_v'], $this->svgPaths['ps_lower_v']] = $compute(self::TEETH_LOWER, 'vestibular');
        [$this->svgPaths['mg_lower_l'], $this->svgPaths['ps_lower_l']] = $compute(self::TEETH_LOWER, 'palatino');
    }

    protected function calculateAverages(array $enrichedMeasurements): array
    {
        $totalPS = $totalNIC = $count = 0;
        foreach ($enrichedMeasurements as $data) {
            if ($data['absent'] ?? false) continue;
            foreach (['vestibular','palatino'] as $cara) {
                foreach (['mesial','central','distal'] as $sitio) {
                    $s = $data[$cara][$sitio] ?? [];
                    if (!empty($s['ps']) && is_numeric($s['ps'])) {
                        $totalPS += (float) $s['ps']; $count++;
                    }
                    if (!empty($s['nic']) && is_numeric($s['nic'])) {
                        $totalNIC += (float) $s['nic'];
                    }
                }
            }
        }
        return [
            'avg_ps' => $count > 0 ? round($totalPS / $count, 1) : 0,
            'avg_nic' => $count > 0 ? round($totalNIC / $count, 1) : 0,
        ];
    }
}
