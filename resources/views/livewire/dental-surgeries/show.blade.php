<div>
    <div class="py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center mb-6">
                <h1 class="text-2xl font-semibold text-gray-900 dark:text-white">Operatoria Dental</h1>
                <a href="{{ route('dental-surgeries.index') }}"  class="px-4 py-2 bg-purple-600 text-white rounded-md hover:bg-purple-700 transition-colors inline-flex items-center gap-2">
                    <span class="h-7 w-7">{{ svg('emoji-tooth') }}</span>
                    Volver a Operatorias Dentales
                </a>
            </div>
            
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Basic Information -->
                        <div>
                            <h2 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Información Básica</h2>
                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Historia Operatoria Dental (OD)</label>
                                <p class="text-gray-900 dark:text-white">HOD {{ $dentalSurgery->surgeries_history }}</p>
                            </div>
                            
                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Paciente</label>
                                <p class="text-gray-900 dark:text-white">{{ $dentalSurgery->patient->first_name }} {{ $dentalSurgery->patient->last_name }} - C.I. {{ $dentalSurgery->patient->dni }} </p>
                            </div>

                             <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Historia Paciente</label>
                                <p class="text-gray-900 dark:text-white">pac. {{ $dentalSurgery->patient->medical_history }}</p>
                            </div>
                            
                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Estudiante Responsable</label>
                                <p class="text-gray-900 dark:text-white">
                                    @if($dentalSurgery->student)
                                   {{ $dentalSurgery->student->name }} {{ $dentalSurgery->student->last_name }} - C.I. {{ $dentalSurgery->student->dni }} <br> {{ $dentalSurgery->student->academic_year}} Sección {{ $dentalSurgery->student->academic_section}} 

                                    @else
                                        <span class="text-red-500">No asignado</span>
                                    @endif
                                </p>
                            </div>
                        </div>
                        
                        <!-- Additional Information -->
                        <div>
                            <h2 class="text-lg font-medium text-gray-900 dark:text-white mb-4">Información Adicional</h2>
                            
                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Profesor Evaluador</label>
                                <p class="text-gray-900 dark:text-white">
                                    @if($dentalSurgery->teacher)
                                        {{ $dentalSurgery->teacher->name }} {{ $dentalSurgery->teacher->last_name }}
                                    @else
                                        <span class="text-red-500">No asignado</span>
                                    @endif
                                </p>
                            </div>
                            
                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Aprobación del Profesor</label>
                                @if($dentalSurgery->teacher_seal)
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
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Evaluación</label>
                                <p class="text-gray-900 dark:text-white">{{ $dentalSurgery->evaluation ?? 'N/A' }}</p>
                            </div>
                            
                            <!-- Observations -->
                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Observaciones</label>
                                <p class="text-gray-900 dark:text-white whitespace-pre-line">{{ $dentalSurgery->observations ?? __(' ') }}</p>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Odontogram -->
                    <div class="mt-8">
                        <h2 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Exámen Clínico Bucal (Odontodiagrama)</h2>
                        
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
                                                <div class="w-8 h-8 md:w-10 md:h-10 flex items-center justify-center border rounded" title="{{ $tooth }} - {{ $dentalSurgery->teeth_data[$tooth] ?? 'Saludable' }}">
                                                    <img 
                                                        src="{{ asset('storage/teeth/' . $this->getImageName($dentalSurgery->teeth_data[$tooth] ?? 'Saludable') . '.png') }}" 
                                                        alt="{{ $dentalSurgery->teeth_data[$tooth] ?? 'Saludable' }}" 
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
                                                <div class="w-8 h-8 md:w-10 md:h-10 flex items-center justify-center border rounded" title="{{ $tooth }} - {{ $dentalSurgery->teeth_data[$tooth] ?? 'Saludable' }}">
                                                    <img 
                                                        src="{{ asset('storage/teeth/' . $this->getImageName($dentalSurgery->teeth_data[$tooth] ?? 'Saludable') . '.png') }}" 
                                                        alt="{{ $dentalSurgery->teeth_data[$tooth] ?? 'Saludable' }}" 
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
                                                <div class="w-8 h-8 md:w-10 md:h-10 flex items-center justify-center border rounded" title="{{ $tooth }} - {{ $dentalSurgery->teeth_data[$tooth] ?? 'Saludable' }}">
                                                    <img 
                                                        src="{{ asset('storage/teeth/' . $this->getImageName($dentalSurgery->teeth_data[$tooth] ?? 'Saludable') . '.png') }}" 
                                                        alt="{{ $dentalSurgery->teeth_data[$tooth] ?? 'Saludable' }}" 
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
                                                <div class="w-8 h-8 md:w-10 md:h-10 flex items-center justify-center border rounded" title="{{ $tooth }} - {{ $dentalSurgery->teeth_data[$tooth] ?? 'Saludable' }}">
                                                    <img 
                                                        src="{{ asset('storage/teeth/' . $this->getImageName($dentalSurgery->teeth_data[$tooth] ?? 'Saludable') . '.png') }}" 
                                                        alt="{{ $dentalSurgery->teeth_data[$tooth] ?? 'Saludable' }}" 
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
                                                <div class="w-8 h-8 md:w-10 md:h-10 flex items-center justify-center border rounded" title="{{ $tooth }} - {{ $dentalSurgery->teeth_data[$tooth] ?? 'Saludable' }}">
                                                    <img 
                                                        src="{{ asset('storage/teeth/' . $this->getImageName($dentalSurgery->teeth_data[$tooth] ?? 'Saludable') . '.png') }}" 
                                                        alt="{{ $dentalSurgery->teeth_data[$tooth] ?? 'Saludable' }}" 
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
                                                <div class="w-8 h-8 md:w-10 md:h-10 flex items-center justify-center border rounded" title="{{ $tooth }} - {{ $dentalSurgery->teeth_data[$tooth] ?? 'Saludable' }}">
                                                    <img 
                                                        src="{{ asset('storage/teeth/' . $this->getImageName($dentalSurgery->teeth_data[$tooth] ?? 'Saludable') . '.png') }}" 
                                                        alt="{{ $dentalSurgery->teeth_data[$tooth] ?? 'Saludable' }}" 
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
                 @if(!$dentalSurgery->teacher_seal)
                    <div class="flex justify-end mt-6">
                        <a href="{{ route('dental-surgeries.update', $dentalSurgery->id) }}" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition-colors inline-flex items-center gap-2">
                            <span class="h-7 w-7">{{ svg('emoji-pencil') }}</span>
                            Editar Cirugía Dental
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