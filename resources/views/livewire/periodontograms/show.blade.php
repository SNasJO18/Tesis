<div>
    <div class="py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center mb-6">
                <h1 class="text-2xl font-semibold text-gray-900 dark:text-white">Periodontograma #{{ $periodontogram->pd_history }}</h1>
                <div class="flex gap-2">
                    <a href="{{ route('periodontograms.update', $periodontogram->id) }}"
                       class="px-4 py-2 bg-yellow-500 text-white rounded-md hover:bg-yellow-600 transition-colors">Editar</a>
                    <a href="{{ route('periodontograms.index') }}"
                       class="px-4 py-2 bg-gray-600 text-white rounded-md hover:bg-gray-700 transition-colors">Atrás</a>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <h2 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Información General</h2>
                    <dl class="space-y-3">
                        <div class="flex justify-between">
                            <dt class="text-gray-500 dark:text-gray-400">Historia PD:</dt>
                            <dd class="font-medium text-gray-900 dark:text-white">{{ $periodontogram->pd_history }}</dd>
                        </div>
                        <div class="flex justify-between">
                            <dt class="text-gray-500 dark:text-gray-400">Paciente:</dt>
                            <dd class="font-medium text-gray-900 dark:text-white">{{ $periodontogram->patient->first_name }} {{ $periodontogram->patient->last_name }}</dd>
                        </div>
                        <div class="flex justify-between">
                            <dt class="text-gray-500 dark:text-gray-400">Estudiante:</dt>
                            <dd class="font-medium text-gray-900 dark:text-white">{{ $periodontogram->student->name }} {{ $periodontogram->student->last_name }}</dd>
                        </div>
                        <div class="flex justify-between">
                            <dt class="text-gray-500 dark:text-gray-400">Profesor:</dt>
                            <dd class="font-medium text-gray-900 dark:text-white">{{ $periodontogram->teacher->name }} {{ $periodontogram->teacher->last_name }}</dd>
                        </div>
                        @if($periodontogram->classification_seibert)
                        <div class="flex justify-between">
                            <dt class="text-gray-500 dark:text-gray-400">Clasificación Seibert:</dt>
                            <dd class="font-medium text-gray-900 dark:text-white">{{ $periodontogram->classification_seibert }}</dd>
                        </div>
                        @endif
                        @if($periodontogram->biotype_gingival)
                        <div class="flex justify-between">
                            <dt class="text-gray-500 dark:text-gray-400">Biotipo Gingival:</dt>
                            <dd class="font-medium text-gray-900 dark:text-white">{{ $periodontogram->biotype_gingival }}</dd>
                        </div>
                        @endif
                        <div class="flex justify-between">
                            <dt class="text-gray-500 dark:text-gray-400">Sello Docente:</dt>
                            <dd class="font-medium">
                                @if($periodontogram->teacher_seal)
                                    <span class="px-2 py-1 bg-green-100 text-green-700 rounded-full text-xs">Sellado</span>
                                @else
                                    <span class="px-2 py-1 bg-yellow-100 text-yellow-700 rounded-full text-xs">Pendiente</span>
                                @endif
                            </dd>
                        </div>
                        <div class="flex justify-between">
                            <dt class="text-gray-500 dark:text-gray-400">Creado:</dt>
                            <dd class="font-medium text-gray-900 dark:text-white">{{ $periodontogram->created_at->format('d/m/Y H:i') }}</dd>
                        </div>
                    </dl>
                </div>

                @if($periodontogram->observations)
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <h2 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Observaciones</h2>
                    <p class="text-gray-700 dark:text-gray-300">{{ $periodontogram->observations }}</p>
                </div>
                @endif
            </div>

            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6 mb-6">
                <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-4 gap-3">
                    <div>
                        <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Periodontograma Visual</h2>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Vista de solo lectura — PS (azul) y MG (amarillo) por diente.</p>
                    </div>
                    <div class="flex flex-wrap gap-3 text-xs">
                        <span class="inline-flex items-center gap-1.5"><span class="w-3 h-3 rounded-sm border-2 border-slate-400 bg-white inline-block"></span> Sin datos</span>
                        <span class="inline-flex items-center gap-1.5"><span class="w-3 h-3 rounded-sm border-2 border-green-500 bg-green-50 inline-block"></span> Con mediciones</span>
                        <span class="inline-flex items-center gap-1.5"><span class="w-3 h-3 rounded-sm border-2 border-red-500 bg-red-50 inline-block"></span> Ausente</span>
                    </div>
                </div>
                <div class="overflow-x-auto pb-2">
                    <svg viewBox="0 0 1100 380" class="w-full max-w-5xl mx-auto" xmlns="http://www.w3.org/2000/svg" style="min-width: 700px;">
                        <defs>
                            <style>
                                .show-tooth { transition: all 0.15s ease; }
                                .show-tooth:hover .show-body { filter: brightness(0.96); }
                                .quadrant-label { font-size: 10px; font-weight: 700; letter-spacing: 0.5px; }
                                .arch-label { font-size: 13px; font-weight: 700; letter-spacing: 1px; }
                                .side-label { font-size: 10px; font-weight: 600; fill: #94a3b8; }
                            </style>
                        </defs>

                        <rect x="0" y="0" width="1100" height="380" rx="8" fill="#f8fafc" stroke="#e2e8f0" stroke-width="1"/>
                        <line x1="550" y1="15" x2="550" y2="365" stroke="#cbd5e1" stroke-width="1" stroke-dasharray="4,4"/>
                        <line x1="30" y1="190" x2="1070" y2="190" stroke="#94a3b8" stroke-width="1.5"/>

                        <text x="275" y="12" text-anchor="middle" class="side-label">DERECHA</text>
                        <text x="825" y="12" text-anchor="middle" class="side-label">IZQUIERDA</text>
                        <text x="275" y="378" text-anchor="middle" class="side-label">IZQUIERDA</text>
                        <text x="825" y="378" text-anchor="middle" class="side-label">DERECHA</text>

                        {{-- ARCADA SUPERIOR --}}
                        <text x="550" y="30" text-anchor="middle" class="arch-label" fill="#475569">ARCADA SUPERIOR</text>
                        <text x="275" y="46" text-anchor="middle" class="quadrant-label" fill="#6366f1">Cuadrante 1 (Sup. Der.)</text>
                        <text x="825" y="46" text-anchor="middle" class="quadrant-label" fill="#8b5cf6">Cuadrante 2 (Sup. Izq.)</text>

                        @foreach($permanentUpper as $i => $tooth)
                            @php
                                $x = $i < 8 ? (149 + $i * 32) : (701 + ($i - 8) * 32);
                                $y = 55; $w = 28; $h = 40;
                                $m = $measurementsByTooth->get($tooth);
                                $hasData = $m && ($m->ps || $m->mg);
                                $isAbsent = $m && ($m->absent ?? false);
                                $fill = $isAbsent ? '#fee2e2' : ($hasData ? '#f0fdf4' : 'white');
                                $stroke = $isAbsent ? '#ef4444' : ($hasData ? '#22c55e' : '#94a3b8');
                            @endphp
                            <g class="show-tooth">
                                <rect class="show-body" x="{{ $x }}" y="{{ $y }}" width="{{ $w }}" height="{{ $h }}" rx="4" fill="{{ $fill }}" stroke="{{ $stroke }}" stroke-width="1.5"/>
                                <line x1="{{ $x }}" y1="{{ $y + $h/2 }}" x2="{{ $x + $w }}" y2="{{ $y + $h/2 }}" stroke="#e2e8f0" stroke-width="0.7"/>
                                <line x1="{{ $x + $w/2 }}" y1="{{ $y }}" x2="{{ $x + $w/2 }}" y2="{{ $y + $h }}" stroke="#e2e8f0" stroke-width="0.7"/>
                                <text x="{{ $x + $w/2 }}" y="{{ $y + $h + 13 }}" text-anchor="middle" font-size="9" fill="#64748b" font-weight="500">{{ $tooth }}</text>
                                @if($isAbsent)
                                    <line x1="{{ $x + 5 }}" y1="{{ $y + 5 }}" x2="{{ $x + $w - 5 }}" y2="{{ $y + $h - 5 }}" stroke="#ef4444" stroke-width="2" stroke-linecap="round"/>
                                @endif
                                @if($m)
                                    @if($m->ps) <text x="{{ $x + $w/2 }}" y="{{ $y + 14 }}" text-anchor="middle" font-size="7" fill="#3b82f6" font-weight="600">PS{{ $m->ps }}</text> @endif
                                    @if($m->mg) <text x="{{ $x + $w/2 }}" y="{{ $y + 24 }}" text-anchor="middle" font-size="7" fill="#d97706" font-weight="600">MG{{ $m->mg }}</text> @endif
                                @endif
                            </g>
                        @endforeach

                        {{-- TEMPORAL SUPERIOR --}}
                        @foreach($temporaryUpper as $i => $tooth)
                            @php
                                $x = $i < 5 ? (205 + $i * 28) : (757 + ($i - 5) * 28);
                                $y = 108; $w = 22; $h = 28;
                                $m = $measurementsByTooth->get($tooth);
                                $hasData = $m && ($m->ps || $m->mg);
                                $isAbsent = $m && ($m->absent ?? false);
                                $fill = $isAbsent ? '#fee2e2' : ($hasData ? '#f0fdf4' : '#fefce8');
                                $stroke = $isAbsent ? '#ef4444' : ($hasData ? '#22c55e' : '#d97706');
                            @endphp
                            <g class="show-tooth">
                                <rect class="show-body" x="{{ $x }}" y="{{ $y }}" width="{{ $w }}" height="{{ $h }}" rx="3" fill="{{ $fill }}" stroke="{{ $stroke }}" stroke-width="1"/>
                                <line x1="{{ $x }}" y1="{{ $y + $h/2 }}" x2="{{ $x + $w }}" y2="{{ $y + $h/2 }}" stroke="#fde68a" stroke-width="0.5"/>
                                <text x="{{ $x + $w/2 }}" y="{{ $y + $h + 10 }}" text-anchor="middle" font-size="7" fill="#92400e" font-weight="500">{{ $tooth }}</text>
                                @if($isAbsent)
                                    <line x1="{{ $x + 3 }}" y1="{{ $y + 3 }}" x2="{{ $x + $w - 3 }}" y2="{{ $y + $h - 3 }}" stroke="#ef4444" stroke-width="1.5"/>
                                @endif
                                @if($m)
                                    @if($m->ps) <text x="{{ $x + $w/2 }}" y="{{ $y + 10 }}" text-anchor="middle" font-size="6" fill="#3b82f6" font-weight="600">PS{{ $m->ps }}</text> @endif
                                    @if($m->mg) <text x="{{ $x + $w/2 }}" y="{{ $y + 18 }}" text-anchor="middle" font-size="6" fill="#d97706" font-weight="600">MG{{ $m->mg }}</text> @endif
                                @endif
                            </g>
                        @endforeach

                        <text x="550" y="152" text-anchor="middle" font-size="9" fill="#b45309" font-weight="600">TEMPORAL SUP.</text>

                        {{-- ARCADA INFERIOR --}}
                        <text x="550" y="208" text-anchor="middle" class="arch-label" fill="#475569">ARCADA INFERIOR</text>
                        <text x="275" y="224" text-anchor="middle" class="quadrant-label" fill="#059669">Cuadrante 4 (Inf. Der.)</text>
                        <text x="825" y="224" text-anchor="middle" class="quadrant-label" fill="#0891b2">Cuadrante 3 (Inf. Izq.)</text>

                        @php $permanentLowerRev = array_reverse($permanentLower); @endphp
                        @foreach($permanentLowerRev as $i => $tooth)
                            @php
                                $x = $i < 8 ? (149 + $i * 32) : (701 + ($i - 8) * 32);
                                $y = 235; $w = 28; $h = 40;
                                $m = $measurementsByTooth->get($tooth);
                                $hasData = $m && ($m->ps || $m->mg);
                                $isAbsent = $m && ($m->absent ?? false);
                                $fill = $isAbsent ? '#fee2e2' : ($hasData ? '#f0fdf4' : 'white');
                                $stroke = $isAbsent ? '#ef4444' : ($hasData ? '#22c55e' : '#94a3b8');
                            @endphp
                            <g class="show-tooth">
                                <rect class="show-body" x="{{ $x }}" y="{{ $y }}" width="{{ $w }}" height="{{ $h }}" rx="4" fill="{{ $fill }}" stroke="{{ $stroke }}" stroke-width="1.5"/>
                                <line x1="{{ $x }}" y1="{{ $y + $h/2 }}" x2="{{ $x + $w }}" y2="{{ $y + $h/2 }}" stroke="#e2e8f0" stroke-width="0.7"/>
                                <line x1="{{ $x + $w/2 }}" y1="{{ $y }}" x2="{{ $x + $w/2 }}" y2="{{ $y + $h }}" stroke="#e2e8f0" stroke-width="0.7"/>
                                <text x="{{ $x + $w/2 }}" y="{{ $y + $h + 13 }}" text-anchor="middle" font-size="9" fill="#64748b" font-weight="500">{{ $tooth }}</text>
                                @if($isAbsent)
                                    <line x1="{{ $x + 5 }}" y1="{{ $y + 5 }}" x2="{{ $x + $w - 5 }}" y2="{{ $y + $h - 5 }}" stroke="#ef4444" stroke-width="2" stroke-linecap="round"/>
                                @endif
                                @if($m)
                                    @if($m->ps) <text x="{{ $x + $w/2 }}" y="{{ $y + 14 }}" text-anchor="middle" font-size="7" fill="#3b82f6" font-weight="600">PS{{ $m->ps }}</text> @endif
                                    @if($m->mg) <text x="{{ $x + $w/2 }}" y="{{ $y + 24 }}" text-anchor="middle" font-size="7" fill="#d97706" font-weight="600">MG{{ $m->mg }}</text> @endif
                                @endif
                            </g>
                        @endforeach

                        {{-- TEMPORAL INFERIOR --}}
                        @php $temporaryLowerRev = array_reverse($temporaryLower); @endphp
                        @foreach($temporaryLowerRev as $i => $tooth)
                            @php
                                $x = $i < 5 ? (205 + $i * 28) : (757 + ($i - 5) * 28);
                                $y = 290; $w = 22; $h = 28;
                                $m = $measurementsByTooth->get($tooth);
                                $hasData = $m && ($m->ps || $m->mg);
                                $isAbsent = $m && ($m->absent ?? false);
                                $fill = $isAbsent ? '#fee2e2' : ($hasData ? '#f0fdf4' : '#fefce8');
                                $stroke = $isAbsent ? '#ef4444' : ($hasData ? '#22c55e' : '#d97706');
                            @endphp
                            <g class="show-tooth">
                                <rect class="show-body" x="{{ $x }}" y="{{ $y }}" width="{{ $w }}" height="{{ $h }}" rx="3" fill="{{ $fill }}" stroke="{{ $stroke }}" stroke-width="1"/>
                                <line x1="{{ $x }}" y1="{{ $y + $h/2 }}" x2="{{ $x + $w }}" y2="{{ $y + $h/2 }}" stroke="#fde68a" stroke-width="0.5"/>
                                <text x="{{ $x + $w/2 }}" y="{{ $y + $h + 10 }}" text-anchor="middle" font-size="7" fill="#92400e" font-weight="500">{{ $tooth }}</text>
                                @if($isAbsent)
                                    <line x1="{{ $x + 3 }}" y1="{{ $y + 3 }}" x2="{{ $x + $w - 3 }}" y2="{{ $y + $h - 3 }}" stroke="#ef4444" stroke-width="1.5"/>
                                @endif
                                @if($m)
                                    @if($m->ps) <text x="{{ $x + $w/2 }}" y="{{ $y + 10 }}" text-anchor="middle" font-size="6" fill="#3b82f6" font-weight="600">PS{{ $m->ps }}</text> @endif
                                    @if($m->mg) <text x="{{ $x + $w/2 }}" y="{{ $y + 18 }}" text-anchor="middle" font-size="6" fill="#d97706" font-weight="600">MG{{ $m->mg }}</text> @endif
                                @endif
                            </g>
                        @endforeach

                        <text x="550" y="340" text-anchor="middle" font-size="9" fill="#b45309" font-weight="600">TEMPORAL INF.</text>
                    </svg>
                </div>
            </div>

            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h2 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Mediciones por Diente ({{ $measurementsByTooth->count() }})</h2>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead class="bg-gray-50 dark:bg-gray-700">
                            <tr>
                                <th class="px-3 py-2 text-left">Diente</th>
                                <th class="px-3 py-2 text-right">PS</th>
                                <th class="px-3 py-2 text-right">MG</th>
                                <th class="px-3 py-2 text-right">NIC</th>
                                <th class="px-3 py-2 text-right">EA</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                            @forelse($measurementsByTooth as $num => $m)
                                <tr class="hover:bg-gray-50 dark:hover:bg-gray-700">
                                    <td class="px-3 py-2 font-medium">{{ $num }}</td>
                                    <td class="px-3 py-2 text-right">{{ $m->ps ?? '-' }}</td>
                                    <td class="px-3 py-2 text-right">{{ $m->mg ?? '-' }}</td>
                                    <td class="px-3 py-2 text-right">{{ $m->nic ?? '-' }}</td>
                                    <td class="px-3 py-2 text-right">{{ $m->ea ?? '-' }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="px-3 py-6 text-center text-gray-500">No hay mediciones registradas.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
