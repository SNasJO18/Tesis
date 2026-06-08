<div class="py-6">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-semibold text-gray-900 dark:text-white"> {{ __(':name Details', ['name' => __('Clinical Data')]) }}</h1>
            <a href="{{ route('clinical-datas.index') }}" class="px-4 py-2 bg-gray-600 text-white rounded-md hover:bg-gray-700 transition-colors">
                {{ __('Back') }}
            </a>
        </div>
        
        <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6">
                <div class="mb-6">
                    <h2 class="text-lg font-semibold text-gray-900 dark:text-white">{{ __(':name Information', ['name' => __('Clinical Data')]) }}</h2>
                    <div class="mt-4">
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Patient') }}</label>
                            <p class="text-gray-900 dark:text-white">
                                {{ $clinicalData->patient->dni }} - {{ optional($clinicalData->patient->patient_info)['first_name'] }} {{ optional($clinicalData->patient->patient_info)['last_name'] }}
                            </p>
                        </div>
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Reason for Visit') }}</label>
                            <p class="text-gray-900 dark:text-white">{{ $clinicalData->reason_visit }}</p>
                        </div>
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Present History') }}</label>
                            <p class="text-gray-900 dark:text-white whitespace-pre-line">{{ $clinicalData->history_present }}</p>
                        </div>
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Created At') }}</label>
                            <p class="text-gray-900 dark:text-white">{{ $clinicalData->created_at->format('d/m/Y H:i') }}</p>
                        </div>
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Updated At') }}</label>
                            <p class="text-gray-900 dark:text-white">{{ $clinicalData->updated_at->format('d/m/Y H:i') }}</p>
                        </div>
                    </div>
                </div>
                
                <div class="flex justify-end">
                    <a href="{{ route('clinical-datas.update', $clinicalData->id) }}" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition-colors">
                        {{ __('Edit :name', ['name' => __('Clinical Data')]) }} 
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>