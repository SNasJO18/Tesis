<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Patient;
use App\Models\Periodontogram;
use App\Models\PeriodontalMeasurement;
use App\Models\PlaqueControl;
use App\Models\PlaqueControlTooth;
use App\Models\BleedingRecord;
use Illuminate\Database\Seeder;

class PeriodontalReportSeeder extends Seeder
{
    private const TEETH_UPPER = ['18','17','16','15','14','13','12','11','21','22','23','24','25','26','27','28'];
    private const TEETH_LOWER = ['48','47','46','45','44','43','42','41','31','32','33','34','35','36','37','38'];

    public function run(): void
    {
        $student = User::role('estudiante')->first();
        $teacher = User::role('profesor')->first();

        if (!$student) {
            $student = User::create([
                'name' => 'Ana',
                'last_name' => 'Estudiante',
                'dni' => '88880001',
                'email' => 'ana.estudiante@test.com',
                'email_verified_at' => now(),
                'password' => bcrypt('12345678'),
            ]);
            $student->assignRole('estudiante');
        }

        if (!$teacher) {
            $teacher = User::create([
                'name' => 'Carlos',
                'last_name' => 'Profesor',
                'dni' => '88880002',
                'email' => 'carlos.profesor@test.com',
                'email_verified_at' => now(),
                'password' => bcrypt('12345678'),
            ]);
            $teacher->assignRole('profesor');
        }

        $this->createPatient1($student, $teacher);
        $this->createPatient2($student, $teacher);
        $this->createPatient3($student, $teacher);
    }

    private function createPatient1(User $student, User $teacher): void
    {
        $patient = Patient::create([
            'dni' => '99900001',
            'medical_history' => 'MH-PRUEBA-001',
            'first_name' => 'Maria',
            'last_name' => 'Gonzalez',
            'age' => 28,
            'gender' => 'female',
            'place_of_birth' => 'Caracas',
            'birthdate' => '1998-03-15',
            'address' => 'Av. Principal, Edif. 5, Apt. 3',
            'phone' => '04121234567',
            'job' => 'Ingeniera',
            'email' => 'maria.gonzalez@test.com',
            'student_user_id' => $student->id,
            'teacher_user_id' => $teacher->id,
            'teacher_seal' => false,
        ]);

        $periodontogram = Periodontogram::create([
            'pd_history' => 'PD-PRUEBA-001',
            'patient_id' => $patient->id,
            'classification_seibert' => '',
            'biotype_gingival' => 'Medio',
            'observations' => 'Paciente con buena higiene oral. Encias sanas.',
            'student_user_id' => $student->id,
            'teacher_user_id' => $teacher->id,
            'teacher_seal' => false,
        ]);

        foreach (array_merge(self::TEETH_UPPER, self::TEETH_LOWER) as $tooth) {
            $this->createMeasurement($periodontogram->id, $tooth, 'healthy');
        }

        $this->createPlaqueControl($patient, $student, $teacher, 1, '2026-06-15', 65.0, 'high');
        $this->createPlaqueControl($patient, $student, $teacher, 2, '2026-07-15', 30.0, 'moderate');
    }

    private function createPatient2(User $student, User $teacher): void
    {
        $patient = Patient::create([
            'dni' => '99900002',
            'medical_history' => 'MH-PRUEBA-002',
            'first_name' => 'Pedro',
            'last_name' => 'Ramirez',
            'age' => 45,
            'gender' => 'male',
            'place_of_birth' => 'Valencia',
            'birthdate' => '1981-07-22',
            'address' => 'Calle 5, Casa Nro. 12',
            'phone' => '04141234567',
            'job' => 'Contador',
            'email' => 'pedro.ramirez@test.com',
            'student_user_id' => $student->id,
            'teacher_user_id' => $teacher->id,
            'teacher_seal' => false,
        ]);

        $periodontogram = Periodontogram::create([
            'pd_history' => 'PD-PRUEBA-002',
            'patient_id' => $patient->id,
            'classification_seibert' => 'Clase I',
            'biotype_gingival' => 'Delgado',
            'observations' => 'Periodontitis cronica localizada. Bolsas en molares superiores.',
            'student_user_id' => $student->id,
            'teacher_user_id' => $teacher->id,
            'teacher_seal' => false,
        ]);

        foreach (array_merge(self::TEETH_UPPER, self::TEETH_LOWER) as $tooth) {
            $severity = 'moderate';
            if (in_array($tooth, ['16', '17', '26', '27'])) {
                $severity = 'moderate_severe';
            }
            $this->createMeasurement($periodontogram->id, $tooth, $severity);
        }

        $this->createPlaqueControl($patient, $student, $teacher, 1, '2026-06-10', 55.0, 'moderate');
        $this->createPlaqueControl($patient, $student, $teacher, 2, '2026-07-12', 25.0, 'low');
    }

