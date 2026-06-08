<div>
    <div class="py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center mb-6">
                <h1 class="text-2xl font-semibold text-gray-900 dark:text-white">Historia Imagenología (HRx Imagen)</h1>
                <a href="{{ route('rx-images.index') }}"  class="px-4 py-2 bg-purple-600 text-white rounded-md hover:bg-purple-700 transition-colors inline-flex items-center gap-2">
                    <span class="h-7 w-7">{{ svg('emoji-x-ray') }}</span>
                    Volver a Rx Imagen
                </a>
            </div>
            
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Basic Information -->
                        <div>
                            <h2 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Información Básica</h2>
                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Historia Imagenología</label>
                                <p class="text-gray-900 dark:text-white">HRx {{ $rxImage->rx_images_history }}</p>
                            </div>
                            
                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Paciente</label>
                                <p class="text-gray-900 dark:text-white">{{ $rxImage->patient->first_name }} {{ $rxImage->patient->last_name }} - C.I. {{ $rxImage->patient->dni }} </p>
                            </div>

                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Historia Paciente</label>
                                <p class="text-gray-900 dark:text-white">pac. {{ $rxImage->patient->medical_history }}</p>
                            </div>
                            
                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Estudiante Responsable</label>
                                <p class="text-gray-900 dark:text-white">
                                    @if($rxImage->student)
                                        {{ $rxImage->student->name }} {{ $rxImage->student->last_name }} - C.I. {{ $rxImage->student->dni }} <br> {{ $rxImage->student->academic_year}} Sección {{ $rxImage->student->academic_section}} 
                                    @else
                                        <span class="text-red-500">No asignado</span>
                                    @endif
                                </p>
                            </div>
                          
                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Imagenología indicada por el docente</label>
                                <div class="flex flex-wrap gap-2 mt-1">
                                    @if($rxImage->periapical)
                                        <span class="px-2 py-1 text-xs bg-blue-100 dark:bg-blue-900 text-blue-800 dark:text-blue-200 rounded">Periapical</span>
                                    @endif
                                    @if($rxImage->coronal)
                                        <span class="px-2 py-1 text-xs bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-200 rounded">Coronal</span>
                                    @endif
                                    @if($rxImage->occlusal)
                                        <span class="px-2 py-1 text-xs bg-yellow-100 dark:bg-yellow-900 text-yellow-800 dark:text-yellow-200 rounded">Occlusal</span>
                                    @endif
                                    @if($rxImage->extraoral)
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
                                    @if($rxImage->teacher)
                                        {{ $rxImage->teacher->name }} {{ $rxImage->teacher->last_name }}
                                    @else
                                        <span class="text-red-500">No asignado</span>
                                    @endif
                                </p>
                            </div>
                            
                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Aprobación del Profesor</label>
                                @if($rxImage->teacher_seal)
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
                                <p class="text-gray-900 dark:text-white">{{ $rxImage->evaluation ?? 'N/A' }}</p>
                            </div>
                            
                            <!-- Interpretations -->
                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Interpretación imagenológica</label>
                                <p class="text-gray-900 dark:text-white whitespace-pre-line">{{ $rxImage->interpretation ?? __(' ') }}</p>
                            </div>
                            
                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Imagenologías especiales (Interpretación)</label>
                                <p class="text-gray-900 dark:text-white whitespace-pre-line">{{ $rxImage->interpretation_special ?? __(' ') }}</p>
                            </div>
                        </div>
                    </div>
                    
                    <!-- RX Images -->
                    <div class="mt-8 grid grid-cols-1 md:grid-cols-2 gap-6">
                        @if($rxImage->rx_panoramic)
                            <div>
                                <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-2">Rx Panorámica</h3>
                                <img src="{{ asset('storage/' . $rxImage->rx_panoramic) }}" alt="Rx Panorámica" class="w-full rounded-lg shadow-md">
                            </div>
                        @endif
                        
                        @if($rxImage->rx_periapical)
                            <div>
                                <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-2">Rx Periapical</h3>
                                <img src="{{ asset('storage/' . $rxImage->rx_periapical) }}" alt="Rx Periapical" class="w-full rounded-lg shadow-md">
                            </div>
                        @endif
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
                                                <div class="w-8 h-8 md:w-10 md:h-10 flex items-center justify-center border rounded" title="{{ $tooth }} - {{ $rxImage->teeth_data[$tooth] ?? 'Saludable' }}">
                                                    <img 
                                                        src="{{ asset('storage/teeth/' . $this->getImageName($rxImage->teeth_data[$tooth] ?? 'Saludable') . '.png') }}" 
                                                        alt="{{ $rxImage->teeth_data[$tooth] ?? 'Saludable' }}" 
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
                                                <div class="w-8 h-8 md:w-10 md:h-10 flex items-center justify-center border rounded" title="{{ $tooth }} - {{ $rxImage->teeth_data[$tooth] ?? 'Saludable' }}">
                                                    <img 
                                                        src="{{ asset('storage/teeth/' . $this->getImageName($rxImage->teeth_data[$tooth] ?? 'Saludable') . '.png') }}" 
                                                        alt="{{ $rxImage->teeth_data[$tooth] ?? 'Saludable' }}" 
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
                                                <div class="w-8 h-8 md:w-10 md:h-10 flex items-center justify-center border rounded" title="{{ $tooth }} - {{ $rxImage->teeth_data[$tooth] ?? 'Saludable' }}">
                                                    <img 
                                                        src="{{ asset('storage/teeth/' . $this->getImageName($rxImage->teeth_data[$tooth] ?? 'Saludable') . '.png') }}" 
                                                        alt="{{ $rxImage->teeth_data[$tooth] ?? 'Saludable' }}" 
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
                                                <div class="w-8 h-8 md:w-10 md:h-10 flex items-center justify-center border rounded" title="{{ $tooth }} - {{ $rxImage->teeth_data[$tooth] ?? 'Saludable' }}">
                                                    <img 
                                                        src="{{ asset('storage/teeth/' . $this->getImageName($rxImage->teeth_data[$tooth] ?? 'Saludable') . '.png') }}" 
                                                        alt="{{ $rxImage->teeth_data[$tooth] ?? 'Saludable' }}" 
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
                                                <div class="w-8 h-8 md:w-10 md:h-10 flex items-center justify-center border rounded" title="{{ $tooth }} - {{ $rxImage->teeth_data[$tooth] ?? 'Saludable' }}">
                                                    <img 
                                                        src="{{ asset('storage/teeth/' . $this->getImageName($rxImage->teeth_data[$tooth] ?? 'Saludable') . '.png') }}" 
                                                        alt="{{ $rxImage->teeth_data[$tooth] ?? 'Saludable' }}" 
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
                                                <div class="w-8 h-8 md:w-10 md:h-10 flex items-center justify-center border rounded" title="{{ $tooth }} - {{ $rxImage->teeth_data[$tooth] ?? 'Saludable' }}">
                                                    <img 
                                                        src="{{ asset('storage/teeth/' . $this->getImageName($rxImage->teeth_data[$tooth] ?? 'Saludable') . '.png') }}" 
                                                        alt="{{ $rxImage->teeth_data[$tooth] ?? 'Saludable' }}" 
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
                    
                    @if(!$rxImage->teacher_seal)
                        <div class="flex justify-end mt-6">
                            <a href="{{ route('rx-images.update', $rxImage->id) }}" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition-colors inline-flex items-center gap-2">
                                <span class="h-7 w-7">{{ svg('emoji-pencil') }}</span>
                                Editar Rx Imagen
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