<div class="py-6">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-semibold text-gray-900 dark:text-white">{{ __('Create :name', ['name' => __('Personal History IV')]) }}</h1>
            <a href="{{ route('personal-histories-iv.index') }}" class="px-4 py-2 bg-gray-600 text-white rounded-md hover:bg-gray-700 transition-colors">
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
                    <!-- Patient Selection -->
                    <div class="mb-6">
                        <label for="patient_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">{{ __('Patient') }}</label>
                        <select 
                            wire:model="patient_id" 
                            id="patient_id" 
                            class="w-full px-4 py-2 border border-gray-300 dark:border-gray-700 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white"
                        >
                            <option value="">{{ __('Select :name', ['name' => __('Patient')]) }}</option>
                            @foreach($patients as $patient)
                                <option value="{{ $patient->id }}">{{ $patient->full_name }}</option>
                            @endforeach
                        </select>
                        @error('patient_id') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                    </div>
                    
                    <!-- Medical History Section -->
                    <div class="mb-6">
                        <h2 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">{{ __('Medical History') }}</h2>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <!-- Blood Transfusion -->
                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">{{ __('Blood Transfusion') }}</label>
                                <div class="flex space-x-4">
                                    <label class="inline-flex items-center">
                                        <input type="radio" wire:model="blood_transfusion" value="1" class="form-radio h-4 w-4 text-blue-600 dark:text-blue-400">
                                        <span class="ml-2 text-gray-700 dark:text-gray-300">{{ __('Yes') }}</span>
                                    </label>
                                    <label class="inline-flex items-center">
                                        <input type="radio" wire:model="blood_transfusion" value="0" class="form-radio h-4 w-4 text-blue-600 dark:text-blue-400">
                                        <span class="ml-2 text-gray-700 dark:text-gray-300">{{ __('No') }}</span>
                                    </label>
                                </div>
                            </div>
                            
                            <!-- Hives -->
                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">{{ __('Hives') }}</label>
                                <div class="flex space-x-4">
                                    <label class="inline-flex items-center">
                                        <input type="radio" wire:model="hives" value="1" class="form-radio h-4 w-4 text-blue-600 dark:text-blue-400">
                                        <span class="ml-2 text-gray-700 dark:text-gray-300">{{ __('Yes') }}</span>
                                    </label>
                                    <label class="inline-flex items-center">
                                        <input type="radio" wire:model="hives" value="0" class="form-radio h-4 w-4 text-blue-600 dark:text-blue-400">
                                        <span class="ml-2 text-gray-700 dark:text-gray-300">{{ __('No') }}</span>
                                    </label>
                                </div>
                            </div>
                            
                            <!-- Bruises -->
                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">{{ __('Bruises') }}</label>
                                <div class="flex space-x-4">
                                    <label class="inline-flex items-center">
                                        <input type="radio" wire:model="bruises" value="1" class="form-radio h-4 w-4 text-blue-600 dark:text-blue-400">
                                        <span class="ml-2 text-gray-700 dark:text-gray-300">{{ __('Yes') }}</span>
                                    </label>
                                    <label class="inline-flex items-center">
                                        <input type="radio" wire:model="bruises" value="0" class="form-radio h-4 w-4 text-blue-600 dark:text-blue-400">
                                        <span class="ml-2 text-gray-700 dark:text-gray-300">{{ __('No') }}</span>
                                    </label>
                                </div>
                            </div>
                            
                            <!-- Seizures -->
                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">{{ __('Seizures') }}</label>
                                <div class="flex space-x-4">
                                    <label class="inline-flex items-center">
                                        <input type="radio" wire:model="seizures" value="1" class="form-radio h-4 w-4 text-blue-600 dark:text-blue-400">
                                        <span class="ml-2 text-gray-700 dark:text-gray-300">{{ __('Yes') }}</span>
                                    </label>
                                    <label class="inline-flex items-center">
                                        <input type="radio" wire:model="seizures" value="0" class="form-radio h-4 w-4 text-blue-600 dark:text-blue-400">
                                        <span class="ml-2 text-gray-700 dark:text-gray-300">{{ __('No') }}</span>
                                    </label>
                                </div>
                            </div>
                            
                            <!-- Urinating Six Times a Day -->
                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">{{ __('Urinating Six Times a Day') }}</label>
                                <div class="flex space-x-4">
                                    <label class="inline-flex items-center">
                                        <input type="radio" wire:model="urinating_six_times_a_day" value="1" class="form-radio h-4 w-4 text-blue-600 dark:text-blue-400">
                                        <span class="ml-2 text-gray-700 dark:text-gray-300">{{ __('Yes') }}</span>
                                    </label>
                                    <label class="inline-flex items-center">
                                        <input type="radio" wire:model="urinating_six_times_a_day" value="0" class="form-radio h-4 w-4 text-blue-600 dark:text-blue-400">
                                        <span class="ml-2 text-gray-700 dark:text-gray-300">{{ __('No') }}</span>
                                    </label>
                                </div>
                            </div>
                            
                            <!-- Thirsty -->
                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">{{ __('Thirsty') }}</label>
                                <div class="flex space-x-4">
                                    <label class="inline-flex items-center">
                                        <input type="radio" wire:model="thirsty" value="1" class="form-radio h-4 w-4 text-blue-600 dark:text-blue-400">
                                        <span class="ml-2 text-gray-700 dark:text-gray-300">{{ __('Yes') }}</span>
                                    </label>
                                    <label class="inline-flex items-center">
                                        <input type="radio" wire:model="thirsty" value="0" class="form-radio h-4 w-4 text-blue-600 dark:text-blue-400">
                                        <span class="ml-2 text-gray-700 dark:text-gray-300">{{ __('No') }}</span>
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Cardiovascular Section -->
                    <div class="mb-6">
                        <h2 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">{{ __('Cardiovascular') }}</h2>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <!-- Chest Pain -->
                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">{{ __('Chest Pain') }}</label>
                                <div class="flex space-x-4">
                                    <label class="inline-flex items-center">
                                        <input type="radio" wire:model="chest_pain" value="1" class="form-radio h-4 w-4 text-blue-600 dark:text-blue-400">
                                        <span class="ml-2 text-gray-700 dark:text-gray-300">{{ __('Yes') }}</span>
                                    </label>
                                    <label class="inline-flex items-center">
                                        <input type="radio" wire:model="chest_pain" value="0" class="form-radio h-4 w-4 text-blue-600 dark:text-blue-400">
                                        <span class="ml-2 text-gray-700 dark:text-gray-300">{{ __('No') }}</span>
                                    </label>
                                </div>
                            </div>
                            
                            <!-- Swollen Ankles -->
                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">{{ __('Swollen Ankles') }}</label>
                                <div class="flex space-x-4">
                                    <label class="inline-flex items-center">
                                        <input type="radio" wire:model="swollen_ankles" value="1" class="form-radio h-4 w-4 text-blue-600 dark:text-blue-400">
                                        <span class="ml-2 text-gray-700 dark:text-gray-300">{{ __('Yes') }}</span>
                                    </label>
                                    <label class="inline-flex items-center">
                                        <input type="radio" wire:model="swollen_ankles" value="0" class="form-radio h-4 w-4 text-blue-600 dark:text-blue-400">
                                        <span class="ml-2 text-gray-700 dark:text-gray-300">{{ __('No') }}</span>
                                    </label>
                                </div>
                            </div>
                            
                            <!-- Weight Gain Five Kg -->
                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">{{ __('Weight Gain Five Kg') }}</label>
                                <div class="flex space-x-4">
                                    <label class="inline-flex items-center">
                                        <input type="radio" wire:model="weight_gain_five_kg" value="1" class="form-radio h-4 w-4 text-blue-600 dark:text-blue-400">
                                        <span class="ml-2 text-gray-700 dark:text-gray-300">{{ __('Yes') }}</span>
                                    </label>
                                    <label class="inline-flex items-center">
                                        <input type="radio" wire:model="weight_gain_five_kg" value="0" class="form-radio h-4 w-4 text-blue-600 dark:text-blue-400">
                                        <span class="ml-2 text-gray-700 dark:text-gray-300">{{ __('No') }}</span>
                                    </label>
                                </div>
                            </div>
                            
                            <!-- Shortness of Breath -->
                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">{{ __('Shortness of Breath') }}</label>
                                <div class="flex space-x-4">
                                    <label class="inline-flex items-center">
                                        <input type="radio" wire:model="shortness_of_breath" value="1" class="form-radio h-4 w-4 text-blue-600 dark:text-blue-400">
                                        <span class="ml-2 text-gray-700 dark:text-gray-300">{{ __('Yes') }}</span>
                                    </label>
                                    <label class="inline-flex items-center">
                                        <input type="radio" wire:model="shortness_of_breath" value="0" class="form-radio h-4 w-4 text-blue-600 dark:text-blue-400">
                                        <span class="ml-2 text-gray-700 dark:text-gray-300">{{ __('No') }}</span>
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Habits Section -->
                    <div class="mb-6">
                        <h2 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">{{ __('Habits') }}</h2>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <!-- Special Diet -->
                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">{{ __('Special Diet') }}</label>
                                <div class="flex space-x-4">
                                    <label class="inline-flex items-center">
                                        <input type="radio" wire:model="special_diet" value="1" class="form-radio h-4 w-4 text-blue-600 dark:text-blue-400">
                                        <span class="ml-2 text-gray-700 dark:text-gray-300">{{ __('Yes') }}</span>
                                    </label>
                                    <label class="inline-flex items-center">
                                        <input type="radio" wire:model="special_diet" value="0" class="form-radio h-4 w-4 text-blue-600 dark:text-blue-400">
                                        <span class="ml-2 text-gray-700 dark:text-gray-300">{{ __('No') }}</span>
                                    </label>
                                </div>
                            </div>
                            
                            <!-- Smokes -->
                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">{{ __('Smokes') }}</label>
                                <div class="flex space-x-4">
                                    <label class="inline-flex items-center">
                                        <input type="radio" wire:model="smokes" value="1" class="form-radio h-4 w-4 text-blue-600 dark:text-blue-400">
                                        <span class="ml-2 text-gray-700 dark:text-gray-300">{{ __('Yes') }}</span>
                                    </label>
                                    <label class="inline-flex items-center">
                                        <input type="radio" wire:model="smokes" value="0" class="form-radio h-4 w-4 text-blue-600 dark:text-blue-400">
                                        <span class="ml-2 text-gray-700 dark:text-gray-300">{{ __('No') }}</span>
                                    </label>
                                </div>
                            </div>
                            
                            <!-- Nail Biting -->
                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">{{ __('Nail Biting') }}</label>
                                <div class="flex space-x-4">
                                    <label class="inline-flex items-center">
                                        <input type="radio" wire:model="nail_biting" value="1" class="form-radio h-4 w-4 text-blue-600 dark:text-blue-400">
                                        <span class="ml-2 text-gray-700 dark:text-gray-300">{{ __('Yes') }}</span>
                                    </label>
                                    <label class="inline-flex items-center">
                                        <input type="radio" wire:model="nail_biting" value="0" class="form-radio h-4 w-4 text-blue-600 dark:text-blue-400">
                                        <span class="ml-2 text-gray-700 dark:text-gray-300">{{ __('No') }}</span>
                                    </label>
                                </div>
                            </div>
                            
                            <!-- Cheek Biting -->
                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">{{ __('Cheek Biting') }}</label>
                                <div class="flex space-x-4">
                                    <label class="inline-flex items-center">
                                        <input type="radio" wire:model="cheek_biting" value="1" class="form-radio h-4 w-4 text-blue-600 dark:text-blue-400">
                                        <span class="ml-2 text-gray-700 dark:text-gray-300">{{ __('Yes') }}</span>
                                    </label>
                                    <label class="inline-flex items-center">
                                        <input type="radio" wire:model="cheek_biting" value="0" class="form-radio h-4 w-4 text-blue-600 dark:text-blue-400">
                                        <span class="ml-2 text-gray-700 dark:text-gray-300">{{ __('No') }}</span>
                                    </label>
                                </div>
                            </div>
                            
                            <!-- Digital Sucking -->
                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">{{ __('Digital Sucking') }}</label>
                                <div class="flex space-x-4">
                                    <label class="inline-flex items-center">
                                        <input type="radio" wire:model="digital_sucking" value="1" class="form-radio h-4 w-4 text-blue-600 dark:text-blue-400">
                                        <span class="ml-2 text-gray-700 dark:text-gray-300">{{ __('Yes') }}</span>
                                    </label>
                                    <label class="inline-flex items-center">
                                        <input type="radio" wire:model="digital_sucking" value="0" class="form-radio h-4 w-4 text-blue-600 dark:text-blue-400">
                                        <span class="ml-2 text-gray-700 dark:text-gray-300">{{ __('No') }}</span>
                                    </label>
                                </div>
                            </div>
                            
                            <!-- Dental Hooks -->
                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">{{ __('Dental Hooks') }}</label>
                                <div class="flex space-x-4">
                                    <label class="inline-flex items-center">
                                        <input type="radio" wire:model="dental_hooks" value="1" class="form-radio h-4 w-4 text-blue-600 dark:text-blue-400">
                                        <span class="ml-2 text-gray-700 dark:text-gray-300">{{ __('Yes') }}</span>
                                    </label>
                                    <label class="inline-flex items-center">
                                        <input type="radio" wire:model="dental_hooks" value="0" class="form-radio h-4 w-4 text-blue-600 dark:text-blue-400">
                                        <span class="ml-2 text-gray-700 dark:text-gray-300">{{ __('No') }}</span>
                                    </label>
                                </div>
                            </div>
                            
                            <!-- Mouth Breather -->
                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">{{ __('Mouth Breather') }}</label>
                                <div class="flex space-x-4">
                                    <label class="inline-flex items-center">
                                        <input type="radio" wire:model="mouth_breather" value="1" class="form-radio h-4 w-4 text-blue-600 dark:text-blue-400">
                                        <span class="ml-2 text-gray-700 dark:text-gray-300">{{ __('Yes') }}</span>
                                    </label>
                                    <label class="inline-flex items-center">
                                        <input type="radio" wire:model="mouth_breather" value="0" class="form-radio h-4 w-4 text-blue-600 dark:text-blue-400">
                                        <span class="ml-2 text-gray-700 dark:text-gray-300">{{ __('No') }}</span>
                                    </label>
                                </div>
                            </div>
                            
                            <!-- Others Habits -->
                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">{{ __('Other Habits') }}</label>
                                <div class="flex space-x-4">
                                    <label class="inline-flex items-center">
                                        <input type="radio" wire:model="others_habits" value="1" class="form-radio h-4 w-4 text-blue-600 dark:text-blue-400">
                                        <span class="ml-2 text-gray-700 dark:text-gray-300">{{ __('Yes') }}</span>
                                    </label>
                                    <label class="inline-flex items-center">
                                        <input type="radio" wire:model="others_habits" value="0" class="form-radio h-4 w-4 text-blue-600 dark:text-blue-400">
                                        <span class="ml-2 text-gray-700 dark:text-gray-300">{{ __('No') }}</span>
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Women's Health Section -->
                    <div class="mb-6">
                        <h2 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">{{ __('Women\'s Health') }}</h2>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <!-- Pregnant -->
                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">{{ __('Pregnant') }}</label>
                                <div class="flex space-x-4">
                                    <label class="inline-flex items-center">
                                        <input type="radio" wire:model="pregnant" value="1" class="form-radio h-4 w-4 text-blue-600 dark:text-blue-400">
                                        <span class="ml-2 text-gray-700 dark:text-gray-300">{{ __('Yes') }}</span>
                                    </label>
                                    <label class="inline-flex items-center">
                                        <input type="radio" wire:model="pregnant" value="0" class="form-radio h-4 w-4 text-blue-600 dark:text-blue-400">
                                        <span class="ml-2 text-gray-700 dark:text-gray-300">{{ __('No') }}</span>
                                    </label>
                                </div>
                            </div>
                            
                            <!-- Birth Control Pill -->
                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">{{ __('Birth Control Pill') }}</label>
                                <div class="flex space-x-4">
                                    <label class="inline-flex items-center">
                                        <input type="radio" wire:model="birth_control_pill" value="1" class="form-radio h-4 w-4 text-blue-600 dark:text-blue-400">
                                        <span class="ml-2 text-gray-700 dark:text-gray-300">{{ __('Yes') }}</span>
                                    </label>
                                    <label class="inline-flex items-center">
                                        <input type="radio" wire:model="birth_control_pill" value="0" class="form-radio h-4 w-4 text-blue-600 dark:text-blue-400">
                                        <span class="ml-2 text-gray-700 dark:text-gray-300">{{ __('No') }}</span>
                                    </label>
                                </div>
                            </div>
                            
                            <!-- Menstrual Irregularities -->
                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">{{ __('Menstrual Irregularities') }}</label>
                                <div class="flex space-x-4">
                                    <label class="inline-flex items-center">
                                        <input type="radio" wire:model="menstrual_irregularities" value="1" class="form-radio h-4 w-4 text-blue-600 dark:text-blue-400">
                                        <span class="ml-2 text-gray-700 dark:text-gray-300">{{ __('Yes') }}</span>
                                    </label>
                                    <label class="inline-flex items-center">
                                        <input type="radio" wire:model="menstrual_irregularities" value="0" class="form-radio h-4 w-4 text-blue-600 dark:text-blue-400">
                                        <span class="ml-2 text-gray-700 dark:text-gray-300">{{ __('No') }}</span>
                                    </label>
                                </div>
                            </div>
                            
                            <!-- Menopause -->
                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">{{ __('Menopause') }}</label>
                                <div class="flex space-x-4">
                                    <label class="inline-flex items-center">
                                        <input type="radio" wire:model="menopause" value="1" class="form-radio h-4 w-4 text-blue-600 dark:text-blue-400">
                                        <span class="ml-2 text-gray-700 dark:text-gray-300">{{ __('Yes') }}</span>
                                    </label>
                                    <label class="inline-flex items-center">
                                        <input type="radio" wire:model="menopause" value="0" class="form-radio h-4 w-4 text-blue-600 dark:text-blue-400">
                                        <span class="ml-2 text-gray-700 dark:text-gray-300">{{ __('No') }}</span>
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="flex justify-end">
                        <button 
                            type="submit" 
                            class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition-colors focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2"
                        >
                            {{ __('Create :name', ['name' => __('Personal History IV')]) }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>