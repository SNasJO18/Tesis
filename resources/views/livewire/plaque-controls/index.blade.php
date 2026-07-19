<div>
    <div class="py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center mb-6">
                <h1 class="text-2xl font-semibold text-gray-900 dark:text-white">Controles de Placa Bacteriana</h1>
                <a href="{{ route('plaque-controls.create') }}"
                   class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition-colors">
                    + Nuevo Control
                </a>
            </div>

            @if (session()->has('message'))
                <div class="mb-4 p-4 bg-green-100 text-green-700 rounded">{{ session('message') }}</div>
            @endif
            @if (session()->has('error'))
                <div class="mb-4 p-4 bg-red-100 text-red-700 rounded">{{ session('error') }}</div>
            @endif

            <div class="mb-4">
                <input wire:model.live.debounce.300ms="search" type="text" placeholder="Buscar por # control, fecha o paciente..."
                       class="w-full px-4 py-2 border border-gray-300 dark:border-gray-700 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white">
            </div>

            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead class="bg-gray-50 dark:bg-gray-700">
                            <tr>
                                <th wire:click="sortBy('control_number')" class="px-4 py-3 text-left font-medium text-gray-600 dark:text-gray-300 cursor-pointer"># Control</th>
                                <th wire:click="sortBy('control_date')" class="px-4 py-3 text-left font-medium text-gray-600 dark:text-gray-300 cursor-pointer">Fecha</th>
                                <th class="px-4 py-3 text-left font-medium text-gray-600 dark:text-gray-300">Paciente</th>
                                <th class="px-4 py-3 text-left font-medium text-gray-600 dark:text-gray-300">Estudiante</th>
                                <th wire:click="sortBy('plaque_index')" class="px-4 py-3 text-left font-medium text-gray-600 dark:text-gray-300 cursor-pointer">Índice O'Leary</th>
                                <th class="px-4 py-3 text-center font-medium text-gray-600 dark:text-gray-300">Sello</th>
                                <th class="px-4 py-3 text-center font-medium text-gray-600 dark:text-gray-300">Acciones</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                            @forelse($controls as $c)
                                <tr class="hover:bg-gray-50 dark:hover:bg-gray-700">
                                    <td class="px-4 py-3">{{ $c->control_number }}°</td>
                                    <td class="px-4 py-3">{{ $c->control_date->format('d/m/Y') }}</td>
                                    <td class="px-4 py-3">{{ $c->patient->first_name ?? '' }} {{ $c->patient->last_name ?? '' }}</td>
                                    <td class="px-4 py-3">{{ $c->student->name ?? '' }} {{ $c->student->last_name ?? '' }}</td>
                                    <td class="px-4 py-3">
                                        @if($c->plaque_index !== null)
                                            <span class="{{ $c->plaque_index > 30 ? 'text-red-600 font-semibold' : 'text-green-600' }}">
                                                {{ number_format($c->plaque_index, 1) }}%
                                            </span>
                                        @else
                                            -
                                        @endif
                                    </td>
                                    <td class="px-4 py-3 text-center">
                                        @if($c->teacher_seal)
                                            <span class="px-2 py-1 bg-green-100 text-green-700 rounded-full text-xs font-semibold">Verificado</span>
                                        @else
                                            <span class="px-2 py-1 bg-yellow-100 text-yellow-700 rounded-full text-xs">Pendiente</span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3">
                                        <div class="flex justify-center gap-2">
                                            <a href="{{ route('plaque-controls.show', $c->id) }}"
                                               class="px-3 py-1 bg-blue-100 text-blue-700 rounded text-xs hover:bg-blue-200">Ver</a>
                                            <a href="{{ route('plaque-controls.update', $c->id) }}"
                                               class="px-3 py-1 bg-yellow-100 text-yellow-700 rounded text-xs hover:bg-yellow-200">Editar</a>
                                            @can('delete dental_surgeries')
                                                <button wire:click="confirmDelete({{ $c->id }})"
                                                        class="px-3 py-1 bg-red-100 text-red-700 rounded text-xs hover:bg-red-200">Eliminar</button>
                                            @endcan
                                            @if(auth()->user()->hasRole('profesor') || auth()->user()->hasRole('super-admin'))
                                                <button wire:click="toggleSeal({{ $c->id }})"
                                                        class="px-3 py-1 rounded text-xs {{ $c->teacher_seal ? 'bg-orange-100 text-orange-700 hover:bg-orange-200' : 'bg-green-100 text-green-700 hover:bg-green-200' }}">
                                                    {{ $c->teacher_seal ? 'Quitar Verificación' : 'Verificar' }}
                                                </button>
                                            @else
                                                <button disabled
                                                        class="px-3 py-1 rounded text-xs {{ $c->teacher_seal ? 'bg-green-50 text-green-400' : 'bg-gray-100 text-gray-400' }} cursor-not-allowed">
                                                    {{ $c->teacher_seal ? 'Verificado' : 'Pendiente' }}
                                                </button>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="px-4 py-6 text-center text-gray-500">No hay controles de placa registrados.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="px-4 py-3 border-t border-gray-200 dark:border-gray-700">
                    {{ $controls->links() }}
                </div>
            </div>
        </div>
    </div>

    @if($confirmingDelete)
        <div class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
            <div class="bg-white dark:bg-gray-800 rounded-lg p-6 max-w-md mx-4">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Confirmar Eliminación</h3>
                <p class="text-gray-600 dark:text-gray-400 mb-6">¿Está seguro de eliminar este control de placa?</p>
                <div class="flex justify-end gap-3">
                    <button wire:click="cancelDelete"
                            class="px-4 py-2 bg-gray-200 text-gray-700 rounded-md hover:bg-gray-300">Cancelar</button>
                    <button wire:click="delete({{ $confirmingDelete }})"
                            class="px-4 py-2 bg-red-600 text-white rounded-md hover:bg-red-700">Eliminar</button>
                </div>
            </div>
        </div>
    @endif
</div>
