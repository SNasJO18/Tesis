<div class="py-6">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-semibold text-gray-900 dark:text-white">{{ __(':name Details', ['name' => __('Clinical Finding')]) }}</h1>
            <a href="{{ route('clinical-findings.index') }}" class="px-4 py-2 bg-gray-600 text-white rounded-md hover:bg-gray-700 transition-colors">
                {{ __('Back') }}
            </a>
        </div>
        
        <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6">
                <div class="mb-6">
                    <h2 class="text-lg font-semibold text-gray-900 dark:text-white">{{ __(':name Information', ['name' => __('Clinical Finding')]) }}</h2>
                    <div class="mt-4">
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Patient') }}</label>
                            <p class="text-gray-900 dark:text-white">{{ $clinicalFinding->patient->first_name }} {{ $clinicalFinding->patient->last_name }}</p>
                        </div>
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Blood Pressure') }}</label>
                            <p class="text-gray-900 dark:text-white">{{ $clinicalFinding->blood_pressure }}</p>
                        </div>
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Pulse') }}</label>
                            <p class="text-gray-900 dark:text-white">{{ $clinicalFinding->pulse }}</p>
                        </div>
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Heart Rate') }}</label>
                            <p class="text-gray-900 dark:text-white">{{ $clinicalFinding->heart_rate }}</p>
                        </div>
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Temperature') }}</label>
                            <p class="text-gray-900 dark:text-white">{{ $clinicalFinding->temperature }}</p>
                        </div>
                    </div>
                </div>
                
                <div class="flex justify-end">
                    <a href="{{ route('clinical-findings.update', $clinicalFinding->id) }}" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition-colors">
                        {{ __('Edit :name', ['name' => __('Clinical Finding')]) }}
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>