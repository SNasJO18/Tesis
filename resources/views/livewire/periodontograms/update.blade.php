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
$implantImg = function($tooth, $implantType, $view = 'vestibular') {
    if ($implantType != 3) return null;
    $n = (int)$tooth;
    $upper = ($n >= 11 && $n <= 18) || ($n >= 21 && $n <= 28);
    $usaB = ($upper && $view === 'palatino') || (!$upper && $view === 'vestibular');
    return "/implantes/gris/i{$tooth}" . ($usaB ? 'b' : '') . ".png";
};

$upperTeethData = collect($permanentUpper)->mapWithKeys(fn($t) => [$t => ($measurements[$t]['implant_type'] ?? null)])->toArray();
$lowerTeethData = collect($permanentLower)->mapWithKeys(fn($t) => [$t => ($measurements[$t]['implant_type'] ?? null)])->toArray();

$upperVestibularRows = [
    ['type'=>'btn-indic-modal','label'=>'Indic','field'=>'indications'],
    ['type'=>'select-seibert','label'=>'Seibert','field'=>'seibert_class','options'=>[''=>'','SI'=>'SI','SII'=>'SII','SIII'=>'SIII']],
    ['type'=>'checkbox','label'=>'F','field'=>'fracture'],
    ['type'=>'select-movility','label'=>'Mov','field'=>'mobility','options'=>[''=>'--','I'=>'I','II'=>'II','III'=>'III','IV'=>'IV']],
    ['type'=>'select-furca','label'=>'Furca','field'=>'furca','options'=>[''=>'--','F1'=>'F1','F2'=>'F2','F3'=>'F3']],
    ['type'=>'select-implant','label'=>'Implante','field'=>'implant_type','options'=>[3=>'Gris',4=>'Azul']],
    ['type'=>'select-conducto','label'=>'Conducto','field'=>'root_canal_status','options'=>[''=>'--','por_realizar'=>'P','realizado'=>'R','en_proceso'=>'E']],
    ['type'=>'triple-number','label'=>'EA','field'=>'ea','readonly'=>false],
    ['type'=>'triple-number','label'=>'NIC','field'=>'nic','readonly'=>true],
    ['type'=>'triple-number','label'=>'MG','field'=>'mg','readonly'=>false],
    ['type'=>'triple-number','label'=>'PS','field'=>'ps','readonly'=>false],
    ['type'=>'checkboxes-excluyentes','label'=>'','fields'=>['absent'=>'Ausente','to_extract'=>'Extraer']],
];

$palatinoRows = [
    ['type'=>'triple-number','label'=>'PS','field'=>'ps','readonly'=>false],
    ['type'=>'triple-number','label'=>'MG','field'=>'mg','readonly'=>false],
    ['type'=>'triple-number','label'=>'NIC','field'=>'nic','readonly'=>true],
    ['type'=>'btn-indic-modal','label'=>'Indic','field'=>'indications'],
];

$lowerVestibularRows = [
    ['type'=>'btn-indic-modal','label'=>'Indic','field'=>'indications'],
    ['type'=>'select-seibert','label'=>'Seibert','field'=>'seibert_class','options'=>[''=>'','SI'=>'SI','SII'=>'SII','SIII'=>'SIII']],
    ['type'=>'checkbox','label'=>'F','field'=>'fracture'],
    ['type'=>'select-movility','label'=>'Mov','field'=>'mobility','options'=>[''=>'--','I'=>'I','II'=>'II','III'=>'III','IV'=>'IV']],
    ['type'=>'select-furca','label'=>'Furca','field'=>'furca','options'=>[''=>'--','F1'=>'F1','F2'=>'F2','F3'=>'F3']],
    ['type'=>'select-implant','label'=>'Implante','field'=>'implant_type','options'=>[3=>'Gris',4=>'Azul']],
    ['type'=>'select-conducto','label'=>'Conducto','field'=>'root_canal_status','options'=>[''=>'--','por_realizar'=>'P','realizado'=>'R','en_proceso'=>'E']],
    ['type'=>'triple-number','label'=>'EA','field'=>'ea','readonly'=>false],
    ['type'=>'triple-number','label'=>'NIC','field'=>'nic','readonly'=>true],
    ['type'=>'triple-number','label'=>'MG','field'=>'mg','readonly'=>false],
    ['type'=>'triple-number','label'=>'PS','field'=>'ps','readonly'=>false],
    ['type'=>'checkboxes-excluyentes','label'=>'','fields'=>['absent'=>'Ausente','to_extract'=>'Extraer']],
];

$lingualRows = [
    ['type'=>'btn-indic-modal','label'=>'Indic','field'=>'indications'],
    ['type'=>'triple-number','label'=>'NIC','field'=>'nic','readonly'=>true],
    ['type'=>'triple-number','label'=>'MG','field'=>'mg','readonly'=>false],
    ['type'=>'triple-number','label'=>'PS','field'=>'ps','readonly'=>false],
];

