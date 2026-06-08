<div>
    <div class="py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center mb-6">
                <h1 class="text-2xl font-semibold text-gray-900 dark:text-white">Historia de Triaje</h1>
                <a href="{{ route('triages.index') }}"  class="px-4 py-2 bg-purple-600 text-white rounded-md hover:bg-purple-700 transition-colors inline-flex items-center gap-2">
                    <span class="h-7 w-7">{{ svg('emoji-clipboard') }}</span>
                    Volver a Triajes
                </a>
            </div>
            
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Basic Information -->
                        <div>
                            <h2 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Información Básica</h2>
                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Historia Triaje</label>
                                <p class="text-gray-900 dark:text-white">HT {{ $triage->triage_history }}</p>
                            </div>
                            
                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Paciente</label>
                                <p class="text-gray-900 dark:text-white">{{ $triage->patient->first_name }} {{ $triage->patient->last_name }} - C.I. {{ $triage->patient->dni }} </p>
                            </div>

                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Historia Paciente</label>
                                <p class="text-gray-900 dark:text-white">pac. {{ $triage->patient->medical_history }}</p>
                            </div>
                            
                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Estudiante Responsable</label>
                                <p class="text-gray-900 dark:text-white">
                                    @if($triage->student)
                                        {{ $triage->student->name }} {{ $triage->student->last_name }} - C.I. {{ $triage->student->dni }} <br> {{ $triage->student->academic_year}} Sección {{ $triage->student->academic_section}} 
                                    @else
                                        <span class="text-red-500">No asignado</span>
                                    @endif
                                </p>
                            </div>
                          
                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Radiografías indicadas</label>
                                <div class="flex flex-wrap gap-2 mt-1">
                                    @if($triage->periapical)
                                        <span class="px-2 py-1 text-xs bg-blue-100 dark:bg-blue-900 text-blue-800 dark:text-blue-200 rounded">Periapical</span>
                                    @endif
                                    @if($triage->coronal)
                                        <span class="px-2 py-1 text-xs bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-200 rounded">Coronal</span>
                                    @endif
                                    @if($triage->occlusal)
                                        <span class="px-2 py-1 text-xs bg-yellow-100 dark:bg-yellow-900 text-yellow-800 dark:text-yellow-200 rounded">Occlusal</span>
                                    @endif
                                    @if($triage->extraoral)
                                        <span class="px-2 py-1 text-xs bg-purple-100 dark:bg-purple-900 text-purple-800 dark:text-purple-200 rounded">Extraoral</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                        
                        <!-- Additional Information -->
                        <div>
                            <h2 class="text-lg font-medium text-gray-900 dark:text-white mb-4">Información Adicional</h2>
                            
                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Profesor Evaluador</label>
                                <p class="text-gray-900 dark:text-white">
                                    @if($triage->teacher)
                                        {{ $triage->teacher->name }} {{ $triage->teacher->last_name }}
                                    @else
                                        <span class="text-red-500">No asignado</span>
                                    @endif
                                </p>
                            </div>
                            
                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Aprobación del Profesor</label>
                                @if($triage->teacher_seal)
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200">
                                        Aprobado
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200">
                                        Pendiente
                                    </span>
                                @endif
                            </div>
                            
                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Tratamiento</label>
                                <p class="text-gray-900 dark:text-white">
                                    {{ $triage->treatment == 'emergency' ? 'Emergencia' : 'Consecutivo' }}
                                </p>
                            </div>
                        </div>
                    </div>
                    
                    <!-- ANAMNESIS -->
                    <div class="mt-8">
                        <h2 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">ANAMNESIS</h2>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Motivo de la consulta</label>
                                <p class="text-gray-900 dark:text-white whitespace-pre-line">{{ $triage->reason_visit }}</p>
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Historia de la enfermedad actual</label>
                                <p class="text-gray-900 dark:text-white whitespace-pre-line">{{ $triage->history_present }}</p>
                            </div>
                        </div>
                    </div>
                    
                    <!-- EXAMEN CLÍNICO -->
                    <div class="mt-8">
                        <h2 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">EXAMEN CLÍNICO</h2>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Patología Oral -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Patología oral</label>
                                <p class="text-gray-900 dark:text-white">
                                    {{ $triage->oral_pathology ? 'Sí' : 'No' }}
                                </p>
                                @if($triage->oral_pathology)
                                    <div class="mt-2">
                                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Descripción</label>
                                        <p class="text-gray-900 dark:text-white whitespace-pre-line">{{ $triage->description_oral_pathology }}</p>
                                    </div>
                                @endif
                            </div>
                            
                            <!-- Periodontología -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Periodontología</label>
                                <p class="text-gray-900 dark:text-white">
                                    @switch($triage->periodontology)
                                        @case('none') Ninguno @break
                                        @case('low_complexity') Baja complejidad @break
                                        @case('high_complexity') Alta complejidad @break
                                    @endswitch
                                </p>
                                @if($triage->periodontology != 'none')
                                    <div class="mt-2">
                                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Diagnóstico</label>
                                        <p class="text-gray-900 dark:text-white whitespace-pre-line">{{ $triage->dx_periodontology }}</p>
                                    </div>
                                @endif
                            </div>
                            
                            <!-- Cirugía Oral -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Cirugía Oral</label>
                                <p class="text-gray-900 dark:text-white">
                                    @switch($triage->oral_surgery)
                                        @case('none') Ninguno @break
                                        @case('simple') Simple @break
                                        @case('complex') Compleja @break
                                        @case('biopsy') Biopsia @break
                                    @endswitch
                                </p>
                                @if($triage->oral_surgery != 'none')
                                    <div class="mt-2">
                                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Observaciones</label>
                                        <p class="text-gray-900 dark:text-white whitespace-pre-line">{{ $triage->observations_oral_surgery }}</p>
                                    </div>
                                @endif
                            </div>
                            
                            <!-- Endodoncia -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Endodoncia</label>
                                <p class="text-gray-900 dark:text-white">
                                    @switch($triage->endodontic)
                                        @case('none') Ninguno @break
                                        @case('single_root') Monoradicular @break
                                        @case('multi_root') Multirradicular @break
                                        @case('double_root') Birradicular @break
                                    @endswitch
                                </p>
                                @if($triage->endodontic != 'none')
                                    <div class="mt-2">
                                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Observaciones</label>
                                        <p class="text-gray-900 dark:text-white whitespace-pre-line">{{ $triage->observations_endodontic }}</p>
                                    </div>
                                @endif
                            </div>
                            
                            <!-- Rehabilitación Protésica -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Rehabilitación Protésica</label>
                                <p class="text-gray-900 dark:text-white">
                                    @switch($triage->prosthetic_rehabilitation)
                                        @case('none') Ninguno @break
                                        @case('total_bimaxillary') Total bimaxilar @break
                                        @case('total_unimaxillary') Total unimaxilar @break
                                        @case('removable_tooth_supported') Removible dentosoportada @break
                                        @case('tooth_supported') Dentosoportada @break
                                        @case('crown') Corona @break
                                        @case('fixed_abutment') Puente fijo @break
                                    @endswitch
                                </p>
                                @if($triage->prosthetic_rehabilitation != 'none')
                                    <div class="mt-2">
                                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Observaciones</label>
                                        <p class="text-gray-900 dark:text-white whitespace-pre-line">{{ $triage->observations_prosthetic_rehabilitation }}</p>
                                    </div>
                                @endif
                            </div>
                            
                            <!-- Solicitud de radiografías -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Solicitud de radiografías</label>
                                <p class="text-gray-900 dark:text-white whitespace-pre-line">{{ $triage->X_ray_request }}</p>
                            </div>
                            
                            <!-- Diagnóstico del odontograma -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Diagnóstico del odontodiagrama</label>
                                <p class="text-gray-900 dark:text-white whitespace-pre-line">{{ $triage->dx_odontogram }}</p>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Odontogram -->
                    <div class="mt-8">
                        <h2 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Odontodiagrama</h2>
                        
                        <div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-lg p-4">
                            <!-- Permanent Teeth (Adults) -->
                            <div class="mb-8">
                                <h4 class="text-lg font-medium text-center text-gray-900 dark:text-white mb-4">Dientes Permanentes (Adultos)</h4>
                                <p class="text-sm font-medium text-center text-gray-900 dark:text-white mb-4">Arco Superior</p>

                                <!-- Upper Jaw -->
                                <div class="flex flex-col md:flex-row justify-center space-y-2 md:space-y-0 md:space-x-4">
                                    <!-- Left side -->
                                    <div class="grid grid-cols-4 sm:grid-cols-8 gap-1 justify-items-center">
                                        @foreach(['18', '17', '16', '15', '14', '13', '12', '11'] as $tooth)
                                            <div class="flex flex-col items-center">
                                                <span class="text-xs font-medium text-gray-500 dark:text-gray-400 mb-1">{{ $tooth }}</span>
                                                <div class="w-8 h-8 md:w-10 md:h-10 flex items-center justify-center border rounded" title="{{ $tooth }} - {{ $triage->teeth_data[$tooth] ?? 'Saludable' }}">
                                                    <img 
                                                        src="{{ asset('storage/teeth/' . $this->getImageName($triage->teeth_data[$tooth] ?? 'Saludable') . '.png') }}" 
                                                        alt="{{ $triage->teeth_data[$tooth] ?? 'Saludable' }}" 
                                                        class="w-6 h-6 md:w-8 md:h-8"
                                                    >
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                    
                                    <!-- Right side -->
                                    <div class="grid grid-cols-4 sm:grid-cols-8 gap-1 justify-items-center">
                                        @foreach(['21', '22', '23', '24', '25', '26', '27', '28'] as $tooth)
                                            <div class="flex flex-col items-center">
                                                <span class="text-xs font-medium text-gray-500 dark:text-gray-400 mb-1">{{ $tooth }}</span>
                                                <div class="w-8 h-8 md:w-10 md:h-10 flex items-center justify-center border rounded" title="{{ $tooth }} - {{ $triage->teeth_data[$tooth] ?? 'Saludable' }}">
                                                    <img 
                                                        src="{{ asset('storage/teeth/' . $this->getImageName($triage->teeth_data[$tooth] ?? 'Saludable') . '.png') }}" 
                                                        alt="{{ $triage->teeth_data[$tooth] ?? 'Saludable' }}" 
                                                        class="w-6 h-6 md:w-8 md:h-8"
                                                    >
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                                <p class="text-sm font-medium text-center text-gray-900 dark:text-white mt-4">Arco Inferior</p>

                                <!-- Lower Jaw -->
                                <div class="flex flex-col md:flex-row justify-center space-y-2 md:space-y-0 md:space-x-4 mt-4">
                                    <!-- Left side -->
                                    <div class="grid grid-cols-4 sm:grid-cols-8 gap-1 justify-items-center">
                                        @foreach(['48', '47', '46', '45', '44', '43', '42', '41'] as $tooth)
                                            <div class="flex flex-col items-center">
                                                <span class="text-xs font-medium text-gray-500 dark:text-gray-400 mb-1">{{ $tooth }}</span>
                                                <div class="w-8 h-8 md:w-10 md:h-10 flex items-center justify-center border rounded" title="{{ $tooth }} - {{ $triage->teeth_data[$tooth] ?? 'Saludable' }}">
                                                    <img 
                                                        src="{{ asset('storage/teeth/' . $this->getImageName($triage->teeth_data[$tooth] ?? 'Saludable') . '.png') }}" 
                                                        alt="{{ $triage->teeth_data[$tooth] ?? 'Saludable' }}" 
                                                        class="w-6 h-6 md:w-8 md:h-8"
                                                    >
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                    
                                    <!-- Right side -->
                                    <div class="grid grid-cols-4 sm:grid-cols-8 gap-1 justify-items-center">
                                        @foreach(['31', '32', '33', '34', '35', '36', '37', '38'] as $tooth)
                                            <div class="flex flex-col items-center">
                                                <span class="text-xs font-medium text-gray-500 dark:text-gray-400 mb-1">{{ $tooth }}</span>
                                                <div class="w-8 h-8 md:w-10 md:h-10 flex items-center justify-center border rounded" title="{{ $tooth }} - {{ $triage->teeth_data[$tooth] ?? 'Saludable' }}">
                                                    <img 
                                                        src="{{ asset('storage/teeth/' . $this->getImageName($triage->teeth_data[$tooth] ?? 'Saludable') . '.png') }}" 
                                                        alt="{{ $triage->teeth_data[$tooth] ?? 'Saludable' }}" 
                                                        class="w-6 h-6 md:w-8 md:h-8"
                                                    >
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Temporary Teeth (Children) -->
                            <div class="mb-8">
                                <h4 class="text-lg font-medium text-center text-gray-900 dark:text-white mb-4">Dientes Temporales (Niños)</h4>
                                <p class="text-sm font-medium text-center text-gray-900 dark:text-white mb-4">Arco Superior</p>

                                <!-- Upper Jaw -->
                                <div class="flex justify-center">
                                    <div class="grid grid-cols-5 sm:grid-cols-10 gap-1 justify-items-center">
                                        @foreach(['55', '54', '53', '52', '51', '61', '62', '63', '64', '65'] as $tooth)
                                            <div class="flex flex-col items-center">
                                                <span class="text-xs font-medium text-gray-500 dark:text-gray-400 mb-1">{{ $tooth }}</span>
                                                <div class="w-8 h-8 md:w-10 md:h-10 flex items-center justify-center border rounded" title="{{ $tooth }} - {{ $triage->teeth_data[$tooth] ?? 'Saludable' }}">
                                                    <img 
                                                        src="{{ asset('storage/teeth/' . $this->getImageName($triage->teeth_data[$tooth] ?? 'Saludable') . '.png') }}" 
                                                        alt="{{ $triage->teeth_data[$tooth] ?? 'Saludable' }}" 
                                                        class="w-6 h-6 md:w-8 md:h-8"
                                                    >
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                                <p class="text-sm font-medium text-center text-gray-900 dark:text-white mt-4">Arco Inferior</p>

                                <!-- Lower Jaw -->
                                <div class="flex justify-center mt-4">
                                    <div class="grid grid-cols-5 sm:grid-cols-10 gap-1 justify-items-center">
                                        @foreach(['85', '84', '83', '82', '81', '71', '72', '73', '74', '75'] as $tooth)
                                            <div class="flex flex-col items-center">
                                                <span class="text-xs font-medium text-gray-500 dark:text-gray-400 mb-1">{{ $tooth }}</span>
                                                <div class="w-8 h-8 md:w-10 md:h-10 flex items-center justify-center border rounded" title="{{ $tooth }} - {{ $triage->teeth_data[$tooth] ?? 'Saludable' }}">
                                                    <img 
                                                        src="{{ asset('storage/teeth/' . $this->getImageName($triage->teeth_data[$tooth] ?? 'Saludable') . '.png') }}" 
                                                        alt="{{ $triage->teeth_data[$tooth] ?? 'Saludable' }}" 
                                                        class="w-6 h-6 md:w-8 md:h-8"
                                                    >
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    @if(!$triage->teacher_seal)
                        <div class="flex justify-end mt-6">
                            <a href="{{ route('triages.update', $triage->id) }}" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition-colors inline-flex items-center gap-2">
                                <span class="h-7 w-7">{{ svg('emoji-pencil') }}</span>
                                Editar Triaje
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <style>
        @media (max-width: 640px) {
            .grid-cols-4 {
                grid-template-columns: repeat(4, minmax(0, 1fr));
            }
            .grid-cols-5 {
                grid-template-columns: repeat(5, minmax(0, 1fr));
            }
            .sm\:grid-cols-10 {
                grid-template-columns: repeat(5, minmax(0, 1fr));
            }
        }
    </style>
</div>