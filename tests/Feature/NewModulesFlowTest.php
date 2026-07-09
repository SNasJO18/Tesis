<?php

use App\Models\User;
use App\Models\Patient;
use App\Models\Periodontogram;
use App\Models\PeriodontalMeasurement;
use App\Models\PlaqueControl;
use App\Models\PlaqueControlTooth;
use App\Models\BleedingRecord;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

beforeEach(function () {
    createRolesAndPermissionsForNewModules();

    $this->student = User::factory()->create([
        'name' => 'Carlos',
        'last_name' => 'Estudiante',
        'dni' => '11111111',
        'email' => 'carlos.estudiante@test.com',
    ]);
    $this->student->assignRole('estudiante');

    $this->teacher = User::factory()->create([
        'name' => 'Luis',
        'last_name' => 'Reyes',
        'dni' => '22222222',
        'email' => 'luis.reyes@test.com',
    ]);
    $this->teacher->assignRole('profesor');

    $this->patient = Patient::create([
        'dni' => '33333333',
        'medical_history' => 'MH-NEW-001',
        'first_name' => 'Maria',
        'last_name' => 'Paciente',
        'age' => 25,
        'gender' => 'female',
        'place_of_birth' => 'Caracas',
        'birthdate' => '1999-05-20',
        'address' => 'Calle 123',
        'phone' => '04141111111',
        'job' => 'Estudiante',
        'email' => 'maria@test.com',
        'student_user_id' => $this->student->id,
        'teacher_user_id' => $this->teacher->id,
        'teacher_seal' => false,
    ]);
});

afterEach(function () {
    $this->student->forceDelete();
    $this->teacher->forceDelete();
    $this->patient->forceDelete();
});

// ───────────────────────────────────────────
// PERIODONTOGRAM TESTS
// ───────────────────────────────────────────

test('estudiante puede crear periodontograma con mediciones', function () {
    $periodontogram = Periodontogram::create([
        'pd_history' => 'PD-0001',
        'patient_id' => $this->patient->id,
        'classification_seibert' => 'Clase I',
        'biotype_gingival' => 'Medio',
        'observations' => 'Periodontograma inicial',
        'student_user_id' => $this->student->id,
        'teacher_user_id' => $this->teacher->id,
        'teacher_seal' => false,
    ]);

    expect($periodontogram->exists)->toBeTrue();
    expect($periodontogram->pd_history)->toBe('PD-0001');
    expect($periodontogram->classification_seibert)->toBe('Clase I');
    expect($periodontogram->biotype_gingival)->toBe('Medio');
    expect($periodontogram->patient->id)->toBe($this->patient->id);
    expect($periodontogram->student->id)->toBe($this->student->id);
    expect($periodontogram->teacher->id)->toBe($this->teacher->id);
    expect($periodontogram->teacher_seal)->toBeFalse();
});

test('periodontograma guarda mediciones con sites_data JSON', function () {
    $periodontogram = Periodontogram::create([
        'pd_history' => 'PD-0002',
        'patient_id' => $this->patient->id,
        'student_user_id' => $this->student->id,
        'teacher_user_id' => $this->teacher->id,
    ]);

    $sitesData = [
        'absent' => false,
        'to_extract' => false,
        'implant_type' => 1,
        'root_canal_status' => 'realizado',
        'intraradicular_post' => false,
        'indications' => 's',
        'mobility' => 2,
        'abscess' => true,
        'fistula' => false,
        'vestibular' => [
            'mesial'   => ['mg'=>2.0, 'ps'=>4.0, 'nic'=>6.0, 'ea'=>1.0],
            'central'  => ['mg'=>1.5, 'ps'=>3.0, 'nic'=>4.5, 'ea'=>1.0],
            'distal'   => ['mg'=>2.0, 'ps'=>4.5, 'nic'=>6.5, 'ea'=>1.0],
        ],
        'palatino' => [
            'mesial'   => ['mg'=>1.0, 'ps'=>2.0, 'nic'=>3.0, 'ea'=>1.0],
            'central'  => ['mg'=>1.0, 'ps'=>2.5, 'nic'=>3.5, 'ea'=>1.0],
            'distal'   => ['mg'=>1.0, 'ps'=>2.0, 'nic'=>3.0, 'ea'=>1.0],
        ],
    ];

    $m = PeriodontalMeasurement::create([
        'periodontogram_id' => $periodontogram->id,
        'tooth_number' => '16',
        'ps' => 4.0,
        'mg' => 2.0,
        'nic' => 6.0,
        'ea' => 1.0,
        'implant_type' => 1,
        'abscess' => true,
        'fistula' => false,
        'sites_data' => $sitesData,
    ]);

    expect($m->exists)->toBeTrue();
    expect($m->implant_type)->toBe(1);
    expect($m->abscess)->toBeTrue();
    expect($m->fistula)->toBeFalse();
    expect($m->sites_data)->toBeArray();
    expect($m->sites_data['vestibular']['mesial']['ps'])->toEqual(4.0);
    expect($m->sites_data['indications'])->toBe('s');
    expect($m->sites_data['mobility'])->toBe(2);

    $loaded = Periodontogram::with('measurements')->find($periodontogram->id);
    expect($loaded->measurements)->toHaveCount(1);
});

