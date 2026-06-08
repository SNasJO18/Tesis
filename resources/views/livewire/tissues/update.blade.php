<div class="py-6">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-semibold text-gray-900 dark:text-white">Exámen de los Tejidos</h1>
               <a href="{{ route('patients.index') }}" class="px-4 py-2 bg-purple-600 text-white rounded-md hover:bg-purple-700 transition-colors inline-flex items-center gap-2">
                <span class="h-7 w-7">{{ svg('emoji-card-index-dividers') }}</span>
                 Volver a Pacientes
            </a>
        </div>
        
        <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6">
                <form wire:submit.prevent="update">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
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
                        <!-- Soft Tissue Section -->
                        <div class="col-span-1 md:col-span-2">
                            <h2 class="text-lg font-medium text-gray-900 dark:text-white mb-4">{{ __('Tejidos Blandos') }}</h2>
                        </div>
                        
                        <div class="mb-6">
                            <label for="face" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">{{ __('Cara') }}</label>
                            <input wire:model="face" type="text" id="face" 
                                   @if($patient->teacher_seal == 'true') disabled @endif
                                   class="w-full px-4 py-2 border border-gray-300 dark:border-gray-700 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white">
                            @error('face') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                        </div>
                        
                        <div class="mb-6">
                            <label for="neck" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">{{ __('Cuello') }}</label>
                            <input wire:model="neck" type="text" id="neck" 
                                   @if($patient->teacher_seal == 'true') disabled @endif
                                   class="w-full px-4 py-2 border border-gray-300 dark:border-gray-700 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white">
                            @error('neck') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                        </div>
                        
                        <div class="mb-6">
                            <label for="lymph_node" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">{{ __('Ganglio Linfático') }}</label>
                            <input wire:model="lymph_node" type="text" id="lymph_node" 
                                   @if($patient->teacher_seal == 'true') disabled @endif
                                   class="w-full px-4 py-2 border border-gray-300 dark:border-gray-700 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white">
                            @error('lymph_node') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                        </div>
                        
                        <div class="mb-6">
                            <label for="skin" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">{{ __('Piel') }}</label>
                            <input wire:model="skin" type="text" id="skin" 
                                   @if($patient->teacher_seal == 'true') disabled @endif
                                   class="w-full px-4 py-2 border border-gray-300 dark:border-gray-700 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white">
                            @error('skin') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                        </div>
                        
                        <div class="mb-6">
                            <label for="facial_symmetry" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">{{ __('Simetría Facial') }}</label>
                            <input wire:model="facial_symmetry" type="text" id="facial_symmetry" 
                                   @if($patient->teacher_seal == 'true') disabled @endif
                                   class="w-full px-4 py-2 border border-gray-300 dark:border-gray-700 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white">
                            @error('facial_symmetry') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                        </div>
                        
                        <div class="mb-6">
                            <label for="lips" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">{{ __('Labios') }}</label>
                            <input wire:model="lips" type="text" id="lips" 
                                   @if($patient->teacher_seal == 'true') disabled @endif
                                   class="w-full px-4 py-2 border border-gray-300 dark:border-gray-700 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white">
                            @error('lips') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                        </div>
                        
                        <div class="mb-6">
                            <label for="cheeks" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">{{ __('Carrillos') }}</label>
                            <input wire:model="cheeks" type="text" id="cheeks" 
                                   @if($patient->teacher_seal == 'true') disabled @endif
                                   class="w-full px-4 py-2 border border-gray-300 dark:border-gray-700 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white">
                            @error('cheeks') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                        </div>
                        
                        <div class="mb-6">
                            <label for="tongue" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">{{ __('Lengua') }}</label>
                            <input wire:model="tongue" type="text" id="tongue" 
                                   @if($patient->teacher_seal == 'true') disabled @endif
                                   class="w-full px-4 py-2 border border-gray-300 dark:border-gray-700 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white">
                            @error('tongue') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                        </div>
                        
                        <div class="mb-6">
                            <label for="palate" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">{{ __('Paladar') }}</label>
                            <input wire:model="palate" type="text" id="palate" 
                                   @if($patient->teacher_seal == 'true') disabled @endif
                                   class="w-full px-4 py-2 border border-gray-300 dark:border-gray-700 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white">
                            @error('palate') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                        </div>
                        
                        <div class="mb-6">
                            <label for="floor_mouth" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">{{ __('Piso de Boca') }}</label>
                            <input wire:model="floor_mouth" type="text" id="floor_mouth" 
                                   @if($patient->teacher_seal == 'true') disabled @endif
                                   class="w-full px-4 py-2 border border-gray-300 dark:border-gray-700 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white">
                            @error('floor_mouth') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                        </div>
                        
                        <div class="mb-6">
                            <label for="oropharynx" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">{{ __('Orofaringe') }}</label>
                            <input wire:model="oropharynx" type="text" id="oropharynx" 
                                   @if($patient->teacher_seal == 'true') disabled @endif
                                   class="w-full px-4 py-2 border border-gray-300 dark:border-gray-700 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white">
                            @error('oropharynx') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                        </div>
                        
                        <div class="mb-6">
                            <label for="gum" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">{{ __('Encía') }}</label>
                            <input wire:model="gum" type="text" id="gum" 
                                   @if($patient->teacher_seal == 'true') disabled @endif
                                   class="w-full px-4 py-2 border border-gray-300 dark:border-gray-700 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white">
                            @error('gum') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                        </div>
                        
                        <div class="mb-6">
                            <label for="other_soft_tissue" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">{{ __('Otro') }}</label>
                            <input wire:model="other_soft_tissue" type="text" id="other_soft_tissue" 
                                   @if($patient->teacher_seal == 'true') disabled @endif
                                   class="w-full px-4 py-2 border border-gray-300 dark:border-gray-700 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white">
                            @error('other_soft_tissue') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                        </div>
                        
                        <!-- Hard Tissue Section -->
                        <div class="col-span-1 md:col-span-2">
                            <h2 class="text-lg font-medium text-gray-900 dark:text-white mb-4">{{ __('Tejidos Duros') }}</h2>
                        </div>
                        
                        <div class="mb-6">
                            <label for="fracture" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">{{ __('Fractura') }}</label>
                            <input wire:model="fracture" type="text" id="fracture" 
                                   @if($patient->teacher_seal == 'true') disabled @endif
                                   class="w-full px-4 py-2 border border-gray-300 dark:border-gray-700 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white">
                            @error('fracture') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                        </div>
                        
                        <div class="mb-6">
                            <label for="calcified_ps" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">{{ __('Ps Calcificadas') }}</label>
                            <input wire:model="calcified_ps" type="text" id="calcified_ps" 
                                   @if($patient->teacher_seal == 'true') disabled @endif
                                   class="w-full px-4 py-2 border border-gray-300 dark:border-gray-700 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white">
                            @error('calcified_ps') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                        </div>
                        
                        <div class="mb-6">
                            <label for="size_alteration" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">{{ __('Alteraciones de Tamaño') }}</label>
                            <input wire:model="size_alteration" type="text" id="size_alteration" 
                                   @if($patient->teacher_seal == 'true') disabled @endif
                                   class="w-full px-4 py-2 border border-gray-300 dark:border-gray-700 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white">
                            @error('size_alteration') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                        </div>
                        
                        <div class="mb-6">
                            <label for="position" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">{{ __('Posición') }}</label>
                            <input wire:model="position" type="text" id="position" 
                                   @if($patient->teacher_seal == 'true') disabled @endif
                                   class="w-full px-4 py-2 border border-gray-300 dark:border-gray-700 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white">
                            @error('position') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                        </div>
                        
                        <div class="mb-6">
                            <label for="shape" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">{{ __('Forma') }}</label>
                            <input wire:model="shape" type="text" id="shape" 
                                   @if($patient->teacher_seal == 'true') disabled @endif
                                   class="w-full px-4 py-2 border border-gray-300 dark:border-gray-700 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white">
                            @error('shape') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                        </div>
                        
                        <div class="mb-6">
                            <label for="number" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">{{ __('Número') }}</label>
                            <input wire:model="number" type="text" id="number" 
                                   @if($patient->teacher_seal == 'true') disabled @endif
                                   class="w-full px-4 py-2 border border-gray-300 dark:border-gray-700 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white">
                            @error('number') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                        </div>
                    </div>
                    
                    <div class="flex justify-end space-x-4">
                        <a 
                            href="{{ route('clinical-findings.update', $patient_id) }}"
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