@if($row['type'] === 'checkboxes-excluyentes')
    <div class="flex gap-1 justify-center">
        <input type="checkbox" wire:model.live="measurements.{{ $tooth }}.absent"> A
        <input type="checkbox" wire:model.live="measurements.{{ $tooth }}.to_extract"> E
    </div>
@elseif($row['type'] === 'select-implant')
    <select wire:model="measurements.{{ $tooth }}.{{ $row['field'] }}">
        <option value=""></option>
        <option value="1">R</option>
        <option value="2">V</option>
        <option value="3">G</option>
    </select>
@elseif($row['type'] === 'select-conducto')
    <select wire:model="measurements.{{ $tooth }}.{{ $row['field'] }}">
        <option value=""></option>
        <option value="realizado">R</option>
        <option value="por_realizar">P</option>
        <option value="defectuoso">D</option>
    </select>
@elseif($row['type'] === 'checkbox')
    <input type="checkbox" wire:model="measurements.{{ $tooth }}.{{ $row['field'] }}">
@elseif($row['type'] === 'select-indications')
    <select wire:model="measurements.{{ $tooth }}.{{ $row['field'] }}">
        <option value=""></option>
        <option value="s">s</option>
        <option value="h">h</option>
        <option value="p">p</option>
    </select>
@elseif(in_array($row['type'], ['select-movility','select-malpos','select-furca','select-seibert']))
    @php
        $isFurcaDisabled = $row['type'] === 'select-furca' && !($teethMeta[$tooth]['multiradicular'] ?? false);
        $isSeibertDisabled = $row['type'] === 'select-seibert' && !($measurements[$tooth]['absent'] ?? false);
    @endphp
    <select wire:model="measurements.{{ $tooth }}.{{ $row['field'] }}" {{ $isFurcaDisabled || $isSeibertDisabled ? 'disabled' : '' }}>
        <option value=""></option>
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