test('periodontograma soporta 3 tipos de implante', function () {
    $periodontogram = Periodontogram::create([
        'pd_history' => 'PD-0003',
        'patient_id' => $this->patient->id,
        'student_user_id' => $this->student->id,
        'teacher_user_id' => $this->teacher->id,
    ]);

    PeriodontalMeasurement::create([
        'periodontogram_id' => $periodontogram->id,
        'tooth_number' => '16',
        'implant_type' => 1,
    ]);
    PeriodontalMeasurement::create([
        'periodontogram_id' => $periodontogram->id,
        'tooth_number' => '26',
        'implant_type' => 2,
    ]);
    PeriodontalMeasurement::create([
        'periodontogram_id' => $periodontogram->id,
        'tooth_number' => '36',
        'implant_type' => 3,
    ]);

    $loaded = $periodontogram->measurements;
    expect($loaded->where('tooth_number','16')->first()->implant_type)->toBe(1);
    expect($loaded->where('tooth_number','26')->first()->implant_type)->toBe(2);
    expect($loaded->where('tooth_number','36')->first()->implant_type)->toBe(3);
});

test('periodontograma soporta indicaciones como select', function () {
    $periodontogram = Periodontogram::create([
        'pd_history' => 'PD-0004',
        'patient_id' => $this->patient->id,
        'student_user_id' => $this->student->id,
        'teacher_user_id' => $this->teacher->id,
    ]);

    $m = PeriodontalMeasurement::create([
        'periodontogram_id' => $periodontogram->id,
        'tooth_number' => '11',
        'ps' => 3.0,
        'sites_data' => ['indications' => 'h'],
    ]);

    expect($m->sites_data['indications'])->toBe('h');
});

test('periodontograma se puede eliminar en cascada', function () {
    $periodontogram = Periodontogram::create([
        'pd_history' => 'PD-0005',
        'patient_id' => $this->patient->id,
        'student_user_id' => $this->student->id,
        'teacher_user_id' => $this->teacher->id,
    ]);

    PeriodontalMeasurement::create([
        'periodontogram_id' => $periodontogram->id,
        'tooth_number' => '11',
        'ps' => 3.0,
        'sites_data' => [
            'vestibular' => [
                'mesial' => ['mg'=>1.0, 'ps'=>3.0, 'nic'=>4.0, 'ea'=>1.0],
                'central' => ['mg'=>1.0, 'ps'=>3.0, 'nic'=>4.0, 'ea'=>1.0],
                'distal' => ['mg'=>1.0, 'ps'=>3.0, 'nic'=>4.0, 'ea'=>1.0],
            ],
            'palatino' => [
                'mesial' => ['mg'=>0.5, 'ps'=>2.0, 'nic'=>2.5, 'ea'=>1.0],
                'central' => ['mg'=>0.5, 'ps'=>2.0, 'nic'=>2.5, 'ea'=>1.0],
                'distal' => ['mg'=>0.5, 'ps'=>2.0, 'nic'=>2.5, 'ea'=>1.0],
            ],
        ],
    ]);

    $periodontogramId = $periodontogram->id;
    $periodontogram->delete();

    expect(Periodontogram::find($periodontogramId))->toBeNull();
    expect(PeriodontalMeasurement::where('periodontogram_id', $periodontogramId)->count())->toBe(0);
});

// ───────────────────────────────────────────
// PLAQUE CONTROL TESTS
// ───────────────────────────────────────────

test('estudiante puede crear control de placa con calculo de indice', function () {
    $control = PlaqueControl::create([
        'patient_id' => $this->patient->id,
        'student_user_id' => $this->student->id,
        'teacher_user_id' => $this->teacher->id,
        'teacher_seal' => false,
        'control_number' => 1,
        'control_date' => '2026-06-01',
        'plaque_index' => 25.0,
        'previous_plaque_index' => null,
        'observations' => 'Primer control',
    ]);

    expect($control->exists)->toBeTrue();
    expect($control->plaque_index)->toEqual(25.0);
    expect($control->control_number)->toBe(1);
    expect($control->patient->id)->toBe($this->patient->id);
    expect($control->student->id)->toBe($this->student->id);
    expect($control->teacher->id)->toBe($this->teacher->id);
    expect($control->teacher_seal)->toBeFalse();
});

