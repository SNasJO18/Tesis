<?php

namespace App\Livewire\Periodontograms;

use Livewire\Component;
use Livewire\Attributes\Locked;
use App\Models\Periodontogram;
use App\Models\PeriodontalMeasurement;
use App\Models\Patient;
use App\Models\User;
use App\Traits\ResolvesUsers;
use Illuminate\Support\Facades\Auth;

class Update extends Component
{
    use ResolvesUsers;

    public $periodontogram;
    public $pd_history;
    public $patient_dni;
    public $classification_seibert;
    public $biotype_gingival;
    public $observations;

    public $student_user_dni;
    public $teacher_user_name;
    public $isStudent = false;
    public $isTeacher = false;

    public $measurements = [];
    public $avg_ps = 0;
    public $avg_nic = 0;
    public $selectedTooth = null;

    #[Locked]
    public $patients = [];
    #[Locked]
    public $students = [];
    #[Locked]
    public $teachers = [];
    #[Locked]
    public $svgPaths = [];
    #[Locked]
    public $teethMeta = [];

    private const TEETH_UPPER = ['18','17','16','15','14','13','12','11','21','22','23','24','25','26','27','28'];
    private const TEETH_LOWER = ['48','47','46','45','44','43','42','41','31','32','33','34','35','36','37','38'];
    private const MULTIRADICULAR = ['14','16','17','18','24','26','27','28','36','37','38','46','47','48'];
    private const FACES = ['vestibular','palatino'];
    private const SITES = ['mesial','central','distal'];

    protected function rules()
    {
        $rules = [
            'pd_history' => 'required|string|max:255|unique:periodontograms,pd_history,' . $this->periodontogram->id,
            'patient_dni' => [
                'required',
                'exists:patients,dni',
                function ($attribute, $value, $fail) {
                    $patient = Patient::where('dni', $value)->first();
                    if (!$patient) {
                        $fail('No se encontró un paciente con este DNI.');
                    }
                },
            ],
            'classification_seibert' => 'nullable|in:Clase I,Clase II,Clase III',
            'biotype_gingival' => 'nullable|in:Delgado,Medio,Grueso',
            'observations' => 'nullable|string',
            'teacher_user_name' => $this->teacherValidationRule(),
        ];

        if (!$this->isStudent) {
            $rules['student_user_dni'] = $this->studentValidationRule();
        }

        return $rules;
    }

    public function mount($periodontogram_id)
    {
        $this->buildTeethMeta();

        $this->patients = Patient::all(['id', 'dni', 'first_name', 'last_name', 'medical_history']);
        $this->students = User::role('estudiante')->get(['id', 'dni', 'name', 'last_name']);
        $this->teachers = User::role('profesor')->get(['id', 'name', 'last_name']);

        $this->periodontogram = Periodontogram::with('measurements')->findOrFail($periodontogram_id);

        $this->pd_history = $this->periodontogram->pd_history;
        $this->patient_dni = $this->periodontogram->patient->dni;
        $this->classification_seibert = $this->periodontogram->classification_seibert;
        $this->biotype_gingival = $this->periodontogram->biotype_gingival;
        $this->observations = $this->periodontogram->observations;

        $user = Auth::user();
        $this->isStudent = $user && $user->hasRole('estudiante');
        $this->isTeacher = $user && $user->hasRole('profesor');

        if ($this->isStudent) {
            $this->student_user_dni = $user->dni;
        } else {
            $this->student_user_dni = $this->periodontogram->student->dni;
        }

        if ($this->isTeacher) {
            $this->teacher_user_name = $user->name . ' ' . $user->last_name;
        } else {
            $this->teacher_user_name = $this->periodontogram->teacher->name . ' ' . $this->periodontogram->teacher->last_name;
        }

        $this->initializeMeasurements();
        $this->computeSvgPaths();
        $this->calculateAverages();
    }

