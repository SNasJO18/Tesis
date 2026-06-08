<div class="py-6">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-semibold text-gray-900 dark:text-white">{{ __('Create :name', ['name' => __('Mandibular Disorder')]) }}</h1>
            <a href="{{ route('mandibular-disorders.index') }}" class="px-4 py-2 bg-gray-600 text-white rounded-md hover:bg-gray-700 transition-colors">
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
                    <div class="mb-6">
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

                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">{{ __('TMJ Pain') }}</label>
                        <div class="flex space-x-4">
                            <label class="inline-flex items-center">
                                <input type="radio" wire:model="tmj_pain" value="1" class="form-radio h-4 w-4 text-blue-600 dark:text-blue-400">
                                <span class="ml-2 text-gray-700 dark:text-gray-300">{{ __('Yes') }}</span>
                            </label>
                            <label class="inline-flex items-center">
                                <input type="radio" wire:model="tmj_pain" value="0" class="form-radio h-4 w-4 text-blue-600 dark:text-blue-400">
                                <span class="ml-2 text-gray-700 dark:text-gray-300">{{ __('No') }}</span>
                            </label>
                        </div>
                        @error('tmj_pain') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                    </div>

                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">{{ __('Facial Pain') }}</label>
                        <div class="flex space-x-4">
                            <label class="inline-flex items-center">
                                <input type="radio" wire:model="facial_pain" value="1" class="form-radio h-4 w-4 text-blue-600 dark:text-blue-400">
                                <span class="ml-2 text-gray-700 dark:text-gray-300">{{ __('Yes') }}</span>
                            </label>
                            <label class="inline-flex items-center">
                                <input type="radio" wire:model="facial_pain" value="0" class="form-radio h-4 w-4 text-blue-600 dark:text-blue-400">
                                <span class="ml-2 text-gray-700 dark:text-gray-300">{{ __('No') }}</span>
                            </label>
                        </div>
                        @error('facial_pain') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                    </div>

                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">{{ __('Limitation of Opening') }}</label>
                        <div class="flex space-x-4">
                            <label class="inline-flex items-center">
                                <input type="radio" wire:model="limitation_of_opening" value="1" class="form-radio h-4 w-4 text-blue-600 dark:text-blue-400">
                                <span class="ml-2 text-gray-700 dark:text-gray-300">{{ __('Yes') }}</span>
                            </label>
                            <label class="inline-flex items-center">
                                <input type="radio" wire:model="limitation_of_opening" value="0" class="form-radio h-4 w-4 text-blue-600 dark:text-blue-400">
                                <span class="ml-2 text-gray-700 dark:text-gray-300">{{ __('No') }}</span>
                            </label>
                        </div>
                        @error('limitation_of_opening') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                    </div>

                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">{{ __('TMJ Noises') }}</label>
                        <div class="flex space-x-4">
                            <label class="inline-flex items-center">
                                <input type="radio" wire:model="tmj_noises" value="1" class="form-radio h-4 w-4 text-blue-600 dark:text-blue-400">
                                <span class="ml-2 text-gray-700 dark:text-gray-300">{{ __('Yes') }}</span>
                            </label>
                            <label class="inline-flex items-center">
                                <input type="radio" wire:model="tmj_noises" value="0" class="form-radio h-4 w-4 text-blue-600 dark:text-blue-400">
                                <span class="ml-2 text-gray-700 dark:text-gray-300">{{ __('No') }}</span>
                            </label>
                        </div>
                        @error('tmj_noises') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                    </div>

                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">{{ __('Mandibular Deviations') }}</label>
                        <div class="flex space-x-4">
                            <label class="inline-flex items-center">
                                <input type="radio" wire:model="mandibular_deviations" value="1" class="form-radio h-4 w-4 text-blue-600 dark:text-blue-400">
                                <span class="ml-2 text-gray-700 dark:text-gray-300">{{ __('Yes') }}</span>
                            </label>
                            <label class="inline-flex items-center">
                                <input type="radio" wire:model="mandibular_deviations" value="0" class="form-radio h-4 w-4 text-blue-600 dark:text-blue-400">
                                <span class="ml-2 text-gray-700 dark:text-gray-300">{{ __('No') }}</span>
                            </label>
                        </div>
                        @error('mandibular_deviations') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                    </div>

                    <div class="mb-6">
                        <label for="observations" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">{{ __('Observations') }}</label>
                        <textarea 
                            wire:model="observations" 
                            id="observations" 
                            rows="3"
                            class="w-full px-4 py-2 border border-gray-300 dark:border-gray-700 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white"
                        ></textarea>
                        @error('observations') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                    </div>
                    
                    <div class="flex justify-end">
                        <button 
                            type="submit" 
                            class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition-colors focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2"
                        >
                            {{ __('Create :name', ['name' => __('Mandibular Disorder')]) }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>