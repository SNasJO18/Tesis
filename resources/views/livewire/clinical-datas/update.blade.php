<div class="py-6">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-semibold text-gray-900 dark:text-white">{{ __('Datos Clínicos') }}</h1>
            <a href="{{ route('patients.index') }}" class="px-4 py-2 bg-purple-600 text-white rounded-md hover:bg-purple-700 transition-colors inline-flex items-center gap-2">
                <span class="h-7 w-7">{{ svg('emoji-card-index-dividers') }}</span>
                 Volver a Pacientes
            </a>
        </div>
        
        <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6">
                <form wire:submit.prevent="update">
                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">{{ __('Patient') }}</label>
                        @if($patient_id && ($patient = $patients->firstWhere('id', $patient_id)))
                            <div class="w-full px-4 py-2 border border-gray-300 dark:border-gray-700 rounded-md bg-gray-50 dark:bg-gray-700 dark:text-white">
                                {{ $patient->medical_history }} - {{ $patient->first_name }} {{ $patient->last_name }}
                            </div>
                        @else
                            <div class="w-full px-4 py-2 border border-gray-300 dark:border-gray-700 rounded-md bg-gray-50 dark:bg-gray-700 dark:text-white text-gray-500">
                                No hay paciente seleccionado
                            </div>
                        @endif
                    </div>
                    <input type="hidden" wire:model="patient_id" id="patient_id">

                    
                    <div class="mb-6">
                        <label for="reason_visit" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">{{ __('Motivo de Consulta') }}</label>
                        <input 
                            wire:model="reason_visit" 
                            type="text" 
                            id="reason_visit"
                            maxlength="255"
                            @if($patient->teacher_seal == 'true') disabled @endif
                  
                            class="w-full px-4 py-2 border border-gray-300 dark:border-gray-700 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white"
                        >
                        @error('reason_visit') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                    </div>
                    
                    <div class="mb-6">
                        <label for="history_present" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">{{ __('Enfermedad Actual') }}</label>
                        <textarea 
                            wire:model="history_present" 
                            id="history_present" 
                            rows="4"
                            maxlength="255"
                                                        @if($patient->teacher_seal == 'true') disabled @endif

                            class="w-full px-4 py-2 border border-gray-300 dark:border-gray-700 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white"
                        ></textarea>
                        @error('history_present') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                    </div>
                    
                       <div class="flex justify-end space-x-4"> <!-- Añade espacio entre los botones -->

        <a 
    href="{{ route('patients.update', $patient_id) }}"
    class="px-4 py-2 bg-amber-500 text-white rounded-md hover:bg-amber-600 transition-colors inline-flex items-center gap-2">
      <span class="h-7 w-7">{{ svg('emoji-left-arrow') }}</span>
        Atrás
</a>   

                        <button 
                            type="submit" 
                            class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition-colors inline-flex items-center gap-2">
                 Siguiente
                                 <span class="h-7 w-7">{{ svg('emoji-right-arrow') }}</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>