<div class="py-6">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center mb-6">
            <div>
                <h1 class="text-2xl font-semibold text-gray-900 dark:text-white">
                    Reporte Periodontal: {{ $patient->first_name }} {{ $patient->last_name }}
                </h1>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                    C.I. {{ $patient->dni }} | Historia: {{ $patient->medical_history }}
                </p>
            </div>
            <div class="flex space-x-3">
                <a href="{{ route('reports.periodontal.index') }}"
                   class="inline-flex items-center px-4 py-2 bg-gray-200 text-gray-800 rounded-md hover:bg-gray-300 transition-colors dark:bg-gray-600 dark:text-white dark:hover:bg-gray-500">
                    &larr; Volver
                </a>
                <a href="{{ route('reports.periodontal.pdf', $patient) }}"
                   target="_blank"
                   class="inline-flex items-center px-4 py-2 bg-red-600 text-white rounded-md hover:bg-red-700 transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    Exportar PDF
                </a>
            </div>
        </div>

        <div class="border-b border-gray-200 dark:border-gray-700 mb-6">
            <nav class="flex space-x-8" aria-label="Tabs">
                <button wire:click="$set('activeTab', 'summary')"
                        class="{{ $activeTab === 'summary' ? 'border-blue-500 text-blue-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }} whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm">
                    Resumen Ejecutivo
                </button>
                <button wire:click="$set('activeTab', 'detail')"
                        class="{{ $activeTab === 'detail' ? 'border-blue-500 text-blue-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }} whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm">
                    Ficha Completa
                </button>
            </nav>
        </div>

        @if($activeTab === 'summary')
            <div class="space-y-6">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                    <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-5 border-l-4 {{ $metrics['oleary_current'] <= 20 ? 'border-green-500' : ($metrics['oleary_current'] <= 40 ? 'border-yellow-500' : 'border-red-500') }}">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Indice O'Leary</p>
                                <p class="text-2xl font-bold {{ $metrics['oleary_current'] <= 20 ? 'text-green-600 dark:text-green-400' : ($metrics['oleary_current'] <= 40 ? 'text-yellow-600 dark:text-yellow-400' : 'text-red-600 dark:text-red-400') }}">
                                    {{ $metrics['oleary_current'] }}%
                                </p>
                            </div>
                            <div class="p-3 bg-blue-100 dark:bg-blue-900 rounded-full">
                                <svg class="h-6 w-6 text-blue-600 dark:text-blue-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                                </svg>
                            </div>
                        </div>
                        <p class="mt-2 text-xs {{ $metrics['oleary_current'] <= 20 ? 'text-green-600' : 'text-red-600' }}">
                            {{ $metrics['oleary_current'] <= 20 ? 'Aceptable' : 'Requiere mejora' }} (Objetivo: &lt;20%)
                        </p>
                    </div>

                    <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-5 border-l-4 {{ $metrics['avg_ps'] < 3 ? 'border-green-500' : ($metrics['avg_ps'] < 4 ? 'border-yellow-500' : 'border-red-500') }}">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Promedio Sondaje (PS)</p>
                                <p class="text-2xl font-bold text-gray-900 dark:text-white">{{ $metrics['avg_ps'] }} mm</p>
                            </div>
                            <div class="p-3 bg-purple-100 dark:bg-purple-900 rounded-full">
                                <svg class="h-6 w-6 text-purple-600 dark:text-purple-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                                </svg>
                            </div>
                        </div>
                        <p class="mt-2 text-xs {{ $metrics['avg_ps'] < 3 ? 'text-green-600' : 'text-red-600' }}">
                            {{ $metrics['avg_ps'] < 3 ? 'Saludable' : ($metrics['avg_ps'] < 4 ? 'Vigilar' : 'Periodontitis activa') }}
                        </p>
                    </div>

                    <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-5 border-l-4 {{ $metrics['avg_nic'] < 3 ? 'border-green-500' : ($metrics['avg_nic'] < 5 ? 'border-yellow-500' : 'border-red-500') }}">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Promedio NIC</p>
                                <p class="text-2xl font-bold text-gray-900 dark:text-white">{{ $metrics['avg_nic'] }} mm</p>
                            </div>
                            <div class="p-3 bg-orange-100 dark:bg-orange-900 rounded-full">
                                <svg class="h-6 w-6 text-orange-600 dark:text-orange-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                        </div>
                        <p class="mt-2 text-xs {{ $metrics['avg_nic'] < 3 ? 'text-green-600' : 'text-red-600' }}">
                            {{ $metrics['avg_nic'] < 3 ? 'Sin perdida' : 'Perdida de soporte' }}
                        </p>
                    </div>

                    <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-5 border-l-4 {{ $metrics['active_pockets'] == 0 ? 'border-green-500' : 'border-red-500' }}">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Bolsas Activas (PS >= 4mm)</p>
                                <p class="text-2xl font-bold {{ $metrics['active_pockets'] == 0 ? 'text-green-600' : 'text-red-600' }}">{{ $metrics['active_pockets'] }}</p>
                            </div>
                            <div class="p-3 bg-red-100 dark:bg-red-900 rounded-full">
                                <svg class="h-6 w-6 text-red-600 dark:text-red-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                </svg>
                            </div>
                        </div>
                        <p class="mt-2 text-xs text-red-600">
                            {{ $metrics['active_pockets'] > 0 ? 'Requiere tratamiento' : 'Sin bolsas activas' }}
                        </p>
                    </div>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                    <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Evolucion Indice de Placa</h3>
                        @if(count($metrics['oleary_history']) > 0)
                            <div class="relative" style="height: 250px;">
                                <svg viewBox="0 0 500 200" class="w-full h-full">
                                    @for($i = 0; $i <= 4; $i++)
                                        <line x1="50" y1="{{ 20 + $i * 40 }}" x2="480" y2="{{ 20 + $i * 40 }}" stroke="#e5e7eb" stroke-width="1"/>
                                        <text x="45" y="{{ 24 + $i * 40 }}" text-anchor="end" class="text-xs fill-gray-500">{{ 100 - $i * 25 }}%</text>
                                    @endfor

                                    <line x1="50" y1="{{ 20 + (100 - 20) * 1.6 }}" x2="480" y2="{{ 20 + (100 - 20) * 1.6 }}" stroke="#22c55e" stroke-width="2" stroke-dasharray="5,5"/>
                                    <text x="485" y="{{ 24 + (100 - 20) * 1.6 }}" class="text-xs fill-green-500">20% Objetivo</text>

                                    @php
                                        $history = $metrics['oleary_history'];
                                        $count = count($history);
                                        $stepX = $count > 1 ? 430 / ($count - 1) : 0;
                                    @endphp

                                    @if($count > 1)
                                        <polyline
                                            points="{{ implode(' ', array_map(function($i) use ($history, $stepX) { return (50 + $i * $stepX) . ',' . (20 + (100 - $history[$i]['plaque_index']) * 1.6); }, range(0, $count - 1))) }}"
                                            fill="none"
                                            stroke="#3b82f6"
                                            stroke-width="3"
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                        />
                                    @endif

                                    @foreach($history as $i => $point)
                                        <circle
                                            cx="{{ 50 + $i * $stepX }}"
                                            cy="{{ 20 + (100 - $point['plaque_index']) * 1.6 }}"
                                            r="6"
                                            fill="#3b82f6"
                                            stroke="white"
                                            stroke-width="2"
                                        />
                                        <text
                                            x="{{ 50 + $i * $stepX }}"
                                            y="{{ 15 + (100 - $point['plaque_index']) * 1.6 }}"
                                            text-anchor="middle"
                                            class="text-xs font-bold fill-blue-600"
                                        >{{ $point['plaque_index'] }}%</text>
                                        <text
                                            x="{{ 50 + $i * $stepX }}"
                                            y="195"
                                            text-anchor="middle"
                                            class="text-xs fill-gray-500"
                                        >C{{ $point['control_number'] }}</text>
                                    @endforeach
                                </svg>
                            </div>
                        @else
                            <p class="text-gray-500 dark:text-gray-400 text-center py-8">No hay controles de placa registrados.</p>
                        @endif
                    </div>

                    <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Distribucion por Cuadrante</h3>
                        @if($metrics['oleary_current'] > 0)
                            <div class="space-y-4">
                                @foreach($metrics['quadrant_oleary'] as $quadrant => $percentage)
                                    @php
                                        $label = match($quadrant) {
                                            'upper_right' => 'Superior Derecho',
                                            'upper_left' => 'Superior Izquierdo',
                                            'lower_right' => 'Inferior Derecho',
                                            'lower_left' => 'Inferior Izquierdo',
                                        };
                                        $color = $percentage <= 20 ? 'green' : ($percentage <= 40 ? 'yellow' : 'red');
                                    @endphp
                                    <div>
                                        <div class="flex justify-between text-sm mb-1">
                                            <span class="font-medium text-gray-700 dark:text-gray-300">{{ $label }}</span>
                                            <span class="text-{{ $color }}-600 dark:text-{{ $color }}-400 font-bold">{{ $percentage }}%</span>
                                        </div>
                                        <div class="w-full bg-gray-200 dark:bg-gray-700 rounded-full h-3">
                                            <div class="bg-{{ $color }}-500 h-3 rounded-full transition-all duration-500" style="width: {{ min($percentage, 100) }}%"></div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <p class="text-gray-500 dark:text-gray-400 text-center py-8">Sin datos de distribucion.</p>
                        @endif
                    </div>
                </div>

                <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Hallazgos Clinicos</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                        @if($metrics['active_pockets'] > 0)
                            <div class="flex items-center p-3 bg-red-50 dark:bg-red-900/30 rounded-lg border border-red-200 dark:border-red-800">
                                <span class="text-red-500 mr-3">&#9888;</span>
                                <span class="text-sm text-red-700 dark:text-red-300">{{ $metrics['active_pockets'] }} sitios con bolsas periodontales activas (PS >= 4mm)</span>
                            </div>
                        @endif

                        @if($metrics['severe_loss'] > 0)
                            <div class="flex items-center p-3 bg-orange-50 dark:bg-orange-900/30 rounded-lg border border-orange-200 dark:border-orange-800">
                                <span class="text-orange-500 mr-3">&#128308;</span>
                                <span class="text-sm text-orange-700 dark:text-orange-300">{{ $metrics['severe_loss'] }} sitios con perdida de soporte severa (NIC >= 5mm)</span>
                            </div>
                        @endif

                        @if($metrics['mobility_count'] > 0)
                            <div class="flex items-center p-3 bg-yellow-50 dark:bg-yellow-900/30 rounded-lg border border-yellow-200 dark:border-yellow-800">
                                <span class="text-yellow-500 mr-3">&#129463;</span>
                                <span class="text-sm text-yellow-700 dark:text-yellow-300">{{ $metrics['mobility_count'] }} dientes con movilidad</span>
                            </div>
                        @endif

                        @if($metrics['furca_count'] > 0)
                            <div class="flex items-center p-3 bg-purple-50 dark:bg-purple-900/30 rounded-lg border border-purple-200 dark:border-purple-800">
                                <span class="text-purple-500 mr-3">&#128310;</span>
                                <span class="text-sm text-purple-700 dark:text-purple-300">{{ $metrics['furca_count'] }} dientes con afectacion de furca</span>
                            </div>
                        @endif

                        @if($metrics['abscess_count'] > 0 || $metrics['fistula_count'] > 0)
                            <div class="flex items-center p-3 bg-red-50 dark:bg-red-900/30 rounded-lg border border-red-200 dark:border-red-800">
                                <span class="text-red-500 mr-3">&#129440;</span>
                                <span class="text-sm text-red-700 dark:text-red-300">
                                    Infeccion: {{ $metrics['abscess_count'] }} absceso(s), {{ $metrics['fistula_count'] }} fistula(s)
                                </span>
                            </div>
                        @endif

                        @if($metrics['missing_teeth'] > 0)
                            <div class="flex items-center p-3 bg-gray-50 dark:bg-gray-700 rounded-lg border border-gray-200 dark:border-gray-600">
                                <span class="text-gray-500 mr-3">&#10060;</span>
                                <span class="text-sm text-gray-700 dark:text-gray-300">{{ $metrics['missing_teeth'] }} diente(s) ausente(s)</span>
                            </div>
                        @endif

                        @if($metrics['to_extract'] > 0)
                            <div class="flex items-center p-3 bg-red-50 dark:bg-red-900/30 rounded-lg border border-red-200 dark:border-red-800">
                                <span class="text-red-500 mr-3">&#9877;</span>
                                <span class="text-sm text-red-700 dark:text-red-300">{{ $metrics['to_extract'] }} diente(s) indicado(s) para extraccion</span>
                            </div>
                        @endif

                        <div class="flex items-center p-3 bg-blue-50 dark:bg-blue-900/30 rounded-lg border border-blue-200 dark:border-blue-800">
                            <span class="text-blue-500 mr-3">&#129656;</span>
                            <span class="text-sm text-blue-700 dark:text-blue-300">Sangrado al sondaje (BOP): {{ $metrics['bleeding_percentage'] }}%</span>
                        </div>
                    </div>
                </div>

                @if($latestPeriodontogram)
                    <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Detalles del Periodontograma</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                            <div>
                                <span class="font-medium text-gray-500 dark:text-gray-400">Biotipo Gingival:</span>
                                <span class="ml-2 text-gray-900 dark:text-white">{{ $latestPeriodontogram->biotype_gingival ?: 'No registrado' }}</span>
                            </div>
                            <div>
                                <span class="font-medium text-gray-500 dark:text-gray-400">Clasificacion Seibert:</span>
                                <span class="ml-2 text-gray-900 dark:text-white">{{ $latestPeriodontogram->classification_seibert ?: 'No registrado' }}</span>
                            </div>
                            <div class="md:col-span-2">
                                <span class="font-medium text-gray-500 dark:text-gray-400">Observaciones:</span>
                                <span class="ml-2 text-gray-900 dark:text-white">{{ $latestPeriodontogram->observations ?: 'Sin observaciones' }}</span>
                            </div>
                        </div>
                    </div>
                @endif
            </div>

        @else
            <div class="space-y-6">
                @if($latestPeriodontogram)
                    <div class="bg-white dark:bg-gray-800 rounded-lg shadow overflow-hidden">
                        <div class="p-4 border-b border-gray-200 dark:border-gray-700">
                            <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Mediciones Periodontales - Periodontograma #{{ $latestPeriodontogram->id }}</h3>
                            <p class="text-sm text-gray-500 dark:text-gray-400">Fecha: {{ $latestPeriodontogram->created_at->format('d/m/Y H:i') }}</p>
                        </div>
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700 text-xs">
                                <thead class="bg-gray-50 dark:bg-gray-700">
                                    <tr>
                                        <th class="px-2 py-2 text-center font-medium text-gray-500 dark:text-gray-300">Diente</th>
                                        <th class="px-2 py-2 text-center font-medium text-red-600 dark:text-red-400" colspan="3">Vestibular</th>
                                        <th class="px-2 py-2 text-center font-medium text-blue-600 dark:text-blue-400" colspan="3">Palatino/Lingual</th>
                                        <th class="px-2 py-2 text-center font-medium text-gray-500 dark:text-gray-300">PS</th>
                                        <th class="px-2 py-2 text-center font-medium text-gray-500 dark:text-gray-300">MG</th>
                                        <th class="px-2 py-2 text-center font-medium text-gray-500 dark:text-gray-300">NIC</th>
                                        <th class="px-2 py-2 text-center font-medium text-gray-500 dark:text-gray-300">EA</th>
                                    </tr>
                                    <tr>
                                        <th></th>
                                        <th class="px-1 py-1 text-center text-gray-400">M</th>
                                        <th class="px-1 py-1 text-center text-gray-400">C</th>
                                        <th class="px-1 py-1 text-center text-gray-400">D</th>
                                        <th class="px-1 py-1 text-center text-gray-400">M</th>
                                        <th class="px-1 py-1 text-center text-gray-400">C</th>
                                        <th class="px-1 py-1 text-center text-gray-400">D</th>
                                        <th></th><th></th><th></th><th></th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                                    @foreach(['upper' => array_merge($upperQ1, $upperQ2), 'lower' => array_merge($lowerQ4, $lowerQ3)] as $arch => $teeth)
                                        @foreach($teeth as $tooth)
                                            @php
                                                $em = $enrichedMeasurements[$tooth] ?? [];
                                                $vest = $em['vestibular'] ?? [];
                                                $pal = $em['palatino'] ?? [];
                                                $m = $latestPeriodontogram->measurements->firstWhere('tooth_number', $tooth);
                                            @endphp
                                            <tr class="{{ ($em['absent'] ?? false) ? 'bg-gray-100 dark:bg-gray-900 opacity-50' : '' }}">
                                                <td class="px-2 py-2 text-center font-bold text-gray-900 dark:text-white">{{ $tooth }}</td>
                                                @foreach(['mesial', 'central', 'distal'] as $site)
                                                    @php $val = $vest[$site]['ps'] ?? '-'; @endphp
                                                    <td class="px-1 py-1 text-center {{ is_numeric($val) && $val >= 4 ? 'bg-red-100 dark:bg-red-900/50 font-bold text-red-600' : 'text-gray-700 dark:text-gray-300' }}">
                                                        {{ $val }}
                                                    </td>
                                                @endforeach
                                                @foreach(['mesial', 'central', 'distal'] as $site)
                                                    @php $val = $pal[$site]['ps'] ?? '-'; @endphp
                                                    <td class="px-1 py-1 text-center {{ is_numeric($val) && $val >= 4 ? 'bg-red-100 dark:bg-red-900/50 font-bold text-red-600' : 'text-gray-700 dark:text-gray-300' }}">
                                                        {{ $val }}
                                                    </td>
                                                @endforeach
                                                <td class="px-2 py-2 text-center font-bold text-blue-600 dark:text-blue-400">{{ $m->ps ?? '-' }}</td>
                                                <td class="px-2 py-2 text-center text-red-600 dark:text-red-400">{{ $m->mg ?? '-' }}</td>
                                                <td class="px-2 py-2 text-center text-orange-600 dark:text-orange-400">{{ $m->nic ?? '-' }}</td>
                                                <td class="px-2 py-2 text-center text-green-600 dark:text-green-400">{{ $m->ea ?? '-' }}</td>
                                            </tr>
                                        @endforeach
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Periodontograma Visual - Arcada Superior (Q1+Q2)</h3>
                        @include('partials.periodontograms.svg-section', [
                            'teeth' => array_merge($upperQ1, $upperQ2),
                            'measurements' => $enrichedMeasurements,
                            'svgPaths' => $svgPaths,
                            'mgKey' => 'mg_upper_v',
                            'psKey' => 'ps_upper_v',
                            'q1Label' => 'Q1',
                            'q1Color' => '#3b82f6',
                            'q2Label' => 'Q2',
                            'q2Color' => '#8b5cf6',
                            'imgFn' => function($tooth) { return "/dientes/sup/{$tooth}.png"; },
                            'implantImg' => function($tooth, $type) { return "/implantes/gris/i{$tooth}.png"; },
                        ])
                    </div>

                    <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Periodontograma Visual - Arcada Inferior (Q4+Q3)</h3>
                        @include('partials.periodontograms.svg-section', [
                            'teeth' => array_merge($lowerQ4, $lowerQ3),
                            'measurements' => $enrichedMeasurements,
                            'svgPaths' => $svgPaths,
                            'mgKey' => 'mg_lower_v',
                            'psKey' => 'ps_lower_v',
                            'q1Label' => 'Q4',
                            'q1Color' => '#3b82f6',
                            'q2Label' => 'Q3',
                            'q2Color' => '#8b5cf6',
                            'imgFn' => function($tooth) { return "/dientes/inf/{$tooth}.png"; },
                            'implantImg' => function($tooth, $type) { return "/implantes/gris/i{$tooth}b.png"; },
                        ])
                    </div>
                @else
                    <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-8 text-center">
                        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <h3 class="mt-2 text-sm font-medium text-gray-900 dark:text-white">Sin periodontograma registrado</h3>
                        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">No se encontraron datos de periodontograma para este paciente.</p>
                    </div>
                @endif

                @if($plaqueControls->isNotEmpty())
                    <div class="bg-white dark:bg-gray-800 rounded-lg shadow overflow-hidden">
                        <div class="p-4 border-b border-gray-200 dark:border-gray-700">
                            <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Historial de Controles de Placa</h3>
                        </div>
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                                <thead class="bg-gray-50 dark:bg-gray-700">
                                    <tr>
                                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Control</th>
                                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Fecha</th>
                                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Indice O'Leary</th>
                                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Estado</th>
                                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Observaciones</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                                    @foreach($plaqueControls as $control)
                                        <tr>
                                            <td class="px-4 py-3 text-sm font-medium text-gray-900 dark:text-white">#{{ $control->control_number }}</td>
                                            <td class="px-4 py-3 text-sm text-gray-700 dark:text-gray-300">{{ $control->control_date->format('d/m/Y') }}</td>
                                            <td class="px-4 py-3 text-sm font-bold {{ $control->plaque_index <= 20 ? 'text-green-600' : ($control->plaque_index <= 40 ? 'text-yellow-600' : 'text-red-600') }}">
                                                {{ $control->plaque_index }}%
                                            </td>
                                            <td class="px-4 py-3 text-sm">
                                                @if($control->plaque_index <= 20)
                                                    <span class="px-2 py-1 text-xs font-medium bg-green-100 text-green-800 rounded-full">Aceptable</span>
                                                @elseif($control->plaque_index <= 40)
                                                    <span class="px-2 py-1 text-xs font-medium bg-yellow-100 text-yellow-800 rounded-full">Regular</span>
                                                @else
                                                    <span class="px-2 py-1 text-xs font-medium bg-red-100 text-red-800 rounded-full">Critico</span>
                                                @endif
                                            </td>
                                            <td class="px-4 py-3 text-sm text-gray-700 dark:text-gray-300">{{ $control->observations ?: '-' }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                @endif
            </div>
        @endif
    </div>
</div>
