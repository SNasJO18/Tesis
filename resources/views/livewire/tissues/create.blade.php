<div class="py-6">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-semibold text-gray-900 dark:text-white">{{ __('Create :name', ['name' => __('Tissue')]) }}</h1>
            <a href="{{ route('tissues.index') }}" class="px-4 py-2 bg-gray-600 text-white rounded-md hover:bg-gray-700 transition-colors">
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
                        <!-- Soft Tissue Section -->
                        <div class="col-span-1 md:col-span-2">
                            <h2 class="text-lg font-medium text-gray-900 dark:text-white mb-4">{{ __('Soft Tissues') }}</h2>
                        </div>
                        
                        <div class="mb-6">
                            <label for="face" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">{{ __('Face') }}</label>
                            <input wire:model="face" type="text" id="face" class="w-full px-4 py-2 border border-gray-300 dark:border-gray-700 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white">
                            @error('face') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                        </div>
                        
                        <div class="mb-6">
                            <label for="neck" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">{{ __('Neck') }}</label>
                            <input wire:model="neck" type="text" id="neck" class="w-full px-4 py-2 border border-gray-300 dark:border-gray-700 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white">
                            @error('neck') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                        </div>
                        
                        <div class="mb-6">
                            <label for="lymph_node" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">{{ __('Lymph Node') }}</label>
                            <input wire:model="lymph_node" type="text" id="lymph_node" class="w-full px-4 py-2 border border-gray-300 dark:border-gray-700 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white">
                            @error('lymph_node') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                        </div>
                        
                        <div class="mb-6">
                            <label for="skin" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">{{ __('Skin') }}</label>
                            <input wire:model="skin" type="text" id="skin" class="w-full px-4 py-2 border border-gray-300 dark:border-gray-700 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white">
                            @error('skin') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                        </div>
                        
                        <div class="mb-6">
                            <label for="facial_symmetry" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">{{ __('Facial Symmetry') }}</label>
                            <input wire:model="facial_symmetry" type="text" id="facial_symmetry" class="w-full px-4 py-2 border border-gray-300 dark:border-gray-700 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white">
                            @error('facial_symmetry') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                        </div>
                        
                        <div class="mb-6">
                            <label for="lips" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">{{ __('Lips') }}</label>
                            <input wire:model="lips" type="text" id="lips" class="w-full px-4 py-2 border border-gray-300 dark:border-gray-700 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white">
                            @error('lips') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                        </div>
                        
                        <div class="mb-6">
                            <label for="cheeks" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">{{ __('Cheeks') }}</label>
                            <input wire:model="cheeks" type="text" id="cheeks" class="w-full px-4 py-2 border border-gray-300 dark:border-gray-700 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white">
                            @error('cheeks') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                        </div>
                        
                        <div class="mb-6">
                            <label for="tongue" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">{{ __('Tongue') }}</label>
                            <input wire:model="tongue" type="text" id="tongue" class="w-full px-4 py-2 border border-gray-300 dark:border-gray-700 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white">
                            @error('tongue') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                        </div>
                        
                        <div class="mb-6">
                            <label for="palate" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">{{ __('Palate') }}</label>
                            <input wire:model="palate" type="text" id="palate" class="w-full px-4 py-2 border border-gray-300 dark:border-gray-700 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white">
                            @error('palate') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                        </div>
                        
                        <div class="mb-6">
                            <label for="floor_mouth" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">{{ __('Floor of Mouth') }}</label>
                            <input wire:model="floor_mouth" type="text" id="floor_mouth" class="w-full px-4 py-2 border border-gray-300 dark:border-gray-700 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white">
                            @error('floor_mouth') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                        </div>
                        
                        <div class="mb-6">
                            <label for="oropharynx" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">{{ __('Oropharynx') }}</label>
                            <input wire:model="oropharynx" type="text" id="oropharynx" class="w-full px-4 py-2 border border-gray-300 dark:border-gray-700 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white">
                            @error('oropharynx') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                        </div>
                        
                        <div class="mb-6">
                            <label for="gum" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">{{ __('Gum') }}</label>
                            <input wire:model="gum" type="text" id="gum" class="w-full px-4 py-2 border border-gray-300 dark:border-gray-700 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white">
                            @error('gum') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                        </div>
                        
                        <div class="mb-6">
                            <label for="other_soft_tissue" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">{{ __('Other Soft Tissue') }}</label>
                            <input wire:model="other_soft_tissue" type="text" id="other_soft_tissue" class="w-full px-4 py-2 border border-gray-300 dark:border-gray-700 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white">
                            @error('other_soft_tissue') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                        </div>
                        
                        <!-- Hard Tissue Section -->
                        <div class="col-span-1 md:col-span-2">
                            <h2 class="text-lg font-medium text-gray-900 dark:text-white mb-4">{{ __('Hard Tissues') }}</h2>
                        </div>
                        
                        <div class="mb-6">
                            <label for="fracture" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">{{ __('Fracture') }}</label>
                            <input wire:model="fracture" type="text" id="fracture" class="w-full px-4 py-2 border border-gray-300 dark:border-gray-700 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white">
                            @error('fracture') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                        </div>
                        
                        <div class="mb-6">
                            <label for="calcified_ps" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">{{ __('Calcified PS') }}</label>
                            <input wire:model="calcified_ps" type="text" id="calcified_ps" class="w-full px-4 py-2 border border-gray-300 dark:border-gray-700 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white">
                            @error('calcified_ps') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                        </div>
                        
                        <div class="mb-6">
                            <label for="size_alteration" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">{{ __('Size Alteration') }}</label>
                            <input wire:model="size_alteration" type="text" id="size_alteration" class="w-full px-4 py-2 border border-gray-300 dark:border-gray-700 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white">
                            @error('size_alteration') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                        </div>
                        
                        <div class="mb-6">
                            <label for="position" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">{{ __('Position') }}</label>
                            <input wire:model="position" type="text" id="position" class="w-full px-4 py-2 border border-gray-300 dark:border-gray-700 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white">
                            @error('position') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                        </div>
                        
                        <div class="mb-6">
                            <label for="shape" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">{{ __('Shape') }}</label>
                            <input wire:model="shape" type="text" id="shape" class="w-full px-4 py-2 border border-gray-300 dark:border-gray-700 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white">
                            @error('shape') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                        </div>
                        
                        <div class="mb-6">
                            <label for="number" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">{{ __('Number') }}</label>
                            <input wire:model="number" type="text" id="number" class="w-full px-4 py-2 border border-gray-300 dark:border-gray-700 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white">
                            @error('number') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                        </div>
                        
                        <!-- Patient Selection -->
                        <div class="col-span-1 md:col-span-2">
                            <div class="mb-6">
                                <label for="patient_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">{{ __('Patient') }}</label>
                                <select wire:model="patient_id" id="patient_id" class="w-full px-4 py-2 border border-gray-300 dark:border-gray-700 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white">
                                    <option value="">{{ __('Select :name', ['name' => __('Patient')]) }}</option>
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
                            {{ __('Create :name', ['name' => __('Tissue')]) }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>