    protected function buildTeethMeta(): void
    {
        foreach (self::TEETH_UPPER as $i => $tooth) {
            $this->teethMeta[$tooth] = [
                'idx' => $i,
                'x' => $i < 8 ? (140 + $i * 28) : (692 + ($i - 8) * 28),
                'xCenter' => $i < 8 ? (152 + $i * 28) : (704 + ($i - 8) * 28),
                'multiradicular' => in_array($tooth, self::MULTIRADICULAR),
                'isUpper' => true,
            ];
        }
        foreach (self::TEETH_LOWER as $i => $tooth) {
            $this->teethMeta[$tooth] = [
                'idx' => $i,
                'x' => $i < 8 ? (140 + $i * 28) : (692 + ($i - 8) * 28),
                'xCenter' => $i < 8 ? (152 + $i * 28) : (704 + ($i - 8) * 28),
                'multiradicular' => in_array($tooth, self::MULTIRADICULAR),
                'isUpper' => false,
            ];
        }
    }

    protected function initializeMeasurements(): void
    {
        $allTeeth = array_merge(self::TEETH_UPPER, self::TEETH_LOWER);

        foreach ($allTeeth as $tooth) {
            $existing = $this->periodontogram->measurements->where('tooth_number', $tooth)->first();
            $sd = $existing ? ($existing->sites_data ?? []) : [];

            $this->measurements[$tooth] = [
                'absent' => $sd['absent'] ?? false,
                'to_extract' => $sd['to_extract'] ?? false,
                'implant_type' => $existing ? $existing->implant_type : null,
                'root_canal_status' => $sd['root_canal_status'] ?? null,
                'intraradicular_post' => $sd['intraradicular_post'] ?? false,
                'indications' => $sd['indications'] ?? null,
                'indications_s' => $sd['indications'] !== null && in_array('s', explode(',', $sd['indications'])),
                'indications_h' => $sd['indications'] !== null && in_array('h', explode(',', $sd['indications'])),
                'indications_p' => $sd['indications'] !== null && in_array('p', explode(',', $sd['indications'])),
                'mobility' => $sd['mobility'] ?? null,
                'abscess' => $existing ? $existing->abscess : false,
                'fistula' => $existing ? $existing->fistula : false,
                'abrasion' => $sd['abrasion'] ?? false,
                'erosion' => $sd['erosion'] ?? false,
                'attrition' => $sd['attrition'] ?? false,
                'fracture' => $sd['fracture'] ?? false,
                'food_impaction' => $sd['food_impaction'] ?? false,
                'malposition' => $sd['malposition'] ?? null,
                'furca' => $sd['furca'] ?? null,
                'seibert_class' => $sd['seibert_class'] ?? null,
                'vestibular' => [
                    'mesial'   => $sd['vestibular']['mesial']   ?? ['mg'=>null, 'ps'=>null, 'nic'=>null, 'ea'=>null],
                    'central'  => $sd['vestibular']['central']  ?? ['mg'=>null, 'ps'=>null, 'nic'=>null, 'ea'=>null],
                    'distal'   => $sd['vestibular']['distal']   ?? ['mg'=>null, 'ps'=>null, 'nic'=>null, 'ea'=>null],
                ],
                'palatino' => [
                    'mesial'   => $sd['palatino']['mesial']   ?? ['mg'=>null, 'ps'=>null, 'nic'=>null, 'ea'=>null],
                    'central'  => $sd['palatino']['central']  ?? ['mg'=>null, 'ps'=>null, 'nic'=>null, 'ea'=>null],
                    'distal'   => $sd['palatino']['distal']   ?? ['mg'=>null, 'ps'=>null, 'nic'=>null, 'ea'=>null],
                ],
            ];
        }
    }

