<div class="py-6">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-semibold text-gray-900 dark:text-white">Exámen Occlusal</h1>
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
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Midline -->
                        <div>
                            <label for="midline" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">{{ __('Línea Media') }}</label>
                            <input 
                                wire:model="midline" 
                                type="text" 
                                id="midline" 
                                @if($patient->teacher_seal == 'true') disabled @endif
                                class="w-full px-4 py-2 border border-gray-300 dark:border-gray-700 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white"
                            >
                            @error('midline') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                        </div>
                        
                        <!-- Right Canine -->
                        <div>
                            <label for="right_canine" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">{{ __('Relación Canina-Derecha') }}</label>
                            <input 
                                wire:model="right_canine" 
                                type="text" 
                                id="right_canine" 
                                @if($patient->teacher_seal == 'true') disabled @endif
                                class="w-full px-4 py-2 border border-gray-300 dark:border-gray-700 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white"
                            >
                            @error('right_canine') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                        </div>
                        
                        <!-- Left Canine -->
                        <div>
                            <label for="left_canine" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">{{ __('Relación Canina-Izquierda') }}</label>
                            <input 
                                wire:model="left_canine" 
                                type="text" 
                                id="left_canine" 
                                @if($patient->teacher_seal == 'true') disabled @endif
                                class="w-full px-4 py-2 border border-gray-300 dark:border-gray-700 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white"
                            >
                            @error('left_canine') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                        </div>
                        
                        <!-- Anterior Guidance -->
                        <div>
                            <label for="anterior_guidance" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">{{ __('Relación de la guía anterior') }}</label>
                            <input 
                                wire:model="anterior_guidance" 
                                type="text" 
                                id="anterior_guidance" 
                                @if($patient->teacher_seal == 'true') disabled @endif
                                class="w-full px-4 py-2 border border-gray-300 dark:border-gray-700 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white"
                            >
                            @error('anterior_guidance') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                        </div>
                        
                        <!-- Overjet/Overbite -->
                        <div>
                            <label for="overjet_overbite" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">{{ __('Overjet/Overbite') }}</label>
                            <input 
                                wire:model="overjet_overbite" 
                                type="text" 
                                id="overjet_overbite" 
                                @if($patient->teacher_seal == 'true') disabled @endif
                                class="w-full px-4 py-2 border border-gray-300 dark:border-gray-700 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white"
                            >
                            @error('overjet_overbite') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                        </div>
                        
                        <!-- Right Molar -->
                        <div>
                            <label for="right_molar" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">{{ __('Relación Molar-Derecha') }}</label>
                            <input 
                                wire:model="right_molar" 
                                type="text" 
                                id="right_molar" 
                                @if($patient->teacher_seal == 'true') disabled @endif
                                class="w-full px-4 py-2 border border-gray-300 dark:border-gray-700 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white"
                            >
                            @error('right_molar') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                        </div>
                        
                        <!-- Left Molar -->
                        <div>
                            <label for="left_molar" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">{{ __('Relación Molar-Izquierda') }}</label>
                            <input 
                                wire:model="left_molar" 
                                type="text" 
                                id="left_molar" 
                                @if($patient->teacher_seal == 'true') disabled @endif
                                class="w-full px-4 py-2 border border-gray-300 dark:border-gray-700 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white"
                            >
                            @error('left_molar') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                        </div>
                        
                        <!-- Bite Type -->
                        <div>
                            <label for="bite_type" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">{{ __('Tipo de Mordida') }}</label>
                            <input 
                                wire:model="bite_type" 
                                type="text" 
                                id="bite_type" 
                                @if($patient->teacher_seal == 'true') disabled @endif
                                class="w-full px-4 py-2 border border-gray-300 dark:border-gray-700 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white"
                            >
                            @error('bite_type') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                        </div>
                        
                        <!-- Profile -->
                        <div>
                            <label for="profile" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">{{ __('Perfil') }}</label>
                            <input 
                                wire:model="profile" 
                                type="text" 
                                id="profile" 
                                @if($patient->teacher_seal == 'true') disabled @endif
                                class="w-full px-4 py-2 border border-gray-300 dark:border-gray-700 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white"
                            >
                            @error('profile') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                        </div>
                        
                        <!-- Crowding -->
                        <div>
                            <label for="crowding" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">{{ __('Apiñamiento') }}</label>
                            <input 
                                wire:model="crowding" 
                                type="text" 
                                id="crowding" 
                                @if($patient->teacher_seal == 'true') disabled @endif
                                class="w-full px-4 py-2 border border-gray-300 dark:border-gray-700 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white"
                            >
                            @error('crowding') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                        </div>
                        
                        <!-- Diastemas -->
                        <div>
                            <label for="diastemas" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">{{ __('Diastemas') }}</label>
                            <input 
                                wire:model="diastemas" 
                                type="text" 
                                id="diastemas" 
                                @if($patient->teacher_seal == 'true') disabled @endif
                                class="w-full px-4 py-2 border border-gray-300 dark:border-gray-700 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white"
                            >
                            @error('diastemas') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                        </div>
                    </div>
                    
                    <div class="flex justify-end space-x-4">
                        <a 
                            href="{{ route('mandibular-disorders.update', $patient_id) }}"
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
                </form>
            </div>
        </div>
    </div>
</div>