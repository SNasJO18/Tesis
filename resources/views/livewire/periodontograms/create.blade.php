<div>
    <div class="py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center mb-6">
                <h1 class="text-2xl font-semibold text-gray-900 dark:text-white">Crear Periodontograma Digital</h1>
                <a href="{{ route('periodontograms.index') }}" class="px-4 py-2 bg-gray-600 text-white rounded-md hover:bg-gray-700 transition-colors">Atrás</a>
            </div>

            @if (session()->has('message'))
                <div class="mb-4 p-4 bg-green-100 text-green-700 rounded">{{ session('message') }}</div>
            @endif
            @if (session()->has('error'))
                <div class="mb-4 p-4 bg-red-100 text-red-700 rounded">{{ session('error') }}</div>
            @endif

            <form wire:submit.prevent="save">
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6 mb-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="pd_history" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Historia PD</label>
                            <input wire:model="pd_history" type="text" id="pd_history" autocomplete="off"
                                   class="w-full px-4 py-2 border border-gray-300 dark:border-gray-700 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white">
                            @error('pd_history') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label for="patient_dni" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Cédula del Paciente</label>
                            <input wire:model="patient_dni" type="text" list="patients" id="patient_dni" autocomplete="off"
                                   class="w-full px-4 py-2 border border-gray-300 dark:border-gray-700 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white"
                                   placeholder="Ingrese cédula del paciente">
                            <datalist id="patients">
                                @foreach($patients as $patient)
                                    <option value="{{ $patient->dni }}">{{ $patient->first_name }} {{ $patient->last_name }} - {{ $patient->medical_history }}</option>
                                @endforeach
                            </datalist>
                            @error('patient_dni') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-4">
                        @if(!$isStudent)
                        <div>
                            <label for="student_user_dni" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Cédula del Estudiante</label>
                            <input wire:model="student_user_dni" list="students" id="student_user_dni" type="text" autocomplete="off"
                                   class="w-full px-4 py-2 border border-gray-300 dark:border-gray-700 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white"
                                   placeholder="Cédula del estudiante">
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
                                   class="w-full px-4 py-2 border border-gray-300 dark:border-gray-700 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white"
                                   placeholder="Nombre del profesor">
                            <datalist id="teachers">
                                @foreach($teachers as $teacher)
                                    <option value="{{ $teacher->name }} {{ $teacher->last_name }}">{{ $teacher->name }} {{ $teacher->last_name }}</option>
                                @endforeach
                            </datalist>
                            @error('teacher_user_name') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                        </div>
                        @endif
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-4">
                        <div>
                            <label for="classification_seibert" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Clasificación Seibert</label>
                            <select wire:model="classification_seibert" id="classification_seibert"
                                    class="w-full px-4 py-2 border border-gray-300 dark:border-gray-700 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white">
                                <option value="">Seleccionar...</option>
                                <option value="Clase I">Clase I</option>
                                <option value="Clase II">Clase II</option>
                                <option value="Clase III">Clase III</option>
                            </select>
                        </div>
                        <div>
                            <label for="biotype_gingival" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Biotipo Gingival</label>
                            <select wire:model="biotype_gingival" id="biotype_gingival"
                                    class="w-full px-4 py-2 border border-gray-300 dark:border-gray-700 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white">
                                <option value="">Seleccionar...</option>
                                <option value="Delgado">Delgado</option>
                                <option value="Medio">Medio</option>
                                <option value="Grueso">Grueso</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6 mb-6">
                    <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-4 gap-3">
                        <div>
                            <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Odontograma / Periodontograma Visual</h2>
                            <p class="text-sm text-gray-500 dark:text-gray-400">Seleccione un diente para editar sus mediciones clínicas.</p>
                        </div>
                        <div class="flex flex-wrap gap-3 text-xs">
                            <span class="inline-flex items-center gap-1.5"><span class="w-3 h-3 rounded-sm border-2 border-slate-400 bg-white inline-block"></span> Normal</span>
                            <span class="inline-flex items-center gap-1.5"><span class="w-3 h-3 rounded-sm border-2 border-blue-500 bg-blue-50 inline-block"></span> Seleccionado</span>
                            <span class="inline-flex items-center gap-1.5"><span class="w-3 h-3 rounded-sm border-2 border-green-500 bg-green-50 inline-block"></span> Con datos</span>
                            <span class="inline-flex items-center gap-1.5"><span class="w-3 h-3 rounded-sm border-2 border-red-500 bg-red-50 inline-block"></span> Ausente</span>
                            <span class="inline-flex items-center gap-1.5"><span class="w-3 h-3 rounded-sm border-2 border-amber-500 bg-amber-50 inline-block"></span> Temporal</span>
                        </div>
                    </div>

                    {{-- SVG Periodontograma + Panel Mediciones (Alpine para selección instantánea) --}}
                    <div x-data="{ sel: null }" class="overflow-x-auto pb-2">
                        <svg viewBox="0 0 1100 380" class="w-full max-w-5xl mx-auto" xmlns="http://www.w3.org/2000/svg" style="min-width: 700px;">
                            <defs>
                                <style>
                                    .tooth-g { cursor: pointer; transition: all 0.15s ease; }
                                    .tooth-g:hover .tooth-body { filter: brightness(0.95); }
                                    .tooth-g:hover .tooth-stroke { stroke-width: 2.5; }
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

                            <text x="550" y="30" text-anchor="middle" class="arch-label" fill="#475569">ARCADA SUPERIOR</text>
                            <text x="275" y="46" text-anchor="middle" class="quadrant-label" fill="#6366f1">Cuadrante 1 (Sup. Der.)</text>
                            <text x="825" y="46" text-anchor="middle" class="quadrant-label" fill="#8b5cf6">Cuadrante 2 (Sup. Izq.)</text>

                            @foreach($permanentUpper as $i => $tooth)
                                @php
                                    $x = $i < 8 ? (149 + $i * 32) : (701 + ($i - 8) * 32);
                                    $y = 55; $w = 28; $h = 40;
                                    $data = $measurements[$tooth] ?? [];
                                    $isAbsent = $data['absent'] ?? false;
                                    $hasData = !empty(array_filter($data));
                                    $fill = $isAbsent ? '#fee2e2' : ($hasData ? '#f0fdf4' : 'white');
                                    $stroke = $isAbsent ? '#ef4444' : ($hasData ? '#22c55e' : '#94a3b8');
                                @endphp
                                <g class="tooth-g" @click="sel = '{{ $tooth }}'" :class="{ 'selected': sel === '{{ $tooth }}' }" :filter="sel === '{{ $tooth }}' ? 'url(#sg)' : ''">
                                    <rect class="select-ring" x="{{ $x - 3 }}" y="{{ $y - 3 }}" width="{{ $w + 6 }}" height="{{ $h + 6 }}" rx="6" fill="none" stroke="#3b82f6" stroke-width="1.5" :opacity="sel === '{{ $tooth }}' ? 1 : 0"/>
                                    <rect class="tooth-body tooth-stroke" x="{{ $x }}" y="{{ $y }}" width="{{ $w }}" height="{{ $h }}" rx="4" fill="{{ $fill }}" :stroke="sel === '{{ $tooth }}' ? '#3b82f6' : '{{ $stroke }}'" :stroke-width="sel === '{{ $tooth }}' ? 2.5 : 1.5"/>
                                    <line x1="{{ $x }}" y1="{{ $y + $h/2 }}" x2="{{ $x + $w }}" y2="{{ $y + $h/2 }}" stroke="#e2e8f0" stroke-width="0.7"/>
                                    <line x1="{{ $x + $w/2 }}" y1="{{ $y }}" x2="{{ $x + $w/2 }}" y2="{{ $y + $h }}" stroke="#e2e8f0" stroke-width="0.7"/>
                                    <text x="{{ $x + $w/2 }}" y="{{ $y + $h + 13 }}" text-anchor="middle" font-size="9" fill="#64748b" font-weight="500">{{ $tooth }}</text>
                                    @if($isAbsent)
                                        <line x1="{{ $x + 5 }}" y1="{{ $y + 5 }}" x2="{{ $x + $w - 5 }}" y2="{{ $y + $h - 5 }}" stroke="#ef4444" stroke-width="2" stroke-linecap="round"/>
                                    @endif
                                    @if(($data['abscess'] ?? false))
                                        <circle cx="{{ $x + $w/2 }}" cy="{{ $y + 6 }}" r="4" fill="none" stroke="#ef4444" stroke-width="1.5"/>
                                    @endif
                                    @if(($data['fistula'] ?? false))
                                        <circle cx="{{ $x + $w/2 }}" cy="{{ $y + 6 }}" r="4" fill="#f97316" opacity="0.7"/>
                                    @endif
                                    @if(($data['extraction'] ?? false))
                                        <line x1="{{ $x + 4 }}" y1="{{ $y + 4 }}" x2="{{ $x + $w - 4 }}" y2="{{ $y + $h - 4 }}" stroke="#dc2626" stroke-width="2" stroke-linecap="round"/>
                                        <line x1="{{ $x + $w - 4 }}" y1="{{ $y + 4 }}" x2="{{ $x + 4 }}" y2="{{ $y + $h - 4 }}" stroke="#dc2626" stroke-width="2" stroke-linecap="round"/>
                                    @endif
                                </g>
                            @endforeach

                            @foreach($temporaryUpper as $i => $tooth)
                                @php
                                    $x = $i < 5 ? (205 + $i * 28) : (757 + ($i - 5) * 28);
                                    $y = 108; $w = 22; $h = 28;
                                    $data = $measurements[$tooth] ?? [];
                                    $isAbsent = $data['absent'] ?? false;
                                    $fill = $isAbsent ? '#fee2e2' : '#fefce8';
                                    $stroke = $isAbsent ? '#ef4444' : '#d97706';
                                @endphp
                                <g class="tooth-g" @click="sel = '{{ $tooth }}'" :class="{ 'selected': sel === '{{ $tooth }}' }">
                                    <rect class="select-ring" x="{{ $x - 2 }}" y="{{ $y - 2 }}" width="{{ $w + 4 }}" height="{{ $h + 4 }}" rx="5" fill="none" stroke="#3b82f6" stroke-width="1" :opacity="sel === '{{ $tooth }}' ? 1 : 0"/>
                                    <rect class="tooth-body tooth-stroke" x="{{ $x }}" y="{{ $y }}" width="{{ $w }}" height="{{ $h }}" rx="3" fill="{{ $fill }}" :stroke="sel === '{{ $tooth }}' ? '#3b82f6' : '{{ $stroke }}'" stroke-width="1"/>
                                    <line x1="{{ $x }}" y1="{{ $y + $h/2 }}" x2="{{ $x + $w }}" y2="{{ $y + $h/2 }}" stroke="#fde68a" stroke-width="0.5"/>
                                    <text x="{{ $x + $w/2 }}" y="{{ $y + $h + 10 }}" text-anchor="middle" font-size="7" fill="#92400e" font-weight="500">{{ $tooth }}</text>
                                    @if($isAbsent)
                                        <line x1="{{ $x + 3 }}" y1="{{ $y + 3 }}" x2="{{ $x + $w - 3 }}" y2="{{ $y + $h - 3 }}" stroke="#ef4444" stroke-width="1.5"/>
                                    @endif
                                </g>
                            @endforeach

                            <text x="550" y="152" text-anchor="middle" font-size="9" fill="#b45309" font-weight="600">TEMPORAL SUP.</text>

                            <text x="550" y="208" text-anchor="middle" class="arch-label" fill="#475569">ARCADA INFERIOR</text>
                            <text x="275" y="224" text-anchor="middle" class="quadrant-label" fill="#059669">Cuadrante 4 (Inf. Der.)</text>
                            <text x="825" y="224" text-anchor="middle" class="quadrant-label" fill="#0891b2">Cuadrante 3 (Inf. Izq.)</text>

                            @php $permanentLower = array_reverse($permanentLower); @endphp
                            @foreach($permanentLower as $i => $tooth)
                                @php
                                    $x = $i < 8 ? (149 + $i * 32) : (701 + ($i - 8) * 32);
                                    $y = 235; $w = 28; $h = 40;
                                    $data = $measurements[$tooth] ?? [];
                                    $isAbsent = $data['absent'] ?? false;
                                    $hasData = !empty(array_filter($data));
                                    $fill = $isAbsent ? '#fee2e2' : ($hasData ? '#f0fdf4' : 'white');
                                    $stroke = $isAbsent ? '#ef4444' : ($hasData ? '#22c55e' : '#94a3b8');
                                @endphp
                                <g class="tooth-g" @click="sel = '{{ $tooth }}'" :class="{ 'selected': sel === '{{ $tooth }}' }" :filter="sel === '{{ $tooth }}' ? 'url(#sg)' : ''">
                                    <rect class="select-ring" x="{{ $x - 3 }}" y="{{ $y - 3 }}" width="{{ $w + 6 }}" height="{{ $h + 6 }}" rx="6" fill="none" stroke="#3b82f6" stroke-width="1.5" :opacity="sel === '{{ $tooth }}' ? 1 : 0"/>
                                    <rect class="tooth-body tooth-stroke" x="{{ $x }}" y="{{ $y }}" width="{{ $w }}" height="{{ $h }}" rx="4" fill="{{ $fill }}" :stroke="sel === '{{ $tooth }}' ? '#3b82f6' : '{{ $stroke }}'" :stroke-width="sel === '{{ $tooth }}' ? 2.5 : 1.5"/>
                                    <line x1="{{ $x }}" y1="{{ $y + $h/2 }}" x2="{{ $x + $w }}" y2="{{ $y + $h/2 }}" stroke="#e2e8f0" stroke-width="0.7"/>
                                    <line x1="{{ $x + $w/2 }}" y1="{{ $y }}" x2="{{ $x + $w/2 }}" y2="{{ $y + $h }}" stroke="#e2e8f0" stroke-width="0.7"/>
                                    <text x="{{ $x + $w/2 }}" y="{{ $y + $h + 13 }}" text-anchor="middle" font-size="9" fill="#64748b" font-weight="500">{{ $tooth }}</text>
                                    @if($isAbsent)
                                        <line x1="{{ $x + 5 }}" y1="{{ $y + 5 }}" x2="{{ $x + $w - 5 }}" y2="{{ $y + $h - 5 }}" stroke="#ef4444" stroke-width="2" stroke-linecap="round"/>
                                    @endif
                                </g>
                            @endforeach
                            @php $permanentLower = array_reverse($permanentLower); @endphp

                            @php $temporaryLower = array_reverse($temporaryLower); @endphp
                            @foreach($temporaryLower as $i => $tooth)
                                @php
                                    $x = $i < 5 ? (205 + $i * 28) : (757 + ($i - 5) * 28);
                                    $y = 290; $w = 22; $h = 28;
                                    $data = $measurements[$tooth] ?? [];
                                    $isAbsent = $data['absent'] ?? false;
                                    $fill = $isAbsent ? '#fee2e2' : '#fefce8';
                                    $stroke = $isAbsent ? '#ef4444' : '#d97706';
                                @endphp
                                <g class="tooth-g" @click="sel = '{{ $tooth }}'" :class="{ 'selected': sel === '{{ $tooth }}' }">
                                    <rect class="select-ring" x="{{ $x - 2 }}" y="{{ $y - 2 }}" width="{{ $w + 4 }}" height="{{ $h + 4 }}" rx="5" fill="none" stroke="#3b82f6" stroke-width="1" :opacity="sel === '{{ $tooth }}' ? 1 : 0"/>
                                    <rect class="tooth-body tooth-stroke" x="{{ $x }}" y="{{ $y }}" width="{{ $w }}" height="{{ $h }}" rx="3" fill="{{ $fill }}" :stroke="sel === '{{ $tooth }}' ? '#3b82f6' : '{{ $stroke }}'" stroke-width="1"/>
                                    <line x1="{{ $x }}" y1="{{ $y + $h/2 }}" x2="{{ $x + $w }}" y2="{{ $y + $h/2 }}" stroke="#fde68a" stroke-width="0.5"/>
                                    <text x="{{ $x + $w/2 }}" y="{{ $y + $h + 10 }}" text-anchor="middle" font-size="7" fill="#92400e" font-weight="500">{{ $tooth }}</text>
                                    @if($isAbsent)
                                        <line x1="{{ $x + 3 }}" y1="{{ $y + 3 }}" x2="{{ $x + $w - 3 }}" y2="{{ $y + $h - 3 }}" stroke="#ef4444" stroke-width="1.5"/>
                                    @endif
                                </g>
                            @endforeach
                            @php $temporaryLower = array_reverse($temporaryLower); @endphp

                            <text x="550" y="340" text-anchor="middle" font-size="9" fill="#b45309" font-weight="600">TEMPORAL INF.</text>
                        </svg>

                    {{-- Panel de mediciones del diente seleccionado (Alpine, sin roundtrip) --}}
                    @foreach($allTeeth as $tooth)
                    <div x-show="sel === '{{ $tooth }}'" x-cloak class="mt-4 p-4 bg-gray-50 dark:bg-gray-700 rounded-lg">
                        <div class="flex justify-between items-center mb-3">
                            <h3 class="font-semibold text-gray-900 dark:text-white">Diente {{ $tooth }}</h3>
                            <label class="inline-flex items-center gap-2 text-sm">
                                <input type="checkbox" wire:model="measurements.{{ $tooth }}.absent">
                                <span class="text-red-600">Ausente / Extraído</span>
                            </label>
                        </div>

                        @unless(($measurements[$tooth]['absent'] ?? false))
                        <div class="grid grid-cols-4 gap-4 mb-4">
                            <div>
                                <label class="block text-xs font-medium text-gray-600 dark:text-gray-400">PS (Profundidad Sondaje)</label>
                                <input type="number" step="0.1" wire:model.live.debounce.500ms="measurements.{{ $tooth }}.ps"
                                       class="w-full px-2 py-1 text-sm border border-gray-300 dark:border-gray-700 rounded dark:bg-gray-600 dark:text-white">
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-gray-600 dark:text-gray-400">MG (Margen Gingival)</label>
                                <input type="number" step="0.1" wire:model.live.debounce.500ms="measurements.{{ $tooth }}.mg"
                                       class="w-full px-2 py-1 text-sm border border-gray-300 dark:border-gray-700 rounded dark:bg-gray-600 dark:text-white">
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-gray-600 dark:text-gray-400">NIC (Nivel Inserción Clínica) <span class="text-blue-500 text-[10px]">= PS + MG</span></label>
                                <input type="number" step="0.1" readonly
                                       wire:model.live.debounce.500ms="measurements.{{ $tooth }}.nic"
                                       class="w-full px-2 py-1 text-sm border border-blue-300 dark:border-blue-700 rounded dark:bg-blue-900/30 dark:text-blue-200 bg-blue-50 cursor-not-allowed">
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-gray-600 dark:text-gray-400">EA (Encía Adherida)</label>
                                <input type="number" step="0.1" wire:model.live.debounce.500ms="measurements.{{ $tooth }}.ea"
                                       class="w-full px-2 py-1 text-sm border border-gray-300 dark:border-gray-700 rounded dark:bg-gray-600 dark:text-white">
                            </div>
                        </div>

                        <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
                            <label class="inline-flex items-center gap-2 text-sm">
                                <input type="checkbox" wire:model="measurements.{{ $tooth }}.abscess">
                                <span>Absceso</span>
                            </label>
                            <label class="inline-flex items-center gap-2 text-sm">
                                <input type="checkbox" wire:model="measurements.{{ $tooth }}.fistula">
                                <span>Fístula</span>
                            </label>
                            <label class="inline-flex items-center gap-2 text-sm">
                                <input type="checkbox" wire:model="measurements.{{ $tooth }}.diastema">
                                <span>Diastema</span>
                            </label>
                            <label class="inline-flex items-center gap-2 text-sm">
                                <input type="checkbox" wire:model="measurements.{{ $tooth }}.implant">
                                <span>Implante</span>
                            </label>
                            <label class="inline-flex items-center gap-2 text-sm">
                                <input type="checkbox" wire:model="measurements.{{ $tooth }}.prosthesis">
                                <span>Prótesis</span>
                            </label>
                            <label class="inline-flex items-center gap-2 text-sm">
                                <input type="checkbox" wire:model="measurements.{{ $tooth }}.extraction">
                                <span>Indicado a Extraer</span>
                            </label>
                        </div>

                        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mt-3">
                            <div>
                                <label class="block text-xs font-medium text-gray-600 dark:text-gray-400">Movilidad</label>
                                <select wire:model="measurements.{{ $tooth }}.mobility"
                                        class="w-full px-2 py-1 text-sm border border-gray-300 dark:border-gray-700 rounded dark:bg-gray-600 dark:text-white">
                                    <option value="">Ninguna</option>
                                    <option value="I">Grado I</option>
                                    <option value="II">Grado II</option>
                                    <option value="III">Grado III</option>
                                    <option value="IV">Grado IV</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-gray-600 dark:text-gray-400">Furca</label>
                                <select wire:model="measurements.{{ $tooth }}.furcation"
                                        class="w-full px-2 py-1 text-sm border border-gray-300 dark:border-gray-700 rounded dark:bg-gray-600 dark:text-white">
                                    <option value="">Ninguna</option>
                                    <option value="F1">F1</option>
                                    <option value="F2">F2</option>
                                    <option value="F3">F3</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-gray-600 dark:text-gray-400">Etiqueta AB</label>
                                <input type="checkbox" wire:model="measurements.{{ $tooth }}.labels.0"
                                       value="AB" class="mr-1">
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-gray-600 dark:text-gray-400">Etiqueta AF</label>
                                <input type="checkbox" wire:model="measurements.{{ $tooth }}.labels.1"
                                       value="AF" class="mr-1">
                            </div>
                        </div>
                        @endunless
                    </div>
                    @endforeach
                    </div>
                </div>

                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6 mb-6">
                    <label for="observations" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Observaciones</label>
                    <textarea wire:model="observations" id="observations" rows="3"
                              class="w-full px-4 py-2 border border-gray-300 dark:border-gray-700 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white"></textarea>
                    @error('observations') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                </div>

                <div class="flex justify-end">
                    <button type="submit"
                            class="px-6 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition-colors focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                        Crear Periodontograma
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
