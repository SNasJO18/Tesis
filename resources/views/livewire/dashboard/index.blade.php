<div class="py-4">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <!-- Welcome -->
        <div class="mb-4">
            <h1 class="text-xl font-bold text-gray-900 dark:text-white">Bienvenido, {{ $userName }}</h1>
            <p class="text-xs text-gray-500 dark:text-gray-400">Panel de control - Sistema Clínico Odontológico</p>
        </div>

        <!-- Row 1: Stats + Pending in one line -->
        <div class="grid grid-cols-2 sm:grid-cols-4 lg:grid-cols-7 gap-3 mb-4">
            <a href="{{ route('patients.index') }}" wire:navigate
               class="bg-white dark:bg-gray-800 rounded-lg p-3 hover:shadow-md transition-shadow border border-gray-200 dark:border-gray-700">
                <div class="flex items-center gap-2">
                    <div class="bg-blue-500 rounded p-1.5">
                        <span class="h-4 w-4 text-white block">{{ svg('emoji-card-index-dividers') }}</span>
                    </div>
                    <div>
                        <p class="text-[10px] text-gray-500 dark:text-gray-400 leading-tight">Pacientes</p>
                        <p class="text-lg font-bold text-gray-900 dark:text-white leading-tight">{{ $totalPatients }}</p>
                    </div>
                </div>
            </a>

            <a href="{{ route('dental-surgeries.index') }}" wire:navigate
               class="bg-white dark:bg-gray-800 rounded-lg p-3 hover:shadow-md transition-shadow border border-gray-200 dark:border-gray-700">
                <div class="flex items-center gap-2">
                    <div class="bg-green-500 rounded p-1.5">
                        <span class="h-4 w-4 text-white block">{{ svg('emoji-tooth') }}</span>
                    </div>
                    <div>
                        <p class="text-[10px] text-gray-500 dark:text-gray-400 leading-tight">Operatorias</p>
                        <p class="text-lg font-bold text-gray-900 dark:text-white leading-tight">{{ $totalSurgeries }}</p>
                    </div>
                </div>
            </a>

            <a href="{{ route('triages.index') }}" wire:navigate
               class="bg-white dark:bg-gray-800 rounded-lg p-3 hover:shadow-md transition-shadow border border-gray-200 dark:border-gray-700">
                <div class="flex items-center gap-2">
                    <div class="bg-yellow-500 rounded p-1.5">
                        <span class="h-4 w-4 text-white block">{{ svg('emoji-clipboard') }}</span>
                    </div>
                    <div>
                        <p class="text-[10px] text-gray-500 dark:text-gray-400 leading-tight">Triajes</p>
                        <p class="text-lg font-bold text-gray-900 dark:text-white leading-tight">{{ $totalTriages }}</p>
                    </div>
                </div>
            </a>

            <a href="{{ route('evaluations.index') }}" wire:navigate
               class="bg-white dark:bg-gray-800 rounded-lg p-3 hover:shadow-md transition-shadow border border-gray-200 dark:border-gray-700">
                <div class="flex items-center gap-2">
                    <div class="bg-purple-500 rounded p-1.5">
                        <span class="h-4 w-4 text-white block">{{ svg('emoji-bookmark-tabs') }}</span>
                    </div>
                    <div>
                        <p class="text-[10px] text-gray-500 dark:text-gray-400 leading-tight">Evaluaciones</p>
                        <p class="text-lg font-bold text-gray-900 dark:text-white leading-tight">{{ $totalEvaluations }}</p>
                    </div>
                </div>
            </a>

            @if($isTeacher || $isAdmin)
            <div class="bg-white dark:bg-gray-800 rounded-lg p-3 border border-orange-200 dark:border-orange-800">
                <div class="flex items-center gap-2">
                    <div class="bg-orange-500 rounded p-1.5">
                        <span class="h-4 w-4 text-white block">{{ svg('emoji-warning') }}</span>
                    </div>
                    <div>
                        <p class="text-[10px] text-gray-500 dark:text-gray-400 leading-tight">Sin Sello</p>
                        <p class="text-lg font-bold text-orange-500 leading-tight">{{ $pendingSurgeries + $pendingTriages + $pendingEvaluations }}</p>
                    </div>
                </div>
            </div>
            @endif

            <a href="{{ route('rx-images.index') }}" wire:navigate
               class="bg-white dark:bg-gray-800 rounded-lg p-3 hover:shadow-md transition-shadow border border-gray-200 dark:border-gray-700 hidden sm:block">
                <div class="flex items-center gap-2">
                    <div class="bg-red-500 rounded p-1.5">
                        <span class="h-4 w-4 text-white block">{{ svg('emoji-x-ray') }}</span>
                    </div>
                    <div>
                        <p class="text-[10px] text-gray-500 dark:text-gray-400 leading-tight">Rx</p>
                        <p class="text-lg font-bold text-gray-900 dark:text-white leading-tight">{{ $totalRxImages }}</p>
                    </div>
                </div>
            </a>

            <a href="{{ route('periodontograms.index') }}" wire:navigate
               class="bg-white dark:bg-gray-800 rounded-lg p-3 hover:shadow-md transition-shadow border border-gray-200 dark:border-gray-700 hidden lg:block">
                <div class="flex items-center gap-2">
                    <div class="bg-indigo-500 rounded p-1.5">
                        <span class="h-4 w-4 text-white block">{{ svg('emoji-microscope') }}</span>
                    </div>
                    <div>
                        <p class="text-[10px] text-gray-500 dark:text-gray-400 leading-tight">Perio</p>
                        <p class="text-lg font-bold text-gray-900 dark:text-white leading-tight">{{ $totalPeriodontograms }}</p>
                    </div>
                </div>
            </a>
        </div>

        <!-- Row 2: Charts -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-3 mb-4">
            <div class="bg-white dark:bg-gray-800 rounded-lg p-4 border border-gray-200 dark:border-gray-700">
                <h3 class="text-xs font-semibold text-gray-900 dark:text-white mb-2">Pacientes por Mes</h3>
                <div style="height: 140px;">
                    <canvas id="patientsMonthChart"></canvas>
                </div>
            </div>
            <div class="bg-white dark:bg-gray-800 rounded-lg p-4 border border-gray-200 dark:border-gray-700">
                <h3 class="text-xs font-semibold text-gray-900 dark:text-white mb-2">Usuarios por Rol</h3>
                <div style="height: 140px;">
                    <canvas id="usersRoleChart"></canvas>
                </div>
            </div>
            <div class="bg-white dark:bg-gray-800 rounded-lg p-4 border border-gray-200 dark:border-gray-700">
                <h3 class="text-xs font-semibold text-gray-900 dark:text-white mb-2">Triajes por Tipo</h3>
                <div style="height: 140px;">
                    <canvas id="triageChart"></canvas>
                </div>
            </div>
        </div>

        <!-- Row 3: Recent Activity -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-3 mb-4">
            <!-- Recent Patients -->
            <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700">
                <div class="px-4 py-2 border-b border-gray-200 dark:border-gray-700 flex justify-between items-center">
                    <h3 class="text-xs font-semibold text-gray-900 dark:text-white">Pacientes Recientes</h3>
                    <a href="{{ route('patients.index') }}" wire:navigate class="text-[10px] text-blue-500 hover:text-blue-700">Ver todos</a>
                </div>
                <div class="divide-y divide-gray-100 dark:divide-gray-700 max-h-44 overflow-y-auto">
                    @forelse($recentPatients as $patient)
                        <a href="{{ route('patients.show', $patient['id']) }}" wire:navigate
                           class="block px-4 py-2 hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                            <p class="text-xs font-medium text-gray-900 dark:text-white">{{ $patient['first_name'] }} {{ $patient['last_name'] }}</p>
                            <p class="text-[10px] text-gray-500 dark:text-gray-400">C.I. {{ $patient['dni'] }}</p>
                        </a>
                    @empty
                        <p class="px-4 py-3 text-xs text-gray-400 text-center">Sin registros</p>
                    @endforelse
                </div>
            </div>

            <!-- Recent Surgeries -->
            <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700">
                <div class="px-4 py-2 border-b border-gray-200 dark:border-gray-700 flex justify-between items-center">
                    <h3 class="text-xs font-semibold text-gray-900 dark:text-white">Operatorias Recientes</h3>
                    <a href="{{ route('dental-surgeries.index') }}" wire:navigate class="text-[10px] text-blue-500 hover:text-blue-700">Ver todos</a>
                </div>
                <div class="divide-y divide-gray-100 dark:divide-gray-700 max-h-44 overflow-y-auto">
                    @forelse($recentSurgeries as $surgery)
                        <div class="px-4 py-2">
                            <div class="flex items-center justify-between">
                                <p class="text-xs font-medium text-gray-900 dark:text-white">{{ $surgery['patient']['first_name'] ?? '' }} {{ $surgery['patient']['last_name'] ?? '' }}</p>
                                @if($surgery['teacher_seal'])
                                    <span class="text-[9px] px-1.5 py-0.5 rounded bg-green-100 text-green-700 dark:bg-green-900 dark:text-green-300">OK</span>
                                @else
                                    <span class="text-[9px] px-1.5 py-0.5 rounded bg-yellow-100 text-yellow-700 dark:bg-yellow-900 dark:text-yellow-300">Pend</span>
                                @endif
                            </div>
                            <p class="text-[10px] text-gray-500 dark:text-gray-400">{{ \Carbon\Carbon::parse($surgery['created_at'])->format('d/m/Y') }}</p>
                        </div>
                    @empty
                        <p class="px-4 py-3 text-xs text-gray-400 text-center">Sin registros</p>
                    @endforelse
                </div>
            </div>

            <!-- Recent Triages -->
            <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700">
                <div class="px-4 py-2 border-b border-gray-200 dark:border-gray-700 flex justify-between items-center">
                    <h3 class="text-xs font-semibold text-gray-900 dark:text-white">Triajes Recientes</h3>
                    <a href="{{ route('triages.index') }}" wire:navigate class="text-[10px] text-blue-500 hover:text-blue-700">Ver todos</a>
                </div>
                <div class="divide-y divide-gray-100 dark:divide-gray-700 max-h-44 overflow-y-auto">
                    @forelse($recentTriages as $triage)
                        <div class="px-4 py-2">
                            <div class="flex items-center justify-between">
                                <p class="text-xs font-medium text-gray-900 dark:text-white">{{ $triage['patient']['first_name'] ?? '' }} {{ $triage['patient']['last_name'] ?? '' }}</p>
                                @if($triage['teacher_seal'])
                                    <span class="text-[9px] px-1.5 py-0.5 rounded bg-green-100 text-green-700 dark:bg-green-900 dark:text-green-300">OK</span>
                                @else
                                    <span class="text-[9px] px-1.5 py-0.5 rounded bg-yellow-100 text-yellow-700 dark:bg-yellow-900 dark:text-yellow-300">Pend</span>
                                @endif
                            </div>
                            <p class="text-[10px] text-gray-500 dark:text-gray-400">{{ $triage['treatment'] == 'emergency' ? 'Emergencia' : 'Consecutivo' }}</p>
                        </div>
                    @empty
                        <p class="px-4 py-3 text-xs text-gray-400 text-center">Sin registros</p>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Row 4: Quick Actions -->
        <div class="flex flex-wrap gap-2">
            @can('create patients')
            <a href="{{ route('patients.create') }}" wire:navigate
               class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-blue-600 text-white text-xs font-medium rounded-lg hover:bg-blue-700 transition-colors">
                <span class="h-3.5 w-3.5">{{ svg('emoji-card-index-dividers') }}</span>
                Nuevo Paciente
            </a>
            @endcan
            @can('create triages')
            <a href="{{ route('triages.create') }}" wire:navigate
               class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-yellow-600 text-white text-xs font-medium rounded-lg hover:bg-yellow-700 transition-colors">
                <span class="h-3.5 w-3.5">{{ svg('emoji-clipboard') }}</span>
                Nuevo Triaje
            </a>
            @endcan
            @can('create dental_surgeries')
            <a href="{{ route('dental-surgeries.create') }}" wire:navigate
               class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-green-600 text-white text-xs font-medium rounded-lg hover:bg-green-700 transition-colors">
                <span class="h-3.5 w-3.5">{{ svg('emoji-tooth') }}</span>
                Nueva Operatoria
            </a>
            @endcan
            @can('create rx_images')
            <a href="{{ route('rx-images.create') }}" wire:navigate
               class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-red-600 text-white text-xs font-medium rounded-lg hover:bg-red-700 transition-colors">
                <span class="h-3.5 w-3.5">{{ svg('emoji-x-ray') }}</span>
                Nueva Imagenología
            </a>
            @endcan
        </div>

    </div>

    @script
    <script>
        const isDark = document.documentElement.classList.contains('dark');
        const textColor = isDark ? '#e5e7eb' : '#374151';
        const gridColor = isDark ? '#374151' : '#e5e7eb';
        Chart.defaults.color = textColor;
        Chart.defaults.borderColor = gridColor;

        const patientsMonthCtx = document.getElementById('patientsMonthChart');
        if (patientsMonthCtx) {
            const data = @json($patientsByMonth);
            new Chart(patientsMonthCtx, {
                type: 'bar',
                data: {
                    labels: data.map(d => {
                        const [y, m] = d.month.split('-');
                        return ['Ene','Feb','Mar','Abr','May','Jun','Jul','Ago','Sep','Oct','Nov','Dic'][parseInt(m)-1];
                    }),
                    datasets: [{
                        data: data.map(d => d.total),
                        backgroundColor: isDark ? 'rgba(59,130,246,0.6)' : 'rgba(59,130,246,0.8)',
                        borderRadius: 3
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: { y: { beginAtZero: true, ticks: { stepSize: 1, font: { size: 10 } } }, x: { ticks: { font: { size: 9 } } } }
                }
            });
        }

        const usersRoleCtx = document.getElementById('usersRoleChart');
        if (usersRoleCtx) {
            const data = @json($usersByRole);
            new Chart(usersRoleCtx, {
                type: 'doughnut',
                data: {
                    labels: data.map(d => d.role_label),
                    datasets: [{ data: data.map(d => d.total), backgroundColor: ['#3b82f6','#f97316','#a855f7'], borderWidth: 0 }]
                },
                options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { position: 'bottom', labels: { padding: 8, font: { size: 10 } } } } }
            });
        }

        const triageCtx = document.getElementById('triageChart');
        if (triageCtx) {
            const data = @json($triageByTreatment);
            new Chart(triageCtx, {
                type: 'doughnut',
                data: {
                    labels: data.map(d => d.treatment_label),
                    datasets: [{ data: data.map(d => d.total), backgroundColor: ['#f59e0b','#3b82f6'], borderWidth: 0 }]
                },
                options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { position: 'bottom', labels: { padding: 8, font: { size: 10 } } } } }
            });
        }
    </script>
    @endscript
</div>
