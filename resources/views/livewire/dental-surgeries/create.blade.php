<div>
    <div class="py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center mb-6">
                <h1 class="text-2xl font-semibold text-gray-900 dark:text-white">Crear Operatoria Dental</h1>
                <a href="{{ route('dental-surgeries.index') }}" class="px-4 py-2 bg-gray-600 text-white rounded-md hover:bg-gray-700 transition-colors">
                    Atrás
                </a>
            </div>
            
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <form wire:submit.prevent="save">
                        @if (session()->has('message'))
                            <div class="mb-4 p-4 bg-green-100 text-green-700 rounded">
                                {{ session('message') }}
                            </div>
                        @endif
                        
                        @if (session()->has('error'))
                            <div class="mb-4 p-4 bg-red-100 text-red-700 rounded">
                                {{ session('error') }}
                            </div>
                        @endif

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Patient Selection -->
                            <div class="mb-6">
                                <label for="patient_dni" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Cédula de Id. del Paciente</label>
                                <input 
                                    wire:model="patient_dni" 
                                    type="text" 
                                    pattern="[0-9]+" 
                                    minlength="7" 
                                    maxlength="9" 
                                    autocomplete="off"
                                    id="patient_dni" 
                                    class="w-full px-4 py-2 border border-gray-300 dark:border-gray-700 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white"
                                    placeholder="Ingrese Cédula de Id. del paciente (7-8 dígitos)"
                                    list="patients"
                                >
                                <datalist id="patients">
                                    @foreach($patients as $patient)
                                        <option value="{{ $patient->dni }}">{{ $patient->first_name }} {{ $patient->last_name }} - {{ $patient->medical_history }}</option>
                                    @endforeach
                                </datalist>
                                @error('patient_dni') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                            </div>
                            
                            <!-- History -->
                            <div class="mb-6">
                                <label for="surgeries_history" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Historia Operatoria Dental (OD)</label>
                                <input 
                                    wire:model="surgeries_history" 
                                    type="number" 
                                    min="0"
                                    autocomplete="off"
                                    id="surgeries_history" 
                                    class="w-full px-4 py-2 border border-gray-300 dark:border-gray-700 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white"
                                >
                                @error('surgeries_history') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        <!-- Asignación -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                            @if(!$isStudent)
                                <div>
                                    <label for="student_user_dni" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Cédula del Estudiante Responsable</label>
                                    <input wire:model="student_user_dni" list="students" id="student_user_dni" type="text" pattern="[0-9]+" minlength="7" maxlength="9" autocomplete="off"
                                           class="w-full px-4 py-2 border border-gray-300 dark:border-gray-700 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white"
                                           placeholder="Ingrese la cédula del estudiante (7-8 dígitos)">
                                    <datalist id="students">
                                        @foreach($students as $student)
                                            <option value="{{ $student->dni }}">{{ $student->name }} {{ $student->last_name }}</option>
                                        @endforeach
                                    </datalist>
                                    @error('student_user_dni') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                                </div>
                            @else
                                <div>
                                    <input type="hidden" wire:model="student_user_dni">
                                </div>
                            @endif
                            
                            <div>
                                @if(!$isTeacher)
                                    <label for="teacher_user_name" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Profesor Evaluador</label>
                                    <input wire:model="teacher_user_name" list="teachers" id="teacher_user_name" type="text" autocomplete="off"
                                           class="w-full px-4 py-2 border border-gray-300 dark:border-gray-700 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white"
                                           placeholder="Busque por nombre y apellido del profesor">
                                    <datalist id="teachers">
                                        @foreach($teachers as $teacher)
                                            <option value="{{ $teacher->name }} {{ $teacher->last_name }}">{{ $teacher->name }} {{ $teacher->last_name }}</option>
                                        @endforeach
                                    </datalist>
                                    @error('teacher_user_name') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                                @else
                                    <input type="hidden" wire:model="teacher_user_name">
                                @endif
                            </div>
                        </div>
                        
                        <!-- Odontogram -->
                        <div class="mb-6">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Exámen Clínico Bucal (Odontodiagrama)</label>
                            
                            <!-- Tooth State Modal -->
                            @if($selectedTooth)
                                <div class="fixed inset-0 bg-gray-500 bg-opacity-75 flex items-center justify-center z-50 p-4 overflow-y-auto">
                                    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-xl p-6 w-full max-w-2xl max-h-[90vh] overflow-y-auto">
                                        <div class="flex justify-between items-center mb-4">
                                            <h3 class="text-lg font-medium text-gray-900 dark:text-white">{{ __('Diente') }} {{ $selectedTooth }} - {{ __('Selecciona Estado') }}</h3>
                                            <button wire:click="$set('selectedTooth', null)" class="text-gray-400 hover:text-gray-500 dark:text-gray-300 dark:hover:text-gray-200">
                                                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                                </svg>
                                            </button>
                                        </div>
                                        
                                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                            @foreach([
                                                'Saludable',
                                                'Caries incipiente',
                                                'Caries moderada / avanzada',
                                                'Obturaciones provisionales',
                                                'Fractura',
                                                'Abrasión / Erosión',
                                                'Atricción',
                                                'Restauración en correctas condiciones',
                                                'Restauración defectuosa / Caries recidiva',
                                                'Sellante indicado',
                                                'Sellante realizado',
                                                'Endodoncia indicada',
                                                'Endodoncia realizada',
                                                'Exodoncia indicada',
                                                'Exodoncia realizada / diente ausente',
                                                'Corona indicada',
                                                'Corona realizada',
                                                'Puente fijo indicado',
                                                'Puente fijo realizado',
                                                'PPR dentosoportada indicada',
                                                'PPR dentosoportada realizada',
                                                'PPR dentomucosoportada indicada',
                                                'PPR dentomucosoportada realizada',
                                                'Protesis total indicada',
                                                'Protesis total realizada',
                                                'Diastema derecha',
                                                'Diastema izquierda',
                                                'Giroversión',
                                                'Migración dentaria',
                                                'Diente en erupción'
                                            ] as $state)
                                                <label class="flex items-center p-2 border rounded hover:bg-gray-100 dark:hover:bg-gray-700 cursor-pointer">
                                                    <div class="flex items-center w-full">
                                                        <input 
                                                            type="radio" 
                                                            wire:model="selectedState" 
                                                            value="{{ $state }}" 
                                                            class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 dark:border-gray-600 dark:bg-gray-700"
                                                        >
                                                        <div class="ml-3 flex items-center">
                                                            <img 
                                                                src="{{ asset('storage/app/teeth/' . $this->getImageName($state) . '.png') }}" 
                                                                alt="{{ $state }}" 
                                                                class="w-8 h-8 mr-2"
                                                            >
                                                            <span class="text-sm text-gray-700 dark:text-gray-300">{{ __($state) }}</span>
                                                        </div>
                                                    </div>
                                                </label>
                                            @endforeach
                                        </div>
                                        
                                        <div class="mt-4 flex justify-end space-x-2">
                                            <button 
                                                type="button"
                                                wire:click="$set('selectedTooth', null)" 
                                                class="px-4 py-2 bg-gray-500 text-white rounded-md hover:bg-gray-600 transition-colors"
                                            >
                                                {{ __('Cancelar') }}
                                            </button>
                                            <button 
                                                type="button" 
                                                wire:click="updateToothState"
                                                class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition-colors"
                                            >
                                                {{ __('Guardar') }}
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            @endif
                            
                            <!-- Odontogram Layout -->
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
                                                    <button 
                                                        type="button" 
                                                        wire:click="selectTooth('{{ $tooth }}')"
                                                        class="w-8 h-8 md:w-10 md:h-10 flex items-center justify-center border rounded hover:bg-gray-100 dark:hover:bg-gray-700"
                                                        title="{{ $tooth }}"
                                                    >
                                                        <img 
                                                            src="{{ asset('storage/teeth/' . $this->getImageName($teeth_data[$tooth] ?? 'Saludable') . '.png') }}" 
                                                            alt="{{ $teeth_data[$tooth] ?? 'Saludable' }}" 
                                                            class="w-6 h-6 md:w-8 md:h-8"
                                                        >
                                                    </button>
                                                </div>
                                            @endforeach
                                        </div>
                                        
                                        <!-- Right side -->
                                        <div class="grid grid-cols-4 sm:grid-cols-8 gap-1 justify-items-center">
                                            @foreach(['21', '22', '23', '24', '25', '26', '27', '28'] as $tooth)
                                                <div class="flex flex-col items-center">
                                                    <span class="text-xs font-medium text-gray-500 dark:text-gray-400 mb-1">{{ $tooth }}</span>
                                                    <button 
                                                        type="button" 
                                                        wire:click="selectTooth('{{ $tooth }}')"
                                                        class="w-8 h-8 md:w-10 md:h-10 flex items-center justify-center border rounded hover:bg-gray-100 dark:hover:bg-gray-700"
                                                        title="{{ $tooth }}"
                                                    >
                                                        <img 
                                                            src="{{ asset('storage/teeth/' . $this->getImageName($teeth_data[$tooth] ?? 'Saludable') . '.png') }}" 
                                                            alt="{{ $teeth_data[$tooth] ?? 'Saludable' }}" 
                                                            class="w-6 h-6 md:w-8 md:h-8"
                                                        >
                                                    </button>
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
                                                    <button 
                                                        type="button" 
                                                        wire:click="selectTooth('{{ $tooth }}')"
                                                        class="w-8 h-8 md:w-10 md:h-10 flex items-center justify-center border rounded hover:bg-gray-100 dark:hover:bg-gray-700"
                                                        title="{{ $tooth }}"
                                                    >
                                                        <img 
                                                            src="{{ asset('storage/teeth/' . $this->getImageName($teeth_data[$tooth] ?? 'Saludable') . '.png') }}" 
                                                            alt="{{ $teeth_data[$tooth] ?? 'Saludable' }}" 
                                                            class="w-6 h-6 md:w-8 md:h-8"
                                                        >
                                                    </button>
                                                </div>
                                            @endforeach
                                        </div>
                                        
                                        <!-- Right side -->
                                        <div class="grid grid-cols-4 sm:grid-cols-8 gap-1 justify-items-center">
                                            @foreach(['31', '32', '33', '34', '35', '36', '37', '38'] as $tooth)
                                                <div class="flex flex-col items-center">
                                                    <span class="text-xs font-medium text-gray-500 dark:text-gray-400 mb-1">{{ $tooth }}</span>
                                                    <button 
                                                        type="button" 
                                                        wire:click="selectTooth('{{ $tooth }}')"
                                                        class="w-8 h-8 md:w-10 md:h-10 flex items-center justify-center border rounded hover:bg-gray-100 dark:hover:bg-gray-700"
                                                        title="{{ $tooth }}"
                                                    >
                                                        <img 
                                                            src="{{ asset('storage/teeth/' . $this->getImageName($teeth_data[$tooth] ?? 'Saludable') . '.png') }}" 
                                                            alt="{{ $teeth_data[$tooth] ?? 'Saludable' }}" 
                                                            class="w-6 h-6 md:w-8 md:h-8"
                                                        >
                                                    </button>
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
                                                    <button 
                                                        type="button" 
                                                        wire:click="selectTooth('{{ $tooth }}')"
                                                        class="w-8 h-8 md:w-10 md:h-10 flex items-center justify-center border rounded hover:bg-gray-100 dark:hover:bg-gray-700"
                                                        title="{{ $tooth }}"
                                                    >
                                                        <img 
                                                            src="{{ asset('storage/teeth/' . $this->getImageName($teeth_data[$tooth] ?? 'Saludable') . '.png') }}" 
                                                            alt="{{ $teeth_data[$tooth] ?? 'Saludable' }}" 
                                                            class="w-6 h-6 md:w-8 md:h-8"
                                                        >
                                                    </button>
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
                                                    <button 
                                                        type="button" 
                                                        wire:click="selectTooth('{{ $tooth }}')"
                                                        class="w-8 h-8 md:w-10 md:h-10 flex items-center justify-center border rounded hover:bg-gray-100 dark:hover:bg-gray-700"
                                                        title="{{ $tooth }}"
                                                    >
                                                        <img 
                                                            src="{{ asset('storage/teeth/' . $this->getImageName($teeth_data[$tooth] ?? 'Saludable') . '.png') }}" 
                                                            alt="{{ $teeth_data[$tooth] ?? 'Saludable' }}" 
                                                            class="w-6 h-6 md:w-8 md:h-8"
                                                        >
                                                    </button>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Observations -->
                        <div class="mb-6">
                            <label for="observations" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Observaciones</label>
                            <textarea 
                                wire:model="observations" 
                                id="observations" 
                                rows="3"
                                class="w-full px-4 py-2 border border-gray-300 dark:border-gray-700 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white"
                            ></textarea>
                            @error('observations') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                        </div>
                        
                        <!-- Evaluation -->
                        <div class="mb-6">
                            <label for="evaluation" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Evaluación</label>
                            <input 
                                wire:model="evaluation" 
                                type="text" 
                                id="evaluation" 
                                autocomplete="off"
                                class="w-full px-4 py-2 border border-gray-300 dark:border-gray-700 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white"
                            >
                            @error('evaluation') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                        </div>
                        
                        <div class="flex justify-end">
                            <button 
                                type="submit" 
                                class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition-colors focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2"
                            >
                                Crear Operatoria Dental
                            </button>
                        </div>
                    </form>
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