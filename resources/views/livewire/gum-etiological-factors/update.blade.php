<div class="py-6">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-semibold text-gray-900 dark:text-white">{{ __('Encías - Factores Etiológicos') }}</h1>
            <a href="{{ route('patients.index') }}" class="px-4 py-2 bg-purple-600 text-white rounded-md hover:bg-purple-700 transition-colors inline-flex items-center gap-2">
                <span class="h-7 w-7">{{ svg('emoji-card-index-dividers') }}</span>
                 Volver a Pacientes
            </a>
        </div>
        
        <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6">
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
                <form wire:submit.prevent="update">
                    <!-- Gum Section -->
                    <div class="mb-8">
                        <h2 class="text-xl font-semibold text-gray-900 dark:text-white mb-4">{{ __('Encías') }}</h2>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label for="color_alteration" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">{{ __('Alteración de color') }}</label>
                                <input wire:model="color_alteration" type="text" id="color_alteration" 
                                       @if($patient->teacher_seal == 'true') disabled @endif
                                       class="w-full px-4 py-2 border border-gray-300 dark:border-gray-700 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white">
                                @error('color_alteration') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                            </div>
                            
                            <div>
                                <label for="consistency" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">{{ __('Consistencia') }}</label>
                                <input wire:model="consistency" type="text" id="consistency" 
                                       @if($patient->teacher_seal == 'true') disabled @endif
                                       class="w-full px-4 py-2 border border-gray-300 dark:border-gray-700 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white">
                                @error('consistency') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                            </div>
                            
                            <div>
                                <label for="size" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">{{ __('Tamaño') }}</label>
                                <input wire:model="size" type="text" id="size" 
                                       @if($patient->teacher_seal == 'true') disabled @endif
                                       class="w-full px-4 py-2 border border-gray-300 dark:border-gray-700 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white">
                                @error('size') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                            </div>
                            
                            <div>
                                <label for="appearance" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">{{ __('Apariencia') }}</label>
                                <input wire:model="appearance" type="text" id="appearance" 
                                       @if($patient->teacher_seal == 'true') disabled @endif
                                       class="w-full px-4 py-2 border border-gray-300 dark:border-gray-700 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white">
                                @error('appearance') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                            </div>
                            
                            <div>
                                <label for="bleeding" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">{{ __('Sangrado') }}</label>
                                <input wire:model="bleeding" type="text" id="bleeding" 
                                       @if($patient->teacher_seal == 'true') disabled @endif
                                       class="w-full px-4 py-2 border border-gray-300 dark:border-gray-700 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white">
                                @error('bleeding') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                            </div>
                            
                            <div>
                                <label for="exudate" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">{{ __('Exudado') }}</label>
                                <input wire:model="exudate" type="text" id="exudate" 
                                       @if($patient->teacher_seal == 'true') disabled @endif
                                       class="w-full px-4 py-2 border border-gray-300 dark:border-gray-700 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white">
                                @error('exudate') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                            </div>
                            
                            <div>
                                <label for="pathological_pockets" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">{{ __('Sacos patológicas') }}</label>
                                <input wire:model="pathological_pockets" type="text" id="pathological_pockets" 
                                       @if($patient->teacher_seal == 'true') disabled @endif
                                       class="w-full px-4 py-2 border border-gray-300 dark:border-gray-700 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white">
                                @error('pathological_pockets') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>
                    
                    <!-- Divider -->
                    <div class="border-t border-gray-200 dark:border-gray-700 my-6"></div>
                    
                    <!-- Etiological Factors Section -->
                    <div class="mt-8">
                        <h2 class="text-xl font-semibold text-gray-900 dark:text-white mb-4">{{ __('Factores Etiológicos') }}</h2>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label for="habits" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">{{ __('Hábitos') }}</label>
                                <input wire:model="habits" type="text" id="habits" 
                                       @if($patient->teacher_seal == 'true') disabled @endif
                                       class="w-full px-4 py-2 border border-gray-300 dark:border-gray-700 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white">
                                @error('habits') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                            </div>
                            
                            <div>
                                <label for="plaque" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">{{ __('Placa') }}</label>
                                <input wire:model="plaque" type="text" id="plaque" 
                                       @if($patient->teacher_seal == 'true') disabled @endif
                                       class="w-full px-4 py-2 border border-gray-300 dark:border-gray-700 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white">
                                @error('plaque') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                            </div>
                            
                            <div>
                                <label for="calculus" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">{{ __('Cálculo') }}</label>
                                <input wire:model="calculus" type="text" id="calculus" 
                                       @if($patient->teacher_seal == 'true') disabled @endif
                                       class="w-full px-4 py-2 border border-gray-300 dark:border-gray-700 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white">
                                @error('calculus') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                            </div>
                            
                            <div>
                                <label for="sialometry" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">{{ __('Sialometría') }}</label>
                                <input wire:model="sialometry" type="text" id="sialometry" 
                                       @if($patient->teacher_seal == 'true') disabled @endif
                                       class="w-full px-4 py-2 border border-gray-300 dark:border-gray-700 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white">
                                @error('sialometry') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                            </div>
                            
                            <div>
                                <label for="defective_restorations" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">{{ __('Restauraciones defectuosas') }}</label>
                                <input wire:model="defective_restorations" type="text" id="defective_restorations" 
                                       @if($patient->teacher_seal == 'true') disabled @endif
                                       class="w-full px-4 py-2 border border-gray-300 dark:border-gray-700 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white">
                                @error('defective_restorations') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>
                    
                    <div class="flex justify-end space-x-4">
                        <a 
                            href="{{ route('tissues.update', $patient_id) }}"
                            class="px-4 py-2 bg-amber-500 text-white rounded-md hover:bg-amber-600 transition-colors inline-flex items-center gap-2">
                            <span class="h-7 w-7">{{ svg('emoji-left-arrow') }}</span>
                            Atrás
                        </a>
                        <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition-colors inline-flex items-center gap-2">
                            Siguiente
                            <span class="h-7 w-7">{{ svg('emoji-right-arrow') }}</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>