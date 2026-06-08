<div class="py-6">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-semibold text-gray-900 dark:text-white">{{ __('Create Personal History II') }}</h1>
            <a href="{{ route('personal-histories-ii.index') }}" class="px-4 py-2 bg-gray-600 text-white rounded-md hover:bg-gray-700 transition-colors">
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
                            <option value="">{{ __('Select a patient') }}</option>
                            @foreach($patients as $patient)
                                <option value="{{ $patient->id }}">{{ $patient->first_name }} {{ $patient->last_name }}</option>
                            @endforeach
                        </select>
                        @error('patient_id') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                    </div>
                    
                    <!-- Medical History Questions -->
                    <div class="space-y-6">
                        <div class="border-b border-gray-200 dark:border-gray-700 pb-6">
                            <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-4">{{ __('Bleeding History') }}</h3>
                            
                            <div class="space-y-4">
                                <!-- Nosebleeds -->
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">{{ __('Frequent nosebleeds') }}</label>
                                    <div class="flex space-x-4">
                                        <label class="inline-flex items-center">
                                            <input type="radio" wire:model="nosebleeds" value="1" class="h-4 w-4 text-blue-600 dark:text-blue-400 focus:ring-blue-500 border-gray-300 dark:border-gray-600">
                                            <span class="ml-2 text-gray-700 dark:text-gray-300">{{ __('Yes') }}</span>
                                        </label>
                                        <label class="inline-flex items-center">
                                            <input type="radio" wire:model="nosebleeds" value="0" class="h-4 w-4 text-blue-600 dark:text-blue-400 focus:ring-blue-500 border-gray-300 dark:border-gray-600">
                                            <span class="ml-2 text-gray-700 dark:text-gray-300">{{ __('No') }}</span>
                                        </label>
                                    </div>
                                </div>
                                
                                <!-- Severe wounds -->
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">{{ __('Severe wounds from minor cuts') }}</label>
                                    <div class="flex space-x-4">
                                        <label class="inline-flex items-center">
                                            <input type="radio" wire:model="severe_wounds" value="1" class="h-4 w-4 text-blue-600 dark:text-blue-400 focus:ring-blue-500 border-gray-300 dark:border-gray-600">
                                            <span class="ml-2 text-gray-700 dark:text-gray-300">{{ __('Yes') }}</span>
                                        </label>
                                        <label class="inline-flex items-center">
                                            <input type="radio" wire:model="severe_wounds" value="0" class="h-4 w-4 text-blue-600 dark:text-blue-400 focus:ring-blue-500 border-gray-300 dark:border-gray-600">
                                            <span class="ml-2 text-gray-700 dark:text-gray-300">{{ __('No') }}</span>
                                        </label>
                                    </div>
                                </div>
                                
                                <!-- Bleeding long time -->
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">{{ __('Bleeding for a long time after injury') }}</label>
                                    <div class="flex space-x-4">
                                        <label class="inline-flex items-center">
                                            <input type="radio" wire:model="bleeding_long_time" value="1" class="h-4 w-4 text-blue-600 dark:text-blue-400 focus:ring-blue-500 border-gray-300 dark:border-gray-600">
                                            <span class="ml-2 text-gray-700 dark:text-gray-300">{{ __('Yes') }}</span>
                                        </label>
                                        <label class="inline-flex items-center">
                                            <input type="radio" wire:model="bleeding_long_time" value="0" class="h-4 w-4 text-blue-600 dark:text-blue-400 focus:ring-blue-500 border-gray-300 dark:border-gray-600">
                                            <span class="ml-2 text-gray-700 dark:text-gray-300">{{ __('No') }}</span>
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="border-b border-gray-200 dark:border-gray-700 pb-6">
                            <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-4">{{ __('Medical History') }}</h3>
                            
                            <div class="space-y-4">
                                <!-- Last two years -->
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">{{ __('Serious illness in last two years') }}</label>
                                    <div class="flex space-x-4">
                                        <label class="inline-flex items-center">
                                            <input type="radio" wire:model="last_two_years" value="1" class="h-4 w-4 text-blue-600 dark:text-blue-400 focus:ring-blue-500 border-gray-300 dark:border-gray-600">
                                            <span class="ml-2 text-gray-700 dark:text-gray-300">{{ __('Yes') }}</span>
                                        </label>
                                        <label class="inline-flex items-center">
                                            <input type="radio" wire:model="last_two_years" value="0" class="h-4 w-4 text-blue-600 dark:text-blue-400 focus:ring-blue-500 border-gray-300 dark:border-gray-600">
                                            <span class="ml-2 text-gray-700 dark:text-gray-300">{{ __('No') }}</span>
                                        </label>
                                    </div>
                                </div>
                                
                                <!-- Hospitalized -->
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">{{ __('Hospitalized in the past year') }}</label>
                                    <div class="flex space-x-4">
                                        <label class="inline-flex items-center">
                                            <input type="radio" wire:model="hospitalized" value="1" class="h-4 w-4 text-blue-600 dark:text-blue-400 focus:ring-blue-500 border-gray-300 dark:border-gray-600">
                                            <span class="ml-2 text-gray-700 dark:text-gray-300">{{ __('Yes') }}</span>
                                        </label>
                                        <label class="inline-flex items-center">
                                            <input type="radio" wire:model="hospitalized" value="0" class="h-4 w-4 text-blue-600 dark:text-blue-400 focus:ring-blue-500 border-gray-300 dark:border-gray-600">
                                            <span class="ml-2 text-gray-700 dark:text-gray-300">{{ __('No') }}</span>
                                        </label>
                                    </div>
                                </div>
                                
                                <!-- Under medical treatment -->
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">{{ __('Currently under medical treatment') }}</label>
                                    <div class="flex space-x-4">
                                        <label class="inline-flex items-center">
                                            <input type="radio" wire:model="under_medical_treatment" value="1" class="h-4 w-4 text-blue-600 dark:text-blue-400 focus:ring-blue-500 border-gray-300 dark:border-gray-600">
                                            <span class="ml-2 text-gray-700 dark:text-gray-300">{{ __('Yes') }}</span>
                                        </label>
                                        <label class="inline-flex items-center">
                                            <input type="radio" wire:model="under_medical_treatment" value="0" class="h-4 w-4 text-blue-600 dark:text-blue-400 focus:ring-blue-500 border-gray-300 dark:border-gray-600">
                                            <span class="ml-2 text-gray-700 dark:text-gray-300">{{ __('No') }}</span>
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="border-b border-gray-200 dark:border-gray-700 pb-6">
                            <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-4">{{ __('Current Medications') }}</h3>
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <!-- Antibiotics -->
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">{{ __('Antibiotics') }}</label>
                                    <div class="flex space-x-4">
                                        <label class="inline-flex items-center">
                                            <input type="radio" wire:model="antibiotics" value="1" class="h-4 w-4 text-blue-600 dark:text-blue-400 focus:ring-blue-500 border-gray-300 dark:border-gray-600">
                                            <span class="ml-2 text-gray-700 dark:text-gray-300">{{ __('Yes') }}</span>
                                        </label>
                                        <label class="inline-flex items-center">
                                            <input type="radio" wire:model="antibiotics" value="0" class="h-4 w-4 text-blue-600 dark:text-blue-400 focus:ring-blue-500 border-gray-300 dark:border-gray-600">
                                            <span class="ml-2 text-gray-700 dark:text-gray-300">{{ __('No') }}</span>
                                        </label>
                                    </div>
                                </div>
                                
                                <!-- Anticoagulants -->
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">{{ __('Anticoagulants') }}</label>
                                    <div class="flex space-x-4">
                                        <label class="inline-flex items-center">
                                            <input type="radio" wire:model="anticoagulants" value="1" class="h-4 w-4 text-blue-600 dark:text-blue-400 focus:ring-blue-500 border-gray-300 dark:border-gray-600">
                                            <span class="ml-2 text-gray-700 dark:text-gray-300">{{ __('Yes') }}</span>
                                        </label>
                                        <label class="inline-flex items-center">
                                            <input type="radio" wire:model="anticoagulants" value="0" class="h-4 w-4 text-blue-600 dark:text-blue-400 focus:ring-blue-500 border-gray-300 dark:border-gray-600">
                                            <span class="ml-2 text-gray-700 dark:text-gray-300">{{ __('No') }}</span>
                                        </label>
                                    </div>
                                </div>
                                
                                <!-- Antidepressants -->
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">{{ __('Antidepressants') }}</label>
                                    <div class="flex space-x-4">
                                        <label class="inline-flex items-center">
                                            <input type="radio" wire:model="antidepressants" value="1" class="h-4 w-4 text-blue-600 dark:text-blue-400 focus:ring-blue-500 border-gray-300 dark:border-gray-600">
                                            <span class="ml-2 text-gray-700 dark:text-gray-300">{{ __('Yes') }}</span>
                                        </label>
                                        <label class="inline-flex items-center">
                                            <input type="radio" wire:model="antidepressants" value="0" class="h-4 w-4 text-blue-600 dark:text-blue-400 focus:ring-blue-500 border-gray-300 dark:border-gray-600">
                                            <span class="ml-2 text-gray-700 dark:text-gray-300">{{ __('No') }}</span>
                                        </label>
                                    </div>
                                </div>
                                
                                <!-- Steroids -->
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">{{ __('Steroids') }}</label>
                                    <div class="flex space-x-4">
                                        <label class="inline-flex items-center">
                                            <input type="radio" wire:model="steroids" value="1" class="h-4 w-4 text-blue-600 dark:text-blue-400 focus:ring-blue-500 border-gray-300 dark:border-gray-600">
                                            <span class="ml-2 text-gray-700 dark:text-gray-300">{{ __('Yes') }}</span>
                                        </label>
                                        <label class="inline-flex items-center">
                                            <input type="radio" wire:model="steroids" value="0" class="h-4 w-4 text-blue-600 dark:text-blue-400 focus:ring-blue-500 border-gray-300 dark:border-gray-600">
                                            <span class="ml-2 text-gray-700 dark:text-gray-300">{{ __('No') }}</span>
                                        </label>
                                    </div>
                                </div>
                                
                                <!-- Aspirin -->
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">{{ __('Aspirin') }}</label>
                                    <div class="flex space-x-4">
                                        <label class="inline-flex items-center">
                                            <input type="radio" wire:model="aspirin" value="1" class="h-4 w-4 text-blue-600 dark:text-blue-400 focus:ring-blue-500 border-gray-300 dark:border-gray-600">
                                            <span class="ml-2 text-gray-700 dark:text-gray-300">{{ __('Yes') }}</span>
                                        </label>
                                        <label class="inline-flex items-center">
                                            <input type="radio" wire:model="aspirin" value="0" class="h-4 w-4 text-blue-600 dark:text-blue-400 focus:ring-blue-500 border-gray-300 dark:border-gray-600">
                                            <span class="ml-2 text-gray-700 dark:text-gray-300">{{ __('No') }}</span>
                                        </label>
                                    </div>
                                </div>
                                
                                <!-- Anticonvulsant -->
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">{{ __('Anticonvulsant') }}</label>
                                    <div class="flex space-x-4">
                                        <label class="inline-flex items-center">
                                            <input type="radio" wire:model="anticonvulsant" value="1" class="h-4 w-4 text-blue-600 dark:text-blue-400 focus:ring-blue-500 border-gray-300 dark:border-gray-600">
                                            <span class="ml-2 text-gray-700 dark:text-gray-300">{{ __('Yes') }}</span>
                                        </label>
                                        <label class="inline-flex items-center">
                                            <input type="radio" wire:model="anticonvulsant" value="0" class="h-4 w-4 text-blue-600 dark:text-blue-400 focus:ring-blue-500 border-gray-300 dark:border-gray-600">
                                            <span class="ml-2 text-gray-700 dark:text-gray-300">{{ __('No') }}</span>
                                        </label>
                                    </div>
                                </div>
                                
                                <!-- Antiglycemic -->
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">{{ __('Antiglycemic') }}</label>
                                    <div class="flex space-x-4">
                                        <label class="inline-flex items-center">
                                            <input type="radio" wire:model="antiglycemic" value="1" class="h-4 w-4 text-blue-600 dark:text-blue-400 focus:ring-blue-500 border-gray-300 dark:border-gray-600">
                                            <span class="ml-2 text-gray-700 dark:text-gray-300">{{ __('Yes') }}</span>
                                        </label>
                                        <label class="inline-flex items-center">
                                            <input type="radio" wire:model="antiglycemic" value="0" class="h-4 w-4 text-blue-600 dark:text-blue-400 focus:ring-blue-500 border-gray-300 dark:border-gray-600">
                                            <span class="ml-2 text-gray-700 dark:text-gray-300">{{ __('No') }}</span>
                                        </label>
                                    </div>
                                </div>
                                
                                <!-- Bisphosphonates -->
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">{{ __('Bisphosphonates') }}</label>
                                    <div class="flex space-x-4">
                                        <label class="inline-flex items-center">
                                            <input type="radio" wire:model="bisphosphonates" value="1" class="h-4 w-4 text-blue-600 dark:text-blue-400 focus:ring-blue-500 border-gray-300 dark:border-gray-600">
                                            <span class="ml-2 text-gray-700 dark:text-gray-300">{{ __('Yes') }}</span>
                                        </label>
                                        <label class="inline-flex items-center">
                                            <input type="radio" wire:model="bisphosphonates" value="0" class="h-4 w-4 text-blue-600 dark:text-blue-400 focus:ring-blue-500 border-gray-300 dark:border-gray-600">
                                            <span class="ml-2 text-gray-700 dark:text-gray-300">{{ __('No') }}</span>
                                        </label>
                                    </div>
                                </div>
                                
                                <!-- Others medications -->
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">{{ __('Other medications') }}</label>
                                    <div class="flex space-x-4">
                                        <label class="inline-flex items-center">
                                            <input type="radio" wire:model="others_medications" value="1" class="h-4 w-4 text-blue-600 dark:text-blue-400 focus:ring-blue-500 border-gray-300 dark:border-gray-600">
                                            <span class="ml-2 text-gray-700 dark:text-gray-300">{{ __('Yes') }}</span>
                                        </label>
                                        <label class="inline-flex items-center">
                                            <input type="radio" wire:model="others_medications" value="0" class="h-4 w-4 text-blue-600 dark:text-blue-400 focus:ring-blue-500 border-gray-300 dark:border-gray-600">
                                            <span class="ml-2 text-gray-700 dark:text-gray-300">{{ __('No') }}</span>
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="flex justify-end mt-6">
                        <button 
                            type="submit" 
                            class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition-colors focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2"
                        >
                            {{ __('Save') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>