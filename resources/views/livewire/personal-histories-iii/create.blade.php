<div class="py-6">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-semibold text-gray-900 dark:text-white">{{ __('Create Personal History III') }}</h1>
            <a href="{{ route('personal-histories-iii.index') }}" class="px-4 py-2 bg-gray-600 text-white rounded-md hover:bg-gray-700 transition-colors">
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
                        <!-- Allergies Section -->
                        <div class="border-b border-gray-200 dark:border-gray-700 pb-6">
                            <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-4">{{ __('Allergies') }}</h3>
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                @foreach([
                                    'anesthetics_allergy' => 'Anesthetics',
                                    'penicillin_allergy' => 'Penicillin',
                                    'sulfonamides_allergy' => 'Sulfonamides',
                                    'sedatives_allergy' => 'Sedatives',
                                    'aspirin_allergy' => 'Aspirin',
                                    'others_allergy' => 'Others'
                                ] as $field => $label)
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">{{ $label }}</label>
                                    <div class="flex space-x-4">
                                        <label class="inline-flex items-center">
                                            <input type="radio" wire:model="{{ $field }}" value="1" class="h-4 w-4 text-blue-600 dark:text-blue-400 focus:ring-blue-500 border-gray-300 dark:border-gray-600">
                                            <span class="ml-2 text-gray-700 dark:text-gray-300">{{ __('Yes') }}</span>
                                        </label>
                                        <label class="inline-flex items-center">
                                            <input type="radio" wire:model="{{ $field }}" value="0" class="h-4 w-4 text-blue-600 dark:text-blue-400 focus:ring-blue-500 border-gray-300 dark:border-gray-600">
                                            <span class="ml-2 text-gray-700 dark:text-gray-300">{{ __('No') }}</span>
                                        </label>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        </div>
                        
                        <!-- Medical Conditions Section -->
                        <div class="border-b border-gray-200 dark:border-gray-700 pb-6">
                            <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-4">{{ __('Medical Conditions') }}</h3>
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                @foreach([
                                    'excessive_bleeding' => 'Excessive bleeding',
                                    'heart_failure' => 'Heart failure',
                                    'tuberculosis' => 'Tuberculosis',
                                    'heart_attack' => 'Heart attack',
                                    'asthma' => 'Asthma',
                                    'covid_19' => 'COVID-19',
                                    'high_blood_pressure' => 'High blood pressure',
                                    'arthritis' => 'Arthritis',
                                    'venereal_diseases' => 'Venereal diseases',
                                    'diabetes' => 'Diabetes',
                                    'heart_valves' => 'Heart valves problems',
                                    'thyroid_diseases' => 'Thyroid diseases',
                                    'pacemaker' => 'Pacemaker',
                                    'cancer' => 'Cancer',
                                    'rheumatic_fever' => 'Rheumatic fever',
                                    'adrenal_diseases' => 'Adrenal diseases',
                                    'heart_murmur' => 'Heart murmur',
                                    'radiotherapy' => 'Radiotherapy',
                                    'anemia' => 'Anemia',
                                    'aids' => 'AIDS',
                                    'hepatitis' => 'Hepatitis',
                                    'chemotherapy' => 'Chemotherapy'
                                ] as $field => $label)
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">{{ $label }}</label>
                                    <div class="flex space-x-4">
                                        <label class="inline-flex items-center">
                                            <input type="radio" wire:model="{{ $field }}" value="1" class="h-4 w-4 text-blue-600 dark:text-blue-400 focus:ring-blue-500 border-gray-300 dark:border-gray-600">
                                            <span class="ml-2 text-gray-700 dark:text-gray-300">{{ __('Yes') }}</span>
                                        </label>
                                        <label class="inline-flex items-center">
                                            <input type="radio" wire:model="{{ $field }}" value="0" class="h-4 w-4 text-blue-600 dark:text-blue-400 focus:ring-blue-500 border-gray-300 dark:border-gray-600">
                                            <span class="ml-2 text-gray-700 dark:text-gray-300">{{ __('No') }}</span>
                                        </label>
                                    </div>
                                </div>
                                @endforeach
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