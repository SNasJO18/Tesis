<div class="py-6">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-semibold text-gray-900 dark:text-white">{{ __(':name Details', ['name' => __('Gum Etiological Factor')]) }}</h1>
            <a href="{{ route('gum-etiological-factors.index') }}" class="px-4 py-2 bg-gray-600 text-white rounded-md hover:bg-gray-700 transition-colors">
                {{ __('Back') }}
            </a>
        </div>
        
        <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Gum Section -->
                    <div>
                        <h2 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">{{ __('Gum Characteristics') }}</h2>
                        
                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Patient') }}</label>
                                <p class="text-gray-900 dark:text-white">{{ $gumEtiologicalFactor->patient->first_name }} {{ $gumEtiologicalFactor->patient->last_name }}</p>
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Color Alteration') }}</label>
                                <p class="text-gray-900 dark:text-white">{{ $gumEtiologicalFactor->color_alteration ?? 'N/A' }}</p>
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Consistency') }}</label>
                                <p class="text-gray-900 dark:text-white">{{ $gumEtiologicalFactor->consistency ?? 'N/A' }}</p>
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Size') }}</label>
                                <p class="text-gray-900 dark:text-white">{{ $gumEtiologicalFactor->size ?? 'N/A' }}</p>
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Appearance') }}</label>
                                <p class="text-gray-900 dark:text-white">{{ $gumEtiologicalFactor->appearance ?? 'N/A' }}</p>
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Bleeding') }}</label>
                                <p class="text-gray-900 dark:text-white">{{ $gumEtiologicalFactor->bleeding ?? 'N/A' }}</p>
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Exudate') }}</label>
                                <p class="text-gray-900 dark:text-white">{{ $gumEtiologicalFactor->exudate ?? 'N/A' }}</p>
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Pathological Pockets') }}</label>
                                <p class="text-gray-900 dark:text-white">{{ $gumEtiologicalFactor->pathological_pockets ?? 'N/A' }}</p>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Etiological Factors Section -->
                    <div>
                        <h2 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">{{ __('Etiological Factors') }}</h2>
                        
                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Habits') }}</label>
                                <p class="text-gray-900 dark:text-white">{{ $gumEtiologicalFactor->habits ?? 'N/A' }}</p>
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Plaque') }}</label>
                                <p class="text-gray-900 dark:text-white">{{ $gumEtiologicalFactor->plaque ?? 'N/A' }}</p>
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Calculus') }}</label>
                                <p class="text-gray-900 dark:text-white">{{ $gumEtiologicalFactor->calculus ?? 'N/A' }}</p>
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Sialometry') }}</label>
                                <p class="text-gray-900 dark:text-white">{{ $gumEtiologicalFactor->sialometry ?? 'N/A' }}</p>
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Defective Restorations') }}</label>
                                <p class="text-gray-900 dark:text-white">{{ $gumEtiologicalFactor->defective_restorations ?? 'N/A' }}</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="flex justify-end mt-6">
                    <a href="{{ route('gum-etiological-factors.update', $gumEtiologicalFactor->id) }}" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition-colors">
                        {{ __('Edit :name', ['name' => __('Gum Etiological Factor')]) }}
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>