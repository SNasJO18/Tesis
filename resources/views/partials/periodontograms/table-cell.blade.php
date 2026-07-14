@if($row['type'] === 'checkboxes-excluyentes')
    <div class="flex gap-1 justify-center">
        <input type="checkbox" wire:model.live="measurements.{{ $tooth }}.absent"> A
        <input type="checkbox" wire:model.live="measurements.{{ $tooth }}.to_extract"> E
    </div>
@elseif($row['type'] === 'select-implant')
    <select wire:model="measurements.{{ $tooth }}.{{ $row['field'] }}"
            @change="toothData['{{ $tooth }}'] = $event.target.value"
            class="dark:bg-gray-800 dark:text-white dark:border-gray-600">
        <option value="">--</option>
        <option value="3">Gris</option>
        <option value="4">Azul</option>
    </select>
@elseif($row['type'] === 'select-conducto')
    <select wire:model="measurements.{{ $tooth }}.{{ $row['field'] }}"
            class="dark:bg-gray-800 dark:text-white dark:border-gray-600">
        <option value="">--</option>
        <option value="por_realizar">P</option>
        <option value="realizado">R</option>
        <option value="en_proceso">E</option>
    </select>
@elseif($row['type'] === 'checkbox')
    <input type="checkbox" wire:model="measurements.{{ $tooth }}.{{ $row['field'] }}">
@elseif($row['type'] === 'btn-indic-modal')
    @php
        $m = $measurements[$tooth] ?? [];
        $parts = [];
        if ($m['indications_s'] ?? false) $parts[] = 's';
        if ($m['indications_h'] ?? false) $parts[] = 'h';
        if ($m['indications_p'] ?? false) $parts[] = 'p';
        $indicStr = $parts ? implode(',', $parts) : '';
        $extra = [];
        if ($m['fracture'] ?? false) $extra[] = 'F';
        if ($m['abrasion'] ?? false) $extra[] = 'AB';
        if ($m['erosion'] ?? false) $extra[] = 'ER';
        if ($m['attrition'] ?? false) $extra[] = 'AT';
        if ($m['food_impaction'] ?? false) $extra[] = 'E';
        $summary = trim("$indicStr " . implode(' ', $extra));
    @endphp
    <button type="button" @click="openIndic('{{ $tooth }}')"
            class="text-xs bg-blue-100 hover:bg-blue-200 dark:bg-blue-900 dark:hover:bg-blue-800 px-1.5 py-0.5 rounded">
        {{ $summary ?: '...' }}
    </button>
@elseif(in_array($row['type'], ['select-movility','select-furca','select-seibert']))
    @php
        $isFurcaDisabled = $row['type'] === 'select-furca' && !($teethMeta[$tooth]['multiradicular'] ?? false);
        $isSeibertDisabled = $row['type'] === 'select-seibert' && !($measurements[$tooth]['absent'] ?? false);
    @endphp
    <select wire:model="measurements.{{ $tooth }}.{{ $row['field'] }}"
            class="dark:bg-gray-800 dark:text-white dark:border-gray-600"
            {{ $isFurcaDisabled || $isSeibertDisabled ? 'disabled' : '' }}>
        @foreach($row['options'] as $val => $label)
            <option value="{{ $val }}">{{ $label }}</option>
        @endforeach
    </select>
@elseif($row['type'] === 'triple-number')
    <div class="triple-input">
        <input type="number" step="0.1" wire:model.blur="measurements.{{ $tooth }}.{{ $cara }}.mesial.{{ $row['field'] }}" {{ $row['readonly'] ? 'readonly' : '' }}>
        <input type="number" step="0.1" wire:model.blur="measurements.{{ $tooth }}.{{ $cara }}.central.{{ $row['field'] }}" {{ $row['readonly'] ? 'readonly' : '' }}>
        <input type="number" step="0.1" wire:model.blur="measurements.{{ $tooth }}.{{ $cara }}.distal.{{ $row['field'] }}" {{ $row['readonly'] ? 'readonly' : '' }}>
    </div>
@endif
