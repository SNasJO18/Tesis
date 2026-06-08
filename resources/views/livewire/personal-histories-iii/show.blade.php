<div class="py-6">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-semibold text-gray-900 dark:text-white">{{ __('Personal History III Details') }}</h1>
            <a href="{{ route('personal-histories-iii.index') }}" class="px-4 py-2 bg-gray-600 text-white rounded-md hover:bg-gray-700 transition-colors">
                {{ __('Back') }}
            </a>
        </div>
        
        <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6">
                <div class="mb-6">
                    <h2 class="text-lg font-semibold text-gray-900 dark:text-white">{{ __('Patient Information') }}</h2>
                    <div class="mt-4">
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Patient') }}</label>
                            <p class="text-gray-900 dark:text-white">{{ $history->patient->first_name }} {{ $history->patient->last_name }}</p>
                        </div>
                    </div>
                </div>
                
                <div class="space-y-6">
                    <!-- Allergies Section -->
                    <div class="border-b border-gray-200 dark:border-gray-700 pb-6">
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">{{ __('Allergies') }}</h3>
                        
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
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ $label }}</label>
                                <p class="text-gray-900 dark:text-white">{{ $history->$field ? __('Yes') : __('No') }}</p>
                            </div>
                            @endforeach
                        </div>
                    </div>
                    
                    <!-- Medical Conditions Section -->
                    <div class="pb-6">
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">{{ __('Medical Conditions') }}</h3>
                        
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
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ $label }}</label>
                                <p class="text-gray-900 dark:text-white">{{ $history->$field ? __('Yes') : __('No') }}</p>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
                
                <div class="flex justify-end">
                    <a href="{{ route('personal-histories-iii.update', $history->id) }}" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition-colors">
                        {{ __('Edit') }}
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>