$indicData = collect($measurements)->map(fn($m) => [
    's' => $m['indications_s'] ?? false,
    'h' => $m['indications_h'] ?? false,
    'p' => $m['indications_p'] ?? false,
    'f' => $m['fracture'] ?? false,
    'ab' => $m['abrasion'] ?? false,
    'er' => $m['erosion'] ?? false,
    'at' => $m['attrition'] ?? false,
    'em' => $m['food_impaction'] ?? false,
])->toArray();
@endphp
<div x-data="{
    indicOpen: false,
    indicTooth: null,
    indicData: {{ Js::from($indicData) }},
    openIndic(tooth) {
        this.indicTooth = tooth;
        this.indicOpen = true;
    },
    closeIndic() {
        if (this.indicTooth && this.indicData[this.indicTooth]) {
            let d = this.indicData[this.indicTooth];
            let t = this.indicTooth;
            $wire.set('measurements.' + t + '.indications_s', d.s);
            $wire.set('measurements.' + t + '.indications_h', d.h);
            $wire.set('measurements.' + t + '.indications_p', d.p);
            $wire.set('measurements.' + t + '.fracture', d.f);
            $wire.set('measurements.' + t + '.abrasion', d.ab);
            $wire.set('measurements.' + t + '.erosion', d.er);
            $wire.set('measurements.' + t + '.attrition', d.at);
            $wire.set('measurements.' + t + '.food_impaction', d.em);
        }
        this.indicOpen = false;
        this.indicTooth = null;
    }
}">
    <div class="py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center mb-6">
                <h1 class="text-2xl font-semibold text-gray-900 dark:text-white">Editar Periodontodiagrama Digital</h1>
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
                <div class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg p-6 mb-6" x-data='{ showLegend: false, toothData: @json($upperTeethData) }'>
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
                                <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Leyenda del Periodontodiagrama</h3>
                                <button type="button" @click="showLegend = false" class="text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200 cursor-pointer">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                                </button>
                            </div>
                            <div class="p-4 overflow-y-auto text-sm text-gray-700 dark:text-gray-300 space-y-3">
                                <p class="text-xs text-gray-500 dark:text-gray-400 italic mb-2">Las abreviaturas se muestran en <span class="inline-flex items-center px-1.5 py-0.5 rounded bg-green-100 dark:bg-green-900/40 text-green-800 dark:text-green-300 text-xs font-bold">verde</span></p>
                                <div>
                                    <p class="font-semibold text-gray-800 dark:text-gray-200 mb-1">Indicaciones (Indic)</p>
                                    <ul class="list-disc list-inside space-y-0.5">
                                        <li>Exudado: <span class="inline-flex items-center px-1.5 py-0.5 rounded bg-green-100 dark:bg-green-900/40 text-green-800 dark:text-green-300 text-xs font-bold">S</span> Seroso, <span class="inline-flex items-center px-1.5 py-0.5 rounded bg-green-100 dark:bg-green-900/40 text-green-800 dark:text-green-300 text-xs font-bold">H</span> Hemorrágico, <span class="inline-flex items-center px-1.5 py-0.5 rounded bg-green-100 dark:bg-green-900/40 text-green-800 dark:text-green-300 text-xs font-bold">P</span> Purulento</li>
                                        <li>Abrasión: <span class="inline-flex items-center px-1.5 py-0.5 rounded bg-green-100 dark:bg-green-900/40 text-green-800 dark:text-green-300 text-xs font-bold">AB</span></li>
                                        <li>Erosión: <span class="inline-flex items-center px-1.5 py-0.5 rounded bg-green-100 dark:bg-green-900/40 text-green-800 dark:text-green-300 text-xs font-bold">ER</span></li>
                                        <li>Atrición: <span class="inline-flex items-center px-1.5 py-0.5 rounded bg-green-100 dark:bg-green-900/40 text-green-800 dark:text-green-300 text-xs font-bold">AT</span></li>
                                        <li>Empaquetamiento de alimentos: <span class="inline-flex items-center px-1.5 py-0.5 rounded bg-green-100 dark:bg-green-900/40 text-green-800 dark:text-green-300 text-xs font-bold">E</span></li>
                                    </ul>
                                </div>
                                <div>
                                    <p class="font-semibold text-gray-800 dark:text-gray-200 mb-1">Dientes</p>
                                    <ul class="list-disc list-inside space-y-0.5">
                                        <li>Fractura: <span class="inline-flex items-center px-1.5 py-0.5 rounded bg-green-100 dark:bg-green-900/40 text-green-800 dark:text-green-300 text-xs font-bold">F</span></li>
                                        <li>Dientes ausentes: raya vertical azul</li>
                                        <li>Dientes por extraer: X en rojo</li>
                                        <li>Absceso: círculo</li>
                                        <li>Fístula: símbolo de prohibido</li>
                                    </ul>
                                </div>
                                <div>
                                    <p class="font-semibold text-gray-800 dark:text-gray-200 mb-1">Endodoncia (Conducto)</p>
                                    <ul class="list-disc list-inside space-y-0.5">
                                        <li>Por realizar: <span class="inline-flex items-center px-1.5 py-0.5 rounded bg-green-100 dark:bg-green-900/40 text-green-800 dark:text-green-300 text-xs font-bold">P</span> (endodoncia planificada, línea rojo)</li>
                                        <li>Realizado: <span class="inline-flex items-center px-1.5 py-0.5 rounded bg-green-100 dark:bg-green-900/40 text-green-800 dark:text-green-300 text-xs font-bold">R</span> (endodoncia terminada, línea azul)</li>
                                        <li>En proceso: <span class="inline-flex items-center px-1.5 py-0.5 rounded bg-green-100 dark:bg-green-900/40 text-green-800 dark:text-green-300 text-xs font-bold">E</span> (tratamiento iniciado, líneas rojo y azul)</li>
                                    </ul>
                                </div>
                                <div>
                                    <p class="font-semibold text-gray-800 dark:text-gray-200 mb-1">Movilidad y posición</p>
                                    <ul class="list-disc list-inside space-y-0.5">
                                        <li>Movilidad: horizontal <span class="inline-flex items-center px-1.5 py-0.5 rounded bg-green-100 dark:bg-green-900/40 text-green-800 dark:text-green-300 text-xs font-bold">I</span>, <span class="inline-flex items-center px-1.5 py-0.5 rounded bg-green-100 dark:bg-green-900/40 text-green-800 dark:text-green-300 text-xs font-bold">II</span>, <span class="inline-flex items-center px-1.5 py-0.5 rounded bg-green-100 dark:bg-green-900/40 text-green-800 dark:text-green-300 text-xs font-bold">III</span> / vertical <span class="inline-flex items-center px-1.5 py-0.5 rounded bg-green-100 dark:bg-green-900/40 text-green-800 dark:text-green-300 text-xs font-bold">IV</span></li>
                                        <li>Malposición: infraoclusión, extrusión, inclinación, rotación (flecha según dirección)</li>
                                    </ul>
                                </div>
                                <div>
                                    <p class="font-semibold text-gray-800 dark:text-gray-200 mb-1">Furca e implante</p>
                                    <ul class="list-disc list-inside space-y-0.5">
                                        <li>Compromiso de furca: <span class="inline-flex items-center px-1.5 py-0.5 rounded bg-green-100 dark:bg-green-900/40 text-green-800 dark:text-green-300 text-xs font-bold">F1</span>, <span class="inline-flex items-center px-1.5 py-0.5 rounded bg-green-100 dark:bg-green-900/40 text-green-800 dark:text-green-300 text-xs font-bold">F2</span>, <span class="inline-flex items-center px-1.5 py-0.5 rounded bg-green-100 dark:bg-green-900/40 text-green-800 dark:text-green-300 text-xs font-bold">F3</span> (acentuar en azul la furca afectada)</li>
                                        <li>Implante: marcar donde exista con el símbolo</li>
                                        <li>Pernos intrapulpares: dibujar en azul</li>
                                    </ul>
                                </div>
                                <div>
                                    <p class="font-semibold text-gray-800 dark:text-gray-200 mb-1">Mediciones</p>
                                    <ul class="list-disc list-inside space-y-0.5">
                                        <li><span class="inline-flex items-center px-1.5 py-0.5 rounded bg-green-100 dark:bg-green-900/40 text-green-800 dark:text-green-300 text-xs font-bold">PS</span> Profundidad de sondaje</li>
                                        <li><span class="inline-flex items-center px-1.5 py-0.5 rounded bg-green-100 dark:bg-green-900/40 text-green-800 dark:text-green-300 text-xs font-bold">MG</span> Margen gingival</li>
                                        <li><span class="inline-flex items-center px-1.5 py-0.5 rounded bg-green-100 dark:bg-green-900/40 text-green-800 dark:text-green-300 text-xs font-bold">NIC</span> Nivel de inserción clínica</li>
                                        <li><span class="inline-flex items-center px-1.5 py-0.5 rounded bg-green-100 dark:bg-green-900/40 text-green-800 dark:text-green-300 text-xs font-bold">EA</span> Encía adherida: medir 3 puntos desde mucogingival al punto donde finaliza la encía libre (mm)</li>
                                        <li>Rebordes alveolares según Seibert: <span class="inline-flex items-center px-1.5 py-0.5 rounded bg-green-100 dark:bg-green-900/40 text-green-800 dark:text-green-300 text-xs font-bold">SI</span>, <span class="inline-flex items-center px-1.5 py-0.5 rounded bg-green-100 dark:bg-green-900/40 text-green-800 dark:text-green-300 text-xs font-bold">SII</span>, <span class="inline-flex items-center px-1.5 py-0.5 rounded bg-green-100 dark:bg-green-900/40 text-green-800 dark:text-green-300 text-xs font-bold">SIII</span></li>
                                    </ul>
                                </div>
                                <div>
                                    <p class="font-semibold text-gray-800 dark:text-gray-200 mb-1">Observaciones</p>
                                    <p>Indicar las alteraciones en la zona del diente afectado (bucal, oclusal o lingual). Las letras o signos explicativos deben ir en el cuadro correspondiente a cada diente.</p>
                                </div>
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
                            @foreach($permanentUpper as $i => $tooth)
                                @php
                                    $x = $i < 8 ? (43 + $i * 36) : (341 + ($i - 8) * 36);
                                    $y = 55; $w = 30; $h = 95;
                                    $impType = $measurements[$tooth]['implant_type'] ?? null;
                                    $isAbsent = $measurements[$tooth]['absent'] ?? false;
                                    $toExtract = $measurements[$tooth]['to_extract'] ?? false;
                                    $hasAbscess = $measurements[$tooth]['abscess'] ?? false;
                                    $hasFistula = $measurements[$tooth]['fistula'] ?? false;
                                    $rootCanal = $measurements[$tooth]['root_canal_status'] ?? null;
                                @endphp
                                <g class="tooth-g" wire:key="tooth-{{ $tooth }}" @click="sel = '{{ $tooth }}'">
                                    <rect class="select-ring" x="{{ $x - 3 }}" y="{{ $y - 3 }}" width="36" height="101" rx="6" fill="none" stroke="#3b82f6" stroke-width="1.5" :opacity="sel === '{{ $tooth }}' ? 1 : 0"/>
                                    <image x-show="!(toothData['{{ $tooth }}'] == 3)" href="{{ $toothImgV($tooth) }}" x="{{ $x }}" y="{{ $y }}" width="{{ $w }}" height="{{ $h }}" preserveAspectRatio="xMidYMid meet" style="cursor:pointer;" loading="lazy"/>
                                    <image x-show="toothData['{{ $tooth }}'] == 3" href="{{ $implantImg($tooth, 3, 'vestibular') }}" x="{{ $x }}" y="{{ $y }}" width="{{ $w }}" height="{{ $h }}" preserveAspectRatio="xMidYMid meet" style="cursor:pointer;" loading="lazy"/>

                                    @if($isAbsent)
                                         <line x1="{{ $x + $w/2 }}" y1="{{ $y + 2 }}" x2="{{ $x + $w/2 }}" y2="{{ $y + $h - 2 }}" stroke="#3b82f6" stroke-width="3" stroke-linecap="round"/>
                                    @endif

                                    @if($toExtract)
                                         <line x1="{{ $x + 4 }}" y1="{{ $y + 4 }}" x2="{{ $x + $w - 4 }}" y2="{{ $y + $h - 4 }}" stroke="#dc2626" stroke-width="3" stroke-linecap="round"/>
                                         <line x1="{{ $x + $w - 4 }}" y1="{{ $y + 4 }}" x2="{{ $x + 4 }}" y2="{{ $y + $h - 4 }}" stroke="#dc2626" stroke-width="3" stroke-linecap="round"/>
                                    @endif

                                    @if($rootCanal === 'por_realizar')
                                        <line x1="{{ $x + $w/2 }}" y1="{{ $y + $h/2 }}" x2="{{ $x + $w/2 }}" y2="{{ $y + 2 }}" stroke="#dc2626" stroke-width="3" stroke-linecap="round"/>
                                    @elseif($rootCanal === 'realizado')
                                        <line x1="{{ $x + $w/2 }}" y1="{{ $y + $h/2 }}" x2="{{ $x + $w/2 }}" y2="{{ $y + 2 }}" stroke="#3b82f6" stroke-width="3" stroke-linecap="round"/>
                                    @elseif($rootCanal === 'en_proceso')
                                        <line x1="{{ $x + $w/2 - 3 }}" y1="{{ $y + $h/2 }}" x2="{{ $x + $w/2 - 3 }}" y2="{{ $y + 2 }}" stroke="#dc2626" stroke-width="2.5" stroke-linecap="round"/>
                                        <line x1="{{ $x + $w/2 + 3 }}" y1="{{ $y + $h/2 }}" x2="{{ $x + $w/2 + 3 }}" y2="{{ $y + 2 }}" stroke="#3b82f6" stroke-width="2.5" stroke-linecap="round"/>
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
                            @for($gy = 60; $gy <= 150; $gy += 10)
                                <line x1="35" y1="{{ $gy }}" x2="615" y2="{{ $gy }}" stroke="#94a3b8" stroke-width="0.5"/>
                            @endfor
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
                            @foreach($permanentUpper as $i => $tooth)
                                @php
                                    $x = $i < 8 ? (43 + $i * 36) : (341 + ($i - 8) * 36);
                                    $y = 55; $w = 30; $h = 95;
                                    $impType = $measurements[$tooth]['implant_type'] ?? null;
                                    $isAbsent = $measurements[$tooth]['absent'] ?? false;
                                    $toExtract = $measurements[$tooth]['to_extract'] ?? false;
                                    $hasAbscess = $measurements[$tooth]['abscess'] ?? false;
                                    $hasFistula = $measurements[$tooth]['fistula'] ?? false;
                                    $rootCanal = $measurements[$tooth]['root_canal_status'] ?? null;
                                @endphp
                                <g class="tooth-g" wire:key="tooth-{{ $tooth }}" @click="sel = '{{ $tooth }}'">
                                    <rect class="select-ring" x="{{ $x - 3 }}" y="{{ $y - 3 }}" width="36" height="101" rx="6" fill="none" stroke="#3b82f6" stroke-width="1.5" :opacity="sel === '{{ $tooth }}' ? 1 : 0"/>
                                    <image x-show="!(toothData['{{ $tooth }}'] == 3)" href="{{ $toothImgL($tooth) }}" x="{{ $x }}" y="{{ $y }}" width="{{ $w }}" height="{{ $h }}" preserveAspectRatio="xMidYMid meet" style="cursor:pointer;" transform="rotate(180, {{ $x + $w/2 }}, {{ $y + $h/2 }})" loading="lazy"/>
                                    <image x-show="toothData['{{ $tooth }}'] == 3" href="{{ $implantImg($tooth, 3, 'palatino') }}" x="{{ $x }}" y="{{ $y }}" width="{{ $w }}" height="{{ $h }}" preserveAspectRatio="xMidYMid meet" style="cursor:pointer;" transform="rotate(180, {{ $x + $w/2 }}, {{ $y + $h/2 }})" loading="lazy"/>

                                    @if($isAbsent)
                                         <line x1="{{ $x + $w/2 }}" y1="{{ $y + 2 }}" x2="{{ $x + $w/2 }}" y2="{{ $y + $h - 2 }}" stroke="#3b82f6" stroke-width="3" stroke-linecap="round"/>
                                    @endif

                                    @if($toExtract)
                                         <line x1="{{ $x + 4 }}" y1="{{ $y + 4 }}" x2="{{ $x + $w - 4 }}" y2="{{ $y + $h - 4 }}" stroke="#dc2626" stroke-width="3" stroke-linecap="round"/>
                                         <line x1="{{ $x + $w - 4 }}" y1="{{ $y + 4 }}" x2="{{ $x + 4 }}" y2="{{ $y + $h - 4 }}" stroke="#dc2626" stroke-width="3" stroke-linecap="round"/>
                                    @endif

                                    @if($rootCanal === 'por_realizar')
                                        <line x1="{{ $x + $w/2 }}" y1="{{ $y + $h/2 }}" x2="{{ $x + $w/2 }}" y2="{{ $y + 2 }}" stroke="#dc2626" stroke-width="3" stroke-linecap="round"/>
                                    @elseif($rootCanal === 'realizado')
                                        <line x1="{{ $x + $w/2 }}" y1="{{ $y + $h/2 }}" x2="{{ $x + $w/2 }}" y2="{{ $y + 2 }}" stroke="#3b82f6" stroke-width="3" stroke-linecap="round"/>
                                    @elseif($rootCanal === 'en_proceso')
                                        <line x1="{{ $x + $w/2 - 3 }}" y1="{{ $y + $h/2 }}" x2="{{ $x + $w/2 - 3 }}" y2="{{ $y + 2 }}" stroke="#dc2626" stroke-width="2.5" stroke-linecap="round"/>
                                        <line x1="{{ $x + $w/2 + 3 }}" y1="{{ $y + $h/2 }}" x2="{{ $x + $w/2 + 3 }}" y2="{{ $y + 2 }}" stroke="#3b82f6" stroke-width="2.5" stroke-linecap="round"/>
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
                            @for($gy = 60; $gy <= 150; $gy += 10)
                                <line x1="35" y1="{{ $gy }}" x2="615" y2="{{ $gy }}" stroke="#94a3b8" stroke-width="0.5"/>
                            @endfor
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
                <div class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg p-6 mb-6" x-data='{ showLegend: false, toothData: @json($lowerTeethData) }'>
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
                                <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Leyenda del Periodontodiagrama</h3>
                                <button type="button" @click="showLegend = false" class="text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200 cursor-pointer">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                                </button>
                            </div>
                            <div class="p-4 overflow-y-auto text-sm text-gray-700 dark:text-gray-300 space-y-3">
                                <p class="text-xs text-gray-500 dark:text-gray-400 italic mb-2">Las abreviaturas se muestran en <span class="inline-flex items-center px-1.5 py-0.5 rounded bg-green-100 dark:bg-green-900/40 text-green-800 dark:text-green-300 text-xs font-bold">verde</span></p>
                                <div>
                                    <p class="font-semibold text-gray-800 dark:text-gray-200 mb-1">Indicaciones (Indic)</p>
                                    <ul class="list-disc list-inside space-y-0.5">
                                        <li>Exudado: <span class="inline-flex items-center px-1.5 py-0.5 rounded bg-green-100 dark:bg-green-900/40 text-green-800 dark:text-green-300 text-xs font-bold">S</span> Seroso, <span class="inline-flex items-center px-1.5 py-0.5 rounded bg-green-100 dark:bg-green-900/40 text-green-800 dark:text-green-300 text-xs font-bold">H</span> Hemorrágico, <span class="inline-flex items-center px-1.5 py-0.5 rounded bg-green-100 dark:bg-green-900/40 text-green-800 dark:text-green-300 text-xs font-bold">P</span> Purulento</li>
                                        <li>Abrasión: <span class="inline-flex items-center px-1.5 py-0.5 rounded bg-green-100 dark:bg-green-900/40 text-green-800 dark:text-green-300 text-xs font-bold">AB</span></li>
                                        <li>Erosión: <span class="inline-flex items-center px-1.5 py-0.5 rounded bg-green-100 dark:bg-green-900/40 text-green-800 dark:text-green-300 text-xs font-bold">ER</span></li>
                                        <li>Atrición: <span class="inline-flex items-center px-1.5 py-0.5 rounded bg-green-100 dark:bg-green-900/40 text-green-800 dark:text-green-300 text-xs font-bold">AT</span></li>
                                        <li>Empaquetamiento de alimentos: <span class="inline-flex items-center px-1.5 py-0.5 rounded bg-green-100 dark:bg-green-900/40 text-green-800 dark:text-green-300 text-xs font-bold">E</span></li>
                                    </ul>
                                </div>
                                <div>
                                    <p class="font-semibold text-gray-800 dark:text-gray-200 mb-1">Dientes</p>
                                    <ul class="list-disc list-inside space-y-0.5">
                                        <li>Fractura: <span class="inline-flex items-center px-1.5 py-0.5 rounded bg-green-100 dark:bg-green-900/40 text-green-800 dark:text-green-300 text-xs font-bold">F</span></li>
                                        <li>Dientes ausentes: raya vertical azul</li>
                                        <li>Dientes por extraer: X en rojo</li>
                                        <li>Absceso: círculo</li>
                                        <li>Fístula: símbolo de prohibido</li>
                                    </ul>
                                </div>
                                <div>
                                    <p class="font-semibold text-gray-800 dark:text-gray-200 mb-1">Endodoncia (Conducto)</p>
                                    <ul class="list-disc list-inside space-y-0.5">
                                        <li>Por realizar: <span class="inline-flex items-center px-1.5 py-0.5 rounded bg-green-100 dark:bg-green-900/40 text-green-800 dark:text-green-300 text-xs font-bold">P</span> (endodoncia planificada, línea rojo)</li>
                                        <li>Realizado: <span class="inline-flex items-center px-1.5 py-0.5 rounded bg-green-100 dark:bg-green-900/40 text-green-800 dark:text-green-300 text-xs font-bold">R</span> (endodoncia terminada, línea azul)</li>
                                        <li>En proceso: <span class="inline-flex items-center px-1.5 py-0.5 rounded bg-green-100 dark:bg-green-900/40 text-green-800 dark:text-green-300 text-xs font-bold">E</span> (tratamiento iniciado, líneas rojo y azul)</li>
                                    </ul>
                                </div>
                                <div>
                                    <p class="font-semibold text-gray-800 dark:text-gray-200 mb-1">Movilidad y posición</p>
                                    <ul class="list-disc list-inside space-y-0.5">
                                        <li>Movilidad: horizontal <span class="inline-flex items-center px-1.5 py-0.5 rounded bg-green-100 dark:bg-green-900/40 text-green-800 dark:text-green-300 text-xs font-bold">I</span>, <span class="inline-flex items-center px-1.5 py-0.5 rounded bg-green-100 dark:bg-green-900/40 text-green-800 dark:text-green-300 text-xs font-bold">II</span>, <span class="inline-flex items-center px-1.5 py-0.5 rounded bg-green-100 dark:bg-green-900/40 text-green-800 dark:text-green-300 text-xs font-bold">III</span> / vertical <span class="inline-flex items-center px-1.5 py-0.5 rounded bg-green-100 dark:bg-green-900/40 text-green-800 dark:text-green-300 text-xs font-bold">IV</span></li>
                                        <li>Malposición: infraoclusión, extrusión, inclinación, rotación (flecha según dirección)</li>
                                    </ul>
                                </div>
                                <div>
                                    <p class="font-semibold text-gray-800 dark:text-gray-200 mb-1">Furca e implante</p>
                                    <ul class="list-disc list-inside space-y-0.5">
                                        <li>Compromiso de furca: <span class="inline-flex items-center px-1.5 py-0.5 rounded bg-green-100 dark:bg-green-900/40 text-green-800 dark:text-green-300 text-xs font-bold">F1</span>, <span class="inline-flex items-center px-1.5 py-0.5 rounded bg-green-100 dark:bg-green-900/40 text-green-800 dark:text-green-300 text-xs font-bold">F2</span>, <span class="inline-flex items-center px-1.5 py-0.5 rounded bg-green-100 dark:bg-green-900/40 text-green-800 dark:text-green-300 text-xs font-bold">F3</span> (acentuar en azul la furca afectada)</li>
                                        <li>Implante: marcar donde exista con el símbolo</li>
                                        <li>Pernos intrapulpares: dibujar en azul</li>
                                    </ul>
                                </div>
                                <div>
                                    <p class="font-semibold text-gray-800 dark:text-gray-200 mb-1">Mediciones</p>
                                    <ul class="list-disc list-inside space-y-0.5">
                                        <li><span class="inline-flex items-center px-1.5 py-0.5 rounded bg-green-100 dark:bg-green-900/40 text-green-800 dark:text-green-300 text-xs font-bold">PS</span> Profundidad de sondaje</li>
                                        <li><span class="inline-flex items-center px-1.5 py-0.5 rounded bg-green-100 dark:bg-green-900/40 text-green-800 dark:text-green-300 text-xs font-bold">MG</span> Margen gingival</li>
                                        <li><span class="inline-flex items-center px-1.5 py-0.5 rounded bg-green-100 dark:bg-green-900/40 text-green-800 dark:text-green-300 text-xs font-bold">NIC</span> Nivel de inserción clínica</li>
                                        <li><span class="inline-flex items-center px-1.5 py-0.5 rounded bg-green-100 dark:bg-green-900/40 text-green-800 dark:text-green-300 text-xs font-bold">EA</span> Encía adherida: medir 3 puntos desde mucogingival al punto donde finaliza la encía libre (mm)</li>
                                        <li>Rebordes alveolares según Seibert: <span class="inline-flex items-center px-1.5 py-0.5 rounded bg-green-100 dark:bg-green-900/40 text-green-800 dark:text-green-300 text-xs font-bold">SI</span>, <span class="inline-flex items-center px-1.5 py-0.5 rounded bg-green-100 dark:bg-green-900/40 text-green-800 dark:text-green-300 text-xs font-bold">SII</span>, <span class="inline-flex items-center px-1.5 py-0.5 rounded bg-green-100 dark:bg-green-900/40 text-green-800 dark:text-green-300 text-xs font-bold">SIII</span></li>
                                    </ul>
                                </div>
                                <div>
                                    <p class="font-semibold text-gray-800 dark:text-gray-200 mb-1">Observaciones</p>
                                    <p>Indicar las alteraciones en la zona del diente afectado (bucal, oclusal o lingual). Las letras o signos explicativos deben ir en el cuadro correspondiente a cada diente.</p>
                                </div>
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
                            @foreach($permanentLower as $i => $tooth)
                                @php
                                    $x = $i < 8 ? (43 + $i * 36) : (341 + ($i - 8) * 36);
                                    $y = 55; $w = 30; $h = 95;
                                    $impType = $measurements[$tooth]['implant_type'] ?? null;
                                    $isAbsent = $measurements[$tooth]['absent'] ?? false;
                                    $toExtract = $measurements[$tooth]['to_extract'] ?? false;
                                    $hasAbscess = $measurements[$tooth]['abscess'] ?? false;
                                    $hasFistula = $measurements[$tooth]['fistula'] ?? false;
                                    $rootCanal = $measurements[$tooth]['root_canal_status'] ?? null;
                                @endphp
                                <g class="tooth-g" wire:key="tooth-{{ $tooth }}" @click="sel = '{{ $tooth }}'">
                                    <rect class="select-ring" x="{{ $x - 3 }}" y="{{ $y - 3 }}" width="36" height="101" rx="6" fill="none" stroke="#3b82f6" stroke-width="1.5" :opacity="sel === '{{ $tooth }}' ? 1 : 0"/>
                                    <image x-show="!(toothData['{{ $tooth }}'] == 3)" href="{{ $toothImgV($tooth) }}" x="{{ $x }}" y="{{ $y }}" width="{{ $w }}" height="{{ $h }}" preserveAspectRatio="xMidYMid meet" style="cursor:pointer;" loading="lazy"/>
                                    <image x-show="toothData['{{ $tooth }}'] == 3" href="{{ $implantImg($tooth, 3, 'vestibular') }}" x="{{ $x }}" y="{{ $y }}" width="{{ $w }}" height="{{ $h }}" preserveAspectRatio="xMidYMid meet" style="cursor:pointer;" loading="lazy"/>

                                    @if($isAbsent)
                                         <line x1="{{ $x + $w/2 }}" y1="{{ $y + 2 }}" x2="{{ $x + $w/2 }}" y2="{{ $y + $h - 2 }}" stroke="#3b82f6" stroke-width="3" stroke-linecap="round"/>
                                    @endif

                                    @if($toExtract)
                                         <line x1="{{ $x + 4 }}" y1="{{ $y + 4 }}" x2="{{ $x + $w - 4 }}" y2="{{ $y + $h - 4 }}" stroke="#dc2626" stroke-width="3" stroke-linecap="round"/>
                                         <line x1="{{ $x + $w - 4 }}" y1="{{ $y + 4 }}" x2="{{ $x + 4 }}" y2="{{ $y + $h - 4 }}" stroke="#dc2626" stroke-width="3" stroke-linecap="round"/>
                                    @endif

                                    @if($rootCanal === 'por_realizar')
                                        <line x1="{{ $x + $w/2 }}" y1="{{ $y + $h/2 }}" x2="{{ $x + $w/2 }}" y2="{{ $y + $h - 2 }}" stroke="#dc2626" stroke-width="3" stroke-linecap="round"/>
                                    @elseif($rootCanal === 'realizado')
                                        <line x1="{{ $x + $w/2 }}" y1="{{ $y + $h/2 }}" x2="{{ $x + $w/2 }}" y2="{{ $y + $h - 2 }}" stroke="#3b82f6" stroke-width="3" stroke-linecap="round"/>
                                    @elseif($rootCanal === 'en_proceso')
                                        <line x1="{{ $x + $w/2 - 3 }}" y1="{{ $y + $h/2 }}" x2="{{ $x + $w/2 - 3 }}" y2="{{ $y + $h - 2 }}" stroke="#dc2626" stroke-width="2.5" stroke-linecap="round"/>
                                        <line x1="{{ $x + $w/2 + 3 }}" y1="{{ $y + $h/2 }}" x2="{{ $x + $w/2 + 3 }}" y2="{{ $y + $h - 2 }}" stroke="#3b82f6" stroke-width="2.5" stroke-linecap="round"/>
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
                            @for($gy = 60; $gy <= 150; $gy += 10)
                                <line x1="35" y1="{{ $gy }}" x2="615" y2="{{ $gy }}" stroke="#94a3b8" stroke-width="0.5"/>
                            @endfor
                            <path d="{{ $svgPaths['mg_lower_v'] }}" stroke="#ef4444" stroke-width="2.5" fill="none" stroke-linejoin="round" stroke-linecap="round"/>
                            <path d="{{ $svgPaths['ps_lower_v'] }}" stroke="#3b82f6" stroke-width="2" fill="none" stroke-linejoin="round" stroke-linecap="round"/>
                        </svg>
                    </div>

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
                            @foreach($permanentLower as $i => $tooth)
                                @php
                                    $x = $i < 8 ? (43 + $i * 36) : (341 + ($i - 8) * 36);
                                    $y = 55; $w = 30; $h = 95;
                                    $impType = $measurements[$tooth]['implant_type'] ?? null;
                                    $isAbsent = $measurements[$tooth]['absent'] ?? false;
                                    $toExtract = $measurements[$tooth]['to_extract'] ?? false;
                                    $hasAbscess = $measurements[$tooth]['abscess'] ?? false;
                                    $hasFistula = $measurements[$tooth]['fistula'] ?? false;
                                    $rootCanal = $measurements[$tooth]['root_canal_status'] ?? null;
                                @endphp
                                <g class="tooth-g" wire:key="tooth-{{ $tooth }}" @click="sel = '{{ $tooth }}'">
                                    <rect class="select-ring" x="{{ $x - 3 }}" y="{{ $y - 3 }}" width="36" height="101" rx="6" fill="none" stroke="#3b82f6" stroke-width="1.5" :opacity="sel === '{{ $tooth }}' ? 1 : 0"/>
                                    <image x-show="!(toothData['{{ $tooth }}'] == 3)" href="{{ $toothImgL($tooth) }}" x="{{ $x }}" y="{{ $y }}" width="{{ $w }}" height="{{ $h }}" preserveAspectRatio="xMidYMid meet" style="cursor:pointer;" transform="rotate(180, {{ $x + $w/2 }}, {{ $y + $h/2 }})" loading="lazy"/>
                                    <image x-show="toothData['{{ $tooth }}'] == 3" href="{{ $implantImg($tooth, 3, 'palatino') }}" x="{{ $x }}" y="{{ $y }}" width="{{ $w }}" height="{{ $h }}" preserveAspectRatio="xMidYMid meet" style="cursor:pointer;" transform="rotate(180, {{ $x + $w/2 }}, {{ $y + $h/2 }})" loading="lazy"/>

                                    @if($isAbsent)
                                         <line x1="{{ $x + $w/2 }}" y1="{{ $y + 2 }}" x2="{{ $x + $w/2 }}" y2="{{ $y + $h - 2 }}" stroke="#3b82f6" stroke-width="3" stroke-linecap="round"/>
                                    @endif

                                    @if($toExtract)
                                         <line x1="{{ $x + 4 }}" y1="{{ $y + 4 }}" x2="{{ $x + $w - 4 }}" y2="{{ $y + $h - 4 }}" stroke="#dc2626" stroke-width="3" stroke-linecap="round"/>
                                         <line x1="{{ $x + $w - 4 }}" y1="{{ $y + 4 }}" x2="{{ $x + 4 }}" y2="{{ $y + $h - 4 }}" stroke="#dc2626" stroke-width="3" stroke-linecap="round"/>
                                    @endif

                                    @if($rootCanal === 'por_realizar')
                                        <line x1="{{ $x + $w/2 }}" y1="{{ $y + $h/2 }}" x2="{{ $x + $w/2 }}" y2="{{ $y + $h - 2 }}" stroke="#dc2626" stroke-width="3" stroke-linecap="round"/>
                                    @elseif($rootCanal === 'realizado')
                                        <line x1="{{ $x + $w/2 }}" y1="{{ $y + $h/2 }}" x2="{{ $x + $w/2 }}" y2="{{ $y + $h - 2 }}" stroke="#3b82f6" stroke-width="3" stroke-linecap="round"/>
                                    @elseif($rootCanal === 'en_proceso')
                                        <line x1="{{ $x + $w/2 - 3 }}" y1="{{ $y + $h/2 }}" x2="{{ $x + $w/2 - 3 }}" y2="{{ $y + $h - 2 }}" stroke="#dc2626" stroke-width="2.5" stroke-linecap="round"/>
                                        <line x1="{{ $x + $w/2 + 3 }}" y1="{{ $y + $h/2 }}" x2="{{ $x + $w/2 + 3 }}" y2="{{ $y + $h - 2 }}" stroke="#3b82f6" stroke-width="2.5" stroke-linecap="round"/>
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
                            @for($gy = 60; $gy <= 150; $gy += 10)
                                <line x1="35" y1="{{ $gy }}" x2="615" y2="{{ $gy }}" stroke="#94a3b8" stroke-width="0.5"/>
                            @endfor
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
                        Crear Periodontodiagrama
                    </button>
                </div>
            </form>

            {{-- Modal Indicaciones --}}
            <div x-show="indicOpen && indicTooth" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4">
                <div class="fixed inset-0 bg-black/60 backdrop-blur-sm" @click="closeIndic()"></div>
                <div class="relative bg-white dark:bg-gray-800 rounded-lg shadow-xl max-w-md w-full">
                    <div class="flex items-center justify-between p-4 border-b border-gray-200 dark:border-gray-700">
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Indicaciones - Diente <span x-text="indicTooth"></span></h3>
                        <button type="button" @click="closeIndic()" class="text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200 cursor-pointer">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                        </button>
                    </div>
                    <template x-if="indicTooth">
                    <div class="p-4 space-y-4">
                        <div>
                            <h4 class="font-medium text-sm text-gray-700 dark:text-gray-300 mb-2">Exudado</h4>
                            <div class="flex flex-wrap gap-4">
                                <label class="flex items-center gap-2 text-sm text-gray-900 dark:text-white cursor-pointer">
                                    <input type="checkbox" x-model="indicData[indicTooth].s">
                                    S (Seroso)
                                </label>
                                <label class="flex items-center gap-2 text-sm text-gray-900 dark:text-white cursor-pointer">
                                    <input type="checkbox" x-model="indicData[indicTooth].h">
                                    H (Hemorrágico)
                                </label>
                                <label class="flex items-center gap-2 text-sm text-gray-900 dark:text-white cursor-pointer">
                                    <input type="checkbox" x-model="indicData[indicTooth].p">
                                    P (Purulento)
                                </label>
                            </div>
                        </div>
                        <div>
                            <h4 class="font-medium text-sm text-gray-700 dark:text-gray-300 mb-2">Hallazgos</h4>
                            <div class="grid grid-cols-2 gap-2">
                                <label class="flex items-center gap-2 text-sm text-gray-900 dark:text-white cursor-pointer">
                                    <input type="checkbox" x-model="indicData[indicTooth].f">
                                    F (Fractura)
                                </label>
                                <label class="flex items-center gap-2 text-sm text-gray-900 dark:text-white cursor-pointer">
                                    <input type="checkbox" x-model="indicData[indicTooth].ab">
                                    AB (Abrasión)
                                </label>
                                <label class="flex items-center gap-2 text-sm text-gray-900 dark:text-white cursor-pointer">
                                    <input type="checkbox" x-model="indicData[indicTooth].er">
                                    ER (Erosión)
                                </label>
                                <label class="flex items-center gap-2 text-sm text-gray-900 dark:text-white cursor-pointer">
                                    <input type="checkbox" x-model="indicData[indicTooth].at">
                                    AT (Atrición)
                                </label>
                                <label class="flex items-center gap-2 text-sm text-gray-900 dark:text-white cursor-pointer">
                                    <input type="checkbox" x-model="indicData[indicTooth].em">
                                    Empaq (Empaquetamiento)
                                </label>
                            </div>
                        </div>
                    </div>
                    </template>
                    <div class="flex justify-end p-4 border-t border-gray-200 dark:border-gray-700">
                        <button type="button" @click="closeIndic()" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-md transition-colors cursor-pointer">
                            Cerrar
                        </button>
                    </div>
                </div>
            </div>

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
.dark .perio-table td {
    background-color: #1f2937;
}
.dark .perio-table input[type="number"],
.dark .perio-table input[type="text"],
.dark .perio-table select,
.dark .perio-table .triple-input input {
    color: white;
}
.dark .perio-table select option {
    background-color: #374151;
    color: white;
}
.dark .perio-table th {
    background-color: #374151;
}
</style>
