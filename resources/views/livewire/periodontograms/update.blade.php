@php
$toothImgV = function($tooth) {
    $n = (int)$tooth;
    $upper = ($n >= 11 && $n <= 18) || ($n >= 21 && $n <= 28);
    return $upper ? "/dientes/DIENTES/Superiores/SV{$tooth}.png" : "/dientes/DIENTES/Inferiores/IV{$tooth}.png";
};
$toothImgL = function($tooth) {
    $n = (int)$tooth;
    $upper = ($n >= 11 && $n <= 18) || ($n >= 21 && $n <= 28);
    return $upper ? "/dientes/DIENTES/Superiores/SP{$tooth}.png" : "/dientes/DIENTES/Inferiores/IL{$tooth}.png";
};
$implantImg = function($tooth, $implantType) {
    if (!$implantType) return null;
    $colorMap = [1 => 'rojo', 2 => 'verde', 3 => 'gris'];
    $prefixMap = [1 => 'r_', 2 => 'g_', 3 => ''];
    $color = $colorMap[$implantType] ?? null;
    $prefix = $prefixMap[$implantType] ?? '';
    if (!$color) return null;
    $n = (int)$tooth;
    $quadrant = match(true) {
        $n >= 11 && $n <= 18 => 1,
        $n >= 21 && $n <= 28 => 2,
        $n >= 31 && $n <= 38 => 3,
        $n >= 41 && $n <= 48 => 4,
        default => 0,
    };
    $face = ($n >= 11 && $n <= 28) ? 'p' : 'l';
    return "/implantes/{$color}/img_implants_{$prefix}{$quadrant}_{$tooth}{$face}.png";
};

$upperVestibularRows = [
    ['type'=>'select-indications','label'=>'Indic','field'=>'indications'],
    ['type'=>'checkbox','label'=>'AB','field'=>'abrasion'],
    ['type'=>'checkbox','label'=>'ER','field'=>'erosion'],
    ['type'=>'checkbox','label'=>'AT','field'=>'attrition'],
    ['type'=>'checkbox','label'=>'F','field'=>'fracture'],
    ['type'=>'select-movility','label'=>'Mov','field'=>'mobility','options'=>[''=>'','0'=>'0','I'=>'I','II'=>'II','III'=>'III','IV'=>'IV']],
    ['type'=>'select-malpos','label'=>'Malpos','field'=>'malposition','options'=>[''=>'','infraoclusion'=>'Inf','extrusion'=>'Ext','inclination'=>'Inc','rotation'=>'Rot']],
    ['type'=>'checkbox','label'=>'Empaq','field'=>'food_impaction'],
    ['type'=>'select-furca','label'=>'Furca','field'=>'furca','options'=>[''=>'','F1'=>'F1','F2'=>'F2','F3'=>'F3']],
    ['type'=>'select-implant','label'=>'Implante','field'=>'implant_type','options'=>[1=>'R',2=>'V',3=>'G']],
    ['type'=>'select-conducto','label'=>'Conducto','field'=>'root_canal_status','options'=>[''=>'','realizado'=>'R','por_realizar'=>'P','defectuoso'=>'D']],
    ['type'=>'checkbox','label'=>'Pernos','field'=>'intraradicular_post'],
    ['type'=>'triple-number','label'=>'EA','field'=>'ea','readonly'=>false],
    ['type'=>'triple-number','label'=>'NIC','field'=>'nic','readonly'=>true],
    ['type'=>'triple-number','label'=>'MG (+/−)','field'=>'mg','readonly'=>false,'title'=>'(+) Recesión | (−) Agrandamiento'],
    ['type'=>'triple-number','label'=>'PS','field'=>'ps','readonly'=>false],
    ['type'=>'select-seibert','label'=>'Seibert','field'=>'seibert_class','options'=>[''=>'','SI'=>'SI','SII'=>'SII','SIII'=>'SIII']],
    ['type'=>'checkboxes-excluyentes','label'=>'','fields'=>['absent'=>'Ausente','to_extract'=>'Extraer']],
];

$palatinoRows = [
    ['type'=>'triple-number','label'=>'PS','field'=>'ps','readonly'=>false],
    ['type'=>'triple-number','label'=>'MG (+/−)','field'=>'mg','readonly'=>false,'title'=>'(+) Recesión | (−) Agrandamiento'],
    ['type'=>'triple-number','label'=>'NIC','field'=>'nic','readonly'=>true],
    ['type'=>'select-indications','label'=>'Indic','field'=>'indications'],
];

$lowerVestibularRows = [
    ['type'=>'select-indications','label'=>'Indic','field'=>'indications'],
    ['type'=>'checkbox','label'=>'AB','field'=>'abrasion'],
    ['type'=>'checkbox','label'=>'ER','field'=>'erosion'],
    ['type'=>'checkbox','label'=>'AT','field'=>'attrition'],
    ['type'=>'checkbox','label'=>'F','field'=>'fracture'],
    ['type'=>'select-movility','label'=>'Mov','field'=>'mobility','options'=>[''=>'','0'=>'0','I'=>'I','II'=>'II','III'=>'III','IV'=>'IV']],
    ['type'=>'select-malpos','label'=>'Malpos','field'=>'malposition','options'=>[''=>'','infraoclusion'=>'Inf','extrusion'=>'Ext','inclination'=>'Inc','rotation'=>'Rot']],
    ['type'=>'checkbox','label'=>'Empaq','field'=>'food_impaction'],
    ['type'=>'select-furca','label'=>'Furca','field'=>'furca','options'=>[''=>'','F1'=>'F1','F2'=>'F2','F3'=>'F3']],
    ['type'=>'select-implant','label'=>'Implante','field'=>'implant_type','options'=>[1=>'R',2=>'V',3=>'G']],
    ['type'=>'select-conducto','label'=>'Conducto','field'=>'root_canal_status','options'=>[''=>'','realizado'=>'R','por_realizar'=>'P','defectuoso'=>'D']],
    ['type'=>'checkbox','label'=>'Pernos','field'=>'intraradicular_post'],
    ['type'=>'triple-number','label'=>'EA','field'=>'ea','readonly'=>false],
    ['type'=>'triple-number','label'=>'NIC','field'=>'nic','readonly'=>true],
    ['type'=>'triple-number','label'=>'MG (+/−)','field'=>'mg','readonly'=>false,'title'=>'(+) Recesión | (−) Agrandamiento'],
    ['type'=>'triple-number','label'=>'PS','field'=>'ps','readonly'=>false],
    ['type'=>'select-seibert','label'=>'Seibert','field'=>'seibert_class','options'=>[''=>'','SI'=>'SI','SII'=>'SII','SIII'=>'SIII']],
    ['type'=>'checkboxes-excluyentes','label'=>'','fields'=>['absent'=>'Ausente','to_extract'=>'Extraer']],
];

