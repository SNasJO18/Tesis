<div>
    <div class="py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center mb-6">
                <h1 class="text-2xl font-semibold text-gray-900 dark:text-white">Crear Triaje</h1>
                <a href="{{ route('triages.index') }}" class="px-4 py-2 bg-gray-600 text-white rounded-md hover:bg-gray-700 transition-colors">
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
                                    id="patient_dni" 
                                    autocomplete="off"
                                    class="w-full px-4 py-2 border border-gray-300 dark:border-gray-700 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white"
                                    placeholder="Ingrese Cédula de Id. del paciente (7-9 dígitos)"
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
                                <label for="triage_history" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Historia Triaje (HT)</label>
                                <input 
                                    wire:model="triage_history" 
                                    type="number" 
                                    min="1"
                                    autocomplete="off"
                                    id="triage_history" 
                                    class="w-full px-4 py-2 border border-gray-300 dark:border-gray-700 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white"
                                >
                                @error('triage_history') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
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

                        <!-- ANAMNESIS -->
                        <div class="mb-6">
                            <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">ANAMNESIS</h3>
                            
                            <div class="mb-4">
                                <label for="reason_visit" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Motivo de la consulta</label>
                                <textarea 
                                    wire:model="reason_visit" 
                                    id="reason_visit" 
                                    rows="3"
                                    class="w-full px-4 py-2 border border-gray-300 dark:border-gray-700 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white"
                                ></textarea>
                                @error('reason_visit') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                            </div>
                            
                            <div class="mb-4">
                                <label for="history_present" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Historia de la enfermedad actual</label>
                                <textarea 
                                    wire:model="history_present" 
                                    id="history_present" 
                                    rows="3"
                                    class="w-full px-4 py-2 border border-gray-300 dark:border-gray-700 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white"
                                ></textarea>
                                @error('history_present') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        <!-- EXAMEN CLINICO -->
                        <div class="mb-6">
                            <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">EXAMEN CLÍNICO</h3>
                            
                            <!-- Tratamiento -->
                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Tratamiento</label>
                                <div class="flex space-x-4">
                                    <label class="inline-flex items-center">
                                        <input type="radio" wire:model="treatment" value="emergency" class="text-blue-600 focus:ring-blue-500 dark:bg-gray-700 dark:border-gray-600">
                                        <span class="ml-2 text-gray-700 dark:text-gray-300 text-lg">Emergencia</span>
                                    </label>
                                    <label class="inline-flex items-center">
                                        <input type="radio" wire:model="treatment" value="consecutive" class="text-blue-600 focus:ring-blue-500 dark:bg-gray-700 dark:border-gray-600">
                                        <span class="ml-2 text-gray-700 dark:text-gray-300 text-lg">Consecutivo</span>
                                    </label>
                                </div>
                                @error('treatment') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                            </div>
                            
                            <!-- Patología Oral -->
                            <div class="mb-4">
                                <label class="inline-flex items-center">
                                    <input type="checkbox" wire:model="oral_pathology" class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-offset-0 focus:ring-blue-200 focus:ring-opacity-50 dark:bg-gray-700 dark:border-gray-600">
                                    <span class="ml-2 text-lg font-medium text-gray-700 dark:text-gray-300">Patología oral</span>
                                </label>
                                @if($oral_pathology)
                                    <div class="mt-2">
                                        <label for="description_oral_pathology" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Descripción</label>
                                        <textarea 
                                            wire:model="description_oral_pathology" 
                                            id="description_oral_pathology" 
                                            rows="2"
                                            class="w-full px-4 py-2 border border-gray-300 dark:border-gray-700 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white"
                                        ></textarea>
                                        @error('description_oral_pathology') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                                    </div>
                                @endif
                            </div>
                            
                            <!-- Periodontología -->
                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Periodontología</label>
                                <select wire:model="periodontology" class="w-full px-4 py-2 border border-gray-300 dark:border-gray-700 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white">
                                    <option value="none">Ninguno</option>
                                    <option value="low_complexity">Baja complejidad</option>
                                    <option value="high_complexity">Alta complejidad</option>
                                </select>
                                @if($periodontology != 'none')
                                    <div class="mt-2">
                                        <label for="dx_periodontology" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Diagnóstico</label>
                                        <textarea 
                                            wire:model="dx_periodontology" 
                                            id="dx_periodontology" 
                                            rows="2"
                                            class="w-full px-4 py-2 border border-gray-300 dark:border-gray-700 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white"
                                        ></textarea>
                                        @error('dx_periodontology') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                                    </div>
                                @endif
                            </div>
                            
                            <!-- Cirugía Oral -->
                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Cirugía Oral</label>
                                <select wire:model="oral_surgery" class="w-full px-4 py-2 border border-gray-300 dark:border-gray-700 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white">
                                    <option value="none">Ninguno</option>
                                    <option value="simple">Simple</option>
                                    <option value="complex">Compleja</option>
                                    <option value="biopsy">Biopsia</option>
                                </select>
                                @if($oral_surgery != 'none')
                                    <div class="mt-2">
                                        <label for="observations_oral_surgery" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Observaciones</label>
                                        <textarea 
                                            wire:model="observations_oral_surgery" 
                                            id="observations_oral_surgery" 
                                            rows="2"
                                            class="w-full px-4 py-2 border border-gray-300 dark:border-gray-700 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white"
                                        ></textarea>
                                        @error('observations_oral_surgery') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                                    </div>
                                @endif
                            </div>
                            
                            <!-- Endodoncia -->
                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Endodoncia</label>
                                <select wire:model="endodontic" class="w-full px-4 py-2 border border-gray-300 dark:border-gray-700 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white">
                                    <option value="none">Ninguno</option>
                                    <option value="single_root">Monoradicular</option>
                                    <option value="multi_root">Multirradicular</option>
                                    <option value="double_root">Birradicular</option>
                                </select>
                                @if($endodontic != 'none')
                                    <div class="mt-2">
                                        <label for="observations_endodontic" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Observaciones</label>
                                        <textarea 
                                            wire:model="observations_endodontic" 
                                            id="observations_endodontic" 
                                            rows="2"
                                            class="w-full px-4 py-2 border border-gray-300 dark:border-gray-700 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white"
                                        ></textarea>
                                        @error('observations_endodontic') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                                    </div>
                                @endif
                            </div>
                            
                            <!-- Rehabilitación Protésica -->
                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Rehabilitación Protésica</label>
                                <select wire:model="prosthetic_rehabilitation" class="w-full px-4 py-2 border border-gray-300 dark:border-gray-700 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white">
                                    <option value="none">Ninguno</option>
                                    <option value="total_bimaxillary">Total bimaxilar</option>
                                    <option value="total_unimaxillary">Total unimaxilar</option>
                                    <option value="removable_tooth_supported">Removible dentosoportada</option>
                                    <option value="tooth_supported">Dentosoportada</option>
                                    <option value="crown">Corona</option>
                                    <option value="fixed_abutment">Puente fijo</option>
                                </select>
                                @if($prosthetic_rehabilitation != 'none')
                                    <div class="mt-2">
                                        <label for="observations_prosthetic_rehabilitation" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Observaciones</label>
                                        <textarea 
                                            wire:model="observations_prosthetic_rehabilitation" 
                                            id="observations_prosthetic_rehabilitation" 
                                            rows="2"
                                            class="w-full px-4 py-2 border border-gray-300 dark:border-gray-700 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white"
                                        ></textarea>
                                        @error('observations_prosthetic_rehabilitation') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                                    </div>
                                @endif
                            </div>
                            
                            <!-- Solicitud de radiografías -->
                            <div class="mb-4">
                                <label for="X_ray_request" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Solicitud de radiografías</label>
                                <textarea 
                                    wire:model="X_ray_request" 
                                    id="X_ray_request" 
                                    rows="2"
                                    class="w-full px-4 py-2 border border-gray-300 dark:border-gray-700 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white"
                                ></textarea>
                                @error('X_ray_request') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                            </div>
                            
                            <!-- Image Types -->
                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Radiografías indicadas</label>
                                <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                                    <label class="inline-flex items-center">
                                        <input type="checkbox" wire:model="periapical" class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-offset-0 focus:ring-blue-200 focus:ring-opacity-50 dark:bg-gray-700 dark:border-gray-600">
                                        <span class="ml-2 text-gray-700 dark:text-gray-300">Periapical</span>
                                    </label>
                                    <label class="inline-flex items-center">
                                        <input type="checkbox" wire:model="coronal" class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-offset-0 focus:ring-blue-200 focus:ring-opacity-50 dark:bg-gray-700 dark:border-gray-600">
                                        <span class="ml-2 text-gray-700 dark:text-gray-300">Coronal</span>
                                    </label>
                                    <label class="inline-flex items-center">
                                        <input type="checkbox" wire:model="occlusal" class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-offset-0 focus:ring-blue-200 focus:ring-opacity-50 dark:bg-gray-700 dark:border-gray-600">
                                        <span class="ml-2 text-gray-700 dark:text-gray-300">Occlusal</span>
                                    </label>
                                    <label class="inline-flex items-center">
                                        <input type="checkbox" wire:model="extraoral" class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-offset-0 focus:ring-blue-200 focus:ring-opacity-50 dark:bg-gray-700 dark:border-gray-600">
                                        <span class="ml-2 text-gray-700 dark:text-gray-300">Extraoral</span>
                                    </label>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Odontogram -->
                        <div class="mb-6">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Odontodiagrama</label>
                            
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
                                                                src="{{ asset('storage/teeth/' . $this->getImageName($state) . '.png') }}" 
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
                        
                        <!-- Diagnóstico del odontograma -->
                        <div class="mb-6">
                            <label for="dx_odontogram" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Diagnóstico del odontodiagrama</label>
                            <textarea 
                                wire:model="dx_odontogram" 
                                id="dx_odontogram" 
                                rows="3"
                                class="w-full px-4 py-2 border border-gray-300 dark:border-gray-700 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white"
                            ></textarea>
                            @error('dx_odontogram') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                        </div>
                        
                        <div class="flex justify-end">
                            <button 
                                type="submit" 
                                class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition-colors focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2"
                            >
                                Crear Triaje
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