<div class="py-6">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-semibold text-gray-900 dark:text-white">{{ __('Create :name', ['name' => __('Clinical Data')]) }} </h1>
            <a href="{{ route('clinical-datas.index') }}" class="px-4 py-2 bg-gray-600 text-white rounded-md hover:bg-gray-700 transition-colors">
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
                                <option value="{{ $patient->id }}">
                                    {{ $patient->medical_history }} -                          
                                    {{ $patient->first_name }}
                                    {{ $patient->last_name }}
                            
                                </option>
                            @endforeach
                        </select>
                        @error('patient_id') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                    </div>
                    
                    <div class="mb-6">
                        <label for="reason_visit" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">{{ __('Reason for Visit') }}</label>
                        <input 
                            wire:model="reason_visit" 
                            type="text" 
                            id="reason_visit" 
                            class="w-full px-4 py-2 border border-gray-300 dark:border-gray-700 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white"
                        >
                        @error('reason_visit') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                    </div>
                    
                    <div class="mb-6">
                        <label for="history_present" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">{{ __('Present History') }}</label>
                        <textarea 
                            wire:model="history_present" 
                            id="history_present" 
                            rows="4"
                            class="w-full px-4 py-2 border border-gray-300 dark:border-gray-700 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white"
                        ></textarea>
                        @error('history_present') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                    </div>
                    
                    <div class="flex justify-end">
                        <button 
                            type="submit" 
                            class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition-colors focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2"
                        >
                            {{ __('Create :name', ['name' => __('Clinical Data')]) }} 
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>