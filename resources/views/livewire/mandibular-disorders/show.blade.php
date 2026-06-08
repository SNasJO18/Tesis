<div class="py-6">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-semibold text-gray-900 dark:text-white">{{ __(':name Details', ['name' => __('Mandibular Disorder')]) }}</h1>
            <a href="{{ route('mandibular-disorders.index') }}" class="px-4 py-2 bg-gray-600 text-white rounded-md hover:bg-gray-700 transition-colors">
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
                            <p class="text-gray-900 dark:text-white">{{ $disorder->patient->first_name }} {{ $disorder->patient->last_name }}</p>
                        </div>
                    </div>
                </div>
                
                <div class="mb-6">
                    <h2 class="text-lg font-semibold text-gray-900 dark:text-white">{{ __('Disorder Information') }}</h2>
                    <div class="mt-4">
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('TMJ Pain') }}</label>
                            <p class="text-gray-900 dark:text-white">{{ $disorder->tmj_pain ? __('Yes') : __('No') }}</p>
                        </div>
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Facial Pain') }}</label>
                            <p class="text-gray-900 dark:text-white">{{ $disorder->facial_pain ? __('Yes') : __('No') }}</p>
                        </div>
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Limitation of Opening') }}</label>
                            <p class="text-gray-900 dark:text-white">{{ $disorder->limitation_of_opening ? __('Yes') : __('No') }}</p>
                        </div>
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('TMJ Noises') }}</label>
                            <p class="text-gray-900 dark:text-white">{{ $disorder->tmj_noises ? __('Yes') : __('No') }}</p>
                        </div>
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Mandibular Deviations') }}</label>
                            <p class="text-gray-900 dark:text-white">{{ $disorder->mandibular_deviations ? __('Yes') : __('No') }}</p>
                        </div>
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Observations') }}</label>
                            <p class="text-gray-900 dark:text-white">{{ $disorder->observations }}</p>
                        </div>
                    </div>
                </div>
                
                <div class="flex justify-end">
                    <a href="{{ route('mandibular-disorders.update', $disorder->id) }}" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition-colors">
                        {{ __('Edit :name', ['name' => __('Mandibular Disorder')]) }}
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>