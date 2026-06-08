<div class="py-6">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-semibold text-gray-900 dark:text-white">{{ __('Historia Familiar') }}</h1>
            <a href="{{ route('patients.index') }}" class="px-4 py-2 bg-purple-600 text-white rounded-md hover:bg-purple-700 transition-colors inline-flex items-center gap-2">
                <span class="h-7 w-7">{{ svg('emoji-card-index-dividers') }}</span>
                 Volver a Pacientes
            </a>
        </div>
        
        <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6">
                <form wire:submit.prevent="update">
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

                    <!-- Cardiovascular -->
                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">{{ __('Enfermedades Cardiovasculares') }}</label>
                        <div class="flex space-x-4">
                            <label class="inline-flex items-center">
                                <input @if($patient->teacher_seal == 'true') disabled @endif type="radio" wire:model="family_cardiovascular" value="1" class="form-radio h-4 w-4 text-blue-600 dark:text-blue-400">
                                <span class="ml-2 text-gray-700 dark:text-gray-300">{{ __('Yes') }}</span>
                            </label>
                            <label class="inline-flex items-center">
                                <input @if($patient->teacher_seal == 'true') disabled @endif type="radio" wire:model="family_cardiovascular" value="0" class="form-radio h-4 w-4 text-blue-600 dark:text-blue-400">
                                <span class="ml-2 text-gray-700 dark:text-gray-300">{{ __('No') }}</span>
                            </label>
                        </div>
                        @error('family_cardiovascular') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                    </div>

                    <!-- Hematologic -->
                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">{{ __('Enfermedades Hematológicas') }}</label>
                        <div class="flex space-x-4">
                            <label class="inline-flex items-center">
                                <input @if($patient->teacher_seal == 'true') disabled @endif type="radio" wire:model="family_hematologic" value="1" class="form-radio h-4 w-4 text-blue-600 dark:text-blue-400">
                                <span class="ml-2 text-gray-700 dark:text-gray-300">{{ __('Yes') }}</span>
                            </label>
                            <label class="inline-flex items-center">
                                <input @if($patient->teacher_seal == 'true') disabled @endif type="radio" wire:model="family_hematologic" value="0" class="form-radio h-4 w-4 text-blue-600 dark:text-blue-400">
                                <span class="ml-2 text-gray-700 dark:text-gray-300">{{ __('No') }}</span>
                            </label>
                        </div>
                        @error('family_hematologic') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                    </div>

                    <!-- Endocriner -->
                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">{{ __('Enfermedades Endocrinas') }}</label>
                        <div class="flex space-x-4">
                            <label class="inline-flex items-center">
                                <input @if($patient->teacher_seal == 'true') disabled @endif type="radio" wire:model="family_endocriner" value="1" class="form-radio h-4 w-4 text-blue-600 dark:text-blue-400">
                                <span class="ml-2 text-gray-700 dark:text-gray-300">{{ __('Yes') }}</span>
                            </label>
                            <label class="inline-flex items-center">
                                <input @if($patient->teacher_seal == 'true') disabled @endif type="radio" wire:model="family_endocriner" value="0" class="form-radio h-4 w-4 text-blue-600 dark:text-blue-400">
                                <span class="ml-2 text-gray-700 dark:text-gray-300">{{ __('No') }}</span>
                            </label>
                        </div>
                        @error('family_endocriner') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                    </div>

                    <!-- Venereal -->
                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">{{ __('Enfermedades Venereas') }}</label>
                        <div class="flex space-x-4">
                            <label class="inline-flex items-center">
                                <input @if($patient->teacher_seal == 'true') disabled @endif type="radio" wire:model="family_venereal" value="1" class="form-radio h-4 w-4 text-blue-600 dark:text-blue-400">
                                <span class="ml-2 text-gray-700 dark:text-gray-300">{{ __('Yes') }}</span>
                            </label>
                            <label class="inline-flex items-center">
                                <input @if($patient->teacher_seal == 'true') disabled @endif type="radio" wire:model="family_venereal" value="0" class="form-radio h-4 w-4 text-blue-600 dark:text-blue-400">
                                <span class="ml-2 text-gray-700 dark:text-gray-300">{{ __('No') }}</span>
                            </label>
                        </div>
                        @error('family_venereal') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                    </div>

                    <!-- Tuberculosis -->
                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">{{ __('Tuberculosis') }}</label>
                        <div class="flex space-x-4">
                            <label class="inline-flex items-center">
                                <input @if($patient->teacher_seal == 'true') disabled @endif type="radio" wire:model="family_tuberculosis" value="1" class="form-radio h-4 w-4 text-blue-600 dark:text-blue-400">
                                <span class="ml-2 text-gray-700 dark:text-gray-300">{{ __('Yes') }}</span>
                            </label>
                            <label class="inline-flex items-center">
                                <input @if($patient->teacher_seal == 'true') disabled @endif type="radio" wire:model="family_tuberculosis" value="0" class="form-radio h-4 w-4 text-blue-600 dark:text-blue-400">
                                <span class="ml-2 text-gray-700 dark:text-gray-300">{{ __('No') }}</span>
                            </label>
                        </div>
                        @error('family_tuberculosis') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                    </div>

                    <!-- Allergies -->
                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">{{ __('Allergies') }}</label>
                        <div class="flex space-x-4">
                            <label class="inline-flex items-center">
                                <input @if($patient->teacher_seal == 'true') disabled @endif type="radio" wire:model="family_allergies" value="1" class="form-radio h-4 w-4 text-blue-600 dark:text-blue-400">
                                <span class="ml-2 text-gray-700 dark:text-gray-300">{{ __('Yes') }}</span>
                            </label>
                            <label class="inline-flex items-center">
                                <input @if($patient->teacher_seal == 'true') disabled @endif type="radio" wire:model="family_allergies" value="0" class="form-radio h-4 w-4 text-blue-600 dark:text-blue-400">
                                <span class="ml-2 text-gray-700 dark:text-gray-300">{{ __('No') }}</span>
                            </label>
                        </div>
                        @error('family_allergies') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                    </div>

                    <!-- Cancer -->
                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">{{ __('Cáncer') }}</label>
                        <div class="flex space-x-4">
                            <label class="inline-flex items-center">
                                <input @if($patient->teacher_seal == 'true') disabled @endif type="radio" wire:model="family_cancer" value="1" class="form-radio h-4 w-4 text-blue-600 dark:text-blue-400">
                                <span class="ml-2 text-gray-700 dark:text-gray-300">{{ __('Yes') }}</span>
                            </label>
                            <label class="inline-flex items-center">
                                <input @if($patient->teacher_seal == 'true') disabled @endif type="radio" wire:model="family_cancer" value="0" class="form-radio h-4 w-4 text-blue-600 dark:text-blue-400">
                                <span class="ml-2 text-gray-700 dark:text-gray-300">{{ __('No') }}</span>
                            </label>
                        </div>
                        @error('family_cancer') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                    </div>

                    <!-- Other -->
                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">{{ __('Otras') }}</label>
                        <div class="flex space-x-4">
                            <label class="inline-flex items-center">
                                <input @if($patient->teacher_seal == 'true') disabled @endif type="radio" wire:model="family_other" value="1" class="form-radio h-4 w-4 text-blue-600 dark:text-blue-400">
                                <span class="ml-2 text-gray-700 dark:text-gray-300">{{ __('Yes') }}</span>
                            </label>
                            <label class="inline-flex items-center">
                                <input @if($patient->teacher_seal == 'true') disabled @endif type="radio" wire:model="family_other" value="0" class="form-radio h-4 w-4 text-blue-600 dark:text-blue-400">
                                <span class="ml-2 text-gray-700 dark:text-gray-300">{{ __('No') }}</span>
                            </label>
                        </div>
                        @error('family_other') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                    </div>

                    <div class="flex justify-end space-x-4">
                        <a 
                            href="{{ route('clinical-datas.update', $patient_id) }}"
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