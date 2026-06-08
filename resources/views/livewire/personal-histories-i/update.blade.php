<div class="py-6">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-semibold text-gray-900 dark:text-white">{{ __('Antecedentes Personales 1/5') }}</h1>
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
                        <!-- Oral Health Section -->
                        <div class="border-b border-gray-200 dark:border-gray-700 pb-6">
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                @foreach([
                                    'nervous' => '¿ Se siente nervioso al tener al odontólogo ?',
                                    'oral_pain' => '¿ Tiene actualmente dolor o molestias en la boca ?',
                                    'tooth_pain' => '¿ Ha tenido recientemente dolor en su dentadura ?',
                                    'tooth_sensitivity' => '¿ Tiene usted algunos dientes sensibles ?',
                                    'bleeding_gums' => '¿ Le sangran a usted las encías ?',
                                    'orthopedic_or_orthodontic' => '¿ Ha llevado aparato ortopédico u ortodóncico en boca ?',
                                    'inflammation_or_ulcer' => '¿ Ha tenido alguna ulceración o inflamación en boca o mandíbula ?',
                                    'surgical_treatment_or_rx' => '¿ Le han realizado algún tratamiento quirúrgico o RX en la boca o mandíbula ?',
                                    'difficulty_chewing' => '¿ Tiene usted dificultad para masticar alimentos ?',
                                    'difficulty_opening_mouth' => '¿ Se le hace difícil abrir la boca tanto como le gustaría ?',
                                    'jaw_clicking' => '¿ Le suena la mandíbula cuando mastica ?',
                                    'sinusitis' => '¿ Tiene usted problemas con los senos de la cabeza o de la cara (Sinusitis) ?'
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
                                href="{{ route('family-histories.update', $patient_id) }}"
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