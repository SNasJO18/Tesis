<div class="py-6">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-semibold text-gray-900 dark:text-white">{{ __('Personal History II Details') }}</h1>
            <a href="{{ route('personal-histories-ii.index') }}" class="px-4 py-2 bg-gray-600 text-white rounded-md hover:bg-gray-700 transition-colors">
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
                    <div class="border-b border-gray-200 dark:border-gray-700 pb-6">
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">{{ __('Bleeding History') }}</h3>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Frequent nosebleeds') }}</label>
                                <p class="text-gray-900 dark:text-white">{{ $history->nosebleeds ? __('Yes') : __('No') }}</p>
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Severe wounds from minor cuts') }}</label>
                                <p class="text-gray-900 dark:text-white">{{ $history->severe_wounds ? __('Yes') : __('No') }}</p>
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Bleeding for a long time after injury') }}</label>
                                <p class="text-gray-900 dark:text-white">{{ $history->bleeding_long_time ? __('Yes') : __('No') }}</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="border-b border-gray-200 dark:border-gray-700 pb-6">
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">{{ __('Medical History') }}</h3>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Serious illness in last two years') }}</label>
                                <p class="text-gray-900 dark:text-white">{{ $history->last_two_years ? __('Yes') : __('No') }}</p>
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Hospitalized in the past year') }}</label>
                                <p class="text-gray-900 dark:text-white">{{ $history->hospitalized ? __('Yes') : __('No') }}</p>
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Currently under medical treatment') }}</label>
                                <p class="text-gray-900 dark:text-white">{{ $history->under_medical_treatment ? __('Yes') : __('No') }}</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="pb-6">
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">{{ __('Current Medications') }}</h3>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Antibiotics') }}</label>
                                <p class="text-gray-900 dark:text-white">{{ $history->antibiotics ? __('Yes') : __('No') }}</p>
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Anticoagulants') }}</label>
                                <p class="text-gray-900 dark:text-white">{{ $history->anticoagulants ? __('Yes') : __('No') }}</p>
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Antidepressants') }}</label>
                                <p class="text-gray-900 dark:text-white">{{ $history->antidepressants ? __('Yes') : __('No') }}</p>
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Steroids') }}</label>
                                <p class="text-gray-900 dark:text-white">{{ $history->steroids ? __('Yes') : __('No') }}</p>
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Aspirin') }}</label>
                                <p class="text-gray-900 dark:text-white">{{ $history->aspirin ? __('Yes') : __('No') }}</p>
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Anticonvulsant') }}</label>
                                <p class="text-gray-900 dark:text-white">{{ $history->anticonvulsant ? __('Yes') : __('No') }}</p>
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Antiglycemic') }}</label>
                                <p class="text-gray-900 dark:text-white">{{ $history->antiglycemic ? __('Yes') : __('No') }}</p>
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Bisphosphonates') }}</label>
                                <p class="text-gray-900 dark:text-white">{{ $history->bisphosphonates ? __('Yes') : __('No') }}</p>
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Other medications') }}</label>
                                <p class="text-gray-900 dark:text-white">{{ $history->others_medications ? __('Yes') : __('No') }}</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="flex justify-end">
                    <a href="{{ route('personal-histories-ii.update', $history->id) }}" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition-colors">
                        {{ __('Edit') }}
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>