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

$upperVestibularRows = [
    ['type'=>'btn-indic-modal','label'=>'Indic','field'=>'indications'],
    ['type'=>'checkbox','label'=>'F','field'=>'fracture'],
    ['type'=>'select-movility','label'=>'Mov','field'=>'mobility','options'=>[''=>'--','0'=>'0','I'=>'I','II'=>'II','III'=>'III','IV'=>'IV']],
    ['type'=>'select-malpos','label'=>'Malpos','field'=>'malposition','options'=>[''=>'--','infraoclusion'=>'Inf','extrusion'=>'Ext','inclination'=>'Inc','rotation'=>'Rot']],
    ['type'=>'select-furca','label'=>'Furca','field'=>'furca','options'=>[''=>'--','F1'=>'F1','F2'=>'F2','F3'=>'F3']],
    ['type'=>'select-implant','label'=>'Implante','field'=>'implant_type','options'=>[3=>'Gris',4=>'Azul']],
    ['type'=>'select-conducto','label'=>'Conducto','field'=>'root_canal_status','options'=>[''=>'--','por_realizar'=>'P','realizado'=>'R','en_proceso'=>'E']],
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
    ['type'=>'btn-indic-modal','label'=>'Indic','field'=>'indications'],
];

$lowerVestibularRows = [
    ['type'=>'btn-indic-modal','label'=>'Indic','field'=>'indications'],
    ['type'=>'checkbox','label'=>'F','field'=>'fracture'],
    ['type'=>'select-movility','label'=>'Mov','field'=>'mobility','options'=>[''=>'--','0'=>'0','I'=>'I','II'=>'II','III'=>'III','IV'=>'IV']],
    ['type'=>'select-malpos','label'=>'Malpos','field'=>'malposition','options'=>[''=>'--','infraoclusion'=>'Inf','extrusion'=>'Ext','inclination'=>'Inc','rotation'=>'Rot']],
    ['type'=>'select-furca','label'=>'Furca','field'=>'furca','options'=>[''=>'--','F1'=>'F1','F2'=>'F2','F3'=>'F3']],
    ['type'=>'select-implant','label'=>'Implante','field'=>'implant_type','options'=>[3=>'Gris',4=>'Azul']],
    ['type'=>'select-conducto','label'=>'Conducto','field'=>'root_canal_status','options'=>[''=>'--','por_realizar'=>'P','realizado'=>'R','en_proceso'=>'E']],
    ['type'=>'checkbox','label'=>'Pernos','field'=>'intraradicular_post'],
    ['type'=>'triple-number','label'=>'EA','field'=>'ea','readonly'=>false],
    ['type'=>'triple-number','label'=>'NIC','field'=>'nic','readonly'=>true],
    ['type'=>'triple-number','label'=>'MG (+/−)','field'=>'mg','readonly'=>false,'title'=>'(+) Recesión | (−) Agrandamiento'],
    ['type'=>'triple-number','label'=>'PS','field'=>'ps','readonly'=>false],
    ['type'=>'select-seibert','label'=>'Seibert','field'=>'seibert_class','options'=>[''=>'','SI'=>'SI','SII'=>'SII','SIII'=>'SIII']],
    ['type'=>'checkboxes-excluyentes','label'=>'','fields'=>['absent'=>'Ausente','to_extract'=>'Extraer']],
];

$lingualRows = [
    ['type'=>'btn-indic-modal','label'=>'Indic','field'=>'indications'],
    ['type'=>'triple-number','label'=>'NIC','field'=>'nic','readonly'=>true],
    ['type'=>'triple-number','label'=>'MG (+/−)','field'=>'mg','readonly'=>false,'title'=>'(+) Recesión | (−) Agrandamiento'],
    ['type'=>'triple-number','label'=>'PS','field'=>'ps','readonly'=>false],
];

$impLabels = [3 => 'Gris', 4 => 'Azul'];
$rcaLabels = ['por_realizar' => 'P', 'realizado' => 'R', 'en_proceso' => 'E'];
$indicDisplayData = collect($enrichedMeasurements)->map(fn($m) => [
    's' => $m['indications_s'] ?? false,
    'h' => $m['indications_h'] ?? false,
    'p' => $m['indications_p'] ?? false,
    'ab' => $m['abrasion'] ?? false,
    'er' => $m['erosion'] ?? false,
    'at' => $m['attrition'] ?? false,
    'em' => $m['food_impaction'] ?? false,
])->toArray();
@endphp

