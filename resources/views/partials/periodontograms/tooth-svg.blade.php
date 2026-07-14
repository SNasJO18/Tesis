@php
    $x = $i < 8 ? (43 + $i * 36) : (341 + ($i - 8) * 36);
    $y = 55; $w = 30; $h = 95;
    $impType = $measurements[$tooth]['implant_type'] ?? null;
    $isAbsent = $measurements[$tooth]['absent'] ?? false;
    $toExtract = $measurements[$tooth]['to_extract'] ?? false;
    $hasAbscess = $measurements[$tooth]['abscess'] ?? false;
    $hasFistula = $measurements[$tooth]['fistula'] ?? false;
    $rootCanal = $measurements[$tooth]['root_canal_status'] ?? null;
    $impPath = $impType ? $implantImg($tooth, $impType) : null;
@endphp
<g class="tooth-g" wire:key="tooth-{{ $tooth }}" @click="sel = '{{ $tooth }}'">
    <rect class="select-ring" x="{{ $x - 3 }}" y="{{ $y - 3 }}" width="36" height="101" rx="6" fill="none" stroke="#3b82f6" stroke-width="1.5" :opacity="sel === '{{ $tooth }}' ? 1 : 0"/>
    <image href="{{ $imgFn($tooth) }}" x="{{ $x }}" y="{{ $y }}" width="{{ $w }}" height="{{ $h }}" preserveAspectRatio="xMidYMid meet" style="cursor:pointer;" loading="lazy"/>

    @if($impPath)
        <image href="{{ $impPath }}" x="{{ $x }}" y="{{ $y }}" width="{{ $w }}" height="{{ $h }}" preserveAspectRatio="xMidYMid meet" transform="rotate(180, {{ $x + $w/2 }}, {{ $y + $h/2 }})" loading="lazy"/>
    @endif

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
