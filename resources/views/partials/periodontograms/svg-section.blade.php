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

        <text x="184" y="55" text-anchor="middle" class="quadrant-label" fill="{{ $q1Color }}">{{ $q1Label }}</text>
        <text x="482" y="55" text-anchor="middle" class="quadrant-label" fill="{{ $q2Color }}">{{ $q2Label }}</text>

        @foreach($teeth as $i => $tooth)
            @include('partials.periodontograms.tooth-svg', [
                'i' => $i,
                'tooth' => $tooth,
                'measurements' => $measurements,
                'imgFn' => $imgFn,
                'implantImg' => $implantImg,
            ])
        @endforeach

        @if($svgPaths[$mgKey] ?? '')
            <path d="{{ $svgPaths[$mgKey] }}" stroke="#ef4444" stroke-width="2.5" fill="none" stroke-linejoin="round" stroke-linecap="round"/>
        @endif
        @if($svgPaths[$psKey] ?? '')
            <path d="{{ $svgPaths[$psKey] }}" stroke="#3b82f6" stroke-width="2" fill="none" stroke-linejoin="round" stroke-linecap="round"/>
        @endif
    </svg>
</div>
