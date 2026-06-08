<div class="py-6">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-semibold text-gray-900 dark:text-white">{{ __('Antecedentes Personales 5/5') }}</h1>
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
                    
                    <!-- Sección de respuestas positivas -->
                    <div class="mb-6 bg-gray-50 dark:bg-gray-700 p-4 rounded-lg">
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">{{ __('Respuestas Positivas del Paciente') }}</h3>
                        
                        <!-- Historia I - Salud Oral -->
                        @if(count(array_filter($positiveResponses['historyI'] ?? [])) > 0)
                            <div class="mb-6">
                                <h4 class="font-medium text-gray-800 dark:text-gray-200 mb-3 pb-2 border-b border-gray-200 dark:border-gray-600">{{ __('Salud Oral') }}</h4>
                                <div class="space-y-2 pl-4">
                                    @foreach($positiveResponses['historyI'] as $key => $value)
                                        @if($value)
                                            <div class="flex flex-col">
                                                <span class="text-gray-700 dark:text-gray-300">{{ $allQuestions['historyI'][$key] }}</span>
                                                <span class="text-red-500 text-2xl font-bold">✕</span>
                                            </div>
                                        @endif
                                    @endforeach
                                </div>
                            </div>
                        @endif
                        
                        <!-- Historia II - Salud General -->
                        @if(count(array_filter(array_slice($positiveResponses['historyII'] ?? [], 0, 6))) > 0)
                            <div class="mb-6">
                                <h4 class="font-medium text-gray-800 dark:text-gray-200 mb-3 pb-2 border-b border-gray-200 dark:border-gray-600">{{ __('Salud General') }}</h4>
                                <div class="space-y-2 pl-4">
                                    @foreach(array_slice($positiveResponses['historyII'], 0, 6) as $key => $value)
                                        @if($value)
                                            <div class="flex flex-col">
                                                <span class="text-gray-700 dark:text-gray-300">{{ $allQuestions['historyII'][$key] }}</span>
                                                <span class="text-red-500 text-2xl font-bold">✕</span>
                                            </div>
                                        @endif
                                    @endforeach
                                </div>
                            </div>
                        @endif
                        
                        <!-- Historia II - Medicamentos -->
                        @if(count(array_filter(array_slice($positiveResponses['historyII'] ?? [], 6))) > 0)
                            <div class="mb-6">
                                <h4 class="font-medium text-gray-800 dark:text-gray-200 mb-3 pb-2 border-b border-gray-200 dark:border-gray-600">{{ __('Medicamentos') }}</h4>
                                <div class="space-y-2 pl-4">
                                    @foreach(array_slice($positiveResponses['historyII'], 6) as $key => $value)
                                        @if($value)
                                            <div class="flex flex-col">
                                                <span class="text-gray-700 dark:text-gray-300">{{ $allQuestions['historyII'][$key] }}</span>
                                                <span class="text-red-500 text-2xl font-bold">✕</span>
                                            </div>
                                        @endif
                                    @endforeach
                                </div>
                            </div>
                        @endif
                        
                        <!-- Historia III - Alergias -->
                        @if(count(array_filter(array_slice($positiveResponses['historyIII'] ?? [], 0, 6))) > 0)
                            <div class="mb-6">
                                <h4 class="font-medium text-gray-800 dark:text-gray-200 mb-3 pb-2 border-b border-gray-200 dark:border-gray-600">{{ __('Alergias') }}</h4>
                                <div class="space-y-2 pl-4">
                                    @foreach(array_slice($positiveResponses['historyIII'], 0, 6) as $key => $value)
                                        @if($value)
                                            <div class="flex flex-col">
                                                <span class="text-gray-700 dark:text-gray-300">{{ $allQuestions['historyIII'][$key] }}</span>
                                                <span class="text-red-500 text-2xl font-bold">✕</span>
                                            </div>
                                        @endif
                                    @endforeach
                                </div>
                            </div>
                        @endif
                        
                        <!-- Historia III - Enfermedades -->
                        @if(count(array_filter(array_slice($positiveResponses['historyIII'] ?? [], 6))) > 0)
                            <div class="mb-6">
                                <h4 class="font-medium text-gray-800 dark:text-gray-200 mb-3 pb-2 border-b border-gray-200 dark:border-gray-600">{{ __('Enfermedades') }}</h4>
                                <div class="space-y-2 pl-4">
                                    @foreach(array_slice($positiveResponses['historyIII'], 6) as $key => $value)
                                        @if($value)
                                            <div class="flex flex-col">
                                                <span class="text-gray-700 dark:text-gray-300">{{ $allQuestions['historyIII'][$key] }}</span>
                                                <span class="text-red-500 text-2xl font-bold">✕</span>
                                            </div>
                                        @endif
                                    @endforeach
                                </div>
                            </div>
                        @endif
                        
                        <!-- Historia IV - Otras Condiciones -->
                        @if(count(array_filter(array_slice($positiveResponses['historyIV'] ?? [], 0, 12))) > 0)
                            <div class="mb-6">
                                <h4 class="font-medium text-gray-800 dark:text-gray-200 mb-3 pb-2 border-b border-gray-200 dark:border-gray-600">{{ __('Otras Condiciones') }}</h4>
                                <div class="space-y-2 pl-4">
                                    @foreach(array_slice($positiveResponses['historyIV'], 0, 12) as $key => $value)
                                        @if($value)
                                            <div class="flex flex-col">
                                                <span class="text-gray-700 dark:text-gray-300">{{ $allQuestions['historyIV'][$key] }}</span>
                                                <span class="text-red-500 text-2xl font-bold">✕</span>
                                            </div>
                                        @endif
                                    @endforeach
                                </div>
                            </div>
                        @endif
                        
                        <!-- Historia IV - Hábitos -->
                        @if(count(array_filter(array_slice($positiveResponses['historyIV'] ?? [], 12, 6))) > 0)
                            <div class="mb-6">
                                <h4 class="font-medium text-gray-800 dark:text-gray-200 mb-3 pb-2 border-b border-gray-200 dark:border-gray-600">{{ __('Hábitos') }}</h4>
                                <div class="space-y-2 pl-4">
                                    @foreach(array_slice($positiveResponses['historyIV'], 12, 6) as $key => $value)
                                        @if($value)
                                            <div class="flex flex-col">
                                                <span class="text-gray-700 dark:text-gray-300">{{ $allQuestions['historyIV'][$key] }}</span>
                                                <span class="text-red-500 text-2xl font-bold">✕</span>
                                            </div>
                                        @endif
                                    @endforeach
                                </div>
                            </div>
                        @endif
                        
                        <!-- Historia IV - Salud de la Mujer -->
                        @if(count(array_filter(array_slice($positiveResponses['historyIV'] ?? [], 18))) > 0)
                            <div class="mb-6">
                                <h4 class="font-medium text-gray-800 dark:text-gray-200 mb-3 pb-2 border-b border-gray-200 dark:border-gray-600">{{ __('Salud de la Mujer') }}</h4>
                                <div class="space-y-2 pl-4">
                                    @foreach(array_slice($positiveResponses['historyIV'], 18) as $key => $value)
                                        @if($value)
                                            <div class="flex flex-col">
                                                <span class="text-gray-700 dark:text-gray-300">{{ $allQuestions['historyIV'][$key] }}</span>
                                                <span class="text-red-500 text-2xl font-bold">✕</span>
                                            </div>
                                        @endif
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    </div>
                    
                    <div class="mb-6">
                        <label for="conclusions" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">{{ __('Conclusiones') }}</label>
                        <textarea 
                            wire:model="conclusions" 
                            id="conclusions" 
                            rows="5"
                             maxlength="800" @if($patient->teacher_seal == 'true') readonly @endif
                            class="w-full px-4 py-2 border border-gray-300 dark:border-gray-700 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white"
                        >{{ $conclusions }}</textarea>
                        @error('conclusions') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                    </div>
                    
              <div class="flex justify-end space-x-4"> <!-- Añade espacio entre los botones -->

        <a 
    href="{{ route('personal-histories-iv.update', $patient_id) }}"
    class="px-4 py-2 bg-amber-500 text-white rounded-md hover:bg-amber-600 transition-colors inline-flex items-center gap-2">
      <span class="h-7 w-7">{{ svg('emoji-left-arrow') }}</span>
        Atrás
</a>                        <button 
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