<div class="py-6">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-semibold text-gray-900 dark:text-white">{{ __('Create :name', ['name' => __('Gum Etiological Factor')]) }}</h1>
            <a href="{{ route('gum-etiological-factors.index') }}" class="px-4 py-2 bg-gray-600 text-white rounded-md hover:bg-gray-700 transition-colors">
                {{ __('Back') }}
            </a>
        </div>

         @php
               header("Location: " . route('patients.index'));
                        exit;         
        @endphp
        
        <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6">
                <form wire:submit.prevent="save">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Gum Section -->
                        <div class="space-y-6">
                            <h2 class="text-lg font-semibold text-gray-900 dark:text-white">{{ __('Gum Characteristics') }}</h2>
                            
                            <div>
                                <label for="color_alteration" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">{{ __('Color Alteration') }}</label>
                                <input wire:model="color_alteration" type="text" id="color_alteration" class="w-full px-4 py-2 border border-gray-300 dark:border-gray-700 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white">
                                @error('color_alteration') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                            </div>
                            
                            <div>
                                <label for="consistency" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">{{ __('Consistency') }}</label>
                                <input wire:model="consistency" type="text" id="consistency" class="w-full px-4 py-2 border border-gray-300 dark:border-gray-700 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white">
                                @error('consistency') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                            </div>
                            
                            <div>
                                <label for="size" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">{{ __('Size') }}</label>
                                <input wire:model="size" type="text" id="size" class="w-full px-4 py-2 border border-gray-300 dark:border-gray-700 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white">
                                @error('size') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                            </div>
                            
                            <div>
                                <label for="appearance" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">{{ __('Appearance') }}</label>
                                <input wire:model="appearance" type="text" id="appearance" class="w-full px-4 py-2 border border-gray-300 dark:border-gray-700 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white">
                                @error('appearance') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                            </div>
                            
                            <div>
                                <label for="bleeding" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">{{ __('Bleeding') }}</label>
                                <input wire:model="bleeding" type="text" id="bleeding" class="w-full px-4 py-2 border border-gray-300 dark:border-gray-700 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white">
                                @error('bleeding') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                            </div>
                            
                            <div>
                                <label for="exudate" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">{{ __('Exudate') }}</label>
                                <input wire:model="exudate" type="text" id="exudate" class="w-full px-4 py-2 border border-gray-300 dark:border-gray-700 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white">
                                @error('exudate') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                            </div>
                            
                            <div>
                                <label for="pathological_pockets" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">{{ __('Pathological Pockets') }}</label>
                                <input wire:model="pathological_pockets" type="text" id="pathological_pockets" class="w-full px-4 py-2 border border-gray-300 dark:border-gray-700 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white">
                                @error('pathological_pockets') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        
                        <!-- Etiological Factors Section -->
                        <div class="space-y-6">
                            <h2 class="text-lg font-semibold text-gray-900 dark:text-white">{{ __('Etiological Factors') }}</h2>
                            
                            <div>
                                <label for="habits" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">{{ __('Habits') }}</label>
                                <input wire:model="habits" type="text" id="habits" class="w-full px-4 py-2 border border-gray-300 dark:border-gray-700 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white">
                                @error('habits') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                            </div>
                            
                            <div>
                                <label for="plaque" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">{{ __('Plaque') }}</label>
                                <input wire:model="plaque" type="text" id="plaque" class="w-full px-4 py-2 border border-gray-300 dark:border-gray-700 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white">
                                @error('plaque') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                            </div>
                            
                            <div>
                                <label for="calculus" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">{{ __('Calculus') }}</label>
                                <input wire:model="calculus" type="text" id="calculus" class="w-full px-4 py-2 border border-gray-300 dark:border-gray-700 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white">
                                @error('calculus') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                            </div>
                            
                            <div>
                                <label for="sialometry" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">{{ __('Sialometry') }}</label>
                                <input wire:model="sialometry" type="text" id="sialometry" class="w-full px-4 py-2 border border-gray-300 dark:border-gray-700 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white">
                                @error('sialometry') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                            </div>
                            
                            <div>
                                <label for="defective_restorations" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">{{ __('Defective Restorations') }}</label>
                                <input wire:model="defective_restorations" type="text" id="defective_restorations" class="w-full px-4 py-2 border border-gray-300 dark:border-gray-700 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white">
                                @error('defective_restorations') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                            </div>
                            
                            <div>
                                <label for="patient_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">{{ __('Patient') }}</label>
                                <select wire:model="patient_id" id="patient_id" class="w-full px-4 py-2 border border-gray-300 dark:border-gray-700 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white">
                                    <option value="">{{ __('Select Patient') }}</option>
                                    @foreach($patients as $patient)
                                        <option value="{{ $patient->id }}">{{ $patient->first_name }} {{ $patient->last_name }}</option>
                                    @endforeach
                                </select>
                                @error('patient_id') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>
                    
                    <div class="flex justify-end mt-6">
                        <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition-colors focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                            {{ __('Create :name', ['name' => __('Gum Etiological Factor')]) }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>