$lingualRows = [
    ['type'=>'select-indications','label'=>'Indic','field'=>'indications'],
    ['type'=>'triple-number','label'=>'NIC','field'=>'nic','readonly'=>true],
    ['type'=>'triple-number','label'=>'MG (+/−)','field'=>'mg','readonly'=>false,'title'=>'(+) Recesión | (−) Agrandamiento'],
    ['type'=>'triple-number','label'=>'PS','field'=>'ps','readonly'=>false],
];

@endphp
<div>
    <div class="py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center mb-6">
                <h1 class="text-2xl font-semibold text-gray-900 dark:text-white">Editar Periodontograma Digital</h1>
                <a href="{{ route('periodontograms.index') }}" class="px-4 py-2 bg-gray-600 text-white rounded-md hover:bg-gray-700 transition-colors">Atrás</a>
            </div>

            @if (session()->has('message'))
                <div class="mb-4 p-4 bg-green-100 text-green-700 rounded">{{ session('message') }}</div>
            @endif
            @if (session()->has('error'))
                <div class="mb-4 p-4 bg-red-100 text-red-700 rounded">{{ session('error') }}</div>
            @endif

            <form wire:submit.prevent="update">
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

                {{-- ============================================================= --}}
                {{-- SECTION 1: ARCADA SUPERIOR (ambas caras)                    --}}
                {{-- ============================================================= --}}
                <div class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg p-6 mb-6" x-data="{ showLegend: false }">
                    <div class="flex justify-between items-center mb-4">
                        <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Arcada Superior</h2>
                        <button type="button" @click="showLegend = true" class="inline-flex items-center px-3 py-1.5 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium rounded-md transition-colors cursor-pointer">
                            Ver Leyenda
                        </button>
                    </div>

                    <!-- Modal Leyenda -->
                    <div x-show="showLegend" class="fixed inset-0 z-50 flex items-center justify-center p-4" style="display: none;">
                        <div class="fixed inset-0 bg-black/60 backdrop-blur-sm" @click="showLegend = false"></div>
                        <div class="relative bg-white dark:bg-gray-800 rounded-lg shadow-xl max-w-2xl w-full max-h-[85vh] flex flex-col">
                            <div class="flex items-center justify-between p-4 border-b border-gray-200 dark:border-gray-700">
                                <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Leyenda del Periodontograma</h3>
                                <button type="button" @click="showLegend = false" class="text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200 cursor-pointer">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                                </button>
                            </div>
                            <div class="p-4 overflow-y-auto">
                                <ol class="list-decimal list-inside space-y-1 text-sm text-gray-700 dark:text-gray-300">
                                    <li>Dibujar en rojo el contorno gingival</li>
                                    <li>Acentuando las alteraciones: cambio de color aumento de volumen migración apical o coronal.</li>
                                    <li>Marcar con puntos la profundidad del sondaje y unirlos con una línea negra continua.</li>
                                    <li>Abrasión: AB.</li>
                                    <li>Erosión: ER.</li>
                                    <li>Atricción: AT.</li>
                                    <li>Fractura: F.</li>
                                    <li>Caries: Rojo.</li>
                                    <li>Restauraciones y obturaciones presentes: azul.</li>
                                    <li>Restauraciones y obturaciones defectuosas o con caries de recidiva: azul con borde rojo.</li>
                                    <li>Dientes ausentes: raya vertical azul.</li>
                                    <li>Dientes por extraer: X en rojo.</li>
                                    <li>Dientes para tratamiento de conducto: conducto en rojo.</li>
                                    <li>Diente con tratamiento de conducto ya realizado: en azul.</li>
                                    <li>Diente con tratamiento de conducto defectuoso: azul con borde rojo.</li>
                                    <li>Movilidad dentaria horizontal I, II, III Y VERTICAL IV</li>
                                    <li>Indicar exudado con la inicial: Hemorrágico(H) Purulento(P) y Seroso (S).</li>
                                    <li>Pernos intrapulpares: dibujar en azul</li>
                                    <li>Absceso:(círculo)</li>
                                    <li>Fístula:(símbolo de prohibido)</li>
                                    <li>Infraoclusión: extrusión, inclinación, rotación indicarlo con una flecha según la dirección del diente</li>
                                    <li>Diastema: I I</li>
                                    <li>Empaquetamiento de alimentos: E</li>
                                    <li>Prótesis parcial fija: Rellenar en azul las coronas</li>
                                    <li>Prótesis parcial removible:</li>
                                    <li>Rebordes marginales desiguales:</li>
                                    <li>Implante: marcar donde exista con el símbolo</li>
                                    <li>Sobreobturación:</li>
                                    <li>Cúspide- Embolo: acentuar en azul La Cúspide correspondiente</li>
                                    <li>Espacio cerrado y parcialmente cerrado: (triángulo)</li>
                                    <li>PS: Profundidad de sondaje</li>
                                    <li>MG: Margen gingival</li>
                                    <li>NIC: Nivel de inserción clínica</li>
                                    <li>Cantidad EA: Encía adherida: medir 3 puntos desde mucogingival al punto donde finaliza la encia libre en mm</li>
                                    <li>Rebordes alveolares según la clafificacion de Seibert I, II, III</li>
                                    <li>Compromiso de furca: GRADO I (F1), II (F2), III (F3), y acentuar en azul la furca afectada</li>
                                    <li>Fenotipo gingival: delgado, medio, grueso.</li>
                                    <li>Observaciones indicar las alteraciones en la zona del diente afectado bucal oclusal o lingual las letras o signos explicativos deben ir en el cuadro correspondiente a cada diente</li>
                                </ol>
                            </div>
                        </div>
                    </div>

                    {{-- TABLA VESTIBULAR SUPERIOR --}}
                    <h3 class="text-md font-semibold text-gray-800 dark:text-gray-200 mb-2">Arcada Superior - Vista Vestibular</h3>
                    @php $cara = 'vestibular'; @endphp

                    <div class="mb-4 overflow-x-auto">
                        <table class="perio-table">
                            <thead>
                                <tr>
                                    <th></th>
                                    @foreach($upperQ1 as $t)<th>{{ $t }}</th>@endforeach
                                    <th class="gap-col"></th>
                                    @foreach($upperQ2 as $t)<th>{{ $t }}</th>@endforeach
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($upperVestibularRows as $row)
                                <tr>
                                    <td class="row-label" title="{{ $row['title'] ?? '' }}">{{ $row['label'] }}</td>
                                    @foreach($upperTableTeeth as $tooth)
                                        @if($tooth === 'gap')
                                            <td class="gap-col"></td>
                                        @else
                                            <td>@include('partials.periodontograms.table-cell', ['row' => $row, 'tooth' => $tooth, 'cara' => $cara])</td>
                                        @endif
                                    @endforeach
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    {{-- SVG ARCADA SUPERIOR VESTIBULAR --}}
                    <div x-data="{ sel: null }" class="overflow-x-auto pb-2">
                        <svg viewBox="0 0 650 200" class="block mx-auto" xmlns="http://www.w3.org/2000/svg" style="width: 85%;">
                            <defs>
                                <style>
                                    .tooth-g { cursor: pointer; transition: all 0.15s ease; }
                                    .tooth-g:hover { filter: brightness(0.95); }
                                    .quadrant-label { font-size: 10px; font-weight: 700; letter-spacing: 0.5px; }

                                </style>
                            </defs>

                            <rect x="0" y="0" width="650" height="200" rx="8" fill="#f8fafc" stroke="#e2e8f0" stroke-width="1"/>
                            <line x1="333" y1="55" x2="333" y2="185" stroke="#cbd5e1" stroke-width="1" stroke-dasharray="4,4"/>
                            @for($gy = 60; $gy <= 150; $gy += 10)
                                <line x1="35" y1="{{ $gy }}" x2="615" y2="{{ $gy }}" stroke="#94a3b8" stroke-width="0.5"/>
                            @endfor

                            <text x="184" y="55" text-anchor="middle" class="quadrant-label" fill="#6366f1">Cuadrante 1 (Sup. Der.)</text>
                            <text x="482" y="55" text-anchor="middle" class="quadrant-label" fill="#8b5cf6">Cuadrante 2 (Sup. Izq.)</text>

                            @foreach($permanentUpper as $i => $tooth)
                                @php
                                    $x = $i < 8 ? (43 + $i * 36) : (341 + ($i - 8) * 36);
                                    $y = 55; $w = 30; $h = 95;
                                    $impType = $measurements[$tooth]['implant_type'] ?? null;
                                    $isAbsent = $measurements[$tooth]['absent'] ?? false;
                                    $toExtract = $measurements[$tooth]['to_extract'] ?? false;
                                    $hasAbscess = $measurements[$tooth]['abscess'] ?? false;
                                    $hasFistula = $measurements[$tooth]['fistula'] ?? false;
                                    $impPath = $impType ? $implantImg($tooth, $impType) : null;
                                @endphp
                                <g class="tooth-g" wire:key="tooth-{{ $tooth }}" @click="sel = '{{ $tooth }}'">
                                    <rect class="select-ring" x="{{ $x - 3 }}" y="{{ $y - 3 }}" width="36" height="101" rx="6" fill="none" stroke="#3b82f6" stroke-width="1.5" :opacity="sel === '{{ $tooth }}' ? 1 : 0"/>
                                    <image href="{{ $toothImgV($tooth) }}" x="{{ $x }}" y="{{ $y }}" width="{{ $w }}" height="{{ $h }}" preserveAspectRatio="xMidYMid meet" style="cursor:pointer;"/>

                                    @if($impPath)
                                        <image href="{{ $impPath }}" x="{{ $x }}" y="{{ $y }}" width="{{ $w }}" height="{{ $h }}" preserveAspectRatio="xMidYMid meet" transform="rotate(180, {{ $x + $w/2 }}, {{ $y + $h/2 }})"/>
                                    @endif

                                    @if($isAbsent)
                                         <line x1="{{ $x + $w/2 }}" y1="{{ $y + 2 }}" x2="{{ $x + $w/2 }}" y2="{{ $y + $h - 2 }}" stroke="#3b82f6" stroke-width="3" stroke-linecap="round"/>
                                    @endif

                                    @if($toExtract)
                                         <line x1="{{ $x + 4 }}" y1="{{ $y + 4 }}" x2="{{ $x + $w - 4 }}" y2="{{ $y + $h - 4 }}" stroke="#dc2626" stroke-width="3" stroke-linecap="round"/>
                                         <line x1="{{ $x + $w - 4 }}" y1="{{ $y + 4 }}" x2="{{ $x + 4 }}" y2="{{ $y + $h - 4 }}" stroke="#dc2626" stroke-width="3" stroke-linecap="round"/>
                                    @endif

                                    @if($hasAbscess)
                                         <circle cx="{{ $x + $w/2 }}" cy="{{ $y + 6 }}" r="4" fill="none" stroke="#000000" stroke-width="1.5"/>
                                    @endif

                                    @if($hasFistula)
                                         <circle cx="{{ $x + $w/2 }}" cy="{{ $y + 6 }}" r="4" fill="none" stroke="#000000" stroke-width="1.5"/>
                                         <line x1="{{ $x + $w/2 - 3 }}" y1="{{ $y + 3 }}" x2="{{ $x + $w/2 + 3 }}" y2="{{ $y + 9 }}" stroke="#000000" stroke-width="1.5"/>
                                    @endif

                                    <text x="{{ $x + $w/2 }}" y="{{ $y + $h + 18 }}" text-anchor="middle" font-size="9" fill="#64748b">{{ $tooth }}</text>
                                </g>
                            @endforeach
                            <path d="{{ $svgPaths['mg_upper_v'] }}" stroke="#ef4444" stroke-width="2.5" fill="none" stroke-linejoin="round" stroke-linecap="round"/>
                            <path d="{{ $svgPaths['ps_upper_v'] }}" stroke="#3b82f6" stroke-width="2" fill="none" stroke-linejoin="round" stroke-linecap="round"/>
                        </svg>
                    </div>

                    {{-- SVG ARCADA SUPERIOR PALATINO --}}
                    <h3 class="text-md font-semibold text-gray-800 dark:text-gray-200 mb-2 mt-6">Arcada Superior - Vista Palatino</h3>

                    <div x-data="{ sel: null }" class="overflow-x-auto pb-2">
                        <svg viewBox="0 0 650 200" class="block mx-auto" xmlns="http://www.w3.org/2000/svg" style="width: 85%;">
                            <defs>
                                <style>
                                    .tooth-g { cursor: pointer; transition: all 0.15s ease; }
                                    .tooth-g:hover { filter: brightness(0.95); }
                                    .quadrant-label { font-size: 10px; font-weight: 700; letter-spacing: 0.5px; }

                                </style>
                            </defs>

                            <rect x="0" y="0" width="650" height="200" rx="8" fill="#f8fafc" stroke="#e2e8f0" stroke-width="1"/>
                            <line x1="333" y1="55" x2="333" y2="185" stroke="#cbd5e1" stroke-width="1" stroke-dasharray="4,4"/>
                            @for($gy = 60; $gy <= 150; $gy += 10)
                                <line x1="35" y1="{{ $gy }}" x2="615" y2="{{ $gy }}" stroke="#94a3b8" stroke-width="0.5"/>
                            @endfor

                            <text x="184" y="55" text-anchor="middle" class="quadrant-label" fill="#6366f1">Cuadrante 1 (Sup. Der.)</text>
                            <text x="482" y="55" text-anchor="middle" class="quadrant-label" fill="#8b5cf6">Cuadrante 2 (Sup. Izq.)</text>

                            @foreach($permanentUpper as $i => $tooth)
                                @php
                                    $x = $i < 8 ? (43 + $i * 36) : (341 + ($i - 8) * 36);
                                    $y = 55; $w = 30; $h = 95;
                                    $impType = $measurements[$tooth]['implant_type'] ?? null;
                                    $isAbsent = $measurements[$tooth]['absent'] ?? false;
                                    $toExtract = $measurements[$tooth]['to_extract'] ?? false;
                                    $hasAbscess = $measurements[$tooth]['abscess'] ?? false;
                                    $hasFistula = $measurements[$tooth]['fistula'] ?? false;
                                    $impPath = $impType ? $implantImg($tooth, $impType) : null;
                                @endphp
                                <g class="tooth-g" wire:key="tooth-{{ $tooth }}" @click="sel = '{{ $tooth }}'">
                                    <rect class="select-ring" x="{{ $x - 3 }}" y="{{ $y - 3 }}" width="36" height="101" rx="6" fill="none" stroke="#3b82f6" stroke-width="1.5" :opacity="sel === '{{ $tooth }}' ? 1 : 0"/>
                                    <image href="{{ $toothImgL($tooth) }}" x="{{ $x }}" y="{{ $y }}" width="{{ $w }}" height="{{ $h }}" preserveAspectRatio="xMidYMid meet" style="cursor:pointer;"/>

                                    @if($impPath)
                                        <image href="{{ $impPath }}" x="{{ $x }}" y="{{ $y }}" width="{{ $w }}" height="{{ $h }}" preserveAspectRatio="xMidYMid meet"/>
                                    @endif

                                    @if($isAbsent)
                                        <line x1="{{ $x + $w/2 }}" y1="{{ $y + 2 }}" x2="{{ $x + $w/2 }}" y2="{{ $y + $h - 2 }}" stroke="#3b82f6" stroke-width="3" stroke-linecap="round"/>
                                    @endif

                                    @if($toExtract)
                                        <line x1="{{ $x + 4 }}" y1="{{ $y + 4 }}" x2="{{ $x + $w - 4 }}" y2="{{ $y + $h - 4 }}" stroke="#dc2626" stroke-width="3" stroke-linecap="round"/>
                                        <line x1="{{ $x + $w - 4 }}" y1="{{ $y + 4 }}" x2="{{ $x + 4 }}" y2="{{ $y + $h - 4 }}" stroke="#dc2626" stroke-width="3" stroke-linecap="round"/>
                                    @endif

                                    @if($hasAbscess)
                                        <circle cx="{{ $x + $w/2 }}" cy="{{ $y + 6 }}" r="4" fill="none" stroke="#000000" stroke-width="1.5"/>
                                    @endif

                                    @if($hasFistula)
                                        <circle cx="{{ $x + $w/2 }}" cy="{{ $y + 6 }}" r="4" fill="none" stroke="#000000" stroke-width="1.5"/>
                                        <line x1="{{ $x + $w/2 - 3 }}" y1="{{ $y + 3 }}" x2="{{ $x + $w/2 + 3 }}" y2="{{ $y + 9 }}" stroke="#000000" stroke-width="1.5"/>
                                    @endif

                                    <text x="{{ $x + $w/2 }}" y="{{ $y + $h + 18 }}" text-anchor="middle" font-size="9" fill="#64748b">{{ $tooth }}</text>
                                </g>
                            @endforeach
                            <path d="{{ $svgPaths['mg_upper_p'] }}" stroke="#ef4444" stroke-width="2.5" fill="none" stroke-linejoin="round" stroke-linecap="round"/>
                            <path d="{{ $svgPaths['ps_upper_p'] }}" stroke="#3b82f6" stroke-width="2" fill="none" stroke-linejoin="round" stroke-linecap="round"/>
                        </svg>
                    </div>

                    {{-- TABLA PALATINO SUPERIOR --}}
                    <h3 class="text-md font-semibold text-gray-800 dark:text-gray-200 mb-2 mt-6">Arcada Superior - Vista Palatino (Tabla de Datos)</h3>
                    @php $cara = 'palatino'; @endphp

                    <div class="mb-4 overflow-x-auto">
                        <table class="perio-table">
                            <thead>
                                <tr>
                                    <th></th>
                                    @foreach($upperQ1 as $t)<th>{{ $t }}</th>@endforeach
                                    <th class="gap-col"></th>
                                    @foreach($upperQ2 as $t)<th>{{ $t }}</th>@endforeach
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($palatinoRows as $row)
                                <tr>
                                    <td class="row-label" title="{{ $row['title'] ?? '' }}">{{ $row['label'] }}</td>
                                    @foreach($upperTableTeeth as $tooth)
                                        @if($tooth === 'gap')
                                            <td class="gap-col"></td>
                                        @else
                                            <td>@include('partials.periodontograms.table-cell', ['row' => $row, 'tooth' => $tooth, 'cara' => $cara])</td>
                                        @endif
                                    @endforeach
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                {{-- ============================================================= --}}
                {{-- SECTION 2: ARCADA INFERIOR (ambas caras)                    --}}
                {{-- ============================================================= --}}
                <div class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg p-6 mb-6" x-data="{ showLegend: false }">
                    <div class="flex justify-between items-center mb-4">
                        <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Arcada Inferior</h2>
                        <button type="button" @click="showLegend = true" class="inline-flex items-center px-3 py-1.5 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium rounded-md transition-colors cursor-pointer">
                            Ver Leyenda
                        </button>
                    </div>

                    <!-- Modal Leyenda -->
                    <div x-show="showLegend" class="fixed inset-0 z-50 flex items-center justify-center p-4" style="display: none;">
                        <div class="fixed inset-0 bg-black/60 backdrop-blur-sm" @click="showLegend = false"></div>
                        <div class="relative bg-white dark:bg-gray-800 rounded-lg shadow-xl max-w-2xl w-full max-h-[85vh] flex flex-col">
                            <div class="flex items-center justify-between p-4 border-b border-gray-200 dark:border-gray-700">
                                <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Leyenda del Periodontograma</h3>
                                <button type="button" @click="showLegend = false" class="text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200 cursor-pointer">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                                </button>
                            </div>
                            <div class="p-4 overflow-y-auto">
                                <ol class="list-decimal list-inside space-y-1 text-sm text-gray-700 dark:text-gray-300">
                                    <li>Dibujar en rojo el contorno gingival</li>
                                    <li>Acentuando las alteraciones: cambio de color aumento de volumen migración apical o coronal.</li>
                                    <li>Marcar con puntos la profundidad del sondaje y unirlos con una línea negra continua.</li>
                                    <li>Abrasión: AB.</li>
                                    <li>Erosión: ER.</li>
                                    <li>Atricción: AT.</li>
                                    <li>Fractura: F.</li>
                                    <li>Caries: Rojo.</li>
                                    <li>Restauraciones y obturaciones presentes: azul.</li>
                                    <li>Restauraciones y obturaciones defectuosas o con caries de recidiva: azul con borde rojo.</li>
                                    <li>Dientes ausentes: raya vertical azul.</li>
                                    <li>Dientes por extraer: X en rojo.</li>
                                    <li>Dientes para tratamiento de conducto: conducto en rojo.</li>
                                    <li>Diente con tratamiento de conducto ya realizado: en azul.</li>
                                    <li>Diente con tratamiento de conducto defectuoso: azul con borde rojo.</li>
                                    <li>Movilidad dentaria horizontal I, II, III Y VERTICAL IV</li>
                                    <li>Indicar exudado con la inicial: Hemorrágico(H) Purulento(P) y Seroso (S).</li>
                                    <li>Pernos intrapulpares: dibujar en azul</li>
                                    <li>Absceso:(círculo)</li>
                                    <li>Fístula:(símbolo de prohibido)</li>
                                    <li>Infraoclusión: extrusión, inclinación, rotación indicarlo con una flecha según la dirección del diente</li>
                                    <li>Diastema: I I</li>
                                    <li>Empaquetamiento de alimentos: E</li>
                                    <li>Prótesis parcial fija: Rellenar en azul las coronas</li>
                                    <li>Prótesis parcial removible:</li>
                                    <li>Rebordes marginales desiguales:</li>
                                    <li>Implante: marcar donde exista con el símbolo</li>
                                    <li>Sobreobturación:</li>
                                    <li>Cúspide- Embolo: acentuar en azul La Cúspide correspondiente</li>
                                    <li>Espacio cerrado y parcialmente cerrado: (triángulo)</li>
                                    <li>PS: Profundidad de sondaje</li>
                                    <li>MG: Margen gingival</li>
                                    <li>NIC: Nivel de inserción clínica</li>
                                    <li>Cantidad EA: Encía adherida: medir 3 puntos desde mucogingival al punto donde finaliza la encia libre en mm</li>
                                    <li>Rebordes alveolares según la clafificacion de Seibert I, II, III</li>
                                    <li>Compromiso de furca: GRADO I (F1), II (F2), III (F3), y acentuar en azul la furca afectada</li>
                                    <li>Fenotipo gingival: delgado, medio, grueso.</li>
                                    <li>Observaciones indicar las alteraciones en la zona del diente afectado bucal oclusal o lingual las letras o signos explicativos deben ir en el cuadro correspondiente a cada diente</li>
                                </ol>
                            </div>
                        </div>
                    </div>

                    {{-- TABLA VESTIBULAR INFERIOR --}}
                    <h3 class="text-md font-semibold text-gray-800 dark:text-gray-200 mb-2">Arcada Inferior - Vista Vestibular</h3>
                    @php $cara = 'vestibular'; @endphp

                    <div class="mb-4 overflow-x-auto">
                        <table class="perio-table">
                            <thead>
                                <tr>
                                    <th></th>
                                    @foreach($lowerQ4 as $t)<th>{{ $t }}</th>@endforeach
                                    <th class="gap-col"></th>
                                    @foreach($lowerQ3 as $t)<th>{{ $t }}</th>@endforeach
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($lowerVestibularRows as $row)
                                <tr>
                                    <td class="row-label" title="{{ $row['title'] ?? '' }}">{{ $row['label'] }}</td>
                                    @foreach($lowerTableTeeth as $tooth)
                                        @if($tooth === 'gap')
                                            <td class="gap-col"></td>
                                        @else
                                            <td>@include('partials.periodontograms.table-cell', ['row' => $row, 'tooth' => $tooth, 'cara' => $cara])</td>
                                        @endif
                                    @endforeach
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    {{-- SVG ARCADA INFERIOR VESTIBULAR --}}
                    <div x-data="{ sel: null }" class="overflow-x-auto pb-2">
                        <svg viewBox="0 0 650 200" class="block mx-auto" xmlns="http://www.w3.org/2000/svg" style="width: 85%;">
                            <defs>
                                <style>
                                    .tooth-g { cursor: pointer; transition: all 0.15s ease; }
                                    .tooth-g:hover { filter: brightness(0.95); }
                                    .quadrant-label { font-size: 10px; font-weight: 700; letter-spacing: 0.5px; }

                                </style>
                            </defs>

                            <rect x="0" y="0" width="650" height="200" rx="8" fill="#f8fafc" stroke="#e2e8f0" stroke-width="1"/>
                            <line x1="333" y1="55" x2="333" y2="185" stroke="#cbd5e1" stroke-width="1" stroke-dasharray="4,4"/>
                            @for($gy = 60; $gy <= 150; $gy += 10)
                                <line x1="35" y1="{{ $gy }}" x2="615" y2="{{ $gy }}" stroke="#94a3b8" stroke-width="0.5"/>
                            @endfor

                            <text x="184" y="55" text-anchor="middle" class="quadrant-label" fill="#059669">Cuadrante 4 (Inf. Der.)</text>
                            <text x="482" y="55" text-anchor="middle" class="quadrant-label" fill="#0891b2">Cuadrante 3 (Inf. Izq.)</text>

                            @foreach($permanentLower as $i => $tooth)
                                @php
                                    $x = $i < 8 ? (43 + $i * 36) : (341 + ($i - 8) * 36);
                                    $y = 55; $w = 30; $h = 95;
                                    $impType = $measurements[$tooth]['implant_type'] ?? null;
                                    $isAbsent = $measurements[$tooth]['absent'] ?? false;
                                    $toExtract = $measurements[$tooth]['to_extract'] ?? false;
                                    $hasAbscess = $measurements[$tooth]['abscess'] ?? false;
                                    $hasFistula = $measurements[$tooth]['fistula'] ?? false;
                                    $impPath = $impType ? $implantImg($tooth, $impType) : null;
                                @endphp
                                <g class="tooth-g" wire:key="tooth-{{ $tooth }}" @click="sel = '{{ $tooth }}'">
                                    <rect class="select-ring" x="{{ $x - 3 }}" y="{{ $y - 3 }}" width="36" height="101" rx="6" fill="none" stroke="#3b82f6" stroke-width="1.5" :opacity="sel === '{{ $tooth }}' ? 1 : 0"/>
                                    <image href="{{ $toothImgV($tooth) }}" x="{{ $x }}" y="{{ $y }}" width="{{ $w }}" height="{{ $h }}" preserveAspectRatio="xMidYMid meet" style="cursor:pointer;"/>

                                    @if($impPath)
                                        <image href="{{ $impPath }}" x="{{ $x }}" y="{{ $y }}" width="{{ $w }}" height="{{ $h }}" preserveAspectRatio="xMidYMid meet" transform="rotate(180, {{ $x + $w/2 }}, {{ $y + $h/2 }})"/>
                                    @endif

                                    @if($isAbsent)
                                         <line x1="{{ $x + $w/2 }}" y1="{{ $y + 2 }}" x2="{{ $x + $w/2 }}" y2="{{ $y + $h - 2 }}" stroke="#3b82f6" stroke-width="3" stroke-linecap="round"/>
                                    @endif

                                    @if($toExtract)
                                         <line x1="{{ $x + 4 }}" y1="{{ $y + 4 }}" x2="{{ $x + $w - 4 }}" y2="{{ $y + $h - 4 }}" stroke="#dc2626" stroke-width="3" stroke-linecap="round"/>
                                         <line x1="{{ $x + $w - 4 }}" y1="{{ $y + 4 }}" x2="{{ $x + 4 }}" y2="{{ $y + $h - 4 }}" stroke="#dc2626" stroke-width="3" stroke-linecap="round"/>
                                    @endif

                                    @if($hasAbscess)
                                         <circle cx="{{ $x + $w/2 }}" cy="{{ $y + 6 }}" r="4" fill="none" stroke="#000000" stroke-width="1.5"/>
                                    @endif

                                    @if($hasFistula)
                                         <circle cx="{{ $x + $w/2 }}" cy="{{ $y + 6 }}" r="4" fill="none" stroke="#000000" stroke-width="1.5"/>
                                         <line x1="{{ $x + $w/2 - 3 }}" y1="{{ $y + 3 }}" x2="{{ $x + $w/2 + 3 }}" y2="{{ $y + 9 }}" stroke="#000000" stroke-width="1.5"/>
                                    @endif

                                    <text x="{{ $x + $w/2 }}" y="{{ $y + $h + 18 }}" text-anchor="middle" font-size="9" fill="#64748b">{{ $tooth }}</text>
                                </g>
                            @endforeach
                            <path d="{{ $svgPaths['mg_lower_v'] }}" stroke="#ef4444" stroke-width="2.5" fill="none" stroke-linejoin="round" stroke-linecap="round"/>
                            <path d="{{ $svgPaths['ps_lower_v'] }}" stroke="#3b82f6" stroke-width="2" fill="none" stroke-linejoin="round" stroke-linecap="round"/>
                        </svg>
                    </div>

                    {{-- SVG ARCADA INFERIOR LINGUAL --}}
                    <h3 class="text-md font-semibold text-gray-800 dark:text-gray-200 mb-2 mt-6">Arcada Inferior - Vista Lingual</h3>

                    <div x-data="{ sel: null }" class="overflow-x-auto pb-2">
                        <svg viewBox="0 0 650 200" class="block mx-auto" xmlns="http://www.w3.org/2000/svg" style="width: 85%;">
                            <defs>
                                <style>
                                    .tooth-g { cursor: pointer; transition: all 0.15s ease; }
                                    .tooth-g:hover { filter: brightness(0.95); }
                                    .quadrant-label { font-size: 10px; font-weight: 700; letter-spacing: 0.5px; }

                                </style>
                            </defs>

                            <rect x="0" y="0" width="650" height="200" rx="8" fill="#f8fafc" stroke="#e2e8f0" stroke-width="1"/>
                            <line x1="333" y1="55" x2="333" y2="185" stroke="#cbd5e1" stroke-width="1" stroke-dasharray="4,4"/>
                            @for($gy = 60; $gy <= 150; $gy += 10)
                                <line x1="35" y1="{{ $gy }}" x2="615" y2="{{ $gy }}" stroke="#94a3b8" stroke-width="0.5"/>
                            @endfor

                            <text x="184" y="55" text-anchor="middle" class="quadrant-label" fill="#059669">Cuadrante 4 (Inf. Der.)</text>
                            <text x="482" y="55" text-anchor="middle" class="quadrant-label" fill="#0891b2">Cuadrante 3 (Inf. Izq.)</text>

                            @foreach($permanentLower as $i => $tooth)
                                @php
                                    $x = $i < 8 ? (43 + $i * 36) : (341 + ($i - 8) * 36);
                                    $y = 55; $w = 30; $h = 95;
                                    $impType = $measurements[$tooth]['implant_type'] ?? null;
                                    $isAbsent = $measurements[$tooth]['absent'] ?? false;
                                    $toExtract = $measurements[$tooth]['to_extract'] ?? false;
                                    $hasAbscess = $measurements[$tooth]['abscess'] ?? false;
                                    $hasFistula = $measurements[$tooth]['fistula'] ?? false;
                                    $impPath = $impType ? $implantImg($tooth, $impType) : null;
                                @endphp
                                <g class="tooth-g" wire:key="tooth-{{ $tooth }}" @click="sel = '{{ $tooth }}'">
                                    <rect class="select-ring" x="{{ $x - 3 }}" y="{{ $y - 3 }}" width="36" height="101" rx="6" fill="none" stroke="#3b82f6" stroke-width="1.5" :opacity="sel === '{{ $tooth }}' ? 1 : 0"/>
                                    <image href="{{ $toothImgL($tooth) }}" x="{{ $x }}" y="{{ $y }}" width="{{ $w }}" height="{{ $h }}" preserveAspectRatio="xMidYMid meet" style="cursor:pointer;" transform="rotate(180, {{ $x + $w/2 }}, {{ $y + $h/2 }})"/>

                                    @if($impPath)
                                        <image href="{{ $impPath }}" x="{{ $x }}" y="{{ $y }}" width="{{ $w }}" height="{{ $h }}" preserveAspectRatio="xMidYMid meet"/>
                                    @endif

                                    @if($isAbsent)
                                         <line x1="{{ $x + $w/2 }}" y1="{{ $y + 2 }}" x2="{{ $x + $w/2 }}" y2="{{ $y + $h - 2 }}" stroke="#3b82f6" stroke-width="3" stroke-linecap="round"/>
                                    @endif

                                    @if($toExtract)
                                         <line x1="{{ $x + 4 }}" y1="{{ $y + 4 }}" x2="{{ $x + $w - 4 }}" y2="{{ $y + $h - 4 }}" stroke="#dc2626" stroke-width="3" stroke-linecap="round"/>
                                         <line x1="{{ $x + $w - 4 }}" y1="{{ $y + 4 }}" x2="{{ $x + 4 }}" y2="{{ $y + $h - 4 }}" stroke="#dc2626" stroke-width="3" stroke-linecap="round"/>
                                    @endif

                                    @if($hasAbscess)
                                         <circle cx="{{ $x + $w/2 }}" cy="{{ $y + 6 }}" r="4" fill="none" stroke="#000000" stroke-width="1.5"/>
                                    @endif

                                    @if($hasFistula)
                                         <circle cx="{{ $x + $w/2 }}" cy="{{ $y + 6 }}" r="4" fill="none" stroke="#000000" stroke-width="1.5"/>
                                         <line x1="{{ $x + $w/2 - 3 }}" y1="{{ $y + 3 }}" x2="{{ $x + $w/2 + 3 }}" y2="{{ $y + 9 }}" stroke="#000000" stroke-width="1.5"/>
                                    @endif

                                    <text x="{{ $x + $w/2 }}" y="{{ $y + $h + 18 }}" text-anchor="middle" font-size="9" fill="#64748b">{{ $tooth }}</text>
                                </g>
                            @endforeach
                            <path d="{{ $svgPaths['mg_lower_l'] }}" stroke="#ef4444" stroke-width="2.5" fill="none" stroke-linejoin="round" stroke-linecap="round"/>
                            <path d="{{ $svgPaths['ps_lower_l'] }}" stroke="#3b82f6" stroke-width="2" fill="none" stroke-linejoin="round" stroke-linecap="round"/>
                        </svg>
                    </div>

                    {{-- TABLA LINGUAL INFERIOR --}}
                    <h3 class="text-md font-semibold text-gray-800 dark:text-gray-200 mb-2 mt-6">Arcada Inferior - Vista Lingual (Tabla de Datos)</h3>
                    @php $cara = 'palatino'; @endphp

                    <div class="mb-4 overflow-x-auto">
                        <table class="perio-table">
                            <thead>
                                <tr>
                                    <th></th>
                                    @foreach($lowerQ4 as $t)<th>{{ $t }}</th>@endforeach
                                    <th class="gap-col"></th>
                                    @foreach($lowerQ3 as $t)<th>{{ $t }}</th>@endforeach
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($lingualRows as $row)
                                <tr>
                                    <td class="row-label" title="{{ $row['title'] ?? '' }}">{{ $row['label'] }}</td>
                                    @foreach($lowerTableTeeth as $tooth)
                                        @if($tooth === 'gap')
                                            <td class="gap-col"></td>
                                        @else
                                            <td>@include('partials.periodontograms.table-cell', ['row' => $row, 'tooth' => $tooth, 'cara' => $cara])</td>
                                        @endif
                                    @endforeach
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                {{-- FOOTER PROMEDIOS --}}
                <div class="bg-gray-100 dark:bg-gray-700 p-4 rounded-lg flex flex-wrap justify-center gap-8 text-sm font-medium mb-6">
                    <span>Profundidad media de sondaje: <span>{{ $avg_ps }}</span> mm</span>
                    <span>Nivel medio de inserción: <span>{{ $avg_nic }}</span> mm</span>
                </div>

                {{-- OBSERVACIONES --}}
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

