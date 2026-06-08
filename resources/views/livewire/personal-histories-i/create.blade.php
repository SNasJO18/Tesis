<div class="py-6">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-semibold text-gray-900 dark:text-white">{{ __('Create :name', ['name' => __('Personal History I')]) }}</h1>
            <a href="{{ route('personal-histories-i.index') }}" class="px-4 py-2 bg-gray-600 text-white rounded-md hover:bg-gray-700 transition-colors">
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
                    <!-- Patient Selection -->
                    <div class="mb-6">
                        <label for="patient_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">{{ __('Patient') }}</label>
                        <select 
                            wire:model="patient_id" 
                            id="patient_id" 
                            class="w-full px-4 py-2 border border-gray-300 dark:border-gray-700 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white"
                        >
                            <option value="">{{ __('Select :name', ['name' => __('Patient')]) }}</option>
                            @foreach($patients as $patient)
                                <option value="{{ $patient->id }}">{{ $patient->full_name }}</option>
                            @endforeach
                        </select>
                        @error('patient_id') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                    </div>
                    
                    <!-- Radio Inputs for Conditions -->
                    <div class="space-y-6">
                        <div class="border-b border-gray-200 dark:border-gray-700 pb-6">
                            <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-4">{{ __('Dental Conditions') }}</h3>
                            
                            <!-- Nervous -->
                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">{{ __('Nervous') }}</label>
                                <div class="flex space-x-4">
                                    <label class="inline-flex items-center">
                                        <input type="radio" wire:model="nervous" value="1" class="h-4 w-4 text-blue-600 dark:text-blue-400 focus:ring-blue-500 border-gray-300 dark:border-gray-600">
                                        <span class="ml-2 text-gray-700 dark:text-gray-300">{{ __('Yes') }}</span>
                                    </label>
                                    <label class="inline-flex items-center">
                                        <input type="radio" wire:model="nervous" value="0" class="h-4 w-4 text-blue-600 dark:text-blue-400 focus:ring-blue-500 border-gray-300 dark:border-gray-600">
                                        <span class="ml-2 text-gray-700 dark:text-gray-300">{{ __('No') }}</span>
                                    </label>
                                </div>
                            </div>
                            
                            <!-- Oral Pain -->
                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">{{ __('Oral Pain') }}</label>
                                <div class="flex space-x-4">
                                    <label class="inline-flex items-center">
                                        <input type="radio" wire:model="oral_pain" value="1" class="h-4 w-4 text-blue-600 dark:text-blue-400 focus:ring-blue-500 border-gray-300 dark:border-gray-600">
                                        <span class="ml-2 text-gray-700 dark:text-gray-300">{{ __('Yes') }}</span>
                                    </label>
                                    <label class="inline-flex items-center">
                                        <input type="radio" wire:model="oral_pain" value="0" class="h-4 w-4 text-blue-600 dark:text-blue-400 focus:ring-blue-500 border-gray-300 dark:border-gray-600">
                                        <span class="ml-2 text-gray-700 dark:text-gray-300">{{ __('No') }}</span>
                                    </label>
                                </div>
                            </div>
                            
                            <!-- Tooth Pain -->
                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">{{ __('Tooth Pain') }}</label>
                                <div class="flex space-x-4">
                                    <label class="inline-flex items-center">
                                        <input type="radio" wire:model="tooth_pain" value="1" class="h-4 w-4 text-blue-600 dark:text-blue-400 focus:ring-blue-500 border-gray-300 dark:border-gray-600">
                                        <span class="ml-2 text-gray-700 dark:text-gray-300">{{ __('Yes') }}</span>
                                    </label>
                                    <label class="inline-flex items-center">
                                        <input type="radio" wire:model="tooth_pain" value="0" class="h-4 w-4 text-blue-600 dark:text-blue-400 focus:ring-blue-500 border-gray-300 dark:border-gray-600">
                                        <span class="ml-2 text-gray-700 dark:text-gray-300">{{ __('No') }}</span>
                                    </label>
                                </div>
                            </div>
                            
                            <!-- Tooth Sensitivity -->
                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">{{ __('Tooth Sensitivity') }}</label>
                                <div class="flex space-x-4">
                                    <label class="inline-flex items-center">
                                        <input type="radio" wire:model="tooth_sensitivity" value="1" class="h-4 w-4 text-blue-600 dark:text-blue-400 focus:ring-blue-500 border-gray-300 dark:border-gray-600">
                                        <span class="ml-2 text-gray-700 dark:text-gray-300">{{ __('Yes') }}</span>
                                    </label>
                                    <label class="inline-flex items-center">
                                        <input type="radio" wire:model="tooth_sensitivity" value="0" class="h-4 w-4 text-blue-600 dark:text-blue-400 focus:ring-blue-500 border-gray-300 dark:border-gray-600">
                                        <span class="ml-2 text-gray-700 dark:text-gray-300">{{ __('No') }}</span>
                                    </label>
                                </div>
                            </div>
                            
                            <!-- Bleeding Gums -->
                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">{{ __('Bleeding Gums') }}</label>
                                <div class="flex space-x-4">
                                    <label class="inline-flex items-center">
                                        <input type="radio" wire:model="bleeding_gums" value="1" class="h-4 w-4 text-blue-600 dark:text-blue-400 focus:ring-blue-500 border-gray-300 dark:border-gray-600">
                                        <span class="ml-2 text-gray-700 dark:text-gray-300">{{ __('Yes') }}</span>
                                    </label>
                                    <label class="inline-flex items-center">
                                        <input type="radio" wire:model="bleeding_gums" value="0" class="h-4 w-4 text-blue-600 dark:text-blue-400 focus:ring-blue-500 border-gray-300 dark:border-gray-600">
                                        <span class="ml-2 text-gray-700 dark:text-gray-300">{{ __('No') }}</span>
                                    </label>
                                </div>
                            </div>
                            
                            <!-- Orthopedic/Orthodontic -->
                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">{{ __('Orthopedic/Orthodontic') }}</label>
                                <div class="flex space-x-4">
                                    <label class="inline-flex items-center">
                                        <input type="radio" wire:model="orthopedic_or_orthodontic" value="1" class="h-4 w-4 text-blue-600 dark:text-blue-400 focus:ring-blue-500 border-gray-300 dark:border-gray-600">
                                        <span class="ml-2 text-gray-700 dark:text-gray-300">{{ __('Yes') }}</span>
                                    </label>
                                    <label class="inline-flex items-center">
                                        <input type="radio" wire:model="orthopedic_or_orthodontic" value="0" class="h-4 w-4 text-blue-600 dark:text-blue-400 focus:ring-blue-500 border-gray-300 dark:border-gray-600">
                                        <span class="ml-2 text-gray-700 dark:text-gray-300">{{ __('No') }}</span>
                                    </label>
                                </div>
                            </div>
                            
                            <!-- Inflammation/Ulcer -->
                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">{{ __('Inflammation/Ulcer') }}</label>
                                <div class="flex space-x-4">
                                    <label class="inline-flex items-center">
                                        <input type="radio" wire:model="inflammation_or_ulcer" value="1" class="h-4 w-4 text-blue-600 dark:text-blue-400 focus:ring-blue-500 border-gray-300 dark:border-gray-600">
                                        <span class="ml-2 text-gray-700 dark:text-gray-300">{{ __('Yes') }}</span>
                                    </label>
                                    <label class="inline-flex items-center">
                                        <input type="radio" wire:model="inflammation_or_ulcer" value="0" class="h-4 w-4 text-blue-600 dark:text-blue-400 focus:ring-blue-500 border-gray-300 dark:border-gray-600">
                                        <span class="ml-2 text-gray-700 dark:text-gray-300">{{ __('No') }}</span>
                                    </label>
                                </div>
                            </div>
                            
                            <!-- Surgical Treatment/Rx -->
                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">{{ __('Surgical Treatment/Rx') }}</label>
                                <div class="flex space-x-4">
                                    <label class="inline-flex items-center">
                                        <input type="radio" wire:model="surgical_treatment_or_rx" value="1" class="h-4 w-4 text-blue-600 dark:text-blue-400 focus:ring-blue-500 border-gray-300 dark:border-gray-600">
                                        <span class="ml-2 text-gray-700 dark:text-gray-300">{{ __('Yes') }}</span>
                                    </label>
                                    <label class="inline-flex items-center">
                                        <input type="radio" wire:model="surgical_treatment_or_rx" value="0" class="h-4 w-4 text-blue-600 dark:text-blue-400 focus:ring-blue-500 border-gray-300 dark:border-gray-600">
                                        <span class="ml-2 text-gray-700 dark:text-gray-300">{{ __('No') }}</span>
                                    </label>
                                </div>
                            </div>
                            
                            <!-- Difficulty Chewing -->
                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">{{ __('Difficulty Chewing') }}</label>
                                <div class="flex space-x-4">
                                    <label class="inline-flex items-center">
                                        <input type="radio" wire:model="difficulty_chewing" value="1" class="h-4 w-4 text-blue-600 dark:text-blue-400 focus:ring-blue-500 border-gray-300 dark:border-gray-600">
                                        <span class="ml-2 text-gray-700 dark:text-gray-300">{{ __('Yes') }}</span>
                                    </label>
                                    <label class="inline-flex items-center">
                                        <input type="radio" wire:model="difficulty_chewing" value="0" class="h-4 w-4 text-blue-600 dark:text-blue-400 focus:ring-blue-500 border-gray-300 dark:border-gray-600">
                                        <span class="ml-2 text-gray-700 dark:text-gray-300">{{ __('No') }}</span>
                                    </label>
                                </div>
                            </div>
                            
                            <!-- Difficulty Opening Mouth -->
                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">{{ __('Difficulty Opening Mouth') }}</label>
                                <div class="flex space-x-4">
                                    <label class="inline-flex items-center">
                                        <input type="radio" wire:model="difficulty_opening_mouth" value="1" class="h-4 w-4 text-blue-600 dark:text-blue-400 focus:ring-blue-500 border-gray-300 dark:border-gray-600">
                                        <span class="ml-2 text-gray-700 dark:text-gray-300">{{ __('Yes') }}</span>
                                    </label>
                                    <label class="inline-flex items-center">
                                        <input type="radio" wire:model="difficulty_opening_mouth" value="0" class="h-4 w-4 text-blue-600 dark:text-blue-400 focus:ring-blue-500 border-gray-300 dark:border-gray-600">
                                        <span class="ml-2 text-gray-700 dark:text-gray-300">{{ __('No') }}</span>
                                    </label>
                                </div>
                            </div>
                            
                            <!-- Jaw Clicking -->
                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">{{ __('Jaw Clicking') }}</label>
                                <div class="flex space-x-4">
                                    <label class="inline-flex items-center">
                                        <input type="radio" wire:model="jaw_clicking" value="1" class="h-4 w-4 text-blue-600 dark:text-blue-400 focus:ring-blue-500 border-gray-300 dark:border-gray-600">
                                        <span class="ml-2 text-gray-700 dark:text-gray-300">{{ __('Yes') }}</span>
                                    </label>
                                    <label class="inline-flex items-center">
                                        <input type="radio" wire:model="jaw_clicking" value="0" class="h-4 w-4 text-blue-600 dark:text-blue-400 focus:ring-blue-500 border-gray-300 dark:border-gray-600">
                                        <span class="ml-2 text-gray-700 dark:text-gray-300">{{ __('No') }}</span>
                                    </label>
                                </div>
                            </div>
                            
                            <!-- Sinusitis -->
                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">{{ __('Sinusitis') }}</label>
                                <div class="flex space-x-4">
                                    <label class="inline-flex items-center">
                                        <input type="radio" wire:model="sinusitis" value="1" class="h-4 w-4 text-blue-600 dark:text-blue-400 focus:ring-blue-500 border-gray-300 dark:border-gray-600">
                                        <span class="ml-2 text-gray-700 dark:text-gray-300">{{ __('Yes') }}</span>
                                    </label>
                                    <label class="inline-flex items-center">
                                        <input type="radio" wire:model="sinusitis" value="0" class="h-4 w-4 text-blue-600 dark:text-blue-400 focus:ring-blue-500 border-gray-300 dark:border-gray-600">
                                        <span class="ml-2 text-gray-700 dark:text-gray-300">{{ __('No') }}</span>
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="flex justify-end mt-6">
                        <button 
                            type="submit" 
                            class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition-colors focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2"
                        >
                            {{ __('Create :name', ['name' => __('Personal History I')]) }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>