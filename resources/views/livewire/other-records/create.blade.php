<div class="py-6">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-semibold text-gray-900 dark:text-white">{{ __('Create :name', ['name' => __('Other Record')]) }}</h1>
            <a href="{{ route('other-records.index') }}" class="px-4 py-2 bg-gray-600 text-white rounded-md hover:bg-gray-700 transition-colors">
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
                        <label for="presumptive_diagnosis" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">{{ __('Presumptive Diagnosis') }}</label>
                        <textarea 
                            wire:model="presumptive_diagnosis" 
                            id="presumptive_diagnosis" 
                            rows="3"
                            class="w-full px-4 py-2 border border-gray-300 dark:border-gray-700 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white"
                        ></textarea>
                        @error('presumptive_diagnosis') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                    </div>
                    
                    <div class="mb-6">
                        <label for="complementary_examinations" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">{{ __('Complementary Examinations') }}</label>
                        <textarea 
                            wire:model="complementary_examinations" 
                            id="complementary_examinations" 
                            rows="3"
                            class="w-full px-4 py-2 border border-gray-300 dark:border-gray-700 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white"
                        ></textarea>
                        @error('complementary_examinations') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                    </div>
                    
                    <div class="mb-6">
                        <label for="definitive_diagnosis" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">{{ __('Definitive Diagnosis') }}</label>
                        <textarea 
                            wire:model="definitive_diagnosis" 
                            id="definitive_diagnosis" 
                            rows="3"
                            class="w-full px-4 py-2 border border-gray-300 dark:border-gray-700 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white"
                        ></textarea>
                        @error('definitive_diagnosis') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                    </div>
                    
                    <div class="mb-6">
                        <label for="prognosis" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">{{ __('Prognosis') }}</label>
                        <textarea 
                            wire:model="prognosis" 
                            id="prognosis" 
                            rows="3"
                            class="w-full px-4 py-2 border border-gray-300 dark:border-gray-700 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white"
                        ></textarea>
                        @error('prognosis') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                    </div>
                    
                    <div class="mb-6">
                        <label for="treatment_plan" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">{{ __('Treatment Plan') }}</label>
                        <textarea 
                            wire:model="treatment_plan" 
                            id="treatment_plan" 
                            rows="3"
                            class="w-full px-4 py-2 border border-gray-300 dark:border-gray-700 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white"
                        ></textarea>
                        @error('treatment_plan') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                    </div>
                    
                    <div class="mb-6">
                        <label for="recommendations" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">{{ __('Recommendations') }}</label>
                        <textarea 
                            wire:model="recommendations" 
                            id="recommendations" 
                            rows="3"
                            class="w-full px-4 py-2 border border-gray-300 dark:border-gray-700 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white"
                        ></textarea>
                        @error('recommendations') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                    </div>
                    
                    <div class="mb-6">
                        <label for="conclusions" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">{{ __('Conclusions') }}</label>
                        <textarea 
                            wire:model="conclusions" 
                            id="conclusions" 
                            rows="3"
                            class="w-full px-4 py-2 border border-gray-300 dark:border-gray-700 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white"
                        ></textarea>
                        @error('conclusions') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                    </div>
                    
                    <div class="flex justify-end">
                        <button 
                            type="submit" 
                            class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition-colors focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2"
                        >
                            {{ __('Create :name', ['name' => __('Other Record')]) }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>