test('control de placa registra marcas por cara dental', function () {
    $control = PlaqueControl::create([
        'patient_id' => $this->patient->id,
        'student_user_id' => $this->student->id,
        'teacher_user_id' => $this->teacher->id,
        'control_number' => 2,
        'control_date' => '2026-06-02',
        'plaque_index' => 12.5,
    ]);

    $tooth = PlaqueControlTooth::create([
        'plaque_control_id' => $control->id,
        'tooth_number' => '16',
        'mesial' => true,
        'distal' => false,
        'vestibular' => true,
        'lingual_palatal' => false,
    ]);

    expect($tooth->exists)->toBeTrue();
    expect($tooth->mesial)->toBeTrue();
    expect($tooth->distal)->toBeFalse();

    $plaqueSurfaces = ($tooth->mesial ? 1 : 0) + ($tooth->distal ? 1 : 0) + ($tooth->vestibular ? 1 : 0) + ($tooth->lingual_palatal ? 1 : 0);
    expect($plaqueSurfaces)->toBe(2);
});

test('control de placa registra sangrado y exudado', function () {
    $control = PlaqueControl::create([
        'patient_id' => $this->patient->id,
        'student_user_id' => $this->student->id,
        'teacher_user_id' => $this->teacher->id,
        'control_number' => 3,
        'control_date' => '2026-06-03',
    ]);

    $bleeding = BleedingRecord::create([
        'plaque_control_id' => $control->id,
        'tooth_number' => '26',
        'mesial' => true,
        'distal' => true,
        'vestibular' => false,
        'lingual_palatal' => false,
        'is_bleeding' => true,
    ]);

    expect($bleeding->exists)->toBeTrue();
    expect($bleeding->mesial)->toBeTrue();
    expect($bleeding->distal)->toBeTrue();
    expect($bleeding->is_bleeding)->toBeTrue();

    $exudate = BleedingRecord::create([
        'plaque_control_id' => $control->id,
        'tooth_number' => '36',
        'mesial' => true,
        'vestibular' => true,
        'is_bleeding' => false,
    ]);

    expect($exudate->is_bleeding)->toBeFalse();

    $loaded = PlaqueControl::with(['bleedingRecords'])->find($control->id);
    expect($loaded->bleedingRecords)->toHaveCount(2);
});

test('control de placa se vincula con control anterior', function () {
    $first = PlaqueControl::create([
        'patient_id' => $this->patient->id,
        'student_user_id' => $this->student->id,
        'teacher_user_id' => $this->teacher->id,
        'control_number' => 1,
        'control_date' => '2026-01-01',
        'plaque_index' => 40.0,
    ]);

    $second = PlaqueControl::create([
        'patient_id' => $this->patient->id,
        'student_user_id' => $this->student->id,
        'teacher_user_id' => $this->teacher->id,
        'control_number' => 2,
        'control_date' => '2026-02-01',
        'plaque_index' => 30.0,
        'previous_plaque_index' => $first->plaque_index,
    ]);

    expect($second->previous_plaque_index)->toEqual(40.0);
    expect($second->plaque_index)->toEqual(30.0);
    expect($second->plaque_index)->toBeLessThan($second->previous_plaque_index);
});

test('control de placa se elimina en cascada con dientes y sangrado', function () {
    $control = PlaqueControl::create([
        'patient_id' => $this->patient->id,
        'student_user_id' => $this->student->id,
        'teacher_user_id' => $this->teacher->id,
        'control_number' => 4,
        'control_date' => '2026-06-04',
    ]);

    PlaqueControlTooth::create([
        'plaque_control_id' => $control->id,
        'tooth_number' => '11',
        'mesial' => true,
    ]);

    BleedingRecord::create([
        'plaque_control_id' => $control->id,
        'tooth_number' => '11',
        'mesial' => true,
    ]);

    $controlId = $control->id;
    $control->delete();

    expect(PlaqueControl::find($controlId))->toBeNull();
    expect(PlaqueControlTooth::where('plaque_control_id', $controlId)->count())->toBe(0);
    expect(BleedingRecord::where('plaque_control_id', $controlId)->count())->toBe(0);
});

