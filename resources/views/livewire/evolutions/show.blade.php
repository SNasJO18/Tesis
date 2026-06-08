<div>
    <div class="py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center mb-6">
                <h1 class="text-2xl font-semibold text-gray-900 dark:text-white">Detalles de Evolución</h1>
                <a href="{{ route('evolutions.index') }}" class="px-4 py-2 bg-purple-600 text-white rounded-md hover:bg-purple-700 transition-colors inline-flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M9.707 16.707a1 1 0 01-1.414 0l-6-6a1 1 0 010-1.414l6-6a1 1 0 011.414 1.414L5.414 9H17a1 1 0 110 2H5.414l4.293 4.293a1 1 0 010 1.414z" clip-rule="evenodd" />
                    </svg>
                    Volver a Evoluciones
                </a>
            </div>
            
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Basic Information -->
                        <div>
                            <h2 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Información Básica</h2>
                            
                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Paciente</label>
                                <p class="text-gray-900 dark:text-white">
                                    {{ $evolution->dentalSurgery->patient->first_name }} {{ $evolution->dentalSurgery->patient->last_name }}
                                </p>
                                <p class="text-gray-900 dark:text-white">
                                    C.I. {{ $evolution->dentalSurgery->patient->dni }}
                                </p>
                            </div>

                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Historia Clínica</label>
                                <p class="text-gray-900 dark:text-white">
                                    {{ $evolution->dentalSurgery->patient->medical_history }}
                                </p>
                            </div>
                            
                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Cirugía Relacionada</label>
                                <p class="text-gray-900 dark:text-white">
                                    {{ $evolution->dentalSurgery->surgeries_history }}
                                </p>
                            </div>
                        </div>
                        
                        <!-- Additional Information -->
                        <div>
                            <h2 class="text-lg font-medium text-gray-900 dark:text-white mb-4">Información Adicional</h2>
                            
                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Estudiante Responsable</label>
                                <p class="text-gray-900 dark:text-white">
                                    @if($evolution->dentalSurgery->student)
                                        {{ $evolution->dentalSurgery->student->name }} {{ $evolution->dentalSurgery->student->last_name }}
                                        <br>C.I. {{ $evolution->dentalSurgery->student->dni }}
                                    @else
                                        <span class="text-red-500">No asignado</span>
                                    @endif
                                </p>
                            </div>
                            
                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Profesor Evaluador</label>
                                <p class="text-gray-900 dark:text-white">
                                    @if($evolution->dentalSurgery->teacher)
                                        {{ $evolution->dentalSurgery->teacher->name }} {{ $evolution->dentalSurgery->teacher->last_name }}
                                    @else
                                        <span class="text-red-500">No asignado</span>
                                    @endif
                                </p>
                            </div>
                            
                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Aprobación</label>
                                @if($evolution->dentalSurgery->teacher_seal)
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200">
                                        Aprobado
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200">
                                        Pendiente
                                    </span>
                                @endif
                            </div>
                        </div>
                    </div>
                    
                    <!-- Evolution Text -->
                    <div class="mt-6">
                        <h2 class="text-lg font-semibold text-gray-900 dark:text-white mb-2">Evolución</h2>
                        <div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-lg p-4">
                            <p class="text-gray-900 dark:text-white whitespace-pre-line">{{ $evolution->evolution_text }}</p>
                        </div>
                    </div>
                    
                    <!-- Observations -->
                    @if($evolution->observations)
                    <div class="mt-6">
                        <h2 class="text-lg font-semibold text-gray-900 dark:text-white mb-2">Observaciones</h2>
                        <div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-lg p-4">
                            <p class="text-gray-900 dark:text-white whitespace-pre-line">{{ $evolution->observations }}</p>
                        </div>
                    </div>
                    @endif
                    
                    <!-- Odontogram -->
                    @if(!empty($evolution->teeth_status))
                    <div class="mt-8">
                        <h2 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Evolución estado dental (Odontodiagrama)</h2>
                        
                        <div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-lg p-4">
                            <!-- Permanent Teeth (Adults) -->
                            <div class="mb-8">
                                <h4 class="text-lg font-medium text-center text-gray-900 dark:text-white mb-4">Dientes Permanentes (Adultos)</h4>
                                <!-- Upper Jaw -->
                                <div class="flex flex-col md:flex-row justify-center space-y-2 md:space-y-0 md:space-x-4">
                                    <!-- Left side -->
                                    <div class="grid grid-cols-4 sm:grid-cols-8 gap-1 justify-items-center">
                                        @foreach(['18', '17', '16', '15', '14', '13', '12', '11'] as $tooth)
                                            <div class="flex flex-col items-center">
                                                <span class="text-xs font-medium text-gray-500 dark:text-gray-400 mb-1">{{ $tooth }}</span>
                                                <div class="w-8 h-8 md:w-10 md:h-10 flex items-center justify-center border rounded" title="{{ $tooth }} - {{ $evolution->teeth_status[$tooth] ?? 'Saludable' }}">
                                                    <img 
                                                        src="{{ asset('storage/teeth/' . $this->getImageName($evolution->teeth_status[$tooth] ?? 'Saludable') . '.png') }}" 
                                                        alt="{{ $evolution->teeth_status[$tooth] ?? 'Saludable' }}" 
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
                                                <div class="w-8 h-8 md:w-10 md:h-10 flex items-center justify-center border rounded" title="{{ $tooth }} - {{ $evolution->teeth_status[$tooth] ?? 'Saludable' }}">
                                                    <img 
                                                        src="{{ asset('storage/teeth/' . $this->getImageName($evolution->teeth_status[$tooth] ?? 'Saludable') . '.png') }}" 
                                                        alt="{{ $evolution->teeth_status[$tooth] ?? 'Saludable' }}" 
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
                                                <div class="w-8 h-8 md:w-10 md:h-10 flex items-center justify-center border rounded" title="{{ $tooth }} - {{ $evolution->teeth_status[$tooth] ?? 'Saludable' }}">
                                                    <img 
                                                        src="{{ asset('storage/teeth/' . $this->getImageName($evolution->teeth_status[$tooth] ?? 'Saludable') . '.png') }}" 
                                                        alt="{{ $evolution->teeth_status[$tooth] ?? 'Saludable' }}" 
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
                                                <div class="w-8 h-8 md:w-10 md:h-10 flex items-center justify-center border rounded" title="{{ $tooth }} - {{ $evolution->teeth_status[$tooth] ?? 'Saludable' }}">
                                                    <img 
                                                        src="{{ asset('storage/teeth/' . $this->getImageName($evolution->teeth_status[$tooth] ?? 'Saludable') . '.png') }}" 
                                                        alt="{{ $evolution->teeth_status[$tooth] ?? 'Saludable' }}" 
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
                                                <div class="w-8 h-8 md:w-10 md:h-10 flex items-center justify-center border rounded" title="{{ $tooth }} - {{ $evolution->teeth_status[$tooth] ?? 'Saludable' }}">
                                                    <img 
                                                        src="{{ asset('storage/teeth/' . $this->getImageName($evolution->teeth_status[$tooth] ?? 'Saludable') . '.png') }}" 
                                                        alt="{{ $evolution->teeth_status[$tooth] ?? 'Saludable' }}" 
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
                                                <div class="w-8 h-8 md:w-10 md:h-10 flex items-center justify-center border rounded" title="{{ $tooth }} - {{ $evolution->teeth_status[$tooth] ?? 'Saludable' }}">
                                                    <img 
                                                        src="{{ asset('storage/teeth/' . $this->getImageName($evolution->teeth_status[$tooth] ?? 'Saludable') . '.png') }}" 
                                                        alt="{{ $evolution->teeth_status[$tooth] ?? 'Saludable' }}" 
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
                    @endif
                    
                    @if(!$evolution->dentalSurgery->teacher_seal)
                    <div class="flex justify-end mt-6">
                        <a href="{{ route('evolutions.update', $evolution->id) }}" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition-colors inline-flex items-center gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                <path d="M13.586 3.586a2 2 0 112.828 2.828l-.793.793-2.828-2.828.793-.793zM11.379 5.793L3 14.172V17h2.828l8.38-8.379-2.83-2.828z" />
                            </svg>
                            Editar Evolución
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