    private function createPatient3(User $student, User $teacher): void
    {
        $patient = Patient::create([
            'dni' => '99900003',
            'medical_history' => 'MH-PRUEBA-003',
            'first_name' => 'Jose',
            'last_name' => 'Martinez',
            'age' => 55,
            'gender' => 'male',
            'place_of_birth' => 'Maracaibo',
            'birthdate' => '1971-11-08',
            'address' => 'Av. Bolivar, Edif. 8, Piso 2',
            'phone' => '04241234567',
            'job' => 'Docente',
            'email' => 'jose.martinez@test.com',
            'student_user_id' => $student->id,
            'teacher_user_id' => $teacher->id,
            'teacher_seal' => false,
        ]);

        $periodontogram = Periodontogram::create([
            'pd_history' => 'PD-PRUEBA-003',
            'patient_id' => $patient->id,
            'classification_seibert' => 'Clase II',
            'biotype_gingival' => 'Delgado',
            'observations' => 'Periodontitis cronica generalizada severa. Movilidad grado II en molares. Furca comprometida.',
            'student_user_id' => $student->id,
            'teacher_user_id' => $teacher->id,
            'teacher_seal' => false,
        ]);

        $severeTeeth = ['16', '17', '26', '27', '36', '37', '46', '47'];
        $verySevereTeeth = ['16', '26', '36', '46'];

        foreach (array_merge(self::TEETH_UPPER, self::TEETH_LOWER) as $tooth) {
            if (in_array($tooth, $verySevereTeeth)) {
                $this->createMeasurement($periodontogram->id, $tooth, 'severe');
            } elseif (in_array($tooth, $severeTeeth)) {
                $this->createMeasurement($periodontogram->id, $tooth, 'moderate_severe');
            } else {
                $this->createMeasurement($periodontogram->id, $tooth, 'moderate');
            }
        }

        $this->createPlaqueControl($patient, $student, $teacher, 1, '2026-05-20', 75.0, 'very_high');
        $this->createPlaqueControl($patient, $student, $teacher, 2, '2026-07-10', 45.0, 'moderate');
    }

