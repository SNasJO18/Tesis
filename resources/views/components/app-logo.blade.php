<div x-data="{ get isDark() { return $flux?.appearance === 'dark' } }" class="flex items-center gap-2">
    <img :src="isDark ? '/logos/unerg blanco fondo trans.png' : '/logos/unerg azul fondo trans.png'" alt="UNERG" class="h-8 w-auto">
    <span class="mb-0.5 truncate leading-none font-semibold">Odontologia</span>
    <img :src="isDark ? '/logos/odonto blanco fondo trans.png' : '/logos/odonto azul fondo trans.png'" alt="Odontología" class="h-8 w-auto">
</div>
