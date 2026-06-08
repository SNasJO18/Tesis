<div class="py-6">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-semibold text-gray-900 dark:text-white">{{ __('Create :name', ['name' => __('Family History')]) }}</h1>
            <a href="{{ route('family-histories.index') }}" class="px-4 py-2 bg-gray-600 text-white rounded-md hover:bg-gray-700 transition-colors">
                {{ __('Back') }}
            </a>
        </div>

         @php
               header("Location: " . route('patients.index'));
                        exit;         
        @endphp
        
        <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6">
                <form wire:submit.prevent="save">
                    <div class="mb-6">
                        <label for="patient_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">{{ __('Patient') }}</label>
                        <select 
                            wire:model="patient_id" 
                            id="patient_id" 
                            class="w-full px-4 py-2 border border-gray-300 dark:border-gray-700 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white"
                        >
                            <option value="">{{ __('Select :name', ['name' => __('Patient')]) }}</option>
                            @foreach($patients as $patient)
                                <option value="{{ $patient->id }}">
                                    {{ $patient->medical_history }} - 
                                    {{ $patient->first_name }} {{ $patient->last_name }}</option>
                            @endforeach
                        </select>
                        @error('patient_id') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                    </div>

                    <!-- Cardiovascular -->
                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">{{ __('Cardiovascular') }}</label>
                        <div class="flex space-x-4">
                            <label class="inline-flex items-center">
                                <input type="radio" wire:model="family_cardiovascular" value="1" class="form-radio h-4 w-4 text-blue-600 dark:text-blue-400">
                                <span class="ml-2 text-gray-700 dark:text-gray-300">{{ __('Yes') }}</span>
                            </label>
                            <label class="inline-flex items-center">
                                <input type="radio" wire:model="family_cardiovascular" value="0" class="form-radio h-4 w-4 text-blue-600 dark:text-blue-400">
                                <span class="ml-2 text-gray-700 dark:text-gray-300">{{ __('No') }}</span>
                            </label>
                        </div>
                        @error('family_cardiovascular') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                    </div>

                    <!-- Hematologic -->
                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">{{ __('Hematologic') }}</label>
                        <div class="flex space-x-4">
                            <label class="inline-flex items-center">
                                <input type="radio" wire:model="family_hematologic" value="1" class="form-radio h-4 w-4 text-blue-600 dark:text-blue-400">
                                <span class="ml-2 text-gray-700 dark:text-gray-300">{{ __('Yes') }}</span>
                            </label>
                            <label class="inline-flex items-center">
                                <input type="radio" wire:model="family_hematologic" value="0" class="form-radio h-4 w-4 text-blue-600 dark:text-blue-400">
                                <span class="ml-2 text-gray-700 dark:text-gray-300">{{ __('No') }}</span>
                            </label>
                        </div>
                        @error('family_hematologic') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                    </div>

                    <!-- Endocriner -->
                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">{{ __('Endocriner') }}</label>
                        <div class="flex space-x-4">
                            <label class="inline-flex items-center">
                                <input type="radio" wire:model="family_endocriner" value="1" class="form-radio h-4 w-4 text-blue-600 dark:text-blue-400">
                                <span class="ml-2 text-gray-700 dark:text-gray-300">{{ __('Yes') }}</span>
                            </label>
                            <label class="inline-flex items-center">
                                <input type="radio" wire:model="family_endocriner" value="0" class="form-radio h-4 w-4 text-blue-600 dark:text-blue-400">
                                <span class="ml-2 text-gray-700 dark:text-gray-300">{{ __('No') }}</span>
                            </label>
                        </div>
                        @error('family_endocriner') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                    </div>

                    <!-- Tuberculosis -->
                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">{{ __('Tuberculosis') }}</label>
                        <div class="flex space-x-4">
                            <label class="inline-flex items-center">
                                <input type="radio" wire:model="family_tuberculosis" value="1" class="form-radio h-4 w-4 text-blue-600 dark:text-blue-400">
                                <span class="ml-2 text-gray-700 dark:text-gray-300">{{ __('Yes') }}</span>
                            </label>
                            <label class="inline-flex items-center">
                                <input type="radio" wire:model="family_tuberculosis" value="0" class="form-radio h-4 w-4 text-blue-600 dark:text-blue-400">
                                <span class="ml-2 text-gray-700 dark:text-gray-300">{{ __('No') }}</span>
                            </label>
                        </div>
                        @error('family_tuberculosis') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                    </div>

                    <!-- Venereal -->
                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">{{ __('Venereal') }}</label>
                        <div class="flex space-x-4">
                            <label class="inline-flex items-center">
                                <input type="radio" wire:model="family_venereal" value="1" class="form-radio h-4 w-4 text-blue-600 dark:text-blue-400">
                                <span class="ml-2 text-gray-700 dark:text-gray-300">{{ __('Yes') }}</span>
                            </label>
                            <label class="inline-flex items-center">
                                <input type="radio" wire:model="family_venereal" value="0" class="form-radio h-4 w-4 text-blue-600 dark:text-blue-400">
                                <span class="ml-2 text-gray-700 dark:text-gray-300">{{ __('No') }}</span>
                            </label>
                        </div>
                        @error('family_venereal') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                    </div>

                    <!-- Allergies -->
                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">{{ __('Allergies') }}</label>
                        <div class="flex space-x-4">
                            <label class="inline-flex items-center">
                                <input type="radio" wire:model="family_allergies" value="1" class="form-radio h-4 w-4 text-blue-600 dark:text-blue-400">
                                <span class="ml-2 text-gray-700 dark:text-gray-300">{{ __('Yes') }}</span>
                            </label>
                            <label class="inline-flex items-center">
                                <input type="radio" wire:model="family_allergies" value="0" class="form-radio h-4 w-4 text-blue-600 dark:text-blue-400">
                                <span class="ml-2 text-gray-700 dark:text-gray-300">{{ __('No') }}</span>
                            </label>
                        </div>
                        @error('family_allergies') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                    </div>

                    <!-- Cancer -->
                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">{{ __('Cancer') }}</label>
                        <div class="flex space-x-4">
                            <label class="inline-flex items-center">
                                <input type="radio" wire:model="family_cancer" value="1" class="form-radio h-4 w-4 text-blue-600 dark:text-blue-400">
                                <span class="ml-2 text-gray-700 dark:text-gray-300">{{ __('Yes') }}</span>
                            </label>
                            <label class="inline-flex items-center">
                                <input type="radio" wire:model="family_cancer" value="0" class="form-radio h-4 w-4 text-blue-600 dark:text-blue-400">
                                <span class="ml-2 text-gray-700 dark:text-gray-300">{{ __('No') }}</span>
                            </label>
                        </div>
                        @error('family_cancer') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                    </div>

                    <!-- Other -->
                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">{{ __('Other') }}</label>
                        <div class="flex space-x-4">
                            <label class="inline-flex items-center">
                                <input type="radio" wire:model="family_other" value="1" class="form-radio h-4 w-4 text-blue-600 dark:text-blue-400">
                                <span class="ml-2 text-gray-700 dark:text-gray-300">{{ __('Yes') }}</span>
                            </label>
                            <label class="inline-flex items-center">
                                <input type="radio" wire:model="family_other" value="0" class="form-radio h-4 w-4 text-blue-600 dark:text-blue-400">
                                <span class="ml-2 text-gray-700 dark:text-gray-300">{{ __('No') }}</span>
                            </label>
                        </div>
                        @error('family_other') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                    </div>

                    <div class="flex justify-end">
                        <button 
                            type="submit" 
                            class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition-colors focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2"
                        >
                            {{ __('Create :name', ['name' => __('Family History')]) }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>