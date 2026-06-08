<?php

use App\Models\User;
use App\Models\Patient;
use App\Models\Triage;
use App\Models\ClinicalData;
use App\Models\ClinicalFinding;
use App\Models\FamilyHistory;
use App\Models\PersonalHistoryI;
use App\Models\PersonalHistoryII;
use App\Models\PersonalHistoryIII;
use App\Models\PersonalHistoryIV;
use App\Models\PersonalHistoryV;
use App\Models\Tissue;
use App\Models\GumEtiologicalFactor;
use App\Models\MandibularDisorder;
use App\Models\OcclusalExamination;
use App\Models\OtherRecord;
use App\Models\RxImage;
use App\Models\DentalSurgery;
use App\Models\Evaluation;
use App\Models\Evolution;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

beforeEach(function () {
    createRolesAndPermissions();

    $this->student = User::factory()->create([
        'name' => 'Daniela',
        'last_name' => 'Gomez',
        'dni' => '12345678',
        'email' => 'test.student@test.com',
    ]);
    $this->student->assignRole('estudiante');

    $this->teacher = User::factory()->create([
        'name' => 'Vanesa',
        'last_name' => 'Luna',
        'dni' => '87654321',
        'email' => 'test.teacher@test.com',
    ]);
    $this->teacher->assignRole('profesor');

    $this->patient = Patient::create([
        'dni' => '11111111',
        'medical_history' => 'MH-0001',
        'first_name' => 'Juan',
        'last_name' => 'Paciente',
        'age' => 30,
        'gender' => 'male',
        'place_of_birth' => 'Caracas',
        'birthdate' => '1994-01-15',
        'address' => 'Av. Principal 123',
        'phone' => '04121234567',
        'job' => 'Ingeniero',
        'email' => 'juan@test.com',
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

test('estudiante puede crear un paciente con todos los datos', function () {
    expect($this->patient->exists)->toBeTrue();
    expect($this->patient->student->id)->toBe($this->student->id);
    expect($this->patient->teacher->id)->toBe($this->teacher->id);
    expect($this->patient->teacher_seal)->toBeFalse();
});

test('estudiante puede llenar historia clinica completa (15 modulos)', function () {
    $clinicalData = ClinicalData::create([
        'patient_id' => $this->patient->id,
        'reason_visit' => 'Dolor dental',
        'history_present' => 'Dolor desde hace 3 dias',
    ]);
    expect($clinicalData->patient->id)->toBe($this->patient->id);

    $clinicalFinding = ClinicalFinding::create([
        'patient_id' => $this->patient->id,
        'blood_pressure' => '120/80',
        'pulse' => 72,
        'heart_rate' => 72,
        'temperature' => 36.5,
    ]);
    expect($clinicalFinding->patient->id)->toBe($this->patient->id);

    $familyHistory = FamilyHistory::create([
        'patient_id' => $this->patient->id,
        'family_cardiovascular' => true,
        'family_hematologic' => false,
        'family_endocriner' => false,
        'family_tuberculosis' => false,
        'family_venereal' => false,
        'family_allergies' => true,
        'family_cancer' => false,
        'family_other' => 'Ninguna',
    ]);
    expect($familyHistory->patient->id)->toBe($this->patient->id);

    $phI = PersonalHistoryI::create([
        'patient_id' => $this->patient->id,
        'nervous' => true,
        'oral_pain' => true,
        'tooth_pain' => true,
        'tooth_sensitivity' => false,
        'bleeding_gums' => true,
        'orthopedic_or_orthodontic' => false,
        'inflammation_or_ulcer' => false,
        'surgical_treatment_or_rx' => false,
        'difficulty_chewing' => true,
        'difficulty_opening_mouth' => false,
        'jaw_clicking' => false,
        'sinusitis' => false,
    ]);
    expect($phI->patient->id)->toBe($this->patient->id);

    $phII = PersonalHistoryII::create([
        'patient_id' => $this->patient->id,
        'nosebleeds' => false,
        'severe_wounds' => false,
        'bleeding_long_time' => false,
        'last_two_years' => false,
        'hospitalized' => true,
        'under_medical_treatment' => false,
        'antibiotics' => false,
        'anticoagulants' => false,
        'antidepressants' => false,
        'steroids' => false,
        'aspirin' => false,
        'anticonvulsant' => false,
        'antiglycemic' => false,
        'bisphosphonates' => false,
        'others_medications' => 'Ninguno',
    ]);
    expect($phII->patient->id)->toBe($this->patient->id);

    $phIII = PersonalHistoryIII::create([
        'patient_id' => $this->patient->id,
        'anesthetics_allergy' => false,
        'penicillin_allergy' => false,
        'sulfonamides_allergy' => false,
        'sedatives_allergy' => false,
        'aspirin_allergy' => false,
        'others_allergy' => 'Ninguna',
        'excessive_bleeding' => false,
        'heart_failure' => false,
        'tuberculosis' => false,
        'heart_attack' => false,
        'asthma' => false,
        'covid_19' => false,
        'high_blood_pressure' => false,
        'arthritis' => false,
        'venereal_diseases' => false,
        'diabetes' => false,
        'heart_valves' => false,
        'thyroid_diseases' => false,
        'pacemaker' => false,
        'cancer' => false,
        'rheumatic_fever' => false,
        'adrenal_diseases' => false,
        'heart_murmur' => false,
        'radiotherapy' => false,
        'anemia' => false,
        'aids' => false,
        'hepatitis' => false,
        'chemotherapy' => false,
    ]);
    expect($phIII->patient->id)->toBe($this->patient->id);

    $phIV = PersonalHistoryIV::create([
        'patient_id' => $this->patient->id,
        'blood_transfusion' => false,
        'hives' => false,
        'bruises' => false,
        'seizures' => false,
        'urinating_six_times_a_day' => false,
        'thirsty' => false,
        'chest_pain' => false,
        'swollen_ankles' => false,
        'weight_gain_five_kg' => false,
        'shortness_of_breath' => false,
        'special_diet' => false,
        'smokes' => true,
        'nail_biting' => false,
        'cheek_biting' => false,
        'digital_sucking' => false,
        'dental_hooks' => false,
        'mouth_breather' => false,
        'others_habits' => 'Ninguno',
        'pregnant' => false,
        'birth_control_pill' => false,
        'menstrual_irregularities' => false,
        'menopause' => false,
    ]);
    expect($phIV->patient->id)->toBe($this->patient->id);

    $phV = PersonalHistoryV::create([
        'patient_id' => $this->patient->id,
        'conclusions' => 'Paciente requiere tratamiento de conducto',
    ]);
    expect($phV->patient->id)->toBe($this->patient->id);

    $tissue = Tissue::create([
        'patient_id' => $this->patient->id,
        'face' => 'Normal',
        'neck' => 'Normal',
        'lymph_node' => 'No palpable',
        'skin' => 'Normal',
        'facial_symmetry' => 'Simetrica',
        'lips' => 'Normales',
        'cheeks' => 'Normales',
        'tongue' => 'Normal',
        'palate' => 'Normal',
        'floor_mouth' => 'Normal',
        'oropharynx' => 'Normal',
        'gum' => 'Normal',
        'other_soft_tissue' => 'Sin alteraciones',
        'fracture' => false,
        'calcified_ps' => false,
        'size_alteration' => false,
        'position' => false,
        'shape' => false,
        'number' => false,
    ]);
    expect($tissue->patient->id)->toBe($this->patient->id);

    $gum = GumEtiologicalFactor::create([
        'patient_id' => $this->patient->id,
        'color_alteration' => false,
        'consistency' => 'Firme',
        'size' => 'Normal',
        'appearance' => 'Normal',
        'bleeding' => true,
        'exudate' => false,
        'pathological_pockets' => false,
        'habits' => 'Bruxismo',
        'plaque' => 'Moderada',
        'calculus' => 'Poco',
        'sialometry' => 'Normal',
        'defective_restorations' => false,
    ]);
    expect($gum->patient->id)->toBe($this->patient->id);

    $md = MandibularDisorder::create([
        'patient_id' => $this->patient->id,
        'tmj_pain' => false,
        'facial_pain' => false,
        'limitation_of_opening' => false,
        'tmj_noises' => true,
        'mandibular_deviations' => false,
        'observations' => 'Chasquido leve en ATM izquierda',
    ]);
    expect($md->patient->id)->toBe($this->patient->id);

    $oe = OcclusalExamination::create([
        'patient_id' => $this->patient->id,
        'midline' => 'Desviada 2mm',
        'right_canine' => 'Clase I',
        'left_canine' => 'Clase I',
        'anterior_guidance' => 'Normal',
        'overjet_overbite' => '3mm',
        'right_molar' => 'Clase I',
        'left_molar' => 'Clase I',
        'bite_type' => 'Normobite',
        'profile' => 'Recto',
        'crowding' => 'Leve',
        'diastemas' => 'No',
    ]);
    expect($oe->patient->id)->toBe($this->patient->id);

    $or = OtherRecord::create([
        'patient_id' => $this->patient->id,
        'presumptive_diagnosis' => 'Caries proximal',
        'complementary_examinations' => 'Rx periapical',
        'definitive_diagnosis' => 'Caries dentinaria profunda',
        'prognosis' => 'Favorable',
        'treatment_plan' => 'Endodoncia + corona',
        'recommendations' => 'Control en 6 meses',
        'conclusions' => 'Paciente acepta tratamiento',
    ]);
    expect($or->patient->id)->toBe($this->patient->id);

    $rx = RxImage::create([
        'patient_id' => $this->patient->id,
        'rx_images_history' => 'RX-0001',
        'teeth_data' => null,
        'periapical' => true,
        'coronal' => false,
        'occlusal' => false,
        'extraoral' => false,
        'rx_panoramic' => 'storage/panoramic.png',
        'rx_periapical' => 'storage/periapical.png',
        'interpretation' => 'Caries distal en 16',
        'interpretation_special' => 'Ninguna',
        'evaluation' => 'Aceptable',
        'student_user_id' => $this->student->id,
        'teacher_user_id' => $this->teacher->id,
        'teacher_seal' => false,
    ]);
    expect($rx->patient->id)->toBe($this->patient->id);

    $triage = Triage::create([
        'patient_id' => $this->patient->id,
        'triage_history' => 'HT-0001',
        'reason_visit' => 'Control rutinario',
        'history_present' => 'Paciente asintomatico',
        'treatment' => 'consecutive',
        'oral_pathology' => false,
        'description_oral_pathology' => null,
        'periodontology' => 'none',
        'dx_periodontology' => null,
        'oral_surgery' => 'none',
        'observations_oral_surgery' => null,
        'endodontic' => 'none',
        'observations_endodontic' => null,
        'prosthetic_rehabilitation' => 'none',
        'observations_prosthetic_rehabilitation' => null,
        'X_ray_request' => 'Periapical 16',
        'teeth_data' => json_encode(['16' => 'Caries moderada / avanzada']),
        'periapical' => true,
        'coronal' => false,
        'occlusal' => false,
        'extraoral' => false,
        'dx_odontogram' => 'Caries en 16',
        'student_user_id' => $this->student->id,
        'teacher_user_id' => $this->teacher->id,
        'teacher_seal' => false,
    ]);
    expect($triage->patient->id)->toBe($this->patient->id);
});

test('estudiante puede crear cirugia con evaluaciones y evoluciones', function () {
    $surgery = DentalSurgery::create([
        'patient_id' => $this->patient->id,
        'surgeries_history' => 'OD-0001',
        'teeth_data' => json_encode(['16' => 'Endodoncia realizada']),
        'observations' => 'Cirugia exitosa',
        'evaluation' => 'En progreso',
        'student_user_id' => $this->student->id,
        'teacher_user_id' => $this->teacher->id,
        'teacher_seal' => false,
    ]);
    expect($surgery->patient->id)->toBe($this->patient->id);
    expect($surgery->student->id)->toBe($this->student->id);

    $evaluation = Evaluation::create([
        'dental_surgery_id' => $surgery->id,
        'treatment_performed_1' => 'Endodoncia',
        'date_1' => '2025-01-15',
        'unit_1' => 'Clinica A',
        'punctuality_1' => 0.2,
        'biosafety_1' => 0.4,
        'responsibility_1' => 0.2,
        'theoretical_knowledge_1' => 3.5,
        'instrumental_1' => 0.8,
        'procedure_decisions_1' => 3.5,
    ]);
    expect($evaluation->dentalSurgery->id)->toBe($surgery->id);
    expect((float) $evaluation->total_score_1)->toBe(8.6);

    $evolution = Evolution::create([
        'dental_surgery_id' => $surgery->id,
        'evolution_text' => 'Paciente evoluciona favorablemente',
        'teeth_status' => json_encode(['16' => 'Endodoncia realizada']),
        'observations' => 'Sin complicaciones',
    ]);
    expect($evolution->dentalSurgery->id)->toBe($surgery->id);
    expect($evolution->patient->id)->toBe($this->patient->id);
});

test('profesor puede sellar registros del paciente', function () {
    $triage = Triage::create([
        'patient_id' => $this->patient->id,
        'triage_history' => 'HT-0002',
        'reason_visit' => 'Dolor',
        'history_present' => 'Dolor agudo',
        'treatment' => 'emergency',
        'periodontology' => 'none',
        'oral_surgery' => 'none',
        'endodontic' => 'none',
        'prosthetic_rehabilitation' => 'none',
        'student_user_id' => $this->student->id,
        'teacher_user_id' => $this->teacher->id,
        'teacher_seal' => false,
    ]);
    expect($triage->teacher_seal)->toBeFalse();

    $triage->update([
        'teacher_seal' => true,
        'teacher_user_id' => $this->teacher->id,
    ]);
    $triage->refresh();
    expect($triage->teacher_seal)->toBeTrue();

    $surgery = DentalSurgery::create([
        'patient_id' => $this->patient->id,
        'surgeries_history' => 'OD-0002',
        'student_user_id' => $this->student->id,
        'teacher_user_id' => $this->teacher->id,
        'teacher_seal' => false,
    ]);
    expect($surgery->teacher_seal)->toBeFalse();

    $surgery->update([
        'teacher_seal' => true,
    ]);
    $surgery->refresh();
    expect($surgery->teacher_seal)->toBeTrue();
});

test('historia clinica completa se puede generar como PDF', function () {
    ClinicalData::create([
        'patient_id' => $this->patient->id,
        'reason_visit' => 'Dolor',
        'history_present' => 'Dolor agudo',
    ]);

    $response = $this->actingAs($this->student)->get("/patients/{$this->patient->id}/pdf");
    $response->assertStatus(200);
    expect($response->headers->get('Content-Type'))->toContain('application/pdf');
});

test('relaciones inversas del paciente funcionan', function () {
    $surgery = DentalSurgery::create([
        'patient_id' => $this->patient->id,
        'surgeries_history' => 'OD-0003',
        'student_user_id' => $this->student->id,
        'teacher_user_id' => $this->teacher->id,
    ]);

    $evolution = Evolution::create([
        'dental_surgery_id' => $surgery->id,
        'evolution_text' => 'Evolucion OK',
    ]);

    $loaded = Patient::with([
        'clinicalDatas', 'clinicalFindings', 'familyHistories',
        'personalHistoryI', 'personalHistoryII', 'personalHistoryIII',
        'personalHistoryIV', 'personalHistoryV', 'tissues',
        'gumEtiologicalFactors', 'mandibularDisorders',
        'occlusalExaminations', 'otherRecords', 'rxImages',
        'dentalSurgeries', 'triages',
    ])->find($this->patient->id);

    expect($loaded->clinicalDatas)->toBeInstanceOf(Illuminate\Database\Eloquent\Collection::class);
    expect($loaded->dentalSurgeries)->toBeInstanceOf(Illuminate\Database\Eloquent\Collection::class);
    expect($loaded->dentalSurgeries->first()->student->id)->toBe($this->student->id);
});

function createRolesAndPermissions()
{
    $permissions = [
        'show users', 'create users', 'edit users', 'delete users',
        'show roles', 'create roles', 'edit roles', 'delete roles',
        'show patients', 'create patients', 'edit patients', 'delete patients',
        'show triages', 'create triages', 'edit triages', 'delete triages',
        'show rx_images', 'create rx_images', 'edit rx_images', 'delete rx_images',
        'show dental_surgeries', 'create dental_surgeries', 'edit dental_surgeries', 'delete dental_surgeries',
        'show evaluations', 'create evaluations', 'edit evaluations', 'delete evaluations',
        'show evolutions', 'create evolutions', 'edit evolutions', 'delete evolutions',
        'show reports', 'show report_patient', 'show report_patients',
    ];

    foreach ($permissions as $perm) {
        Permission::create(['name' => $perm, 'guard_name' => 'web']);
    }

    $superAdmin = Role::create(['name' => 'super-admin', 'guard_name' => 'web']);
    $superAdmin->syncPermissions(Permission::all());

    $profesor = Role::create(['name' => 'profesor', 'guard_name' => 'web']);
    $profesor->syncPermissions([
        'show patients', 'create patients', 'edit patients', 'delete patients',
        'show triages', 'create triages', 'edit triages', 'delete triages',
        'show rx_images', 'create rx_images', 'edit rx_images', 'delete rx_images',
        'show dental_surgeries', 'create dental_surgeries', 'edit dental_surgeries', 'delete dental_surgeries',
        'show evaluations', 'create evaluations', 'edit evaluations', 'delete evaluations',
        'show evolutions', 'create evolutions', 'edit evolutions', 'delete evolutions',
        'show reports', 'show report_patient', 'show report_patients',
    ]);

    $estudiante = Role::create(['name' => 'estudiante', 'guard_name' => 'web']);
    $estudiante->syncPermissions([
        'show patients', 'create patients', 'edit patients', 'delete patients',
        'show triages', 'create triages', 'edit triages', 'delete triages',
        'show rx_images', 'create rx_images', 'edit rx_images', 'delete rx_images',
        'show dental_surgeries', 'create dental_surgeries', 'edit dental_surgeries', 'delete dental_surgeries',
        'show evaluations', 'create evaluations', 'edit evaluations', 'delete evaluations',
        'show evolutions', 'create evolutions', 'edit evolutions', 'delete evolutions',
    ]);
}
