<div class="py-6">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-semibold text-gray-900 dark:text-white">{{ __('Detalles del Historial Personal V') }}</h1>
            <a href="{{ route('personal-histories-v.index') }}" class="px-4 py-2 bg-gray-600 text-white rounded-md hover:bg-gray-700 transition-colors">
                {{ __('Regresar') }}
            </a>
        </div>
        
        <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6">
                <div class="mb-6">
                    <h2 class="text-lg font-semibold text-gray-900 dark:text-white">{{ __('Información del Historial') }}</h2>
                    <div class="mt-4">
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Paciente') }}</label>
                            <p class="text-gray-900 dark:text-white font-medium">
                                {{ $history->patient->first_name }} {{ $history->patient->last_name }}
                            </p>
                            <p class="text-gray-600 dark:text-gray-400 text-sm">
                                Cédula Id.: {{ $history->patient->dni }} | 
                                HC: {{ $history->patient->medical_history }} | 
                                Edad: {{ $history->patient->age }} años
                            </p>
                        </div>
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Conclusiones') }}</label>
                            <p class="text-gray-900 dark:text-white whitespace-pre-line">{{ $history->conclusions }}</p>
                        </div>
                    </div>
                </div>
                
                <div class="flex justify-end">
                    <a href="{{ route('personal-histories-v.update', $history->id) }}" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition-colors">
                        {{ __('Editar') }}
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>