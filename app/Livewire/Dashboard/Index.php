<?php

namespace App\Livewire\Dashboard;

use Livewire\Component;
use App\Models\Patient;
use App\Models\DentalSurgery;
use App\Models\Triage;
use App\Models\Evaluation;
use App\Models\RxImage;
use App\Models\Periodontogram;
use App\Models\PlaqueControl;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Carbon\Carbon;

class Index extends Component
{
    public $totalPatients = 0;
    public $totalSurgeries = 0;
    public $totalTriages = 0;
    public $totalEvaluations = 0;
    public $totalRxImages = 0;
    public $totalPeriodontograms = 0;
    public $totalPlaqueControls = 0;
    public $totalUsers = 0;

    public $pendingSurgeries = 0;
    public $pendingTriages = 0;
    public $pendingEvaluations = 0;

    public $recentPatients = [];
    public $recentSurgeries = [];
    public $recentTriages = [];

    public $patientsByMonth = [];
    public $usersByRole = [];
    public $triageByTreatment = [];
    public $evaluationsAvg = 0;

    public $isStudent = false;
    public $isTeacher = false;
    public $isAdmin = false;
    public $userName = '';

    public function mount()
    {
        $user = Auth::user();
        $this->userName = $user->name;
        $this->isStudent = $user->hasRole('estudiante');
        $this->isTeacher = $user->hasRole('profesor');
        $this->isAdmin = $user->hasRole('super-admin');

        $this->loadCachedDashboard();
    }

    protected function loadCachedDashboard(): void
    {
        $data = Cache::remember('dashboard_' . Auth::id(), 300, function () {
            $this->loadStats();
            $this->loadRecentActivity();
            $this->loadChartData();

            return [
                'totalPatients' => $this->totalPatients,
                'totalSurgeries' => $this->totalSurgeries,
                'totalTriages' => $this->totalTriages,
                'totalEvaluations' => $this->totalEvaluations,
                'totalRxImages' => $this->totalRxImages,
                'totalPeriodontograms' => $this->totalPeriodontograms,
                'totalPlaqueControls' => $this->totalPlaqueControls,
                'totalUsers' => $this->totalUsers,
                'pendingSurgeries' => $this->pendingSurgeries,
                'pendingTriages' => $this->pendingTriages,
                'pendingEvaluations' => $this->pendingEvaluations,
                'recentPatients' => $this->recentPatients,
                'recentSurgeries' => $this->recentSurgeries,
                'recentTriages' => $this->recentTriages,
                'patientsByMonth' => $this->patientsByMonth,
                'usersByRole' => $this->usersByRole,
                'triageByTreatment' => $this->triageByTreatment,
                'evaluationsAvg' => $this->evaluationsAvg,
            ];
        });

        foreach ($data as $key => $value) {
            $this->$key = $value;
        }
    }

    protected function loadStats()
    {
        $user = Auth::user();

        // Patients
        $patientQuery = Patient::query();
        if ($this->isTeacher) {
            $patientQuery->where('teacher_user_id', $user->id);
        } elseif ($this->isStudent) {
            $patientQuery->where('student_user_id', $user->id);
        }
        $this->totalPatients = $patientQuery->count();

        // Dental Surgeries
        $surgeryQuery = DentalSurgery::query();
        if ($this->isTeacher) {
            $surgeryQuery->where('teacher_user_id', $user->id);
        } elseif ($this->isStudent) {
            $surgeryQuery->where('student_user_id', $user->id);
        }
        $this->totalSurgeries = $surgeryQuery->count();
        $this->pendingSurgeries = (clone $surgeryQuery)->where('teacher_seal', false)->count();

        // Triages
        $triageQuery = Triage::query();
        if ($this->isTeacher) {
            $triageQuery->where('teacher_user_id', $user->id);
        } elseif ($this->isStudent) {
            $triageQuery->where('student_user_id', $user->id);
        }
        $this->totalTriages = $triageQuery->count();
        $this->pendingTriages = (clone $triageQuery)->where('teacher_seal', false)->count();

        // Evaluations
        $evalQuery = Evaluation::query()->whereHas('dentalSurgery', function ($q) use ($user) {
            if ($this->isTeacher) {
                $q->where('teacher_user_id', $user->id);
            } elseif ($this->isStudent) {
                $q->where('student_user_id', $user->id);
            }
        });
        $this->totalEvaluations = $evalQuery->count();
        $this->pendingEvaluations = (clone $evalQuery)->where('teacher_seal', false)->count();

        // Rx Images
        $rxQuery = RxImage::query();
        if ($this->isTeacher) {
            $rxQuery->where('teacher_user_id', $user->id);
        } elseif ($this->isStudent) {
            $rxQuery->where('student_user_id', $user->id);
        }
        $this->totalRxImages = $rxQuery->count();

        // Periodontograms
        $perioQuery = Periodontogram::query();
        if ($this->isTeacher) {
            $perioQuery->where('teacher_user_id', $user->id);
        } elseif ($this->isStudent) {
            $perioQuery->where('student_user_id', $user->id);
        }
        $this->totalPeriodontograms = $perioQuery->count();

        // Plaque Controls
        $plaqueQuery = PlaqueControl::query();
        if ($this->isTeacher) {
            $plaqueQuery->where('teacher_user_id', $user->id);
        } elseif ($this->isStudent) {
            $plaqueQuery->where('student_user_id', $user->id);
        }
        $this->totalPlaqueControls = $plaqueQuery->count();

        // Total users (only for admin)
        if ($this->isAdmin) {
            $this->totalUsers = User::count();
        }
    }

