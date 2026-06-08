<div class="py-6">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header Section -->
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-semibold text-gray-900 dark:text-white">
                {{ __('Trastornos Mandibulares') }}
            </h1>
            <a href="{{ route('patients.index') }}" 
               class="px-4 py-2 bg-purple-600 text-white rounded-md hover:bg-purple-700 transition-colors inline-flex items-center gap-2">
                <span class="h-7 w-7">{{ svg('emoji-card-index-dividers') }}</span>
                 Volver a Pacientes
            </a>
        </div>
        
        <!-- Form Container -->
        <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6">
                <form wire:submit.prevent="update">
                    <!-- Patient Info (Full width) -->
                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                            {{ __('Patient') }}
                        </label>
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

                    <!-- Two-column layout for radio groups -->
                    <div class="grid grid-cols-2 gap-6 mb-6">
                        <!-- TMJ Pain -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                               Dolor ATM
                            </label>
                            <div class="flex space-x-4">
                                <label class="inline-flex items-center">
                                    <input type="radio" wire:model="tmj_pain" value="1" 
                                           class="form-radio h-4 w-4 text-blue-600 dark:text-blue-400"
                                           @if($patient->teacher_seal == 'true') disabled @endif>
                                    <span class="ml-2 text-gray-700 dark:text-gray-300">{{ __('Yes') }}</span>
                                </label>
                                <label class="inline-flex items-center">
                                    <input type="radio" wire:model="tmj_pain" value="0" 
                                           class="form-radio h-4 w-4 text-blue-600 dark:text-blue-400"
                                           @if($patient->teacher_seal == 'true') disabled @endif>
                                    <span class="ml-2 text-gray-700 dark:text-gray-300">{{ __('No') }}</span>
                                </label>
                            </div>
                            @error('tmj_pain') 
                                <span class="text-red-500 text-sm mt-1">{{ $message }}</span> 
                            @enderror
                        </div>

                        <!-- Facial Pain -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                 Dolor facial
                            </label>
                            <div class="flex space-x-4">
                                <label class="inline-flex items-center">
                                    <input type="radio" wire:model="facial_pain" value="1" 
                                           class="form-radio h-4 w-4 text-blue-600 dark:text-blue-400"
                                           @if($patient->teacher_seal == 'true') disabled @endif>
                                    <span class="ml-2 text-gray-700 dark:text-gray-300">{{ __('Yes') }}</span>
                                </label>
                                <label class="inline-flex items-center">
                                    <input type="radio" wire:model="facial_pain" value="0" 
                                           class="form-radio h-4 w-4 text-blue-600 dark:text-blue-400"
                                           @if($patient->teacher_seal == 'true') disabled @endif>
                                    <span class="ml-2 text-gray-700 dark:text-gray-300">{{ __('No') }}</span>
                                </label>
                            </div>
                            @error('facial_pain') 
                                <span class="text-red-500 text-sm mt-1">{{ $message }}</span> 
                            @enderror
                        </div>
                    </div>

                    <!-- Second row of two-column layout -->
                    <div class="grid grid-cols-2 gap-6 mb-6">
                        <!-- Limitation of Opening -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                               Limitación de apertura
                            </label>
                            <div class="flex space-x-4">
                                <label class="inline-flex items-center">
                                    <input type="radio" wire:model="limitation_of_opening" value="1" 
                                           class="form-radio h-4 w-4 text-blue-600 dark:text-blue-400"
                                           @if($patient->teacher_seal == 'true') disabled @endif>
                                    <span class="ml-2 text-gray-700 dark:text-gray-300">{{ __('Yes') }}</span>
                                </label>
                                <label class="inline-flex items-center">
                                    <input type="radio" wire:model="limitation_of_opening" value="0" 
                                           class="form-radio h-4 w-4 text-blue-600 dark:text-blue-400"
                                           @if($patient->teacher_seal == 'true') disabled @endif>
                                    <span class="ml-2 text-gray-700 dark:text-gray-300">{{ __('No') }}</span>
                                </label>
                            </div>
                            @error('limitation_of_opening') 
                                <span class="text-red-500 text-sm mt-1">{{ $message }}</span> 
                            @enderror
                        </div>

                        <!-- TMJ Noises -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                               Ruidos ATM
                            </label>
                            <div class="flex space-x-4">
                                <label class="inline-flex items-center">
                                    <input type="radio" wire:model="tmj_noises" value="1" 
                                           class="form-radio h-4 w-4 text-blue-600 dark:text-blue-400"
                                           @if($patient->teacher_seal == 'true') disabled @endif>
                                    <span class="ml-2 text-gray-700 dark:text-gray-300">{{ __('Yes') }}</span>
                                </label>
                                <label class="inline-flex items-center">
                                    <input type="radio" wire:model="tmj_noises" value="0" 
                                           class="form-radio h-4 w-4 text-blue-600 dark:text-blue-400"
                                           @if($patient->teacher_seal == 'true') disabled @endif>
                                    <span class="ml-2 text-gray-700 dark:text-gray-300">{{ __('No') }}</span>
                                </label>
                            </div>
                            @error('tmj_noises') 
                                <span class="text-red-500 text-sm mt-1">{{ $message }}</span> 
                            @enderror
                        </div>
                    </div>

                    <!-- Mandibular Deviations (Full width) -->
                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                           Desviaciones de la trayectoria mandibular
                        </label>
                        <div class="flex space-x-4">
                            <label class="inline-flex items-center">
                                <input type="radio" wire:model="mandibular_deviations" value="1" 
                                       class="form-radio h-4 w-4 text-blue-600 dark:text-blue-400"
                                       @if($patient->teacher_seal == 'true') disabled @endif>
                                <span class="ml-2 text-gray-700 dark:text-gray-300">{{ __('Yes') }}</span>
                            </label>
                            <label class="inline-flex items-center">
                                <input type="radio" wire:model="mandibular_deviations" value="0" 
                                       class="form-radio h-4 w-4 text-blue-600 dark:text-blue-400"
                                       @if($patient->teacher_seal == 'true') disabled @endif>
                                <span class="ml-2 text-gray-700 dark:text-gray-300">{{ __('No') }}</span>
                            </label>
                        </div>
                        @error('mandibular_deviations') 
                            <span class="text-red-500 text-sm mt-1">{{ $message }}</span> 
                        @enderror
                    </div>

                    <!-- Observations (Full width) -->
                    <div class="mb-6">
                        <label for="observations" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                        Observaciones
                        </label>
                        <textarea 
                            wire:model="observations" 
                            id="observations" 
                            rows="3"
                            @if($patient->teacher_seal == 'true') disabled @endif
                            class="w-full px-4 py-2 border border-gray-300 dark:border-gray-700 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white"
                        >{{ $observations }}</textarea>
                        @error('observations') 
                            <span class="text-red-500 text-sm mt-1">{{ $message }}</span> 
                        @enderror
                    </div>
                    
                    <!-- Submit Button -->
                    <div class="flex justify-end space-x-4">
                        <a 
                            href="{{ route('gum-etiological-factors.update', $patient_id) }}"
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