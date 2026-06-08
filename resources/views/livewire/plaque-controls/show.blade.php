<div>
    <div class="py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center mb-6">
                <h1 class="text-2xl font-semibold text-gray-900 dark:text-white">Control de Placa #{{ $plaqueControl->control_number }}</h1>
                <div class="flex gap-2">
                    <a href="{{ route('plaque-controls.update', $plaqueControl->id) }}"
                       class="px-4 py-2 bg-yellow-500 text-white rounded-md hover:bg-yellow-600">Editar</a>
                    <a href="{{ route('plaque-controls.index') }}"
                       class="px-4 py-2 bg-gray-600 text-white rounded-md hover:bg-gray-700">Atrás</a>
                </div>
            </div>

            {{-- ============ INFORMACIÓN ============ --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <h2 class="text-lg font-semibold mb-4 dark:text-white">Información</h2>
                    <dl class="space-y-3">
                        <div class="flex justify-between">
                            <dt class="text-gray-500">Control:</dt>
                            <dd class="font-medium dark:text-white">{{ $plaqueControl->control_number }}°</dd>
                        </div>
                        <div class="flex justify-between">
                            <dt class="text-gray-500">Fecha:</dt>
                            <dd class="font-medium dark:text-white">{{ $plaqueControl->control_date->format('d/m/Y') }}</dd>
                        </div>
                        <div class="flex justify-between">
                            <dt class="text-gray-500">Paciente:</dt>
                            <dd class="font-medium dark:text-white">{{ $plaqueControl->patient->first_name }} {{ $plaqueControl->patient->last_name }}</dd>
                        </div>
                        <div class="flex justify-between">
                            <dt class="text-gray-500">Estudiante:</dt>
                            <dd class="font-medium dark:text-white">{{ $plaqueControl->student->name }} {{ $plaqueControl->student->last_name }}</dd>
                        </div>
                        <div class="flex justify-between">
                            <dt class="text-gray-500">Profesor:</dt>
                            <dd class="font-medium dark:text-white">{{ $plaqueControl->teacher->name }} {{ $plaqueControl->teacher->last_name }}</dd>
                        </div>
                        <div class="flex justify-between">
                            <dt class="text-gray-500">Índice O'Leary:</dt>
                            <dd class="font-bold {{ ($plaqueControl->plaque_index ?? 0) > 30 ? 'text-red-600' : 'text-emerald-600' }}">
                                {{ $plaqueControl->plaque_index !== null ? number_format($plaqueControl->plaque_index, 1) . '%' : 'N/A' }}
                            </dd>
                        </div>
                        @if($plaqueControl->previous_plaque_index !== null)
                        <div class="flex justify-between">
                            <dt class="text-gray-500">Índice Anterior:</dt>
                            <dd class="font-medium dark:text-white">{{ number_format($plaqueControl->previous_plaque_index, 1) }}%</dd>
                        </div>
                        @endif
                        <div class="flex justify-between">
                            <dt class="text-gray-500">Sello Docente:</dt>
                            <dd>
                                @if($plaqueControl->teacher_seal)
                                    <span class="px-2 py-1 bg-green-100 text-green-700 rounded-full text-xs">Sellado</span>
                                @else
                                    <span class="px-2 py-1 bg-yellow-100 text-yellow-700 rounded-full text-xs">Pendiente</span>
                                @endif
                            </dd>
                        </div>
                    </dl>
                </div>
                @if($plaqueControl->observations)
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <h2 class="text-lg font-semibold mb-4 dark:text-white">Observaciones</h2>
                    <p class="text-gray-700 dark:text-gray-300 whitespace-pre-line">{{ $plaqueControl->observations }}</p>
                </div>
                @endif
            </div>

            {{-- ============ GRÁFICA EVOLUCIÓN ÍNDICE O'LEARY ============ --}}
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6 mb-6">
                <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-4 gap-3">
                    <div>
                        <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Evolución del Índice O'Leary</h2>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Histórico completo del paciente. El <span class="font-semibold text-amber-600 dark:text-amber-400">punto naranja</span> corresponde a este control.</p>
                    </div>
                    <span class="px-3 py-1.5 rounded-full font-bold text-sm {{ ($plaqueControl->plaque_index ?? 0) > 30 ? 'bg-red-100 text-red-700 dark:bg-red-900/30 dark:text-red-400' : 'bg-emerald-100 text-emerald-700 dark:bg-emerald-900/30 dark:text-emerald-400' }}">
                        Actual: {{ $plaqueControl->plaque_index !== null ? number_format($plaqueControl->plaque_index, 1) : '0.0' }}%
                    </span>
                </div>

                @if($historyControls->count() > 0)
                    <div x-data="plaqueChartShow()" x-init="init()" wire:ignore class="relative" style="height: 280px;">
                        <canvas x-ref="canvas"></canvas>
                    </div>
                    <div class="mt-3 flex flex-wrap items-center gap-4 text-xs text-gray-500 dark:text-gray-400">
                        <span class="inline-flex items-center gap-1.5"><span class="w-3 h-3 rounded-full bg-indigo-500"></span> Otros controles</span>
                        <span class="inline-flex items-center gap-1.5"><span class="w-3 h-3 rounded-full bg-amber-500 ring-2 ring-white dark:ring-gray-800"></span> Este control</span>
                        <span class="inline-flex items-center gap-1.5"><span class="w-3 h-0.5 bg-red-400"></span> Umbral aceptable: 30%</span>
                    </div>
                @else
                    <p class="text-sm text-gray-500 dark:text-gray-400 text-center py-8">No hay controles previos para graficar.</p>
                @endif
            </div>

            {{-- ============ ODONTOGRAMA DE PLACA (CUADROS) ============ --}}
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6 mb-6">
                <div class="flex flex-col md:flex-row md:items-start md:justify-between mb-4 gap-3">
                    <div>
                        <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Odontograma de Placa Bacteriana</h2>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Lectura del registro: cada cara marcada en rojo indica presencia de placa.</p>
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
                    <span class="text-gray-600 dark:text-gray-400"><strong>V</strong> Vestibular</span>
                    <span class="text-gray-600 dark:text-gray-400"><strong>M</strong> Mesial</span>
                    <span class="text-gray-600 dark:text-gray-400"><strong>D</strong> Distal</span>
                    <span class="text-gray-600 dark:text-gray-400"><strong>L</strong> Lingual/Palatino</span>
                </div>

                <div class="overflow-x-auto pb-2">
                    <svg viewBox="0 0 1100 270" class="w-full max-w-5xl mx-auto" xmlns="http://www.w3.org/2000/svg" style="min-width: 700px;">
                        <defs>
                            <style>
                                .arch-lbl-show { font-size: 12px; font-weight: 700; letter-spacing: 1px; fill: #475569; }
                                .quad-lbl-show { font-size: 10px; font-weight: 700; letter-spacing: 0.5px; }
                                .side-lbl-show { font-size: 10px; font-weight: 600; fill: #94a3b8; }
                                .tooth-num-show { font-size: 9px; fill: #64748b; font-weight: 600; }
                                .face-letter-show { font-size: 7px; fill: #94a3b8; pointer-events: none; font-weight: 600; }
                            </style>
                        </defs>

                        <rect x="0" y="0" width="1100" height="270" rx="8" fill="#f8fafc" stroke="#e2e8f0" stroke-width="1"/>
                        <line x1="550" y1="22" x2="550" y2="248" stroke="#cbd5e1" stroke-width="1" stroke-dasharray="4,4"/>
                        <line x1="30" y1="135" x2="1070" y2="135" stroke="#94a3b8" stroke-width="1.5"/>

                        <text x="275" y="14" text-anchor="middle" class="side-lbl-show">DERECHA</text>
                        <text x="825" y="14" text-anchor="middle" class="side-lbl-show">IZQUIERDA</text>
                        <text x="275" y="266" text-anchor="middle" class="side-lbl-show">IZQUIERDA</text>
                        <text x="825" y="266" text-anchor="middle" class="side-lbl-show">DERECHA</text>

                        <text x="550" y="30" text-anchor="middle" class="arch-lbl-show">MAXILAR SUPERIOR</text>
                        <text x="275" y="44" text-anchor="middle" class="quad-lbl-show" fill="#6366f1">Cuadrante 1 (Sup. Der.)</text>
                        <text x="825" y="44" text-anchor="middle" class="quad-lbl-show" fill="#8b5cf6">Cuadrante 2 (Sup. Izq.)</text>

                        @php
                            $w = 34; $h = 44;
                            $renderToothRead = function($x, $y, $tooth, $teethByTooth, $w, $h) {
                                $t = $teethByTooth->get($tooth);
                                $cx = $x + $w/2; $cy = $y + $h/2;
                                $clean = ['fill' => '#d1fae5', 'stroke' => '#6ee7b7'];
                                $plaque = ['fill' => '#ef4444', 'stroke' => '#dc2626'];
                                $v = ($t && $t->vestibular) ? $plaque : $clean;
                                $m = ($t && $t->mesial) ? $plaque : $clean;
                                $d = ($t && $t->distal) ? $plaque : $clean;
                                $l = ($t && $t->lingual_palatal) ? $plaque : $clean;
                                $svg  = '<rect x="'.$x.'" y="'.$y.'" width="'.$w.'" height="'.$h.'" rx="3" fill="white" stroke="#94a3b8" stroke-width="0.8"/>';
                                $svg .= '<polygon points="'.$x.','.$y.' '.($x+$w).','.$y.' '.$cx.','.$cy.'" fill="'.$v['fill'].'" stroke="'.$v['stroke'].'" stroke-width="0.5"/>';
                                $svg .= '<polygon points="'.($x+$w).','.$y.' '.($x+$w).','.($y+$h).' '.$cx.','.$cy.'" fill="'.$d['fill'].'" stroke="'.$d['stroke'].'" stroke-width="0.5"/>';
                                $svg .= '<polygon points="'.($x+$w).','.($y+$h).' '.$x.','.($y+$h).' '.$cx.','.$cy.'" fill="'.$l['fill'].'" stroke="'.$l['stroke'].'" stroke-width="0.5"/>';
                                $svg .= '<polygon points="'.$x.','.($y+$h).' '.$x.','.$y.' '.$cx.','.$cy.'" fill="'.$m['fill'].'" stroke="'.$m['stroke'].'" stroke-width="0.5"/>';
                                $svg .= '<text x="'.$cx.'" y="'.($y+8).'" text-anchor="middle" class="face-letter-show">V</text>';
                                $svg .= '<text x="'.($x+5).'" y="'.($cy+3).'" text-anchor="middle" class="face-letter-show">M</text>';
                                $svg .= '<text x="'.($x+$w-5).'" y="'.($cy+3).'" text-anchor="middle" class="face-letter-show">D</text>';
                                $svg .= '<text x="'.$cx.'" y="'.($y+$h-3).'" text-anchor="middle" class="face-letter-show">L</text>';
                                $svg .= '<text x="'.$cx.'" y="'.($y+$h+12).'" text-anchor="middle" class="tooth-num-show">'.$tooth.'</text>';
                                return $svg;
                            };
                        @endphp

                        @foreach($permanentUpper as $i => $tooth)
                            @php
                                $x = $i < 8 ? (190 + $i * 40) : (590 + ($i - 8) * 40);
                                $y = 55;
                            @endphp
                            {!! $renderToothRead($x, $y, $tooth, $teethByTooth, $w, $h) !!}
                        @endforeach

                        <text x="550" y="148" text-anchor="middle" class="arch-lbl-show">MAXILAR INFERIOR</text>
                        <text x="275" y="162" text-anchor="middle" class="quad-lbl-show" fill="#059669">Cuadrante 4 (Inf. Der.)</text>
                        <text x="825" y="162" text-anchor="middle" class="quad-lbl-show" fill="#0891b2">Cuadrante 3 (Inf. Izq.)</text>

                        @foreach($permanentLower as $i => $tooth)
                            @php
                                $x = $i < 8 ? (190 + $i * 40) : (590 + ($i - 8) * 40);
                                $y = 175;
                            @endphp
                            {!! $renderToothRead($x, $y, $tooth, $teethByTooth, $w, $h) !!}
                        @endforeach
                    </svg>
                </div>

                {{-- Toggle dientes temporales --}}
                <div x-data="{ open: false }" class="mt-4">
                    <button type="button" @click="open = !open"
                            class="text-sm font-medium text-blue-600 dark:text-blue-400 hover:underline inline-flex items-center gap-1">
                        <svg class="w-4 h-4 transition-transform" :class="{ 'rotate-90': open }" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                        <span x-text="open ? 'Ocultar' : 'Mostrar'"></span> dentición temporal (20 dientes)
                    </button>

                    <div x-show="open" x-cloak x-transition class="mt-3 overflow-x-auto pb-2">
                        <svg viewBox="0 0 900 200" class="w-full max-w-3xl mx-auto" xmlns="http://www.w3.org/2000/svg" style="min-width: 600px;">
                            <rect x="0" y="0" width="900" height="200" rx="8" fill="#fffbeb" stroke="#fef3c7" stroke-width="1"/>
                            <line x1="450" y1="20" x2="450" y2="180" stroke="#fde68a" stroke-width="1" stroke-dasharray="4,4"/>
                            <line x1="30" y1="100" x2="870" y2="100" stroke="#fbbf24" stroke-width="1"/>
                            <text x="450" y="14" text-anchor="middle" class="arch-lbl-show" fill="#92400e">DENTICIÓN TEMPORAL</text>

                            @foreach($temporaryUpper as $i => $tooth)
                                @php
                                    $x = $i < 5 ? (210 + $i * 36) : (490 + ($i - 5) * 36);
                                    $y = 30;
                                @endphp
                                {!! $renderToothRead($x, $y, $tooth, $teethByTooth, 32, 40) !!}
                            @endforeach
                            @foreach($temporaryLower as $i => $tooth)
                                @php
                                    $x = $i < 5 ? (210 + $i * 36) : (490 + ($i - 5) * 36);
                                    $y = 120;
                                @endphp
                                {!! $renderToothRead($x, $y, $tooth, $teethByTooth, 32, 40) !!}
                            @endforeach
                        </svg>
                    </div>
                </div>
            </div>

            {{-- ============ SANGRADO / EXUDADO ============ --}}
            @if($bleedingByTooth->count() > 0)
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6 mb-6">
                <h2 class="text-lg font-semibold mb-4 dark:text-white">Sangrado / Exudado</h2>
                <div class="overflow-x-auto pb-2">
                    <svg viewBox="0 0 1100 270" class="w-full max-w-5xl mx-auto" xmlns="http://www.w3.org/2000/svg" style="min-width: 700px;">
                        <rect x="0" y="0" width="1100" height="270" rx="8" fill="#f8fafc" stroke="#e2e8f0" stroke-width="1"/>
                        <line x1="550" y1="22" x2="550" y2="248" stroke="#cbd5e1" stroke-width="1" stroke-dasharray="4,4"/>
                        <line x1="30" y1="135" x2="1070" y2="135" stroke="#94a3b8" stroke-width="1.5"/>

                        <text x="550" y="30" text-anchor="middle" class="arch-lbl-show">MAXILAR SUPERIOR</text>
                        <text x="550" y="148" text-anchor="middle" class="arch-lbl-show">MAXILAR INFERIOR</text>

                        @php
                            $renderBleedingRead = function($x, $y, $tooth, $bleedingByTooth, $w, $h) {
                                $b = $bleedingByTooth->get($tooth);
                                $cx = $x + $w/2; $cy = $y + $h/2;
                                $clean = ['fill' => '#d1fae5', 'stroke' => '#6ee7b7'];
                                $bleed = ['fill' => '#ef4444', 'stroke' => '#dc2626'];
                                $v = ($b && $b->vestibular) ? $bleed : $clean;
                                $m = ($b && $b->mesial) ? $bleed : $clean;
                                $d = ($b && $b->distal) ? $bleed : $clean;
                                $l = ($b && $b->lingual_palatal) ? $bleed : $clean;
                                $svg  = '<rect x="'.$x.'" y="'.$y.'" width="'.$w.'" height="'.$h.'" rx="3" fill="white" stroke="#94a3b8" stroke-width="0.8"/>';
                                $svg .= '<polygon points="'.$x.','.$y.' '.($x+$w).','.$y.' '.$cx.','.$cy.'" fill="'.$v['fill'].'" stroke="'.$v['stroke'].'" stroke-width="0.5"/>';
                                $svg .= '<polygon points="'.($x+$w).','.$y.' '.($x+$w).','.($y+$h).' '.$cx.','.$cy.'" fill="'.$d['fill'].'" stroke="'.$d['stroke'].'" stroke-width="0.5"/>';
                                $svg .= '<polygon points="'.($x+$w).','.($y+$h).' '.$x.','.($y+$h).' '.$cx.','.$cy.'" fill="'.$l['fill'].'" stroke="'.$l['stroke'].'" stroke-width="0.5"/>';
                                $svg .= '<polygon points="'.$x.','.($y+$h).' '.$x.','.$y.' '.$cx.','.$cy.'" fill="'.$m['fill'].'" stroke="'.$m['stroke'].'" stroke-width="0.5"/>';
                                $svg .= '<text x="'.$cx.'" y="'.($y+$h+12).'" text-anchor="middle" class="tooth-num-show">'.$tooth.'</text>';
                                return $svg;
                            };
                        @endphp

                        @foreach($permanentUpper as $i => $tooth)
                            @php $x = $i < 8 ? (190 + $i * 40) : (590 + ($i - 8) * 40); @endphp
                            {!! $renderBleedingRead($x, 55, $tooth, $bleedingByTooth, 34, 44) !!}
                        @endforeach
                        @foreach($permanentLower as $i => $tooth)
                            @php $x = $i < 8 ? (190 + $i * 40) : (590 + ($i - 8) * 40); @endphp
                            {!! $renderBleedingRead($x, 175, $tooth, $bleedingByTooth, 34, 44) !!}
                        @endforeach
                    </svg>
                </div>
                <div class="mt-3 flex flex-wrap items-center gap-4 text-xs text-gray-500 dark:text-gray-400">
                    <span class="inline-flex items-center gap-1.5"><span class="w-3 h-3 rounded-sm bg-emerald-200 border border-emerald-400 inline-block"></span> Sin sangrado</span>
                    <span class="inline-flex items-center gap-1.5"><span class="w-3 h-3 rounded-sm bg-red-500 border border-red-600 inline-block"></span> Con sangrado</span>
                </div>
            </div>
            @endif
        </div>
    </div>

    {{-- Chart.js static component --}}
    <script>
        window.plaqueChartShow = function () {
            return {
                chart: null,
                init() {
                    const ensureChart = () => {
                        if (typeof Chart === 'undefined') { setTimeout(ensureChart, 80); return; }
                        const ctx = this.$refs.canvas.getContext('2d');
                        const isDark = document.documentElement.classList.contains('dark');
                        const gridColor = isDark ? 'rgba(148,163,184,0.18)' : 'rgba(148,163,184,0.25)';
                        const textColor = isDark ? '#cbd5e1' : '#475569';

                        const history = @json($historyControls);
                        const currentNum = @json($plaqueControl->control_number);

                        const labels = ['1°','2°','3°','4°','5°','6°','7°','8°','9°','10°'];

                        const historyData = new Array(10).fill(null);
                        history.forEach(h => {
                            const n = parseInt(h.control_number);
                            if (n >= 1 && n <= 10) {
                                historyData[n - 1] = parseFloat(h.plaque_index);
                            }
                        });

                        const currentData = new Array(10).fill(null);
                        const currentVal = parseFloat(@json($plaqueControl->plaque_index ?? 0));
                        if (currentNum >= 1 && currentNum <= 10) {
                            currentData[currentNum - 1] = currentVal;
                        }

                        const thresholdData = new Array(10).fill(30);

                        this.chart = new Chart(ctx, {
                            type: 'line',
                            data: {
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
                                        label: 'Otros controles',
                                        data: historyData,
                                        borderColor: '#6366f1',
                                        backgroundColor: 'rgba(99,102,241,0.15)',
                                        borderWidth: 3,
                                        pointRadius: 6,
                                        pointHoverRadius: 8,
                                        pointBackgroundColor: (ctx) => {
                                            const n = ctx.dataIndex + 1;
                                            return (n === currentNum) ? '#f59e0b' : '#6366f1';
                                        },
                                        pointBorderColor: (ctx) => {
                                            const n = ctx.dataIndex + 1;
                                            return (n === currentNum) ? '#fff' : '#fff';
                                        },
                                        pointBorderWidth: (ctx) => {
                                            const n = ctx.dataIndex + 1;
                                            return (n === currentNum) ? 3 : 2;
                                        },
                                        pointRadius: (ctx) => {
                                            const n = ctx.dataIndex + 1;
                                            return (n === currentNum) ? 10 : 6;
                                        },
                                        tension: 0.3,
                                        spanGaps: true,
                                        fill: true
                                    }
                                ]
                            },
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
                    };
                    ensureChart();
                }
            };
        };
    </script>
</div>
