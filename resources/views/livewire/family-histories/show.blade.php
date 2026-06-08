<div class="py-6">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-semibold text-gray-900 dark:text-white">{{ __(':name Details', ['name' => __('Family History')]) }}</h1>
            <a href="{{ route('family-histories.index') }}" class="px-4 py-2 bg-gray-600 text-white rounded-md hover:bg-gray-700 transition-colors">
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
                            <p class="text-gray-900 dark:text-white">{{ $familyHistory->patient->medical_history }} {{ $familyHistory->patient->first_name }} {{ $familyHistory->patient->last_name }}</p>
                        </div>
                    </div>
                </div>
                
                <div class="mb-6">
                    <h2 class="text-lg font-semibold text-gray-900 dark:text-white">{{ __('Family History Information') }}</h2>
                    <div class="mt-4 grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Cardiovascular') }}</label>
                            <p class="text-gray-900 dark:text-white">{{ $familyHistory->family_cardiovascular ? __('Yes') : __('No') }}</p>
                        </div>
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Hematologic') }}</label>
                            <p class="text-gray-900 dark:text-white">{{ $familyHistory->family_hematologic ? __('Yes') : __('No') }}</p>
                        </div>
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Endocriner') }}</label>
                            <p class="text-gray-900 dark:text-white">{{ $familyHistory->family_endocriner ? __('Yes') : __('No') }}</p>
                        </div>
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Tuberculosis') }}</label>
                            <p class="text-gray-900 dark:text-white">{{ $familyHistory->family_tuberculosis ? __('Yes') : __('No') }}</p>
                        </div>
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Venereal') }}</label>
                            <p class="text-gray-900 dark:text-white">{{ $familyHistory->family_venereal ? __('Yes') : __('No') }}</p>
                        </div>
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Allergies') }}</label>
                            <p class="text-gray-900 dark:text-white">{{ $familyHistory->family_allergies ? __('Yes') : __('No') }}</p>
                        </div>
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Cancer') }}</label>
                            <p class="text-gray-900 dark:text-white">{{ $familyHistory->family_cancer ? __('Yes') : __('No') }}</p>
                        </div>
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Other') }}</label>
                            <p class="text-gray-900 dark:text-white">{{ $familyHistory->family_other ? __('Yes') : __('No') }}</p>
                        </div>
                    </div>
                </div>
                
                <div class="flex justify-end">
                    <a href="{{ route('family-histories.update', $familyHistory->id) }}" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition-colors">
                        {{ __('Edit :name', ['name' => __('Family History')]) }}
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>