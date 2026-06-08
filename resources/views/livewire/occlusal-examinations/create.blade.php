<div class="py-6">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-semibold text-gray-900 dark:text-white">{{ __('Create :name', ['name' => __('Occlusal Examination')]) }}</h1>
            <a href="{{ route('occlusal-examinations.index') }}" class="px-4 py-2 bg-gray-600 text-white rounded-md hover:bg-gray-700 transition-colors">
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
                        <!-- Patient Selection -->
                        <div class="md:col-span-2">
                            <label for="patient_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">{{ __('Patient') }}</label>
                            <select 
                                wire:model="patient_id" 
                                id="patient_id" 
                                class="w-full px-4 py-2 border border-gray-300 dark:border-gray-700 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white"
                            >
                                <option value="">{{ __('Select :name', ['name' => __('Patient')]) }}</option>
                                @foreach($patients as $patient)
                                    <option value="{{ $patient->id }}">{{ $patient->first_name }} {{ $patient->last_name }}</option>
                                @endforeach
                            </select>
                            @error('patient_id') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                        </div>
                        
                        <!-- Midline -->
                        <div>
                            <label for="midline" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">{{ __('Midline') }}</label>
                            <input 
                                wire:model="midline" 
                                type="text" 
                                id="midline" 
                                class="w-full px-4 py-2 border border-gray-300 dark:border-gray-700 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white"
                            >
                            @error('midline') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                        </div>
                        
                        <!-- Right Canine -->
                        <div>
                            <label for="right_canine" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">{{ __('Right Canine') }}</label>
                            <input 
                                wire:model="right_canine" 
                                type="text" 
                                id="right_canine" 
                                class="w-full px-4 py-2 border border-gray-300 dark:border-gray-700 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white"
                            >
                            @error('right_canine') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                        </div>
                        
                        <!-- Left Canine -->
                        <div>
                            <label for="left_canine" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">{{ __('Left Canine') }}</label>
                            <input 
                                wire:model="left_canine" 
                                type="text" 
                                id="left_canine" 
                                class="w-full px-4 py-2 border border-gray-300 dark:border-gray-700 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white"
                            >
                            @error('left_canine') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                        </div>
                        
                        <!-- Anterior Guidance -->
                        <div>
                            <label for="anterior_guidance" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">{{ __('Anterior Guidance') }}</label>
                            <input 
                                wire:model="anterior_guidance" 
                                type="text" 
                                id="anterior_guidance" 
                                class="w-full px-4 py-2 border border-gray-300 dark:border-gray-700 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white"
                            >
                            @error('anterior_guidance') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                        </div>
                        
                        <!-- Overjet/Overbite -->
                        <div>
                            <label for="overjet_overbite" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">{{ __('Overjet/Overbite') }}</label>
                            <input 
                                wire:model="overjet_overbite" 
                                type="text" 
                                id="overjet_overbite" 
                                class="w-full px-4 py-2 border border-gray-300 dark:border-gray-700 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white"
                            >
                            @error('overjet_overbite') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                        </div>
                        
                        <!-- Right Molar -->
                        <div>
                            <label for="right_molar" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">{{ __('Right Molar') }}</label>
                            <input 
                                wire:model="right_molar" 
                                type="text" 
                                id="right_molar" 
                                class="w-full px-4 py-2 border border-gray-300 dark:border-gray-700 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white"
                            >
                            @error('right_molar') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                        </div>
                        
                        <!-- Left Molar -->
                        <div>
                            <label for="left_molar" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">{{ __('Left Molar') }}</label>
                            <input 
                                wire:model="left_molar" 
                                type="text" 
                                id="left_molar" 
                                class="w-full px-4 py-2 border border-gray-300 dark:border-gray-700 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white"
                            >
                            @error('left_molar') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                        </div>
                        
                        <!-- Bite Type -->
                        <div>
                            <label for="bite_type" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">{{ __('Bite Type') }}</label>
                            <input 
                                wire:model="bite_type" 
                                type="text" 
                                id="bite_type" 
                                class="w-full px-4 py-2 border border-gray-300 dark:border-gray-700 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white"
                            >
                            @error('bite_type') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                        </div>
                        
                        <!-- Profile -->
                        <div>
                            <label for="profile" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">{{ __('Profile') }}</label>
                            <input 
                                wire:model="profile" 
                                type="text" 
                                id="profile" 
                                class="w-full px-4 py-2 border border-gray-300 dark:border-gray-700 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white"
                            >
                            @error('profile') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                        </div>
                        
                        <!-- Crowding -->
                        <div>
                            <label for="crowding" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">{{ __('Crowding') }}</label>
                            <input 
                                wire:model="crowding" 
                                type="text" 
                                id="crowding" 
                                class="w-full px-4 py-2 border border-gray-300 dark:border-gray-700 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white"
                            >
                            @error('crowding') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                        </div>
                        
                        <!-- Diastemas -->
                        <div>
                            <label for="diastemas" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">{{ __('Diastemas') }}</label>
                            <input 
                                wire:model="diastemas" 
                                type="text" 
                                id="diastemas" 
                                class="w-full px-4 py-2 border border-gray-300 dark:border-gray-700 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white"
                            >
                            @error('diastemas') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                        </div>
                    </div>
                    
                    <div class="flex justify-end mt-6">
                        <button 
                            type="submit" 
                            class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition-colors focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2"
                        >
                            {{ __('Create :name', ['name' => __('Occlusal Examination')]) }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>