test('profesor puede sellar periodontograma y control de placa', function () {
    $periodontogram = Periodontogram::create([
        'pd_history' => 'PD-0010',
        'patient_id' => $this->patient->id,
        'student_user_id' => $this->student->id,
        'teacher_user_id' => $this->teacher->id,
        'teacher_seal' => false,
    ]);

    $control = PlaqueControl::create([
        'patient_id' => $this->patient->id,
        'student_user_id' => $this->student->id,
        'teacher_user_id' => $this->teacher->id,
        'control_number' => 5,
        'control_date' => '2026-06-05',
        'teacher_seal' => false,
    ]);

    expect($periodontogram->teacher_seal)->toBeFalse();
    expect($control->teacher_seal)->toBeFalse();

    $periodontogram->update(['teacher_seal' => true, 'teacher_user_id' => $this->teacher->id]);
    $control->update(['teacher_seal' => true, 'teacher_user_id' => $this->teacher->id]);

    $periodontogram->refresh();
    $control->refresh();

    expect($periodontogram->teacher_seal)->toBeTrue();
    expect($control->teacher_seal)->toBeTrue();
});

test('calculo de indice O\'Leary funciona correctamente', function () {
    $totalTeeth = 10;
    $teethWithPlaque = [
        ['mesial' => true, 'distal' => false, 'vestibular' => true, 'lingual_palatal' => false],
        ['mesial' => false, 'distal' => true, 'vestibular' => false, 'lingual_palatal' => false],
        ['mesial' => true, 'distal' => true, 'vestibular' => true, 'lingual_palatal' => true],
        ['mesial' => false, 'distal' => false, 'vestibular' => false, 'lingual_palatal' => false],
        ['mesial' => true, 'distal' => false, 'vestibular' => false, 'lingual_palatal' => false],
        ['mesial' => false, 'distal' => true, 'vestibular' => false, 'lingual_palatal' => true],
        ['mesial' => true, 'distal' => true, 'vestibular' => false, 'lingual_palatal' => false],
        ['mesial' => false, 'distal' => false, 'vestibular' => true, 'lingual_palatal' => false],
        ['mesial' => true, 'distal' => false, 'vestibular' => true, 'lingual_palatal' => true],
        ['mesial' => false, 'distal' => true, 'vestibular' => true, 'lingual_palatal' => false],
    ];

    $totalSurfaces = 0;
    $plaqueSurfaces = 0;
    foreach ($teethWithPlaque as $faces) {
        foreach ($faces as $hasPlaque) {
            $totalSurfaces++;
            if ($hasPlaque) $plaqueSurfaces++;
        }
    }

    $index = round(($plaqueSurfaces / $totalSurfaces) * 100, 2);

    expect($totalSurfaces)->toBe(40);
    expect($plaqueSurfaces)->toBe(18);
    expect($index)->toEqual(45.0);
});

test('paciente tiene relacion con periodontogramas y controles de placa', function () {
    Periodontogram::create([
        'pd_history' => 'PD-0020',
        'patient_id' => $this->patient->id,
        'student_user_id' => $this->student->id,
        'teacher_user_id' => $this->teacher->id,
    ]);

    PlaqueControl::create([
        'patient_id' => $this->patient->id,
        'student_user_id' => $this->student->id,
        'teacher_user_id' => $this->teacher->id,
        'control_number' => 6,
        'control_date' => '2026-06-06',
    ]);

    $loaded = Patient::with(['periodontograms', 'plaqueControls'])->find($this->patient->id);

    expect($loaded->periodontograms)->toBeInstanceOf(Illuminate\Database\Eloquent\Collection::class);
    expect($loaded->periodontograms)->toHaveCount(1);
    expect($loaded->plaqueControls)->toBeInstanceOf(Illuminate\Database\Eloquent\Collection::class);
    expect($loaded->plaqueControls)->toHaveCount(1);
});

function createRolesAndPermissionsForNewModules()
{
    $permissions = [
        'show patients', 'create patients', 'edit patients', 'delete patients',
        'show periodontograms', 'create periodontograms', 'edit periodontograms', 'delete periodontograms',
        'show plaque_controls', 'create plaque_controls', 'edit plaque_controls', 'delete plaque_controls',
    ];

    foreach ($permissions as $perm) {
        try { Permission::create(['name' => $perm, 'guard_name' => 'web']); } catch (\Exception $e) {}
    }

    try {
        $profesor = Role::firstOrCreate(['name' => 'profesor', 'guard_name' => 'web']);
        $profesor->givePermissionTo($permissions);

        $estudiante = Role::firstOrCreate(['name' => 'estudiante', 'guard_name' => 'web']);
        $estudiante->givePermissionTo($permissions);
    } catch (\Exception $e) {}
}
