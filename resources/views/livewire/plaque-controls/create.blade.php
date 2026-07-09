<div>
    <div class="py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center mb-6">
                <h1 class="text-2xl font-semibold text-gray-900 dark:text-white">Nuevo Control de Placa (Índice O'Leary)</h1>
                <a href="{{ route('plaque-controls.index') }}" class="px-4 py-2 bg-gray-600 text-white rounded-md hover:bg-gray-700 transition-colors">Atrás</a>
            </div>

            @if (session()->has('message'))
                <div class="mb-4 p-4 bg-green-100 text-green-700 rounded">{{ session('message') }}</div>
            @endif

            <form wire:submit.prevent="save">
                {{-- ============ DATOS GENERALES ============ --}}
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6 mb-6">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div>
                            <label for="patient_dni" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Cédula del Paciente</label>
                            <input wire:model.blur="patient_dni" type="text" list="patients" id="patient_dni" autocomplete="off"
                                   class="w-full px-4 py-2 border border-gray-300 dark:border-gray-700 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white"
                                   placeholder="Cédula del paciente">
                            <datalist id="patients">
                                @foreach($patients as $patient)
                                    <option value="{{ $patient->dni }}">{{ $patient->first_name }} {{ $patient->last_name }} - {{ $patient->medical_history }}</option>
                                @endforeach
                            </datalist>
                            @error('patient_dni') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label for="control_number" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">N° Control</label>
                            <input wire:model="control_number" type="number" min="1" max="10" id="control_number" readonly
                                   class="w-full px-4 py-2 border border-gray-300 dark:border-gray-700 rounded-md shadow-sm bg-gray-100 dark:bg-gray-600 dark:text-white">
                            @error('control_number') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label for="control_date" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Fecha</label>
                            <input wire:model="control_date" type="date" id="control_date"
                                   class="w-full px-4 py-2 border border-gray-300 dark:border-gray-700 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white">
                            @error('control_date') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-4">
                        @if(!$isStudent)
                        <div>
                            <label for="student_user_dni" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Cédula del Estudiante</label>
                            <input wire:model="student_user_dni" list="students" id="student_user_dni" type="text" autocomplete="off"
                                   class="w-full px-4 py-2 border border-gray-300 dark:border-gray-700 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white">
                            <datalist id="students">
                                @foreach($students as $student)
                                    <option value="{{ $student->dni }}">{{ $student->name }} {{ $student->last_name }}</option>
                                @endforeach
                            </datalist>
                            @error('student_user_dni') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                        </div>
                        @endif
                        @if(!$isTeacher)
                        <div>
                            <label for="teacher_user_name" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Profesor Evaluador</label>
                            <input wire:model="teacher_user_name" list="teachers" id="teacher_user_name" type="text" autocomplete="off"
                                   class="w-full px-4 py-2 border border-gray-300 dark:border-gray-700 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white">
                            <datalist id="teachers">
                                @foreach($teachers as $teacher)
                                    <option value="{{ $teacher->name }} {{ $teacher->last_name }}">{{ $teacher->name }} {{ $teacher->last_name }}</option>
                                @endforeach
                            </datalist>
                            @error('teacher_user_name') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                        </div>
                        @endif
                    </div>

                    @if($previousPlaqueControl)
                    <div class="mt-4 p-3 bg-blue-50 dark:bg-blue-900/20 rounded">
                        <p class="text-sm text-blue-700 dark:text-blue-300">
                            Índice anterior (Control #{{ $previousPlaqueControl->control_number }}): <strong>{{ $previousPlaqueControl->plaque_index }}%</strong>
                            ({{ $previousPlaqueControl->control_date->format('d/m/Y') }})
                        </p>
                    </div>
                    @endif
                </div>

                {{-- ============ GRÁFICA EVOLUCIÓN ÍNDICE O'LEARY ============ --}}
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6 mb-6">
                    <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-4 gap-3">
                        <div>
                            <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Evolución del Índice O'Leary</h2>
                            <p class="text-sm text-gray-500 dark:text-gray-400">Los controles previos se grafican automáticamente. El <span class="font-semibold text-amber-600 dark:text-amber-400">punto naranja</span> es el control actual y se actualiza en tiempo real al marcar caras.</p>
                        </div>
                        <div class="flex items-center gap-3 text-sm">
                            <span class="px-3 py-1.5 rounded-full font-bold {{ $plaqueIndex > 30 ? 'bg-red-100 text-red-700 dark:bg-red-900/30 dark:text-red-400' : 'bg-emerald-100 text-emerald-700 dark:bg-emerald-900/30 dark:text-emerald-400' }}">
                                Actual: {{ number_format($plaqueIndex, 1) }}%
                            </span>
                            <span class="text-xs text-gray-500 dark:text-gray-400">{{ $plaqueIndex > 30 ? 'Deficiente (>30%)' : 'Aceptable (≤30%)' }}</span>
                        </div>
                    </div>

                    <div x-data="plaqueChartCreate()" x-init="init()" wire:ignore class="relative" style="height: 280px;">
                        <canvas x-ref="canvas"></canvas>
                    </div>

                    <div class="mt-3 flex flex-wrap items-center gap-4 text-xs text-gray-500 dark:text-gray-400">
                        <span class="inline-flex items-center gap-1.5"><span class="w-3 h-3 rounded-full bg-indigo-500"></span> Controles previos</span>
                        <span class="inline-flex items-center gap-1.5"><span class="w-3 h-3 rounded-full bg-amber-500 ring-2 ring-white dark:ring-gray-800"></span> Control actual (vivo)</span>
                        <span class="inline-flex items-center gap-1.5"><span class="w-3 h-0.5 bg-red-400"></span> Umbral aceptable: 30%</span>
                    </div>
                </div>

                {{-- ============ ODONTOGRAMA DE PLACA (CUADROS) ============ --}}
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6 mb-6">
                    <div class="flex flex-col md:flex-row md:items-start md:justify-between mb-4 gap-3">
                        <div>
                            <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Odontograma de Placa Bacteriana</h2>
                            <p class="text-sm text-gray-500 dark:text-gray-400">
                                Haga clic en cada cara del diente para marcar/desmarcar presencia de placa.
                            </p>
                        </div>
                        <div class="flex flex-wrap items-center gap-2">
                            <button type="button" wire:click="clearAllFaces" wire:loading.attr="disabled"
                                    class="px-3 py-1.5 text-xs font-medium bg-gray-200 text-gray-700 dark:bg-gray-700 dark:text-gray-300 rounded hover:bg-gray-300 dark:hover:bg-gray-600 transition-colors">
                                Limpiar todo
                            </button>
                            <button type="button" wire:click="markAllFaces" wire:loading.attr="disabled"
                                    class="px-3 py-1.5 text-xs font-medium bg-red-100 text-red-700 dark:bg-red-900/30 dark:text-red-400 rounded hover:bg-red-200 dark:hover:bg-red-900/50 transition-colors">
                                Marcar todas
                            </button>
                            <span class="px-3 py-1.5 rounded-full font-bold text-sm {{ $plaqueIndex > 30 ? 'bg-red-100 text-red-700 dark:bg-red-900/30 dark:text-red-400' : 'bg-emerald-100 text-emerald-700 dark:bg-emerald-900/30 dark:text-emerald-400' }}">
                                Índice O'Leary: {{ number_format($plaqueIndex, 1) }}%
                            </span>
                        </div>
                    </div>

                    <div class="mb-3 flex flex-wrap items-center gap-3 text-xs">
                        <span class="inline-flex items-center gap-1.5">
                            <span class="w-3 h-3 rounded-sm bg-emerald-200 border border-emerald-400 inline-block"></span> Sin placa
                        </span>
                        <span class="inline-flex items-center gap-1.5">
                            <span class="w-3 h-3 rounded-sm bg-red-500 border border-red-600 inline-block"></span> Con placa
                        </span>
                        <span class="text-gray-400 dark:text-gray-500">|</span>
                        <span class="text-gray-600 dark:text-gray-400"><strong>M</strong> Mesial</span>
                        <span class="text-gray-600 dark:text-gray-400"><strong>D</strong> Distal</span>
                        <span class="text-gray-600 dark:text-gray-400"><strong>V</strong> Vestibular</span>
                        <span class="text-gray-600 dark:text-gray-400"><strong>P/L</strong> Palatino/Lingual</span>
                    </div>

                    <style>
                        .pc-card { display: flex; flex-direction: column; align-items: center; min-width: 64px; }
                        .pc-num { font-size: 9px; color: #64748b; font-weight: 600; margin-top: 1px; }
                        .pc-arch-lbl { font-size: 11px; font-weight: 700; letter-spacing: 1px; color: #475569; }
                        .pc-quad-lbl { font-size: 9px; font-weight: 600; }
                    </style>

                    @php
                        $imgPath = function($tooth, $face) {
                            $n = (int)$tooth;
                            $upper = ($n >= 11 && $n <= 18) || ($n >= 21 && $n <= 28);
                            if ($upper) {
                                return $face === 'vestibular'
                                    ? "/dientes/DIENTES/Superiores/SV{$tooth}.png"
                                    : "/dientes/DIENTES/Superiores/SP{$tooth}.png";
                            }
                            return $face === 'vestibular'
                                ? "/dientes/DIENTES/Inferiores/IV{$tooth}.png"
                                : "/dientes/DIENTES/Inferiores/IL{$tooth}.png";
                        };

                        $svgTooth = function($tooth, $states, $type, $prefix) {
                            $map = ['clean'=>'rgba(16,185,129,0.10)','plaque'=>'rgba(239,68,68,0.42)','bleeding'=>'rgba(59,130,246,0.42)'];
                            $mC = $map[$states['mesial'] ? $type : 'clean'];
                            $dC = $map[$states['distal'] ? $type : 'clean'];
                            $vC = $map[$states['vestibular'] ? $type : 'clean'];
                            $lC = $map[$states['lingual_palatal'] ? $type : 'clean'];

                            $h = '<svg width="56" height="56" viewBox="0 0 56 56" style="border-radius:4px; border:1.5px solid #cbd5e1; flex-shrink:0; margin-bottom:2px; cursor:pointer;">';
                            $h .= '<polygon points="0,0 56,0 28,28" fill="'.$vC.'" stroke="#64748b" stroke-width="0.8" wire:click="'.$prefix.'(\''.$tooth.'\', \'vestibular\')" style="cursor:pointer;" />';
                            $h .= '<text x="28" y="12" text-anchor="middle" font-size="8" fill="#64748b" font-weight="700" pointer-events="none">V</text>';
                            $h .= '<polygon points="56,0 56,56 28,28" fill="'.$dC.'" stroke="#64748b" stroke-width="0.8" wire:click="'.$prefix.'(\''.$tooth.'\', \'distal\')" style="cursor:pointer;" />';
                            $h .= '<text x="46" y="32" text-anchor="middle" font-size="8" fill="#64748b" font-weight="700" pointer-events="none">D</text>';
                            $h .= '<polygon points="56,56 0,56 28,28" fill="'.$lC.'" stroke="#64748b" stroke-width="0.8" wire:click="'.$prefix.'(\''.$tooth.'\', \'lingual_palatal\')" style="cursor:pointer;" />';
                            $h .= '<text x="28" y="52" text-anchor="middle" font-size="8" fill="#64748b" font-weight="700" pointer-events="none">L</text>';
                            $h .= '<polygon points="0,56 0,0 28,28" fill="'.$mC.'" stroke="#64748b" stroke-width="0.8" wire:click="'.$prefix.'(\''.$tooth.'\', \'mesial\')" style="cursor:pointer;" />';
                            $h .= '<text x="10" y="32" text-anchor="middle" font-size="8" fill="#64748b" font-weight="700" pointer-events="none">M</text>';
                            $h .= '</svg>';
                            return $h;
                        };

                        $renderToothCard = function($tooth, $teeth) use ($svgTooth) {
                            $states = $teeth[$tooth] ?? ['mesial'=>false,'distal'=>false,'vestibular'=>false,'lingual_palatal'=>false];
                            $h = '<div class="pc-card">';
                            $h .= $svgTooth($tooth, $states, 'plaque', 'toggleToothFace');
                            $h .= '<div class="pc-num">'.$tooth.'</div>';
                            $h .= '</div>';
                            return $h;
                        };

                        $renderBleedingCard = function($tooth, $bleeding) use ($svgTooth) {
                            $states = $bleeding[$tooth] ?? ['mesial'=>false,'distal'=>false,'vestibular'=>false,'lingual_palatal'=>false];
                            $h = '<div class="pc-card">';
                            $h .= $svgTooth($tooth, $states, 'bleeding', 'toggleBleedingFace');
                            $h .= '<div class="pc-num">'.$tooth.'</div>';
                            $h .= '</div>';
                            return $h;
                        };
                    @endphp

                            {{-- UPPER ARCH --}}
                            <div class="mb-3">
                                <div class="text-center pc-arch-lbl mb-1">MAXILAR SUPERIOR</div>
                                <div class="flex justify-between px-1">
                                    <div class="flex gap-1">
                                        @foreach(['18','17','16','15','14','13','12','11'] as $t)
                                            {!! $renderToothCard($t, $this->teeth) !!}
                                        @endforeach
                                    </div>
                                    <div class="flex gap-1">
                                        @foreach(['21','22','23','24','25','26','27','28'] as $t)
                                            {!! $renderToothCard($t, $this->teeth) !!}
                                        @endforeach
                                    </div>
                                </div>
                                <div class="flex justify-between px-1 mt-1">
                                    <div class="pc-quad-lbl text-indigo-500">Cuadrante 1</div>
                                    <div class="pc-quad-lbl text-purple-500">Cuadrante 2</div>
                                </div>
                            </div>

                            <div class="border-t-2 border-dashed border-gray-300 dark:border-gray-600 my-3"></div>

                            {{-- LOWER ARCH --}}
                            <div>
                                <div class="flex justify-between px-1 mb-1">
                                    <div class="pc-quad-lbl text-emerald-500">Cuadrante 4</div>
                                    <div class="pc-quad-lbl text-cyan-500">Cuadrante 3</div>
                                </div>
                                <div class="flex justify-between px-1">
                                    <div class="flex gap-1">
                                        @foreach(['48','47','46','45','44','43','42','41'] as $t)
                                            {!! $renderToothCard($t, $this->teeth) !!}
                                        @endforeach
                                    </div>
                                    <div class="flex gap-1">
                                        @foreach(['31','32','33','34','35','36','37','38'] as $t)
                                            {!! $renderToothCard($t, $this->teeth) !!}
                                        @endforeach
                                    </div>
                                </div>
                                <div class="text-center pc-arch-lbl mt-1">MAXILAR INFERIOR</div>
                            </div>
                </div>

                {{-- ============ SANGRADO / EXUDADO ============ --}}
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6 mb-6">
                    <div class="flex justify-between items-center mb-4">
                        <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Sangrado / Exudado</h2>
                        <label class="inline-flex items-center gap-2 text-sm cursor-pointer">
                            <input type="checkbox" wire:model.live="showBleeding" class="rounded">
                            <span class="text-gray-700 dark:text-gray-300">Registrar sangrado/exudado</span>
                        </label>
                    </div>

                    @if($showBleeding)
                    <p class="text-sm text-gray-500 dark:text-gray-400 mb-3">Marque las caras con sangrado o exudado.</p>
                            <div class="mb-3">
                                <div class="text-center pc-arch-lbl mb-1">MAXILAR SUPERIOR</div>
                                <div class="flex justify-between px-1">
                                    <div class="flex gap-1">
                                        @foreach(['18','17','16','15','14','13','12','11'] as $t)
                                            {!! $renderBleedingCard($t, $this->bleeding) !!}
                                        @endforeach
                                    </div>
                                    <div class="flex gap-1">
                                        @foreach(['21','22','23','24','25','26','27','28'] as $t)
                                            {!! $renderBleedingCard($t, $this->bleeding) !!}
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                            <div class="border-t-2 border-dashed border-gray-300 dark:border-gray-600 my-3"></div>
                            <div>
                                <div class="flex justify-between px-1">
                                    <div class="flex gap-1">
                                        @foreach(['48','47','46','45','44','43','42','41'] as $t)
                                            {!! $renderBleedingCard($t, $this->bleeding) !!}
                                        @endforeach
                                    </div>
                                    <div class="flex gap-1">
                                        @foreach(['31','32','33','34','35','36','37','38'] as $t)
                                            {!! $renderBleedingCard($t, $this->bleeding) !!}
                                        @endforeach
                                    </div>
                                </div>
                                <div class="text-center pc-arch-lbl mt-1">MAXILAR INFERIOR</div>
                            </div>
                    <div class="mt-3 flex flex-wrap items-center gap-4 text-xs text-gray-500 dark:text-gray-400">
                        <span class="inline-flex items-center gap-1.5"><span class="w-3 h-3 rounded-sm bg-emerald-200 border border-emerald-400 inline-block"></span> Sin sangrado</span>
                        <span class="inline-flex items-center gap-1.5"><span class="w-3 h-3 rounded-sm bg-blue-500 border border-blue-600 inline-block"></span> Con sangrado</span>
                    </div>
                    @endif
                </div>

                {{-- ============ OBSERVACIONES ============ --}}
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6 mb-6">
                    <label for="observations" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Observaciones</label>
                    <textarea wire:model="observations" id="observations" rows="3"
                              class="w-full px-4 py-2 border border-gray-300 dark:border-gray-700 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white"></textarea>
                </div>

                <div class="flex justify-end">
                    <button type="submit" wire:loading.attr="disabled"
                            class="px-6 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition-colors focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 disabled:opacity-50">
                        <span wire:loading.remove>Guardar Control de Placa #{{ $control_number }}</span>
                        <span wire:loading>Guardando...</span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- Chart.js --}}
    <script>
        window.plaqueChartCreate = function () {
            return {
                chart: null,
                init() {
                    const ensureChart = () => {
                        if (typeof Chart === 'undefined') { setTimeout(ensureChart, 80); return; }
                        const ctx = this.$refs.canvas.getContext('2d');
                        const isDark = document.documentElement.classList.contains('dark');
                        const gridColor = isDark ? 'rgba(148,163,184,0.18)' : 'rgba(148,163,184,0.25)';
                        const textColor = isDark ? '#cbd5e1' : '#475569';

                        this.chart = new Chart(ctx, {
                            type: 'line',
                            data: this.buildData(),
                            options: {
                                responsive: true,
                                maintainAspectRatio: false,
                                interaction: { mode: 'index', intersect: false },
                                plugins: {
                                    legend: { display: true, position: 'top', labels: { color: textColor, font: { size: 12, weight: '600' }, usePointStyle: true } },
                                    tooltip: {
                                        backgroundColor: 'rgba(15,23,42,0.95)',
                                        titleFont: { size: 13, weight: '600' },
                                        bodyFont: { size: 12 },
                                        padding: 12,
                                        cornerRadius: 8,
                                        callbacks: {
                                            label: (ctx) => {
                                                if (ctx.parsed.y === null) return null;
                                                const v = ctx.parsed.y;
                                                const status = v > 30 ? ' · Deficiente' : ' · Aceptable';
                                                return `${ctx.dataset.label}: ${Number(v).toFixed(1)}%${status}`;
                                            }
                                        }
                                    }
                                },
                                scales: {
                                    y: {
                                        beginAtZero: true,
                                        max: 100,
                                        ticks: { stepSize: 10, callback: v => v + '%', color: textColor, font: { size: 11 } },
                                        grid: { color: gridColor },
                                        title: { display: true, text: "Índice O'Leary (%)", color: textColor, font: { size: 12, weight: '600' } }
                                    },
                                    x: {
                                        ticks: { color: textColor, font: { size: 11 } },
                                        grid: { display: false },
                                        title: { display: true, text: 'Número de Control', color: textColor, font: { size: 12, weight: '600' } }
                                    }
                                }
                            }
                        });

                        this.$watch('$wire.plaqueIndex', () => this.refresh());
                        this.$watch('$wire.historyControls', () => this.refresh());
                        this.$watch('$wire.control_number', () => this.refresh());
                    };
                    ensureChart();
                },
                buildData() {
                    const history = this.$wire.historyControls || [];
                    const currentNum = parseInt(this.$wire.control_number) || 1;
                    const currentIdx = parseFloat(this.$wire.plaqueIndex) || 0;
                    const labels = ['1°','2°','3°','4°','5°','6°','7°','8°','9°','10°'];

                    const historyData = new Array(10).fill(null);
                    history.forEach(h => {
                        const n = parseInt(h.control_number);
                        if (n >= 1 && n <= 10 && n !== currentNum) {
                            historyData[n - 1] = parseFloat(h.plaque_index);
                        }
                    });

                    const currentData = new Array(10).fill(null);
                    if (currentNum >= 1 && currentNum <= 10) {
                        currentData[currentNum - 1] = currentIdx;
                    }

                    const thresholdData = new Array(10).fill(30);

                    return {
                        labels,
                        datasets: [
                            {
                                label: 'Umbral aceptable',
                                data: thresholdData,
                                borderColor: 'rgba(248, 113, 113, 0.5)',
                                backgroundColor: 'transparent',
                                borderWidth: 1.5,
                                borderDash: [4, 4],
                                pointRadius: 0,
                                pointHoverRadius: 0,
                                tension: 0,
                                fill: false
                            },
                            {
                                label: 'Controles previos',
                                data: historyData,
                                borderColor: '#6366f1',
                                backgroundColor: 'rgba(99,102,241,0.15)',
                                borderWidth: 3,
                                pointRadius: 6,
                                pointHoverRadius: 8,
                                pointBackgroundColor: '#6366f1',
                                pointBorderColor: '#fff',
                                pointBorderWidth: 2,
                                tension: 0.3,
                                spanGaps: true,
                                fill: true
                            },
                            {
                                label: 'Control actual (vivo)',
                                data: currentData,
                                borderColor: '#f59e0b',
                                backgroundColor: 'rgba(245,158,11,0.3)',
                                borderWidth: 3,
                                pointRadius: 10,
                                pointHoverRadius: 13,
                                pointBackgroundColor: '#f59e0b',
                                pointBorderColor: '#fff',
                                pointBorderWidth: 3,
                                pointStyle: 'rectRot',
                                showLine: false
                            }
                        ]
                    };
                },
                refresh() {
                    if (!this.chart) return;
                    this.chart.data = this.buildData();
                    this.chart.update('none');
                }
            };
        };
    </script>
</div>
