<div class="py-6">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-semibold text-gray-900 dark:text-white">{{ __(':name Details', ['name' => __('Other Record')]) }}</h1>
            <a href="{{ route('other-records.index') }}" class="px-4 py-2 bg-gray-600 text-white rounded-md hover:bg-gray-700 transition-colors">
                {{ __('Back') }}
            </a>
        </div>
        
        <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6">
                <div class="mb-6">
                    <h2 class="text-lg font-semibold text-gray-900 dark:text-white">{{ __('Patient Information') }}</h2>
                    <div class="mt-4">
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Name') }}</label>
                            <p class="text-gray-900 dark:text-white">{{ $otherRecord->patient->first_name }} {{ $otherRecord->patient->last_name }}</p>
                        </div>
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Cédula Id.') }}</label>
                            <p class="text-gray-900 dark:text-white">{{ $otherRecord->patient->dni }}</p>
                        </div>
                    </div>
                </div>
                
                <div class="mb-6">
                    <h2 class="text-lg font-semibold text-gray-900 dark:text-white">{{ __('Medical Information') }}</h2>
                    <div class="mt-4">
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Presumptive Diagnosis') }}</label>
                            <p class="text-gray-900 dark:text-white whitespace-pre-line">{{ $otherRecord->presumptive_diagnosis }}</p>
                        </div>
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Complementary Examinations') }}</label>
                            <p class="text-gray-900 dark:text-white whitespace-pre-line">{{ $otherRecord->complementary_examinations }}</p>
                        </div>
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Definitive Diagnosis') }}</label>
                            <p class="text-gray-900 dark:text-white whitespace-pre-line">{{ $otherRecord->definitive_diagnosis }}</p>
                        </div>
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Prognosis') }}</label>
                            <p class="text-gray-900 dark:text-white whitespace-pre-line">{{ $otherRecord->prognosis }}</p>
                        </div>
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Treatment Plan') }}</label>
                            <p class="text-gray-900 dark:text-white whitespace-pre-line">{{ $otherRecord->treatment_plan }}</p>
                        </div>
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Recommendations') }}</label>
                            <p class="text-gray-900 dark:text-white whitespace-pre-line">{{ $otherRecord->recommendations }}</p>
                        </div>
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Conclusions') }}</label>
                            <p class="text-gray-900 dark:text-white whitespace-pre-line">{{ $otherRecord->conclusions }}</p>
                        </div>
                    </div>
                </div>
                
                <div class="flex justify-end">
                    <a href="{{ route('other-records.update', $otherRecord->id) }}" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition-colors">
                        {{ __('Edit :name', ['name' => __('Other Record')]) }}
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>