<div class="py-6">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-semibold text-gray-900 dark:text-white">{{ __(':name Details', ['name' => __('Tissue')]) }}</h1>
            <a href="{{ route('tissues.index') }}" class="px-4 py-2 bg-gray-600 text-white rounded-md hover:bg-gray-700 transition-colors">
                {{ __('Back') }}
            </a>
        </div>
        
        <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Patient Info -->
                    <div class="col-span-1 md:col-span-2">
                        <h2 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">{{ __('Patient Information') }}</h2>
                        <div class="bg-gray-50 dark:bg-gray-700 p-4 rounded-lg">
                            <p class="text-gray-900 dark:text-white"><span class="font-semibold">{{ __('Name') }}:</span> {{ $tissue->patient->first_name }} {{ $tissue->patient->last_name }}</p>
                            <p class="text-gray-900 dark:text-white"><span class="font-semibold">{{ __('Cédula Id.') }}:</span> {{ $tissue->patient->dni }}</p>
                            <p class="text-gray-900 dark:text-white"><span class="font-semibold">{{ __('Medical History') }}:</span> {{ $tissue->patient->medical_history }}</p>
                        </div>
                    </div>
                    
                    <!-- Soft Tissues -->
                    <div>
                        <h2 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">{{ __('Soft Tissues') }}</h2>
                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Face') }}</label>
                                <p class="text-gray-900 dark:text-white">{{ $tissue->face ?? 'N/A' }}</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Neck') }}</label>
                                <p class="text-gray-900 dark:text-white">{{ $tissue->neck ?? 'N/A' }}</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Lymph Node') }}</label>
                                <p class="text-gray-900 dark:text-white">{{ $tissue->lymph_node ?? 'N/A' }}</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Skin') }}</label>
                                <p class="text-gray-900 dark:text-white">{{ $tissue->skin ?? 'N/A' }}</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Facial Symmetry') }}</label>
                                <p class="text-gray-900 dark:text-white">{{ $tissue->facial_symmetry ?? 'N/A' }}</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Lips') }}</label>
                                <p class="text-gray-900 dark:text-white">{{ $tissue->lips ?? 'N/A' }}</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Cheeks') }}</label>
                                <p class="text-gray-900 dark:text-white">{{ $tissue->cheeks ?? 'N/A' }}</p>
                            </div>
                        </div>
                    </div>
                    
                    <div>
                        <h2 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">&nbsp;</h2>
                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Tongue') }}</label>
                                <p class="text-gray-900 dark:text-white">{{ $tissue->tongue ?? 'N/A' }}</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Palate') }}</label>
                                <p class="text-gray-900 dark:text-white">{{ $tissue->palate ?? 'N/A' }}</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Floor of Mouth') }}</label>
                                <p class="text-gray-900 dark:text-white">{{ $tissue->floor_mouth ?? 'N/A' }}</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Oropharynx') }}</label>
                                <p class="text-gray-900 dark:text-white">{{ $tissue->oropharynx ?? 'N/A' }}</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Gum') }}</label>
                                <p class="text-gray-900 dark:text-white">{{ $tissue->gum ?? 'N/A' }}</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Other Soft Tissue') }}</label>
                                <p class="text-gray-900 dark:text-white">{{ $tissue->other_soft_tissue ?? 'N/A' }}</p>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Hard Tissues -->
                    <div class="col-span-1 md:col-span-2">
                        <h2 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">{{ __('Hard Tissues') }}</h2>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Fracture') }}</label>
                                <p class="text-gray-900 dark:text-white">{{ $tissue->fracture ?? 'N/A' }}</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Calcified PS') }}</label>
                                <p class="text-gray-900 dark:text-white">{{ $tissue->calcified_ps ?? 'N/A' }}</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Size Alteration') }}</label>
                                <p class="text-gray-900 dark:text-white">{{ $tissue->size_alteration ?? 'N/A' }}</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Position') }}</label>
                                <p class="text-gray-900 dark:text-white">{{ $tissue->position ?? 'N/A' }}</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Shape') }}</label>
                                <p class="text-gray-900 dark:text-white">{{ $tissue->shape ?? 'N/A' }}</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Number') }}</label>
                                <p class="text-gray-900 dark:text-white">{{ $tissue->number ?? 'N/A' }}</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="flex justify-end mt-6">
                    <a href="{{ route('tissues.update', $tissue->id) }}" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition-colors">
                        {{ __('Edit :name', ['name' => __('Tissue')]) }}
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>