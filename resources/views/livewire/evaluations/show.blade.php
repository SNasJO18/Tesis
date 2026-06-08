<div class="py-6">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Encabezado principal -->
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-semibold text-gray-900 dark:text-white">Detalles de la Evaluación</h1>
            <a href="{{ route('evaluations.index') }}" class="px-4 py-2 bg-gray-600 text-white rounded-md hover:bg-gray-700 transition-colors">
                Volver
            </a>
        </div>
        
        <!-- Tarjetas de información -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
            <!-- Tarjeta del Paciente -->
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-4">
                <h2 class="text-lg font-semibold text-gray-900 dark:text-white mb-3">Información del Paciente</h2>
                <div class="space-y-2">
                    <p><span class="font-medium">Nombre:</span> {{ $dentalSurgery->patient->first_name ?? 'N/A' }} {{ $dentalSurgery->patient->last_name ?? '' }}</p>
                    <p><span class="font-medium">C.I.:</span> {{ $dentalSurgery->patient->dni ?? 'N/A' }}</p>
                    <p><span class="font-medium">Historia Médica:</span> {{ $dentalSurgery->patient->medical_history ?? 'N/A' }}</p>
                    <p><span class="font-medium">Historia Odontológica:</span> {{ $dentalSurgery->surgeries_history ?? 'N/A' }}</p>
                    <p><span class="font-medium">Edad:</span> {{ $dentalSurgery->patient->age ?? 'N/A' }} años</p>
                    <p><span class="font-medium">Género:</span> 
                        @if(isset($dentalSurgery->patient->gender))
                            {{ $dentalSurgery->patient->gender == 'male' ? 'Masculino' : 'Femenino' }}
                        @else
                            N/A
                        @endif
                    </p>
                    <p><span class="font-medium">Teléfono:</span> {{ $dentalSurgery->patient->phone ?? 'N/A' }}</p>
                </div>
            </div>
            
            <!-- Tarjeta del Estudiante -->
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-4">
                <h2 class="text-lg font-semibold text-gray-900 dark:text-white mb-3">Información del Estudiante</h2>
                <div class="space-y-2">
                    <p><span class="font-medium">Nombre:</span> {{ $dentalSurgery->student->name ?? 'N/A' }} {{ $dentalSurgery->student->last_name ?? '' }}</p>
                    <p><span class="font-medium">C.I.:</span> {{ $dentalSurgery->student->dni ?? 'N/A' }}</p>
                    <p><span class="font-medium">Año Académico:</span> {{ $dentalSurgery->student->academic_year ?? 'N/A' }}</p>
                    <p><span class="font-medium">Sección:</span> {{ $dentalSurgery->student->academic_section ?? 'N/A' }}</p>
                    <p><span class="font-medium">Teléfono:</span> {{ $dentalSurgery->student->phone ?? 'N/A' }}</p>
                    <p><span class="font-medium">Email:</span> {{ $dentalSurgery->student->email ?? 'N/A' }}</p>
                </div>
            </div>
            
            <!-- Tarjeta del Profesor -->
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-4">
                <h2 class="text-lg font-semibold text-gray-900 dark:text-white mb-3">Información del Profesor</h2>
                <div class="space-y-2">
                    <p><span class="font-medium">Nombre:</span> {{ $dentalSurgery->teacher->name ?? 'N/A' }} {{ $dentalSurgery->teacher->last_name ?? '' }}</p>
                    <p><span class="font-medium">Email:</span> {{ $dentalSurgery->teacher->email ?? 'N/A' }}</p>
                </div>
            </div>
        </div>
        
        <!-- Tabs de evaluaciones -->
        <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6">
                <div class="border-b border-gray-200 dark:border-gray-700 mb-6">
                    <nav class="-mb-px flex space-x-4 overflow-x-auto pb-2">
                        @for($i = 1; $i <= 10; $i++)
                            @php
                                $hasEvaluation = !empty($evaluation->{"treatment_performed_$i"});
                                $isActive = $activeTab == $i;
                                $isSealed = $hasEvaluation && $evaluation->{"teacher_seal_$i"};
                            @endphp
                            <button
                                wire:click="$set('activeTab', {{ $i }})"
                                class="{{ $isActive ? 'border-blue-500 text-blue-600 dark:text-blue-400 dark:border-blue-400' : 'border-transparent text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-300 hover:border-gray-300 dark:hover:border-gray-600' }} whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm min-w-max"
                            >
                                Evaluación {{ $i }}
                                @if($hasEvaluation)
                                    @if($isSealed)
                                        <svg xmlns="http://www.w3.org/2000/svg" class="inline-block ml-1 h-4 w-4 text-green-500" viewBox="0 0 20 20" fill="currentColor">
                                            <path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd" />
                                        </svg>
                                    @else
                                        <svg xmlns="http://www.w3.org/2000/svg" class="inline-block ml-1 h-4 w-4 text-blue-500" viewBox="0 0 20 20" fill="currentColor">
                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                                        </svg>
                                    @endif
                                @endif
                            </button>
                        @endfor
                    </nav>
                </div>

                @php
                    $eval = [
                        'number' => $activeTab,
                        'treatment_performed' => $evaluation->{"treatment_performed_$activeTab"},
                        'date' => $evaluation->{"date_$activeTab"},
                        'unit' => $evaluation->{"unit_$activeTab"},
                        'punctuality' => $evaluation->{"punctuality_$activeTab"} ?? 0,
                        'biosafety' => $evaluation->{"biosafety_$activeTab"} ?? 0,
                        'responsibility' => $evaluation->{"responsibility_$activeTab"} ?? 0,
                        'theoretical_knowledge' => $evaluation->{"theoretical_knowledge_$activeTab"} ?? 0,
                        'instrumental' => $evaluation->{"instrumental_$activeTab"} ?? 0,
                        'procedure_decisions' => $evaluation->{"procedure_decisions_$activeTab"} ?? 0,
                        'total_score' => $evaluation->{"total_score_$activeTab"} ?? 0,
                        'teacher_seal' => $evaluation->{"teacher_seal_$activeTab"} ?? false,
                    ];
                @endphp

                <!-- Mostrar estado del sello -->
                @if(!empty($eval['treatment_performed']))
                    <div class="mb-4">
                        @if($eval['teacher_seal'])
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200">
                                <svg class="-ml-1 mr-1.5 h-2 w-2 text-green-400" fill="currentColor" viewBox="0 0 8 8">
                                    <circle cx="4" cy="4" r="3" />
                                </svg>
                                Evaluación sellada por el profesor (no editable)
                            </span>
                        @else
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200">
                                <svg class="-ml-1 mr-1.5 h-2 w-2 text-yellow-400" fill="currentColor" viewBox="0 0 8 8">
                                    <circle cx="4" cy="4" r="3" />
                                </svg>
                                Evaluación editable
                            </span>
                        @endif
                    </div>
                @endif

                <!-- Botones de acción - Versión mejorada para responsive -->
                <div class="flex flex-col sm:flex-row justify-between mb-6 gap-2">
                    @if(!empty($eval['treatment_performed']))
                        <div class="flex flex-col sm:flex-row gap-2 w-full sm:w-auto">
                            @if(!$eval['teacher_seal'])
                                <a href="{{ route('evaluations.update', ['evaluation' => $evaluation->id, 'evalNumber' => $activeTab]) }}" 
                                   class="flex items-center justify-center px-3 sm:px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition-colors">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 sm:h-5 sm:w-5 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                    </svg>
                                    <span class="hidden sm:inline">Editar</span> Eval. {{ $activeTab }}
                                </a>
                            @else
                                <div class="flex items-center justify-center px-3 sm:px-4 py-2 bg-gray-400 text-white rounded-md cursor-not-allowed">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 sm:h-5 sm:w-5 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                                    </svg>
                                    <span class="hidden sm:inline">Sellada</span>
                                </div>
                            @endif

                            @if(($isAdmin || auth()->user()->id == $dentalSurgery->teacher->id))
                                @if($eval['teacher_seal'])
                                    <button wire:click="toggleSeal({{ $activeTab }})" 
                                            class="flex items-center justify-center px-3 sm:px-4 py-2 bg-yellow-600 hover:bg-yellow-700 text-white rounded-md transition-colors">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 sm:h-5 sm:w-5 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 11V7a4 4 0 118 0m-4 8v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2z" />
                                        </svg>
                                        <span class="hidden sm:inline">Des-sellar</span>
                                    </button>
                                @else
                                    <button wire:click="toggleSeal({{ $activeTab }})" 
                                            class="flex items-center justify-center px-3 sm:px-4 py-2 bg-green-600 hover:bg-green-700 text-white rounded-md transition-colors">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 sm:h-5 sm:w-5 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                                        </svg>
                                        <span class="hidden sm:inline">Sellar</span>
                                    </button>
                                @endif
                            @endif
                        </div>

                        @if(!$eval['teacher_seal'] && $isAdmin)
                            <button wire:click="deleteEvaluation({{ $activeTab }})" 
                                    class="flex items-center justify-center px-3 sm:px-4 py-2 bg-red-600 text-white rounded-md hover:bg-red-700 transition-colors"
                                    onclick="return confirm('¿Estás seguro de eliminar esta evaluación?')">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 sm:h-5 sm:w-5 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                </svg>
                                <span class="hidden sm:inline">Eliminar</span>
                            </button>
                        @endif
                    @else
                        <a href="{{ route('evaluations.update', ['evaluation' => $evaluation->id, 'evalNumber' => $activeTab]) }}" 
                           class="flex items-center justify-center px-3 sm:px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition-colors">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 sm:h-5 sm:w-5 mr-1" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M10 5a1 1 0 011 1v3h3a1 1 0 110 2h-3v3a1 1 0 11-2 0v-3H6a1 1 0 110-2h3V6a1 1 0 011-1z" clip-rule="evenodd" />
                            </svg>
                            <span class="hidden sm:inline">Agregar</span> Eval. {{ $activeTab }}
                        </a>
                    @endif
                </div>

                <!-- Contenido de la evaluación activa -->
                @if(!empty($eval['treatment_performed']))
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Información Básica -->
                        <div>
                            <h2 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Información Básica</h2>
                            
                            <div class="space-y-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Tratamiento Realizado</label>
                                    <p class="text-gray-900 dark:text-white">{{ $eval['treatment_performed'] }}</p>
                                </div>
                                
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Fecha</label>
                                    <p class="text-gray-900 dark:text-white">{{ $eval['date']->format('d/m/Y') }}</p>
                                </div>
                                
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Unidad</label>
                                    <p class="text-gray-900 dark:text-white">{{ $eval['unit'] ?? 'N/A' }}</p>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Puntuaciones -->
                        <div>
                            <h2 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Puntuaciones</h2>
                            
                            <div class="space-y-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Puntualidad</label>
                                    <div class="flex items-center">
                                        <p class="text-gray-900 dark:text-white">{{ number_format($eval['punctuality'], 2) }}/0.25</p>
                                        <div class="ml-2 w-full bg-gray-200 dark:bg-gray-700 rounded-full h-2.5">
                                            <div class="bg-blue-600 h-2.5 rounded-full" style="width: {{ ($eval['punctuality'] / 0.25) * 100 }}%"></div>
                                        </div>
                                    </div>
                                </div>
                                
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Bioseguridad</label>
                                    <div class="flex items-center">
                                        <p class="text-gray-900 dark:text-white">{{ number_format($eval['biosafety'], 2) }}/0.5</p>
                                        <div class="ml-2 w-full bg-gray-200 dark:bg-gray-700 rounded-full h-2.5">
                                            <div class="bg-blue-600 h-2.5 rounded-full" style="width: {{ ($eval['biosafety'] / 0.5) * 100 }}%"></div>
                                        </div>
                                    </div>
                                </div>
                                
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Responsabilidad</label>
                                    <div class="flex items-center">
                                        <p class="text-gray-900 dark:text-white">{{ number_format($eval['responsibility'], 2) }}/0.25</p>
                                        <div class="ml-2 w-full bg-gray-200 dark:bg-gray-700 rounded-full h-2.5">
                                            <div class="bg-blue-600 h-2.5 rounded-full" style="width: {{ ($eval['responsibility'] / 0.25) * 100 }}%"></div>
                                        </div>
                                    </div>
                                </div>
                                
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Conocimiento Teórico</label>
                                    <div class="flex items-center">
                                        <p class="text-gray-900 dark:text-white">{{ number_format($eval['theoretical_knowledge'], 2) }}/4</p>
                                        <div class="ml-2 w-full bg-gray-200 dark:bg-gray-700 rounded-full h-2.5">
                                            <div class="bg-blue-600 h-2.5 rounded-full" style="width: {{ ($eval['theoretical_knowledge'] / 4) * 100 }}%"></div>
                                        </div>
                                    </div>
                                </div>
                                
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Instrumental</label>
                                    <div class="flex items-center">
                                        <p class="text-gray-900 dark:text-white">{{ number_format($eval['instrumental'], 2) }}/1</p>
                                        <div class="ml-2 w-full bg-gray-200 dark:bg-gray-700 rounded-full h-2.5">
                                            <div class="bg-blue-600 h-2.5 rounded-full" style="width: {{ ($eval['instrumental'] / 1) * 100 }}%"></div>
                                        </div>
                                    </div>
                                </div>
                                
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Procedimiento y Destreza</label>
                                    <div class="flex items-center">
                                        <p class="text-gray-900 dark:text-white">{{ number_format($eval['procedure_decisions'], 2) }}/4</p>
                                        <div class="ml-2 w-full bg-gray-200 dark:bg-gray-700 rounded-full h-2.5">
                                            <div class="bg-blue-600 h-2.5 rounded-full" style="width: {{ ($eval['procedure_decisions'] / 4) * 100 }}%"></div>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="pt-4 border-t border-gray-200 dark:border-gray-700">
                                    <label class="block text-lg font-semibold text-gray-900 dark:text-white">Puntuación Total</label>
                                    <div class="flex items-center">
                                        <p class="text-2xl font-bold text-gray-900 dark:text-white">
                                            {{ number_format($eval['total_score'], 2) }}/10
                                        </p>
                                        <div class="ml-4 w-full bg-gray-200 dark:bg-gray-700 rounded-full h-3">
                                            <div class="bg-green-600 h-3 rounded-full" style="width: {{ ($eval['total_score'] / 10) * 100 }}%"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @else
                    <div class="text-center py-8">
                        <svg xmlns="http://www.w3.org/2000/svg" class="mx-auto h-12 w-12 text-gray-400 dark:text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                        <h3 class="mt-2 text-lg font-medium text-gray-900 dark:text-white">No hay datos para la Evaluación {{ $activeTab }}</h3>
                        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Agrega una nueva evaluación para comenzar.</p>
                        <div class="mt-6">
                            <a 
                                href="{{ route('evaluations.update', ['evaluation' => $evaluation->id, 'evalNumber' => $activeTab]) }}" 
                                class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition-colors"
                            >
                                <svg xmlns="http://www.w3.org/2000/svg" class="-ml-1 mr-2 h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M10 5a1 1 0 011 1v3h3a1 1 0 110 2h-3v3a1 1 0 11-2 0v-3H6a1 1 0 110-2h3V6a1 1 0 011-1z" clip-rule="evenodd" />
                                </svg>
                                Agregar Evaluación {{ $activeTab }}
                            </a>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>