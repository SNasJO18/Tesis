<?php

namespace App\Console\Commands;

use App\Models\Patient;
use App\Models\PeriodontalMeasurement;
use App\Models\Periodontogram;
use App\Models\User;
use Illuminate\Console\Command;
use Spatie\Permission\Models\Role;

class PerformanceBenchmark extends Command
{
    protected $signature = 'performance:benchmark';

    protected $description = 'Benchmark performance of key database and model operations';

    private User $student;
    private User $teacher;
    private Patient $patient;

    public function handle()
    {
        $this->ensureRoles();
        $this->seedData();

        $this->line('=== Sisteodon Performance Benchmark ===');
        $this->line('Environment: ' . app()->environment());
        $this->line('PHP: ' . PHP_VERSION . ' | Laravel: ' . app()->version());
        $this->line('');

        $results = [];

        $results[] = $this->measure('Create Patient (factory)', function () {
            Patient::factory()->create();
        });

        $results[] = $this->measure('Create Periodontogram', function () {
            $this->makePeriodontogram();
        });

        $results[] = $this->measure('Create 1 measurement (per tooth)', function () {
            $p = $this->makePeriodontogram();
            $this->makeSingleMeasurement($p, '16');
        });

        $p = $this->makePeriodontogram();
        $this->makeSingleMeasurement($p, '16');

        $results[] = $this->measure('Query periodontograms (all relations)', function () {
            Periodontogram::with(['patient', 'student', 'teacher', 'measurements'])->get();
        });

        $results[] = $this->measure('Query patients (all relations)', function () {
            Patient::with([
                'triages',
                'rxImages',
                'periodontograms.measurements',
                'plaqueControls.teeth',
                'periodontograms.teacher'
            ])->get();
        });

        $m = PeriodontalMeasurement::first();

        $results[] = $this->measure('Read & JSON encode sites_data', function () use ($m) {
            json_encode($m->sites_data);
        });

        $results[] = $this->measure('Update sites_data (simulate checkbox)', function () use ($m) {
            $sites = $m->sites_data;
            $sites['vestibular']['mesial']['ps'] = rand(1, 5);
            $sites['vestibular']['mesial']['mg'] = rand(0, 3);
            $sites['vestibular']['mesial']['nic'] =
                $sites['vestibular']['mesial']['ps'] + $sites['vestibular']['mesial']['mg'];
            $m->update(['sites_data' => $sites]);
        });

        $results[] = $this->measure('Query users with roles', function () {
            User::with('roles')->get();
        });

        $this->table(
            ['Operation', 'Avg (ms)', 'Min (ms)', 'Max (ms)'],
            $results
        );

        $this->line('');
        $this->info('Tip: Open Chrome DevTools → Network → filter by "livewire/update"');
        $this->info('Tip: Install Laravel Debugbar (already done) and visit any periodontogram page');

        return 0;
    }

    private function ensureRoles(): void
    {
        Role::firstOrCreate(['name' => 'estudiante', 'guard_name' => 'web']);
        Role::firstOrCreate(['name' => 'profesor', 'guard_name' => 'web']);
    }

    private function seedData(): void
    {
        $uniq = '__' . uniqid();

        $this->student = User::factory()->create([
            'name' => 'Bench', 'last_name' => 'Student',
            'dni' => '11111111' . $uniq, 'email' => 'bench.student' . $uniq . '@test.com',
        ]);
        $this->student->assignRole('estudiante');

        $this->teacher = User::factory()->create([
            'name' => 'Bench', 'last_name' => 'Teacher',
            'dni' => '22222222' . $uniq, 'email' => 'bench.teacher' . $uniq . '@test.com',
        ]);
        $this->teacher->assignRole('profesor');

        $this->patient = Patient::create([
            'dni' => '33333333' . $uniq, 'first_name' => 'Bench', 'last_name' => 'Patient',
            'medical_history' => 'MH-BENCH' . $uniq, 'age' => 30, 'gender' => 'male',
            'place_of_birth' => 'City', 'birthdate' => '1995-01-01',
            'address' => '123 St', 'phone' => '5551234',
            'student_user_id' => $this->student->id,
            'teacher_user_id' => $this->teacher->id,
            'teacher_seal' => false,
        ]);
    }

    private function makePeriodontogram(): Periodontogram
    {
        return Periodontogram::create([
            'pd_history' => 'BENCH-' . rand(1000, 9999),
            'patient_id' => $this->patient->id,
            'student_user_id' => $this->student->id,
            'teacher_user_id' => $this->teacher->id,
            'teacher_seal' => false,
        ]);
    }

    private function makeSingleMeasurement(Periodontogram $p, string $tooth): PeriodontalMeasurement
    {
        return PeriodontalMeasurement::create([
            'periodontogram_id' => $p->id,
            'tooth_number' => $tooth,
            'ps' => 3.0,
            'mg' => 1.5,
            'nic' => 4.5,
            'ea' => 0.5,
            'implant_type' => null,
            'abscess' => false,
            'fistula' => false,
            'sites_data' => [
                'absent' => false,
                'to_extract' => false,
                'root_canal_status' => null,
                'intraradicular_post' => false,
                'indications' => null,
                'mobility' => null,
                'abrasion' => false,
                'erosion' => false,
                'attrition' => false,
                'fracture' => false,
                'food_impaction' => false,
                'malposition' => false,
                'furca' => null,
                'seibert_class' => null,
                'vestibular' => [
                    'mesial' => ['ps' => 2, 'mg' => 1, 'nic' => 3, 'ea' => 0],
                    'central' => ['ps' => 2, 'mg' => 1, 'nic' => 3, 'ea' => 0],
                    'distal' => ['ps' => 3, 'mg' => 2, 'nic' => 5, 'ea' => 1],
                ],
                'palatino' => [
                    'mesial' => ['ps' => 1, 'mg' => 1, 'nic' => 2, 'ea' => 0],
                    'central' => ['ps' => 2, 'mg' => 1, 'nic' => 3, 'ea' => 0],
                    'distal' => ['ps' => 1, 'mg' => 0, 'nic' => 1, 'ea' => 0],
                ],
            ],
        ]);
    }

    private function measure(string $label, callable $fn): array
    {
        $fn();

        $times = [];
        for ($i = 0; $i < 5; $i++) {
            $start = microtime(true);
            $fn();
            $times[] = (microtime(true) - $start) * 1000;
        }

        $avg = round(array_sum($times) / count($times), 2);
        $min = round(min($times), 2);
        $max = round(max($times), 2);

        $this->line("  {$label}: {$avg}ms avg");

        return [$label, $avg, $min, $max];
    }
}