    public function computeSvgPaths(): void
    {
        $svgPath = function($teeth, $face, $baseY, $pxPerMm, $type, $direction = 1) {
            $points = [];
            $firstIdx = null; $lastIdx = null; $firstY = null; $lastY = null;

            foreach ($teeth as $i => $tooth) {
                $data = $this->measurements[$tooth] ?? null;
                if (!$data || ($data['absent'] ?? false)) continue;
                $site = $data[$face] ?? null;
                if (!$site) continue;

                $valMes = is_numeric($site['mesial'][$type] ?? null) ? (float) $site['mesial'][$type] : 0;
                $valCen = is_numeric($site['central'][$type] ?? null) ? (float) $site['central'][$type] : 0;
                $valDis = is_numeric($site['distal'][$type] ?? null) ? (float) $site['distal'][$type] : 0;
                $avg = ($valMes + $valCen + $valDis) / 3;

                $x = ($i < 8 ? (58 + $i * 36) : (356 + ($i - 8) * 36));
                $y = $baseY;
                if ($type === 'mg') {
                    $y = $baseY + $direction * ($avg * 3);
                } elseif ($type === 'ps') {
                    $mgAvg = (((float) ($site['mesial']['mg'] ?? 0)) + ((float) ($site['central']['mg'] ?? 0)) + ((float) ($site['distal']['mg'] ?? 0))) / 3;
                    $y = $baseY + $direction * (($mgAvg * 3) + ($avg * 3));
                }

                if ($firstIdx === null) { $firstIdx = $i; $firstY = $y; }
                $lastIdx = $i; $lastY = $y;
                $points[] = "{$x},{$y}";
            }

            if (empty($points)) return '';

            $firstX = ($firstIdx < 8 ? (58 + $firstIdx * 36) : (356 + ($firstIdx - 8) * 36)) - 35;
            $lastX  = ($lastIdx  < 8 ? (58 + $lastIdx  * 36) : (356 + ($lastIdx  - 8) * 36)) + 35;

            array_unshift($points, "{$firstX},{$firstY}");
            $points[] = "{$lastX},{$lastY}";

            return 'M ' . implode(' L ', $points);
        };

        $this->svgPaths = [
            'mg_upper_v' => $svgPath(self::TEETH_UPPER, 'vestibular', 110, 3, 'mg', -1),
            'ps_upper_v' => $svgPath(self::TEETH_UPPER, 'vestibular', 110, 3, 'ps', -1),
            'mg_upper_p' => $svgPath(self::TEETH_UPPER, 'palatino', 110, 3, 'mg', -1),
            'ps_upper_p' => $svgPath(self::TEETH_UPPER, 'palatino', 110, 3, 'ps', -1),
            'mg_lower_v' => $svgPath(self::TEETH_LOWER, 'vestibular', 100, 3, 'mg'),
            'ps_lower_v' => $svgPath(self::TEETH_LOWER, 'vestibular', 100, 3, 'ps'),
            'mg_lower_l' => $svgPath(self::TEETH_LOWER, 'palatino', 100, 3, 'mg'),
            'ps_lower_l' => $svgPath(self::TEETH_LOWER, 'palatino', 100, 3, 'ps'),
        ];
    }

    private const AVG_FIELDS = ['absent', 'to_extract', 'mg', 'ps'];

    public function updated($propertyName)
    {
        if (!str_starts_with($propertyName, 'measurements.')) return;

        $parts = explode('.', $propertyName);
        $tooth = $parts[1] ?? null;
        if (!$tooth) return;

        $isFlatField = count($parts) === 3;
        $flatField = $isFlatField ? ($parts[2] ?? null) : null;
        $cara = $isFlatField ? null : ($parts[2] ?? null);
        $sitio = $isFlatField ? null : ($parts[3] ?? null);
        $field = $isFlatField ? $flatField : ($parts[4] ?? null);

        if ($flatField === 'absent' && !empty($this->measurements[$tooth]['absent'])) {
            $this->measurements[$tooth]['to_extract'] = false;
        }
        if ($flatField === 'to_extract' && !empty($this->measurements[$tooth]['to_extract'])) {
            $this->measurements[$tooth]['absent'] = false;
        }

        if (in_array($field, ['mg', 'ps']) && in_array($cara, self::FACES) && in_array($sitio, self::SITES)) {
            $ps = is_numeric($this->measurements[$tooth][$cara][$sitio]['ps'] ?? '') ? (float) $this->measurements[$tooth][$cara][$sitio]['ps'] : null;
            $mg = is_numeric($this->measurements[$tooth][$cara][$sitio]['mg'] ?? '') ? (float) $this->measurements[$tooth][$cara][$sitio]['mg'] : null;
            $this->measurements[$tooth][$cara][$sitio]['nic'] = ($ps !== null && $mg !== null) ? round($ps + $mg, 1) : null;
        }

        $changedField = $flatField ?? $field;
        if (in_array($changedField, self::AVG_FIELDS)) {
            $this->calculateAverages();
            $this->computeSvgPaths();
        }
    }