    protected function loadRecentActivity()
    {
        $user = Auth::user();

        $patientQuery = Patient::query()->with(['student', 'teacher'])->orderBy('created_at', 'desc');
        $surgeryQuery = DentalSurgery::query()->with(['patient', 'student', 'teacher'])->orderBy('created_at', 'desc');
        $triageQuery = Triage::query()->with(['patient', 'student', 'teacher'])->orderBy('created_at', 'desc');

        if ($this->isTeacher) {
            $patientQuery->where('teacher_user_id', $user->id);
            $surgeryQuery->where('teacher_user_id', $user->id);
            $triageQuery->where('teacher_user_id', $user->id);
        } elseif ($this->isStudent) {
            $patientQuery->where('student_user_id', $user->id);
            $surgeryQuery->where('student_user_id', $user->id);
            $triageQuery->where('student_user_id', $user->id);
        }

        $this->recentPatients = $patientQuery->limit(5)->get()->toArray();
        $this->recentSurgeries = $surgeryQuery->limit(5)->get()->toArray();
        $this->recentTriages = $triageQuery->limit(5)->get()->toArray();
    }

    protected function loadChartData()
    {
        $user = Auth::user();

        // Patients by month (last 6 months)
        $patientQuery = Patient::query();
        if ($this->isTeacher) {
            $patientQuery->where('teacher_user_id', $user->id);
        } elseif ($this->isStudent) {
            $patientQuery->where('student_user_id', $user->id);
        }

        $this->patientsByMonth = $patientQuery
            ->where('created_at', '>=', Carbon::now()->subMonths(6))
            ->selectRaw("strftime('%Y-%m', created_at) as month, COUNT(*) as total")
            ->groupBy('month')
            ->orderBy('month')
            ->get()
            ->toArray();

        // Users by role (only for admin)
        if ($this->isAdmin) {
            $this->usersByRole = [
                ['role_label' => 'Estudiantes', 'total' => User::role('estudiante')->count()],
                ['role_label' => 'Profesores', 'total' => User::role('profesor')->count()],
                ['role_label' => 'Admins', 'total' => User::role('super-admin')->count()],
            ];
        }

        // Triage by treatment type
        $triageQuery = Triage::query();
        if ($this->isTeacher) {
            $triageQuery->where('teacher_user_id', $user->id);
        } elseif ($this->isStudent) {
            $triageQuery->where('student_user_id', $user->id);
        }

        $this->triageByTreatment = $triageQuery
            ->selectRaw("CASE WHEN treatment = 'emergency' THEN 'Emergencia' ELSE 'Consecutivo' END as treatment_label, COUNT(*) as total")
            ->groupBy('treatment_label')
            ->get()
            ->toArray();

        // Average evaluation score
        $evalQuery = Evaluation::query()->whereHas('dentalSurgery', function ($q) use ($user) {
            if ($this->isTeacher) {
                $q->where('teacher_user_id', $user->id);
            } elseif ($this->isStudent) {
                $q->where('student_user_id', $user->id);
            }
        });

        $this->evaluationsAvg = round($evalQuery->avg('total_score') ?? 0, 1);
    }

    public function render()
    {
        return view('livewire.dashboard.index');
    }
}
