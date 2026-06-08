<div class="py-6">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-semibold text-gray-900 dark:text-white">{{ __(':name Details', ['name' => __('Personal History IV')]) }}</h1>
            <a href="{{ route('personal-histories-iv.index') }}" class="px-4 py-2 bg-gray-600 text-white rounded-md hover:bg-gray-700 transition-colors">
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
                            <p class="text-gray-900 dark:text-white">{{ $personalHistoryIV->patient->full_name }}</p>
                        </div>
                    </div>
                </div>
                
                <!-- Medical History Section -->
                <div class="mb-6">
                    <h2 class="text-lg font-semibold text-gray-900 dark:text-white">{{ __('Medical History') }}</h2>
                    <div class="mt-4 grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Blood Transfusion') }}</label>
                            <p class="text-gray-900 dark:text-white">{{ $personalHistoryIV->blood_transfusion ? __('Yes') : __('No') }}</p>
                        </div>
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Hives') }}</label>
                            <p class="text-gray-900 dark:text-white">{{ $personalHistoryIV->hives ? __('Yes') : __('No') }}</p>
                        </div>
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Bruises') }}</label>
                            <p class="text-gray-900 dark:text-white">{{ $personalHistoryIV->bruises ? __('Yes') : __('No') }}</p>
                        </div>
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Seizures') }}</label>
                            <p class="text-gray-900 dark:text-white">{{ $personalHistoryIV->seizures ? __('Yes') : __('No') }}</p>
                        </div>
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Urinating Six Times a Day') }}</label>
                            <p class="text-gray-900 dark:text-white">{{ $personalHistoryIV->urinating_six_times_a_day ? __('Yes') : __('No') }}</p>
                        </div>
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Thirsty') }}</label>
                            <p class="text-gray-900 dark:text-white">{{ $personalHistoryIV->thirsty ? __('Yes') : __('No') }}</p>
                        </div>
                    </div>
                </div>
                
                <!-- Cardiovascular Section -->
                <div class="mb-6">
                    <h2 class="text-lg font-semibold text-gray-900 dark:text-white">{{ __('Cardiovascular') }}</h2>
                    <div class="mt-4 grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Chest Pain') }}</label>
                            <p class="text-gray-900 dark:text-white">{{ $personalHistoryIV->chest_pain ? __('Yes') : __('No') }}</p>
                        </div>
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Swollen Ankles') }}</label>
                            <p class="text-gray-900 dark:text-white">{{ $personalHistoryIV->swollen_ankles ? __('Yes') : __('No') }}</p>
                        </div>
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Weight Gain Five Kg') }}</label>
                            <p class="text-gray-900 dark:text-white">{{ $personalHistoryIV->weight_gain_five_kg ? __('Yes') : __('No') }}</p>
                        </div>
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Shortness of Breath') }}</label>
                            <p class="text-gray-900 dark:text-white">{{ $personalHistoryIV->shortness_of_breath ? __('Yes') : __('No') }}</p>
                        </div>
                    </div>
                </div>
                
                <!-- Habits Section -->
                <div class="mb-6">
                    <h2 class="text-lg font-semibold text-gray-900 dark:text-white">{{ __('Habits') }}</h2>
                    <div class="mt-4 grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Special Diet') }}</label>
                            <p class="text-gray-900 dark:text-white">{{ $personalHistoryIV->special_diet ? __('Yes') : __('No') }}</p>
                        </div>
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Smokes') }}</label>
                            <p class="text-gray-900 dark:text-white">{{ $personalHistoryIV->smokes ? __('Yes') : __('No') }}</p>
                        </div>
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Nail Biting') }}</label>
                            <p class="text-gray-900 dark:text-white">{{ $personalHistoryIV->nail_biting ? __('Yes') : __('No') }}</p>
                        </div>
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Cheek Biting') }}</label>
                            <p class="text-gray-900 dark:text-white">{{ $personalHistoryIV->cheek_biting ? __('Yes') : __('No') }}</p>
                        </div>
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Digital Sucking') }}</label>
                            <p class="text-gray-900 dark:text-white">{{ $personalHistoryIV->digital_sucking ? __('Yes') : __('No') }}</p>
                        </div>
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Dental Hooks') }}</label>
                            <p class="text-gray-900 dark:text-white">{{ $personalHistoryIV->dental_hooks ? __('Yes') : __('No') }}</p>
                        </div>
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Mouth Breather') }}</label>
                            <p class="text-gray-900 dark:text-white">{{ $personalHistoryIV->mouth_breather ? __('Yes') : __('No') }}</p>
                        </div>
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Other Habits') }}</label>
                            <p class="text-gray-900 dark:text-white">{{ $personalHistoryIV->others_habits ? __('Yes') : __('No') }}</p>
                        </div>
                    </div>
                </div>
                
                <!-- Women's Health Section -->
                <div class="mb-6">
                    <h2 class="text-lg font-semibold text-gray-900 dark:text-white">{{ __('Women\'s Health') }}</h2>
                    <div class="mt-4 grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Pregnant') }}</label>
                            <p class="text-gray-900 dark:text-white">{{ $personalHistoryIV->pregnant ? __('Yes') : __('No') }}</p>
                        </div>
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Birth Control Pill') }}</label>
                            <p class="text-gray-900 dark:text-white">{{ $personalHistoryIV->birth_control_pill ? __('Yes') : __('No') }}</p>
                        </div>
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Menstrual Irregularities') }}</label>
                            <p class="text-gray-900 dark:text-white">{{ $personalHistoryIV->menstrual_irregularities ? __('Yes') : __('No') }}</p>
                        </div>
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Menopause') }}</label>
                            <p class="text-gray-900 dark:text-white">{{ $personalHistoryIV->menopause ? __('Yes') : __('No') }}</p>
                        </div>
                    </div>
                </div>
                
                <div class="flex justify-end">
                    <a href="{{ route('personal-histories-iv.update', $personalHistoryIV->id) }}" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition-colors">
                        {{ __('Edit :name', ['name' => __('Personal History IV')]) }}
                    </a>
                </div>
            </div>
        </div>
    </div>