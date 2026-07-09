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

            {{-- ============ GRÁFICA EVOLUCIÓN ============ --}}
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6 mb-6">
                <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-4 gap-3">
                    <div>
                        <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Evolución del Índice O'Leary</h2>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Histórico del paciente. El <span class="font-semibold text-amber-600 dark:text-amber-400">punto naranja</span> es este control.</p>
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

            {{-- ============ ODONTOGRAMA DE PLACA (IMÁGENES) ============ --}}
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6 mb-6">
                <div class="flex flex-col md:flex-row md:items-start md:justify-between mb-4 gap-3">
                    <div>
                        <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Odontograma de Placa Bacteriana</h2>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Lectura del registro: cada cara con overlay rojo indica presencia de placa.</p>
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
                    $imgPathShow = function($tooth, $face) {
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

                    $svgToothShow = function($tooth, $states, $type) {
                        $map = ['clean'=>'rgba(16,185,129,0.10)','plaque'=>'rgba(239,68,68,0.42)','bleeding'=>'rgba(59,130,246,0.42)'];
                        $mC = $map[$states['mesial'] ? $type : 'clean'];
                        $dC = $map[$states['distal'] ? $type : 'clean'];
                        $vC = $map[$states['vestibular'] ? $type : 'clean'];
                        $lC = $map[$states['lingual_palatal'] ? $type : 'clean'];

                        $h = '<svg width="56" height="56" viewBox="0 0 56 56" style="border-radius:4px; border:1.5px solid #cbd5e1; flex-shrink:0; margin-bottom:2px;">';
                        $h .= '<polygon points="0,0 56,0 28,28" fill="'.$vC.'" stroke="#64748b" stroke-width="0.8" />';
                        $h .= '<text x="28" y="12" text-anchor="middle" font-size="8" fill="#64748b" font-weight="700">V</text>';
                        $h .= '<polygon points="56,0 56,56 28,28" fill="'.$dC.'" stroke="#64748b" stroke-width="0.8" />';
                        $h .= '<text x="46" y="32" text-anchor="middle" font-size="8" fill="#64748b" font-weight="700">D</text>';
                        $h .= '<polygon points="56,56 0,56 28,28" fill="'.$lC.'" stroke="#64748b" stroke-width="0.8" />';
                        $h .= '<text x="28" y="52" text-anchor="middle" font-size="8" fill="#64748b" font-weight="700">L</text>';
                        $h .= '<polygon points="0,56 0,0 28,28" fill="'.$mC.'" stroke="#64748b" stroke-width="0.8" />';
                        $h .= '<text x="10" y="32" text-anchor="middle" font-size="8" fill="#64748b" font-weight="700">M</text>';
                        $h .= '</svg>';
                        return $h;
                    };

                    $renderToothShow = function($tooth, $teethByTooth) use ($svgToothShow) {
                        $t = $teethByTooth->get($tooth);
                        $states = [
                            'mesial' => $t && $t->mesial,
                            'distal' => $t && $t->distal,
                            'vestibular' => $t && $t->vestibular,
                            'lingual_palatal' => $t && $t->lingual_palatal,
                        ];
                        $h = '<div class="pc-card">';
                        $h .= $svgToothShow($tooth, $states, 'plaque');
                        $h .= '<div class="pc-num">'.$tooth.'</div>';
                        $h .= '</div>';
                        return $h;
                    };

                    $renderBleedingShow = function($tooth, $bleedingByTooth) use ($svgToothShow) {
                        $b = $bleedingByTooth->get($tooth);
                        $states = [
                            'mesial' => $b && $b->mesial,
                            'distal' => $b && $b->distal,
                            'vestibular' => $b && $b->vestibular,
                            'lingual_palatal' => $b && $b->lingual_palatal,
                        ];
                        $h = '<div class="pc-card">';
                        $h .= $svgToothShow($tooth, $states, 'bleeding');
                        $h .= '<div class="pc-num">'.$tooth.'</div>';
                        $h .= '</div>';
                        return $h;
                    };
                    @endphp

                        {{-- UPPER --}}
                        <div class="mb-3">
                            <div class="text-center pc-arch-lbl mb-1">MAXILAR SUPERIOR</div>
                            <div class="flex justify-between px-1">
                                <div class="flex gap-1">
                                    @foreach(['18','17','16','15','14','13','12','11'] as $t)
                                        {!! $renderToothShow($t, $teethByTooth) !!}
                                    @endforeach
                                </div>
                                <div class="flex gap-1">
                                    @foreach(['21','22','23','24','25','26','27','28'] as $t)
                                        {!! $renderToothShow($t, $teethByTooth) !!}
                                    @endforeach
                                </div>
                            </div>
                            <div class="flex justify-between px-1 mt-1">
                                <div class="pc-quad-lbl text-indigo-500">Cuadrante 1</div>
                                <div class="pc-quad-lbl text-purple-500">Cuadrante 2</div>
                            </div>
                        </div>

                        <div class="border-t-2 border-dashed border-gray-300 dark:border-gray-600 my-3"></div>

                        {{-- LOWER --}}
                        <div>
                            <div class="flex justify-between px-1 mb-1">
                                <div class="pc-quad-lbl text-emerald-500">Cuadrante 4</div>
                                <div class="pc-quad-lbl text-cyan-500">Cuadrante 3</div>
                            </div>
                            <div class="flex justify-between px-1">
                                <div class="flex gap-1">
                                    @foreach(['48','47','46','45','44','43','42','41'] as $t)
                                        {!! $renderToothShow($t, $teethByTooth) !!}
                                    @endforeach
                                </div>
                                <div class="flex gap-1">
                                    @foreach(['31','32','33','34','35','36','37','38'] as $t)
                                        {!! $renderToothShow($t, $teethByTooth) !!}
                                    @endforeach
                                </div>
                            </div>
                            <div class="text-center pc-arch-lbl mt-1">MAXILAR INFERIOR</div>
                        </div>
            </div>

            {{-- ============ SANGRADO / EXUDADO ============ --}}
            @if($bleedingByTooth->count() > 0)
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6 mb-6">
                <h2 class="text-lg font-semibold mb-4 dark:text-white">Sangrado / Exudado</h2>
                <div class="mb-3">
                            <div class="text-center pc-arch-lbl mb-1">MAXILAR SUPERIOR</div>
                            <div class="flex justify-between px-1">
                                <div class="flex gap-1">
                                    @foreach(['18','17','16','15','14','13','12','11'] as $t)
                                        {!! $renderBleedingShow($t, $bleedingByTooth) !!}
                                    @endforeach
                                </div>
                                <div class="flex gap-1">
                                    @foreach(['21','22','23','24','25','26','27','28'] as $t)
                                        {!! $renderBleedingShow($t, $bleedingByTooth) !!}
                                    @endforeach
                                </div>
                            </div>
                        </div>
                        <div class="border-t-2 border-dashed border-gray-300 dark:border-gray-600 my-3"></div>
                        <div>
                            <div class="flex justify-between px-1">
                                <div class="flex gap-1">
                                    @foreach(['48','47','46','45','44','43','42','41'] as $t)
                                        {!! $renderBleedingShow($t, $bleedingByTooth) !!}
                                    @endforeach
                                </div>
                                <div class="flex gap-1">
                                    @foreach(['31','32','33','34','35','36','37','38'] as $t)
                                        {!! $renderBleedingShow($t, $bleedingByTooth) !!}
                                    @endforeach
                                </div>
                            </div>
                                <div class="text-center pc-arch-lbl mt-1">MAXILAR INFERIOR</div>
                            </div>
                <div class="mt-3 flex flex-wrap items-center gap-4 text-xs text-gray-500 dark:text-gray-400">
                    <span class="inline-flex items-center gap-1.5"><span class="w-3 h-3 rounded-sm bg-emerald-200 border border-emerald-400 inline-block"></span> Sin sangrado</span>
                    <span class="inline-flex items-center gap-1.5"><span class="w-3 h-3 rounded-sm bg-blue-500 border border-blue-600 inline-block"></span> Con sangrado</span>
                </div>
            </div>
            @endif
        </div>
    </div>

    {{-- Chart.js --}}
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

                        const currentVal = parseFloat(@json($plaqueControl->plaque_index ?? 0));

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
                                        label: 'Controles',
                                        data: historyData,
                                        borderColor: '#6366f1',
                                        backgroundColor: 'rgba(99,102,241,0.15)',
                                        borderWidth: 3,
                                        pointBackgroundColor: (ctx) => (ctx.dataIndex + 1 === currentNum) ? '#f59e0b' : '#6366f1',
                                        pointBorderColor: '#fff',
                                        pointBorderWidth: (ctx) => (ctx.dataIndex + 1 === currentNum) ? 3 : 2,
                                        pointRadius: (ctx) => (ctx.dataIndex + 1 === currentNum) ? 10 : 6,
                                        pointHoverRadius: 8,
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
