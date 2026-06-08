<div class="py-6">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-semibold text-gray-900 dark:text-white">{{ __(':name Details', ['name' => __('Personal History I')]) }}</h1>
            <a href="{{ route('personal-histories-i.index') }}" class="px-4 py-2 bg-gray-600 text-white rounded-md hover:bg-gray-700 transition-colors">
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
                            <p class="text-gray-900 dark:text-white">{{ $personalHistory->patient->full_name }}</p>
                        </div>
                    </div>
                </div>
                
                <div class="mb-6">
                    <h2 class="text-lg font-semibold text-gray-900 dark:text-white">{{ __('Dental Conditions') }}</h2>
                    <div class="mt-4 grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Nervous') }}</label>
                            <p class="text-gray-900 dark:text-white">{{ $personalHistory->nervous ? __('Yes') : __('No') }}</p>
                        </div>
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Oral Pain') }}</label>
                            <p class="text-gray-900 dark:text-white">{{ $personalHistory->oral_pain ? __('Yes') : __('No') }}</p>
                        </div>
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Tooth Pain') }}</label>
                            <p class="text-gray-900 dark:text-white">{{ $personalHistory->tooth_pain ? __('Yes') : __('No') }}</p>
                        </div>
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Tooth Sensitivity') }}</label>
                            <p class="text-gray-900 dark:text-white">{{ $personalHistory->tooth_sensitivity ? __('Yes') : __('No') }}</p>
                        </div>
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Bleeding Gums') }}</label>
                            <p class="text-gray-900 dark:text-white">{{ $personalHistory->bleeding_gums ? __('Yes') : __('No') }}</p>
                        </div>
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Orthopedic/Orthodontic') }}</label>
                            <p class="text-gray-900 dark:text-white">{{ $personalHistory->orthopedic_or_orthodontic ? __('Yes') : __('No') }}</p>
                        </div>
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Inflammation/Ulcer') }}</label>
                            <p class="text-gray-900 dark:text-white">{{ $personalHistory->inflammation_or_ulcer ? __('Yes') : __('No') }}</p>
                        </div>
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Surgical Treatment/Rx') }}</label>
                            <p class="text-gray-900 dark:text-white">{{ $personalHistory->surgical_treatment_or_rx ? __('Yes') : __('No') }}</p>
                        </div>
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Difficulty Chewing') }}</label>
                            <p class="text-gray-900 dark:text-white">{{ $personalHistory->difficulty_chewing ? __('Yes') : __('No') }}</p>
                        </div>
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Difficulty Opening Mouth') }}</label>
                            <p class="text-gray-900 dark:text-white">{{ $personalHistory->difficulty_opening_mouth ? __('Yes') : __('No') }}</p>
                        </div>
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Jaw Clicking') }}</label>
                            <p class="text-gray-900 dark:text-white">{{ $personalHistory->jaw_clicking ? __('Yes') : __('No') }}</p>
                        </div>
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Sinusitis') }}</label>
                            <p class="text-gray-900 dark:text-white">{{ $personalHistory->sinusitis ? __('Yes') : __('No') }}</p>
                        </div>
                    </div>
                </div>
                
                <div class="flex justify-end">
                    <a href="{{ route('personal-histories-i.update', $personalHistory->id) }}" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition-colors">
                        {{ __('Edit :name', ['name' => __('Personal History I')]) }}
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>