    public function calculateAverages(): void
    {
        $totalPS = $totalNIC = $count = 0;
        foreach ($this->measurements as $data) {
            if ($data['absent'] ?? false) continue;
            foreach (self::FACES as $cara) {
                foreach (self::SITES as $sitio) {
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
        $this->avg_ps = $count > 0 ? round($totalPS / $count, 1) : 0;
        $this->avg_nic = $count > 0 ? round($totalNIC / $count, 1) : 0;
    }

    public function update()
    {
        $this->validate();

        $student = $this->resolveStudent();
        $teacher = $this->resolveTeacher();
        $patient = Patient::where('dni', $this->patient_dni)->first();

        $this->periodontogram->update([
            'pd_history' => $this->pd_history,
            'patient_id' => $patient->id,
            'classification_seibert' => $this->classification_seibert,
            'biotype_gingival' => $this->biotype_gingival,
            'observations' => $this->observations,
            'student_user_id' => $student->id,
            'teacher_user_id' => $teacher->id,
        ]);

        $this->periodontogram->measurements()->delete();

        foreach ($this->measurements as $tooth => $data) {
            $psVals = []; $mgVals = []; $nicVals = []; $eaVals = [];
            foreach (self::FACES as $cara) {
                foreach (self::SITES as $sitio) {
                    $s = $data[$cara][$sitio] ?? [];
                    if (!empty($s['ps']) && is_numeric($s['ps'])) $psVals[] = (float) $s['ps'];
                    if (!empty($s['mg']) && is_numeric($s['mg'])) $mgVals[] = (float) $s['mg'];
                    if (!empty($s['nic']) && is_numeric($s['nic'])) $nicVals[] = (float) $s['nic'];
                    if (!empty($s['ea']) && is_numeric($s['ea'])) $eaVals[] = (float) $s['ea'];
                }
            }

            PeriodontalMeasurement::create([
                'periodontogram_id' => $this->periodontogram->id,
                'tooth_number' => $tooth,
                'ps' => !empty($psVals) ? round(array_sum($psVals)/count($psVals), 1) : null,
                'mg' => !empty($mgVals) ? round(array_sum($mgVals)/count($mgVals), 1) : null,
                'nic' => !empty($nicVals) ? round(array_sum($nicVals)/count($nicVals), 1) : null,
                'ea' => !empty($eaVals) ? round(array_sum($eaVals)/count($eaVals), 1) : null,
                'implant_type' => $data['implant_type'] ?? null,
                'abscess' => $data['abscess'] ?? false,
                'fistula' => $data['fistula'] ?? false,
                'sites_data' => [
                    'absent' => $data['absent'] ?? false,
                    'to_extract' => $data['to_extract'] ?? false,
                    'root_canal_status' => $data['root_canal_status'] ?? null,
                    'intraradicular_post' => $data['intraradicular_post'] ?? false,
                    'indications' => implode(',', array_filter([
                        $data['indications_s'] ?? false ? 's' : null,
                        $data['indications_h'] ?? false ? 'h' : null,
                        $data['indications_p'] ?? false ? 'p' : null,
                    ])) ?: null,
                    'mobility' => $data['mobility'] ?? null,
                    'abrasion' => $data['abrasion'] ?? false,
                    'erosion' => $data['erosion'] ?? false,
                    'attrition' => $data['attrition'] ?? false,
                    'fracture' => $data['fracture'] ?? false,
                    'food_impaction' => $data['food_impaction'] ?? false,
                    'malposition' => $data['malposition'] ?? null,
                    'furca' => $data['furca'] ?? null,
                    'seibert_class' => $data['seibert_class'] ?? null,
                    'vestibular' => $data['vestibular'],
                    'palatino' => $data['palatino'],
                ],
            ]);
        }

        session()->flash('message', 'Periodontograma actualizado exitosamente.');
        return redirect()->route('periodontograms.index');
    }

    public function render()
    {
        $upperQ1 = array_slice(self::TEETH_UPPER, 0, 8);
        $upperQ2 = array_slice(self::TEETH_UPPER, 8, 8);
        $lowerQ4 = array_slice(self::TEETH_LOWER, 0, 8);
        $lowerQ3 = array_slice(self::TEETH_LOWER, 8, 8);

        return view('livewire.periodontograms.update', [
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
}