<div>
    <div class="py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center mb-6">
                <h1 class="text-2xl font-semibold text-gray-900 dark:text-white">Ver Periodontograma Digital</h1>
                <a href="{{ route('periodontograms.index') }}" class="px-4 py-2 bg-gray-600 text-white rounded-md hover:bg-gray-700 transition-colors">Atrás</a>
            </div>

            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6 mb-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <span class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Historia PD</span>
                        <span class="block px-4 py-2 text-gray-900 dark:text-white">{{ $periodontogram->pd_history ?: '-' }}</span>
                    </div>
                    <div>
                        <span class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Cédula del Paciente</span>
                        <span class="block px-4 py-2 text-gray-900 dark:text-white">{{ $periodontogram->patient->dni ?? '-' }} - {{ $periodontogram->patient->first_name ?? '' }} {{ $periodontogram->patient->last_name ?? '' }}</span>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-4">
                    <div>
                        <span class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Cédula del Estudiante</span>
                        <span class="block px-4 py-2 text-gray-900 dark:text-white">
                            @if($periodontogram->student)
                                {{ $periodontogram->student->dni }} - {{ $periodontogram->student->name }} {{ $periodontogram->student->last_name }}
                            @else
                                -
                            @endif
                        </span>
                    </div>
                    <div>
                        <span class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Profesor Evaluador</span>
                        <span class="block px-4 py-2 text-gray-900 dark:text-white">
                            @if($periodontogram->teacher)
                                {{ $periodontogram->teacher->name }} {{ $periodontogram->teacher->last_name }}
                            @else
                                -
                            @endif
                        </span>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-4">
                    <div>
                        <span class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Clasificación Seibert</span>
                        <span class="block px-4 py-2 text-gray-900 dark:text-white">{{ $periodontogram->classification_seibert ?: '-' }}</span>
                    </div>
                    <div>
                        <span class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Biotipo Gingival</span>
                        <span class="block px-4 py-2 text-gray-900 dark:text-white">{{ $periodontogram->biotype_gingival ?: '-' }}</span>
                    </div>
                </div>
            </div>

            {{-- ============================================================= --}}
            {{-- SECTION 1: ARCADA SUPERIOR (ambas caras)                    --}}
            {{-- ============================================================= --}}
            <div class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg p-6 mb-6">
                <h2 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Arcada Superior</h2>

                {{-- TABLA VESTIBULAR SUPERIOR --}}
                <h3 class="text-md font-semibold text-gray-800 dark:text-gray-200 mb-2">Arcada Superior - Vista Vestibular</h3>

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
                                        @php
                                            $ctx = $enrichedMeasurements[$tooth] ?? [];
                                            $rowType = $row['type'];
                                        @endphp
                                        <td>
                                            @if($rowType === 'checkboxes-excluyentes')
                                                <div class="flex gap-1 justify-center">
                                                    <span>A {{ $ctx['absent'] ? 'Sí' : '-' }}</span>
                                                    <span>E {{ ($ctx['to_extract'] ?? false) ? 'Sí' : '-' }}</span>
                                                </div>
                                            @elseif($rowType === 'select-implant')
                                                @php $impVal = $ctx[$row['field']] ?? null; @endphp
                                                <span>{{ $impLabels[$impVal] ?? '-' }}</span>
                                            @elseif($rowType === 'select-conducto')
                                                @php $rcaVal = $ctx[$row['field']] ?? null; @endphp
                                                <span>{{ $rcaLabels[$rcaVal] ?? '-' }}</span>
                                            @elseif($rowType === 'checkbox')
                                                <span>{{ ($ctx[$row['field']] ?? false) ? 'Sí' : '-' }}</span>
                                            @elseif($rowType === 'btn-indic-modal')
                                                @php
                                                    $p = [];
                                                    if ($ctx['indications_s'] ?? false) $p[] = 's';
                                                    if ($ctx['indications_h'] ?? false) $p[] = 'h';
                                                    if ($ctx['indications_p'] ?? false) $p[] = 'p';
                                                    $is = $p ? implode(',', $p) : '';
                                                    $ex = [];
                                                    if ($ctx['abrasion'] ?? false) $ex[] = 'AB';
                                                    if ($ctx['erosion'] ?? false) $ex[] = 'ER';
                                                    if ($ctx['attrition'] ?? false) $ex[] = 'AT';
                                                    if ($ctx['food_impaction'] ?? false) $ex[] = 'E';
                                                    $s = trim("$is " . implode(' ', $ex));
                                                @endphp
                                                <button type="button" @click="showIndic = true; selectedToothShow = '{{ $tooth }}'"
                                                        class="text-xs bg-blue-100 dark:bg-blue-900 px-1.5 py-0.5 rounded">
                                                    {{ $s ?: '...' }}
                                                </button>
                                            @elseif(in_array($rowType, ['select-movility','select-malpos','select-furca','select-seibert']))
                                                <span>{{ ($ctx[$row['field']] ?? null) ?: '-' }}</span>
                                            @elseif($rowType === 'triple-number')
                                                <div class="triple-input-ro">
                                                    <span>{{ ($ctx['vestibular']['mesial'][$row['field']] ?? null) !== null && ($ctx['vestibular']['mesial'][$row['field']] ?? null) !== '' ? $ctx['vestibular']['mesial'][$row['field']] : '-' }}</span>
                                                    <span>{{ ($ctx['vestibular']['central'][$row['field']] ?? null) !== null && ($ctx['vestibular']['central'][$row['field']] ?? null) !== '' ? $ctx['vestibular']['central'][$row['field']] : '-' }}</span>
                                                    <span>{{ ($ctx['vestibular']['distal'][$row['field']] ?? null) !== null && ($ctx['vestibular']['distal'][$row['field']] ?? null) !== '' ? $ctx['vestibular']['distal'][$row['field']] : '-' }}</span>
                                                </div>
                                            @endif
                                        </td>
                                    @endif
                                @endforeach
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                {{-- SVG ARCADA SUPERIOR VESTIBULAR --}}
                <div class="overflow-x-auto pb-2">
                    <svg viewBox="0 0 650 200" class="block mx-auto" xmlns="http://www.w3.org/2000/svg" style="width: 85%;">
                        <defs>
                            <style>
                                .tooth-g { }
                                .quadrant-label { font-size: 10px; font-weight: 700; letter-spacing: 0.5px; }

                            </style>
                        </defs>

                        <rect x="0" y="0" width="650" height="200" rx="8" fill="#f8fafc" stroke="#e2e8f0" stroke-width="1"/>
                        <line x1="333" y1="55" x2="333" y2="185" stroke="#cbd5e1" stroke-width="1" stroke-dasharray="4,4"/>
                        @foreach($permanentUpper as $i => $tooth)
                            @php
                                $x = $i < 8 ? (43 + $i * 36) : (341 + ($i - 8) * 36);
                                $y = 55; $w = 30; $h = 95;
                                $impType = $enrichedMeasurements[$tooth]['implant_type'] ?? null;
                                $isAbsent = $enrichedMeasurements[$tooth]['absent'] ?? false;
                                $toExtract = $enrichedMeasurements[$tooth]['to_extract'] ?? false;
                                $hasAbscess = $enrichedMeasurements[$tooth]['abscess'] ?? false;
                                $hasFistula = $enrichedMeasurements[$tooth]['fistula'] ?? false;
                                $rootCanal = $enrichedMeasurements[$tooth]['root_canal_status'] ?? null;
                                $impPathV = $enrichedMeasurements[$tooth]['implant_path_v'] ?? null;
                            @endphp
                            <g class="tooth-g">
                                @php $imgSrc = $impPathV ?: $toothImgV($tooth); @endphp
                                <image href="{{ $imgSrc }}" x="{{ $x }}" y="{{ $y }}" width="{{ $w }}" height="{{ $h }}" preserveAspectRatio="xMidYMid meet"/>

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
                        @if($svgPaths['mg_upper_v'])
                            <path d="{{ $svgPaths['mg_upper_v'] }}" stroke="#ef4444" stroke-width="2.5" fill="none" stroke-linejoin="round" stroke-linecap="round"/>
                        @endif
                        @if($svgPaths['ps_upper_v'])
                            <path d="{{ $svgPaths['ps_upper_v'] }}" stroke="#3b82f6" stroke-width="2" fill="none" stroke-linejoin="round" stroke-linecap="round"/>
                        @endif
                    </svg>
                </div>

                {{-- SVG ARCADA SUPERIOR PALATINO --}}
                <div class="overflow-x-auto pb-2">
                    <svg viewBox="0 0 650 200" class="block mx-auto" xmlns="http://www.w3.org/2000/svg" style="width: 85%;">
                        <defs>
                            <style>
                                .tooth-g { }
                                .quadrant-label { font-size: 10px; font-weight: 700; letter-spacing: 0.5px; }

                            </style>
                        </defs>

                        <rect x="0" y="0" width="650" height="200" rx="8" fill="#f8fafc" stroke="#e2e8f0" stroke-width="1"/>
                        <line x1="333" y1="55" x2="333" y2="185" stroke="#cbd5e1" stroke-width="1" stroke-dasharray="4,4"/>
                        @foreach($permanentUpper as $i => $tooth)
                            @php
                                $x = $i < 8 ? (43 + $i * 36) : (341 + ($i - 8) * 36);
                                $y = 55; $w = 30; $h = 95;
                                $impType = $enrichedMeasurements[$tooth]['implant_type'] ?? null;
                                $isAbsent = $enrichedMeasurements[$tooth]['absent'] ?? false;
                                $toExtract = $enrichedMeasurements[$tooth]['to_extract'] ?? false;
                                $hasAbscess = $enrichedMeasurements[$tooth]['abscess'] ?? false;
                                $hasFistula = $enrichedMeasurements[$tooth]['fistula'] ?? false;
                                $rootCanal = $enrichedMeasurements[$tooth]['root_canal_status'] ?? null;
                                $impPathL = $enrichedMeasurements[$tooth]['implant_path_l'] ?? null;
                            @endphp
                            <g class="tooth-g">
                                @php $imgSrc = $impPathL ?: $toothImgL($tooth); @endphp
                                <image href="{{ $imgSrc }}" x="{{ $x }}" y="{{ $y }}" width="{{ $w }}" height="{{ $h }}" preserveAspectRatio="xMidYMid meet"/>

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
                        @if($svgPaths['mg_upper_p'])
                            <path d="{{ $svgPaths['mg_upper_p'] }}" stroke="#ef4444" stroke-width="2.5" fill="none" stroke-linejoin="round" stroke-linecap="round"/>
                        @endif
                        @if($svgPaths['ps_upper_p'])
                            <path d="{{ $svgPaths['ps_upper_p'] }}" stroke="#3b82f6" stroke-width="2" fill="none" stroke-linejoin="round" stroke-linecap="round"/>
                        @endif
                    </svg>
                </div>

                {{-- TABLA PALATINO SUPERIOR --}}
                <h3 class="text-md font-semibold text-gray-800 dark:text-gray-200 mb-2 mt-6">Arcada Superior - Vista Palatino (Tabla de Datos)</h3>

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
                                        @php
                                            $ctx = $enrichedMeasurements[$tooth] ?? [];
                                            $rowType = $row['type'];
                                        @endphp
                                        <td>
                                            @if($rowType === 'btn-indic-modal')
                                                @php
                                                    $p = [];
                                                    if ($ctx['indications_s'] ?? false) $p[] = 's';
                                                    if ($ctx['indications_h'] ?? false) $p[] = 'h';
                                                    if ($ctx['indications_p'] ?? false) $p[] = 'p';
                                                    $is = $p ? implode(',', $p) : '';
                                                    $ex = [];
                                                    if ($ctx['abrasion'] ?? false) $ex[] = 'AB';
                                                    if ($ctx['erosion'] ?? false) $ex[] = 'ER';
                                                    if ($ctx['attrition'] ?? false) $ex[] = 'AT';
                                                    if ($ctx['food_impaction'] ?? false) $ex[] = 'E';
                                                    $s = trim("$is " . implode(' ', $ex));
                                                @endphp
                                                <button type="button" @click="showIndic = true; selectedToothShow = '{{ $tooth }}'"
                                                        class="text-xs bg-blue-100 dark:bg-blue-900 px-1.5 py-0.5 rounded">
                                                    {{ $s ?: '...' }}
                                                </button>
                                            @elseif($rowType === 'triple-number')
                                                <div class="triple-input-ro">
                                                    <span>{{ ($ctx['palatino']['mesial'][$row['field']] ?? null) !== null && ($ctx['palatino']['mesial'][$row['field']] ?? null) !== '' ? $ctx['palatino']['mesial'][$row['field']] : '-' }}</span>
                                                    <span>{{ ($ctx['palatino']['central'][$row['field']] ?? null) !== null && ($ctx['palatino']['central'][$row['field']] ?? null) !== '' ? $ctx['palatino']['central'][$row['field']] : '-' }}</span>
                                                    <span>{{ ($ctx['palatino']['distal'][$row['field']] ?? null) !== null && ($ctx['palatino']['distal'][$row['field']] ?? null) !== '' ? $ctx['palatino']['distal'][$row['field']] : '-' }}</span>
                                                </div>
                                            @endif
                                        </td>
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
            <div class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg p-6 mb-6">
                <h2 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Arcada Inferior</h2>

                {{-- TABLA VESTIBULAR INFERIOR --}}
                <h3 class="text-md font-semibold text-gray-800 dark:text-gray-200 mb-2">Arcada Inferior - Vista Vestibular</h3>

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
                                        @php
                                            $ctx = $enrichedMeasurements[$tooth] ?? [];
                                            $rowType = $row['type'];
                                        @endphp
                                        <td>
                                            @if($rowType === 'checkboxes-excluyentes')
                                                <div class="flex gap-1 justify-center">
                                                    <span>A {{ $ctx['absent'] ? 'Sí' : '-' }}</span>
                                                    <span>E {{ ($ctx['to_extract'] ?? false) ? 'Sí' : '-' }}</span>
                                                </div>
                                            @elseif($rowType === 'select-implant')
                                                @php $impVal = $ctx[$row['field']] ?? null; @endphp
                                                <span>{{ $impLabels[$impVal] ?? '-' }}</span>
                                            @elseif($rowType === 'select-conducto')
                                                @php $rcaVal = $ctx[$row['field']] ?? null; @endphp
                                                <span>{{ $rcaLabels[$rcaVal] ?? '-' }}</span>
                                            @elseif($rowType === 'checkbox')
                                                <span>{{ ($ctx[$row['field']] ?? false) ? 'Sí' : '-' }}</span>
                                            @elseif($rowType === 'btn-indic-modal')
                                                @php
                                                    $p = [];
                                                    if ($ctx['indications_s'] ?? false) $p[] = 's';
                                                    if ($ctx['indications_h'] ?? false) $p[] = 'h';
                                                    if ($ctx['indications_p'] ?? false) $p[] = 'p';
                                                    $is = $p ? implode(',', $p) : '';
                                                    $ex = [];
                                                    if ($ctx['abrasion'] ?? false) $ex[] = 'AB';
                                                    if ($ctx['erosion'] ?? false) $ex[] = 'ER';
                                                    if ($ctx['attrition'] ?? false) $ex[] = 'AT';
                                                    if ($ctx['food_impaction'] ?? false) $ex[] = 'E';
                                                    $s = trim("$is " . implode(' ', $ex));
                                                @endphp
                                                <button type="button" @click="showIndic = true; selectedToothShow = '{{ $tooth }}'"
                                                        class="text-xs bg-blue-100 dark:bg-blue-900 px-1.5 py-0.5 rounded">
                                                    {{ $s ?: '...' }}
                                                </button>
                                            @elseif(in_array($rowType, ['select-movility','select-malpos','select-furca','select-seibert']))
                                                <span>{{ ($ctx[$row['field']] ?? null) ?: '-' }}</span>
                                            @elseif($rowType === 'triple-number')
                                                <div class="triple-input-ro">
                                                    <span>{{ ($ctx['vestibular']['mesial'][$row['field']] ?? null) !== null && ($ctx['vestibular']['mesial'][$row['field']] ?? null) !== '' ? $ctx['vestibular']['mesial'][$row['field']] : '-' }}</span>
                                                    <span>{{ ($ctx['vestibular']['central'][$row['field']] ?? null) !== null && ($ctx['vestibular']['central'][$row['field']] ?? null) !== '' ? $ctx['vestibular']['central'][$row['field']] : '-' }}</span>
                                                    <span>{{ ($ctx['vestibular']['distal'][$row['field']] ?? null) !== null && ($ctx['vestibular']['distal'][$row['field']] ?? null) !== '' ? $ctx['vestibular']['distal'][$row['field']] : '-' }}</span>
                                                </div>
                                            @endif
                                        </td>
                                    @endif
                                @endforeach
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                {{-- SVG ARCADA INFERIOR VESTIBULAR --}}
                <div class="overflow-x-auto pb-2">
                    <svg viewBox="0 0 650 200" class="block mx-auto" xmlns="http://www.w3.org/2000/svg" style="width: 85%;">
                        <defs>
                            <style>
                                .tooth-g { }
                                .quadrant-label { font-size: 10px; font-weight: 700; letter-spacing: 0.5px; }

                            </style>
                        </defs>

                        <rect x="0" y="0" width="650" height="200" rx="8" fill="#f8fafc" stroke="#e2e8f0" stroke-width="1"/>
                        <line x1="333" y1="55" x2="333" y2="185" stroke="#cbd5e1" stroke-width="1" stroke-dasharray="4,4"/>
                        @foreach($permanentLower as $i => $tooth)
                            @php
                                $x = $i < 8 ? (43 + $i * 36) : (341 + ($i - 8) * 36);
                                $y = 55; $w = 30; $h = 95;
                                $impType = $enrichedMeasurements[$tooth]['implant_type'] ?? null;
                                $isAbsent = $enrichedMeasurements[$tooth]['absent'] ?? false;
                                $toExtract = $enrichedMeasurements[$tooth]['to_extract'] ?? false;
                                $hasAbscess = $enrichedMeasurements[$tooth]['abscess'] ?? false;
                                $hasFistula = $enrichedMeasurements[$tooth]['fistula'] ?? false;
                                $rootCanal = $enrichedMeasurements[$tooth]['root_canal_status'] ?? null;
                                $impPathV = $enrichedMeasurements[$tooth]['implant_path_v'] ?? null;
                            @endphp
                            <g class="tooth-g">
                                @php $imgSrc = $impPathV ?: $toothImgV($tooth); @endphp
                                <image href="{{ $imgSrc }}" x="{{ $x }}" y="{{ $y }}" width="{{ $w }}" height="{{ $h }}" preserveAspectRatio="xMidYMid meet"/>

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
                        @if($svgPaths['mg_lower_v'])
                            <path d="{{ $svgPaths['mg_lower_v'] }}" stroke="#ef4444" stroke-width="2.5" fill="none" stroke-linejoin="round" stroke-linecap="round"/>
                        @endif
                        @if($svgPaths['ps_lower_v'])
                            <path d="{{ $svgPaths['ps_lower_v'] }}" stroke="#3b82f6" stroke-width="2" fill="none" stroke-linejoin="round" stroke-linecap="round"/>
                        @endif
                    </svg>
                </div>

                {{-- SVG ARCADA INFERIOR LINGUAL --}}
                <h3 class="text-md font-semibold text-gray-800 dark:text-gray-200 mb-2 mt-6">Arcada Inferior - Vista Lingual</h3>

                <div class="overflow-x-auto pb-2">
                    <svg viewBox="0 0 650 200" class="block mx-auto" xmlns="http://www.w3.org/2000/svg" style="width: 85%;">
                        <defs>
                            <style>
                                .tooth-g { }
                                .quadrant-label { font-size: 10px; font-weight: 700; letter-spacing: 0.5px; }

                            </style>
                        </defs>

                        <rect x="0" y="0" width="650" height="200" rx="8" fill="#f8fafc" stroke="#e2e8f0" stroke-width="1"/>
                        <line x1="333" y1="55" x2="333" y2="185" stroke="#cbd5e1" stroke-width="1" stroke-dasharray="4,4"/>
                        @foreach($permanentLower as $i => $tooth)
                            @php
                                $x = $i < 8 ? (43 + $i * 36) : (341 + ($i - 8) * 36);
                                $y = 55; $w = 30; $h = 95;
                                $impType = $enrichedMeasurements[$tooth]['implant_type'] ?? null;
                                $isAbsent = $enrichedMeasurements[$tooth]['absent'] ?? false;
                                $toExtract = $enrichedMeasurements[$tooth]['to_extract'] ?? false;
                                $hasAbscess = $enrichedMeasurements[$tooth]['abscess'] ?? false;
                                $hasFistula = $enrichedMeasurements[$tooth]['fistula'] ?? false;
                                $rootCanal = $enrichedMeasurements[$tooth]['root_canal_status'] ?? null;
                                $impPathL = $enrichedMeasurements[$tooth]['implant_path_l'] ?? null;
                            @endphp
                            <g class="tooth-g">
                                @php $imgSrc = $impPathL ?: $toothImgL($tooth); @endphp
                                <image href="{{ $imgSrc }}" x="{{ $x }}" y="{{ $y }}" width="{{ $w }}" height="{{ $h }}" preserveAspectRatio="xMidYMid meet" transform="rotate(180, {{ $x + $w/2 }}, {{ $y + $h/2 }})"/>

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
                        @if($svgPaths['mg_lower_l'])
                            <path d="{{ $svgPaths['mg_lower_l'] }}" stroke="#ef4444" stroke-width="2.5" fill="none" stroke-linejoin="round" stroke-linecap="round"/>
                        @endif
                        @if($svgPaths['ps_lower_l'])
                            <path d="{{ $svgPaths['ps_lower_l'] }}" stroke="#3b82f6" stroke-width="2" fill="none" stroke-linejoin="round" stroke-linecap="round"/>
                        @endif
                    </svg>
                </div>

                {{-- TABLA LINGUAL INFERIOR --}}
                <h3 class="text-md font-semibold text-gray-800 dark:text-gray-200 mb-2 mt-6">Arcada Inferior - Vista Lingual (Tabla de Datos)</h3>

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
                                        @php
                                            $ctx = $enrichedMeasurements[$tooth] ?? [];
                                            $rowType = $row['type'];
                                        @endphp
                                        <td>
                                            @if($rowType === 'btn-indic-modal')
                                                @php
                                                    $p = [];
                                                    if ($ctx['indications_s'] ?? false) $p[] = 's';
                                                    if ($ctx['indications_h'] ?? false) $p[] = 'h';
                                                    if ($ctx['indications_p'] ?? false) $p[] = 'p';
                                                    $is = $p ? implode(',', $p) : '';
                                                    $ex = [];
                                                    if ($ctx['abrasion'] ?? false) $ex[] = 'AB';
                                                    if ($ctx['erosion'] ?? false) $ex[] = 'ER';
                                                    if ($ctx['attrition'] ?? false) $ex[] = 'AT';
                                                    if ($ctx['food_impaction'] ?? false) $ex[] = 'E';
                                                    $s = trim("$is " . implode(' ', $ex));
                                                @endphp
                                                <button type="button" @click="showIndic = true; selectedToothShow = '{{ $tooth }}'"
                                                        class="text-xs bg-blue-100 dark:bg-blue-900 px-1.5 py-0.5 rounded">
                                                    {{ $s ?: '...' }}
                                                </button>
                                            @elseif($rowType === 'triple-number')
                                                <div class="triple-input-ro">
                                                    <span>{{ ($ctx['palatino']['mesial'][$row['field']] ?? null) !== null && ($ctx['palatino']['mesial'][$row['field']] ?? null) !== '' ? $ctx['palatino']['mesial'][$row['field']] : '-' }}</span>
                                                    <span>{{ ($ctx['palatino']['central'][$row['field']] ?? null) !== null && ($ctx['palatino']['central'][$row['field']] ?? null) !== '' ? $ctx['palatino']['central'][$row['field']] : '-' }}</span>
                                                    <span>{{ ($ctx['palatino']['distal'][$row['field']] ?? null) !== null && ($ctx['palatino']['distal'][$row['field']] ?? null) !== '' ? $ctx['palatino']['distal'][$row['field']] : '-' }}</span>
                                                </div>
                                            @endif
                                        </td>
                                    @endif
                                @endforeach
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- INDIC MODAL --}}
            <div x-cloak x-show="showIndic" class="fixed inset-0 z-50 flex items-center justify-center bg-black/50"
                 @click.self="showIndic = false" x-effect="console.log('showIndic changed:', showIndic)">
                <div class="bg-white dark:bg-gray-800 rounded-lg shadow-xl p-6 w-full max-w-md">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-lg font-semibold">
                            Indicaciones - Diente <span x-text="selectedToothShow"></span>
                        </h3>
                        <button type="button" @click="showIndic = false" class="text-gray-400 hover:text-gray-600 text-xl leading-none">&times;</button>
                    </div>
                    <template x-if="selectedToothShow && indicData[selectedToothShow]">
                        <div>
                            <p class="text-sm font-medium text-gray-500 dark:text-gray-400 mb-2">Exudado</p>
                            <div class="flex gap-4 mb-4">
                                <span class="text-sm">S: <strong x-text="indicData[selectedToothShow].s ? 'Sí' : '-'"></strong></span>
                                <span class="text-sm">H: <strong x-text="indicData[selectedToothShow].h ? 'Sí' : '-'"></strong></span>
                                <span class="text-sm">P: <strong x-text="indicData[selectedToothShow].p ? 'Sí' : '-'"></strong></span>
                            </div>
                            <p class="text-sm font-medium text-gray-500 dark:text-gray-400 mb-2">Hallazgos</p>
                            <div class="flex gap-4">
                                <span class="text-sm">AB: <strong x-text="indicData[selectedToothShow].ab ? 'Sí' : '-'"></strong></span>
                                <span class="text-sm">ER: <strong x-text="indicData[selectedToothShow].er ? 'Sí' : '-'"></strong></span>
                                <span class="text-sm">AT: <strong x-text="indicData[selectedToothShow].at ? 'Sí' : '-'"></strong></span>
                                <span class="text-sm">Empaq: <strong x-text="indicData[selectedToothShow].em ? 'Sí' : '-'"></strong></span>
                            </div>
                        </div>
                    </template>
                    <template x-if="!selectedToothShow || !indicData[selectedToothShow]">
                        <p class="text-sm text-gray-400">No hay datos para este diente.</p>
                    </template>
                </div>
            </div>
            </div> {{-- close x-data indic wrapper --}}

            {{-- FOOTER PROMEDIOS --}}
            <div class="bg-gray-100 dark:bg-gray-700 p-4 rounded-lg flex flex-wrap justify-center gap-8 text-sm font-medium mb-6">
                <span>Profundidad media de sondaje: <span>{{ $averages['avg_ps'] }}</span> mm</span>
                <span>Nivel medio de inserción: <span>{{ $averages['avg_nic'] }}</span> mm</span>
            </div>

            {{-- OBSERVACIONES --}}
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6 mb-6">
                <span class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Observaciones</span>
                <span class="block px-4 py-2 text-gray-900 dark:text-white">{{ $periodontogram->observations ?: '-' }}</span>
            </div>

            <div class="flex justify-end">
                <a href="{{ route('periodontograms.index') }}" class="px-6 py-2 bg-gray-600 text-white rounded-md hover:bg-gray-700 transition-colors focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2">
                    Volver
                </a>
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
.perio-table .triple-input-ro {
    display: flex;
    gap: 0;
    justify-content: center;
    align-items: center;
}
.perio-table .triple-input-ro span {
    width: 30%;
    min-width: 20px;
    text-align: center;
    font-size: 11px;
    padding: 0;
    color: inherit;
}
.dark .perio-table th:first-child, .dark .perio-table td:first-child {
    background-color: #374151;
}
.dark .perio-table th {
    background-color: #374151;
}
.dark .perio-table td {
    background-color: #1f2937;
}
.dark .perio-table input[type="number"],
.dark .perio-table input[type="text"],
.dark .perio-table select,
.dark .perio-table .triple-input-ro span {
    color: white;
}
.dark .perio-table select option {
    background-color: #374151;
    color: white;
}
</style>