<style>
.perio-table {
    table-layout: fixed;
    width: 100%;
    font-size: 12px;
    border-collapse: collapse;
}
.perio-table th, .perio-table td {
    border: 1px solid #e5e7eb;
    text-align: center;
    vertical-align: middle;
    padding: 3px;
    overflow: hidden;
}
.perio-table th:first-child, .perio-table td:first-child {
    width: 40px;
    min-width: 40px;
    max-width: 40px;
    position: sticky;
    left: 0;
    z-index: 10;
    background-color: #f3f4f6;
}
.perio-table th.gap-col, .perio-table td.gap-col {
    width: 10px;
    min-width: 10px;
    max-width: 10px;
    padding: 0;
}
.perio-table .row-label {
    font-weight: 600;
    text-align: left;
    padding-left: 0.2rem;
    white-space: nowrap;
    font-size: 11px;
}
.perio-table input[type="number"] {
    -webkit-appearance: none;
    -moz-appearance: textfield;
    width: 100%;
    text-align: center;
    font-size: 11px;
    padding: 0;
    background: transparent;
    border: none;
}
.perio-table input[type="number"]::-webkit-inner-spin-button,
.perio-table input[type="number"]::-webkit-outer-spin-button {
    -webkit-appearance: none;
    margin: 0;
}
.perio-table select {
    width: 100%;
    font-size: 11px;
    padding: 0;
    background: transparent;
    border: none;
    appearance: none;
    text-align: center;
    text-align-last: center;
    color: inherit;
    min-height: 18px;
}
.perio-table input[type="checkbox"] {
    width: 14px;
    height: 14px;
    margin: 0 auto;
}
.perio-table .triple-input {
    display: flex;
    gap: 0;
    justify-content: center;
    align-items: center;
}
.perio-table .triple-input input {
    width: 30%;
    min-width: 20px;
    text-align: center;
    font-size: 11px;
    padding: 0;
    background: transparent;
    border: none;
}
.dark .perio-table th:first-child, .dark .perio-table td:first-child {
    background-color: #374151;
}
.dark .perio-table input[type="number"],
.dark .perio-table input[type="text"],
.dark .perio-table select,
.dark .perio-table .triple-input input {
    color: white;
}
.dark .perio-table th {
    background-color: #374151;
}
</style>
