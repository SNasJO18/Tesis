<div class="py-6">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-semibold text-gray-900 dark:text-white">{{ __('Antecedentes Personales 2/5') }}</h1>
            <a href="{{ route('patients.index') }}" class="px-4 py-2 bg-purple-600 text-white rounded-md hover:bg-purple-700 transition-colors inline-flex items-center gap-2">
                <span class="h-7 w-7">{{ svg('emoji-card-index-dividers') }}</span>
                 Volver a Pacientes
            </a>
        </div>
        
        <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6">
                <form wire:submit.prevent="update">
                    <!-- Patient Selection -->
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
                    
                    <!-- Medical History Questions -->
                    <div class="space-y-6">
                        <!-- General Health Section -->
                        <div class="border-b border-gray-200 dark:border-gray-700 pb-6">
                            <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-4">{{ __('Estado de Salud General') }}</h3>
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                @foreach([
                                    'nosebleeds' => '¿ Sufre de hemorragias nasales ?',
                                    'severe_wounds' => '¿ Ha tenido usted alguna herida grave ?',
                                    'bleeding_long_time' => '¿ Sangra usted por un largo periodo cuando se corta ?',
                                    'last_two_years' => '¿ Le ha tratado algún medico en los últimos dos años ?',
                                    'hospitalized' => '¿ Ha estado hospitalizado alguna vez ?',
                                    'under_medical_treatment' => '¿ Está actualmente bajo tratamiento médico ?'
                                ] as $field => $label)
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">{{ $label }}</label>
                                    <div class="flex space-x-4">
                                        <label class="inline-flex items-center">
                                            <input @if($patient->teacher_seal == 'true') disabled @endif type="radio" wire:model="{{ $field }}" value="1" class="h-4 w-4 text-blue-600 dark:text-blue-400 focus:ring-blue-500 border-gray-300 dark:border-gray-600">
                                            <span class="ml-2 text-gray-700 dark:text-gray-300">{{ __('Yes') }}</span>
                                        </label>
                                        <label class="inline-flex items-center">
                                            <input @if($patient->teacher_seal == 'true') disabled @endif type="radio" wire:model="{{ $field }}" value="0" class="h-4 w-4 text-blue-600 dark:text-blue-400 focus:ring-blue-500 border-gray-300 dark:border-gray-600">
                                            <span class="ml-2 text-gray-700 dark:text-gray-300">{{ __('No') }}</span>
                                        </label>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        </div>
                        
                        <!-- Medications Section -->
                        <div class="border-b border-gray-200 dark:border-gray-700 pb-6">
                            <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-4">{{ __('¿ Está tomando algunos de los siguientes fármacos ?') }}</h3>
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                @foreach([
                                    'antibiotics' => 'Antibióticos',
                                    'anticoagulants' => 'Anticoagulantes',
                                    'antidepressants' => 'Antidepresivos',
                                    'steroids' => 'Esteroides (Cortisona)',
                                    'aspirin' => 'Aspirina',
                                    'anticonvulsant' => 'Dilantin u otro anticonvulsivo',
                                    'antiglycemic' => 'Antiglicemiante (Dabinese, Euglucon)',
                                    'bisphosphonates' => 'Bifosfonatos',
                                    'others_medications' => 'Otros medicamentos'
                                ] as $field => $label)
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">{{ $label }}</label>
                                    <div class="flex space-x-4">
                                        <label class="inline-flex items-center">
                                            <input @if($patient->teacher_seal == 'true') disabled @endif type="radio" wire:model="{{ $field }}" value="1" class="h-4 w-4 text-blue-600 dark:text-blue-400 focus:ring-blue-500 border-gray-300 dark:border-gray-600">
                                            <span class="ml-2 text-gray-700 dark:text-gray-300">{{ __('Yes') }}</span>
                                        </label>
                                        <label class="inline-flex items-center">
                                            <input @if($patient->teacher_seal == 'true') disabled @endif type="radio" wire:model="{{ $field }}" value="0" class="h-4 w-4 text-blue-600 dark:text-blue-400 focus:ring-blue-500 border-gray-300 dark:border-gray-600">
                                            <span class="ml-2 text-gray-700 dark:text-gray-300">{{ __('No') }}</span>
                                        </label>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        </div>
                    
                        <div class="flex justify-end space-x-4">
                            <a 
                                href="{{ route('personal-histories-i.update', $patient_id) }}"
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
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>