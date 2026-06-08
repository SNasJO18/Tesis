<div class="py-6">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-semibold text-gray-900 dark:text-white">{{ __(':name Details', ['name' => __('Occlusal Examination')]) }}</h1>
            <a href="{{ route('occlusal-examinations.index') }}" class="px-4 py-2 bg-gray-600 text-white rounded-md hover:bg-gray-700 transition-colors">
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
                            <p class="text-gray-900 dark:text-white">{{ $occlusalExamination->patient->first_name }} {{ $occlusalExamination->patient->last_name }}</p>
                        </div>
                    </div>
                </div>
                
                <div class="mb-6">
                    <h2 class="text-lg font-semibold text-gray-900 dark:text-white">{{ __('Examination Details') }}</h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Midline') }}</label>
                            <p class="text-gray-900 dark:text-white">{{ $occlusalExamination->midline }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Right Canine') }}</label>
                            <p class="text-gray-900 dark:text-white">{{ $occlusalExamination->right_canine }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Left Canine') }}</label>
                            <p class="text-gray-900 dark:text-white">{{ $occlusalExamination->left_canine }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Anterior Guidance') }}</label>
                            <p class="text-gray-900 dark:text-white">{{ $occlusalExamination->anterior_guidance }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Overjet/Overbite') }}</label>
                            <p class="text-gray-900 dark:text-white">{{ $occlusalExamination->overjet_overbite }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Right Molar') }}</label>
                            <p class="text-gray-900 dark:text-white">{{ $occlusalExamination->right_molar }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Left Molar') }}</label>
                            <p class="text-gray-900 dark:text-white">{{ $occlusalExamination->left_molar }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Bite Type') }}</label>
                            <p class="text-gray-900 dark:text-white">{{ $occlusalExamination->bite_type }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Profile') }}</label>
                            <p class="text-gray-900 dark:text-white">{{ $occlusalExamination->profile }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Crowding') }}</label>
                            <p class="text-gray-900 dark:text-white">{{ $occlusalExamination->crowding }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Diastemas') }}</label>
                            <p class="text-gray-900 dark:text-white">{{ $occlusalExamination->diastemas }}</p>
                        </div>
                    </div>
                </div>
                
                <div class="flex justify-end">
                    <a href="{{ route('occlusal-examinations.update', $occlusalExamination->id) }}" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition-colors">
                        {{ __('Edit :name', ['name' => __('Occlusal Examination')]) }}
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>