    private function createMeasurement(int $periodontogramId, string $tooth, string $severity): void
    {
        $configs = [
            'healthy' => [
                'ps_range' => [1.0, 2.5], 'mg_range' => [0.0, 1.0],
                'nic_range' => [1.0, 2.5], 'ea_range' => [0.0, 0.5],
                'mobility' => null, 'furca' => null,
                'abscess' => false, 'fistula' => false,
            ],
            'moderate' => [
                'ps_range' => [2.0, 3.5], 'mg_range' => [0.5, 2.0],
                'nic_range' => [2.5, 4.0], 'ea_range' => [0.0, 1.0],
                'mobility' => null, 'furca' => null,
                'abscess' => false, 'fistula' => false,
            ],
            'moderate_severe' => [
                'ps_range' => [3.0, 5.0], 'mg_range' => [1.0, 3.0],
                'nic_range' => [3.5, 5.5], 'ea_range' => [0.5, 2.0],
                'mobility' => 1, 'furca' => 1,
                'abscess' => false, 'fistula' => false,
            ],
            'severe' => [
                'ps_range' => [4.0, 7.0], 'mg_range' => [2.0, 4.0],
                'nic_range' => [5.0, 8.0], 'ea_range' => [1.0, 3.0],
                'mobility' => 2, 'furca' => 2,
                'abscess' => true, 'fistula' => true,
            ],
        ];

        $config = $configs[$severity];
        $rand = fn($range) => round($range[0] + ($range[1] - $range[0]) * (mt_rand(0, 100) / 100), 1);

        $ps = $rand($config['ps_range']);
        $mg = $rand($config['mg_range']);
        $nic = $rand($config['nic_range']);
        $ea = $rand($config['ea_range']);

        $vestSites = [];
        $palSites = [];
        foreach (['mesial', 'central', 'distal'] as $site) {
            $vestSites[$site] = [
                'ps' => max(0.5, $ps + round(mt_rand(-10, 10) / 10, 1)),
                'mg' => max(0, $mg + round(mt_rand(-5, 5) / 10, 1)),
                'nic' => max(0.5, $nic + round(mt_rand(-10, 10) / 10, 1)),
                'ea' => max(0, $ea + round(mt_rand(-5, 5) / 10, 1)),
            ];
            $palSites[$site] = [
                'ps' => max(0.5, $ps + round(mt_rand(-15, 5) / 10, 1)),
                'mg' => max(0, $mg + round(mt_rand(-5, 5) / 10, 1)),
                'nic' => max(0.5, $nic + round(mt_rand(-10, 10) / 10, 1)),
                'ea' => max(0, $ea + round(mt_rand(-5, 5) / 10, 1)),
            ];
        }

        PeriodontalMeasurement::create([
            'periodontogram_id' => $periodontogramId,
            'tooth_number' => $tooth,
            'ps' => $ps,
            'mg' => $mg,
            'nic' => $nic,
            'ea' => $ea,
            'implant_type' => null,
            'abscess' => $config['abscess'],
            'fistula' => $config['fistula'],
            'sites_data' => [
                'absent' => false,
                'to_extract' => false,
                'root_canal_status' => null,
                'indications' => null,
                'mobility' => $config['mobility'],
                'abscess' => $config['abscess'],
                'fistula' => $config['fistula'],
                'abrasion' => false,
                'erosion' => false,
                'attrition' => false,
                'fracture' => false,
                'food_impaction' => false,
                'furca' => $config['furca'],
                'seibert_class' => null,
                'vestibular' => $vestSites,
                'palatino' => $palSites,
            ],
        ]);
    }

    private function createPlaqueControl(
        Patient $patient,
        User $student,
        User $teacher,
        int $controlNumber,
        string $date,
        float $targetIndex,
        string $plaqueSeverity
    ): void {
        $control = PlaqueControl::create([
            'patient_id' => $patient->id,
            'student_user_id' => $student->id,
            'teacher_user_id' => $teacher->id,
            'teacher_seal' => false,
            'control_number' => $controlNumber,
            'control_date' => $date,
            'plaque_index' => $targetIndex,
            'previous_plaque_index' => null,
            'observations' => "Control #{$controlNumber} - {$plaqueSeverity}",
        ]);

        $plaqueChance = match($plaqueSeverity) {
            'very_high' => 0.80,
            'high' => 0.65,
            'moderate' => 0.40,
            'low' => 0.20,
            default => 0.50,
        };

        $bleedingChance = match($plaqueSeverity) {
            'very_high' => 0.60,
            'high' => 0.45,
            'moderate' => 0.25,
            'low' => 0.10,
            default => 0.30,
        };

        foreach (array_merge(self::TEETH_UPPER, self::TEETH_LOWER) as $tooth) {
            $hasPlaque = mt_rand(0, 100) / 100 < $plaqueChance;
            $hasBleeding = mt_rand(0, 100) / 100 < $bleedingChance;

            PlaqueControlTooth::create([
                'plaque_control_id' => $control->id,
                'tooth_number' => $tooth,
                'mesial' => $hasPlaque && mt_rand(0, 100) / 100 > 0.3,
                'distal' => $hasPlaque && mt_rand(0, 100) / 100 > 0.3,
                'vestibular' => $hasPlaque && mt_rand(0, 100) / 100 > 0.4,
                'lingual_palatal' => $hasPlaque && mt_rand(0, 100) / 100 > 0.5,
            ]);

            BleedingRecord::create([
                'plaque_control_id' => $control->id,
                'tooth_number' => $tooth,
                'mesial' => $hasBleeding && mt_rand(0, 100) / 100 > 0.4,
                'distal' => $hasBleeding && mt_rand(0, 100) / 100 > 0.4,
                'vestibular' => $hasBleeding && mt_rand(0, 100) / 100 > 0.5,
                'lingual_palatal' => $hasBleeding && mt_rand(0, 100) / 100 > 0.6,
                'is_bleeding' => $hasBleeding,
            ]);
        }
    }
}
