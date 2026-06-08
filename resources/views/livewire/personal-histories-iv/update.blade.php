<div class="py-6">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-semibold text-gray-900 dark:text-white">{{ __('Antecedentes Personales 4/5') }}</h1>
            <a href="{{ route('patients.index') }}" class="px-4 py-2 bg-purple-600 text-white rounded-md hover:bg-purple-700 transition-colors inline-flex items-center gap-2">
                <span class="h-7 w-7">{{ svg('emoji-card-index-dividers') }}</span>
                 Volver a Pacientes
            </a>
        </div>
        
        <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6">
                <form wire:submit.prevent="update">
                    <!-- Patient Selection -->
                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">{{ __('Patient') }}</label>
                        @if($patient_id && ($patient = $patients->firstWhere('id', $patient_id)))
                            <div class="w-full px-4 py-2 border border-gray-300 dark:border-gray-700 rounded-md bg-gray-50 dark:bg-gray-700 dark:text-white">
                                {{ $patient->medical_history }} - {{ $patient->first_name }} {{ $patient->last_name }}
                            </div>
                        @else
                            <div class="w-full px-4 py-2 border border-gray-300 dark:border-gray-700 rounded-md bg-gray-50 dark:bg-gray-700 dark:text-white text-gray-500">
                                No hay paciente seleccionado
                            </div>
                        @endif
                    </div>
                    <input type="hidden" wire:model="patient_id" id="patient_id">
                    <!-- Medical History Section -->
                    <div class="space-y-6">
                        <!-- General Health Section -->
                        <div class="border-b border-gray-200 dark:border-gray-700 pb-6">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                @foreach([
                                    'blood_transfusion' => '¿ Le han realizado alguna transfusión sanguínea ?',
                                    'hives' => '¿ Ha sufrido urticaria o de alguna erupción en la piel ?',
                                    'bruises' => '¿ Se le producen hematomas o magulladuras con facilidad ?',
                                    'seizures' => '¿ Le han dado a usted ataques o convulsiones alguna vez ?',
                                    'urinating_six_times_a_day' => '¿ Orina más de seis veces al día ?',
                                    'thirsty' => '¿ Está siempre usted sediento ?'
                                ] as $field => $label)
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">{{ $label }}</label>
                                    <div class="flex space-x-4">
                                        <label class="inline-flex items-center">
                                            <input @if($patient->teacher_seal == 'true') disabled @endif type="radio" wire:model="{{ $field }}" value="1" class="h-4 w-4 text-blue-600 dark:text-blue-400 focus:ring-blue-500 border-gray-300 dark:border-gray-600">
                                            <span class="ml-2 text-gray-700 dark:text-gray-300">{{ __('Yes') }}</span>
                                        </label>
                                        <label class="inline-flex items-center">
                                            <input @if($patient->teacher_seal == 'true') disabled @endif type="radio" wire:model="{{ $field }}" value="0" class="h-4 w-4 text-blue-600 dark:text-blue-400 focus:ring-blue-500 border-gray-300 dark:border-gray-600">
                                            <span class="ml-2 text-gray-700 dark:text-gray-300">{{ __('No') }}</span>
                                        </label>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        </div>
                        
                        <!-- Cardiovascular Section -->
                        <div class="border-b border-gray-200 dark:border-gray-700 pb-6">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                @foreach([
                                    'chest_pain' => '¿ Ha sentido dolor en el pecho o le ha faltado el aire al realizar esfuerzos ?',
                                    'swollen_ankles' => '¿ Se le hinchan los tobillos durante el día ?',
                                    'weight_gain_five_kg' => '¿ Ha ganado o ha perdido mas de 5 kg en el último año ?',
                                    'shortness_of_breath' => '¿ Se ha despertado alguna vez porque le ha faltado el aire ?',
                                    'special_diet' => '¿ Sigue alguna dieta especial por orden médica ?',
                                    'smokes' => '¿ Fuma tabaco, cigarrillo u otros ?'
                                ] as $field => $label)
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">{{ $label }}</label>
                                    <div class="flex space-x-4">
                                        <label class="inline-flex items-center">
                                            <input @if($patient->teacher_seal == 'true') disabled @endif type="radio" wire:model="{{ $field }}" value="1" class="h-4 w-4 text-blue-600 dark:text-blue-400 focus:ring-blue-500 border-gray-300 dark:border-gray-600">
                                            <span class="ml-2 text-gray-700 dark:text-gray-300">{{ __('Yes') }}</span>
                                        </label>
                                        <label class="inline-flex items-center">
                                            <input @if($patient->teacher_seal == 'true') disabled @endif type="radio" wire:model="{{ $field }}" value="0" class="h-4 w-4 text-blue-600 dark:text-blue-400 focus:ring-blue-500 border-gray-300 dark:border-gray-600">
                                            <span class="ml-2 text-gray-700 dark:text-gray-300">{{ __('No') }}</span>
                                        </label>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        </div>
                        
                        <!-- Habits Section -->
                        <div class="border-b border-gray-200 dark:border-gray-700 pb-6">
                            <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-4">{{ __('Hábitos') }}</h3>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                @foreach([
                                    'nail_biting' => 'Onicofagia',
                                    'cheek_biting' => 'Queilofagia',
                                    'digital_sucking' => 'Succión digital',
                                    'dental_hooks' => 'Abrir ganchos con los dientes',
                                    'mouth_breather' => 'Respirador bucal',
                                    'others_habits' => 'Otros'
                                ] as $field => $label)
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">{{ $label }}</label>
                                    <div class="flex space-x-4">
                                        <label class="inline-flex items-center">
                                            <input @if($patient->teacher_seal == 'true') disabled @endif type="radio" wire:model="{{ $field }}" value="1" class="h-4 w-4 text-blue-600 dark:text-blue-400 focus:ring-blue-500 border-gray-300 dark:border-gray-600">
                                            <span class="ml-2 text-gray-700 dark:text-gray-300">{{ __('Yes') }}</span>
                                        </label>
                                        <label class="inline-flex items-center">
                                            <input @if($patient->teacher_seal == 'true') disabled @endif type="radio" wire:model="{{ $field }}" value="0" class="h-4 w-4 text-blue-600 dark:text-blue-400 focus:ring-blue-500 border-gray-300 dark:border-gray-600">
                                            <span class="ml-2 text-gray-700 dark:text-gray-300">{{ __('No') }}</span>
                                        </label>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        </div>
                        
                        <!-- Women's Health Section -->
                        <div class="border-b border-gray-200 dark:border-gray-700 pb-6">
                            <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-4">{{ __('Salud de la Mujer') }}</h3>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                @foreach([
                                    'pregnant' => '¿ Está embazada ?',
                                    'birth_control_pill' => '¿ Toma pastillas anticonceptivas ?',
                                    'menstrual_irregularities' => '¿ Sufre de desarreglos mestruales ?',
                                    'menopause' => '¿ Tiene Menopausia ?'
                                ] as $field => $label)
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">{{ $label }}</label>
                                    <div class="flex space-x-4">
                                        <label class="inline-flex items-center">
                                            <input @if($patient->teacher_seal == 'true') disabled @endif type="radio" wire:model="{{ $field }}" value="1" class="h-4 w-4 text-blue-600 dark:text-blue-400 focus:ring-blue-500 border-gray-300 dark:border-gray-600">
                                            <span class="ml-2 text-gray-700 dark:text-gray-300">{{ __('Yes') }}</span>
                                        </label>
                                        <label class="inline-flex items-center">
                                            <input @if($patient->teacher_seal == 'true') disabled @endif type="radio" wire:model="{{ $field }}" value="0" class="h-4 w-4 text-blue-600 dark:text-blue-400 focus:ring-blue-500 border-gray-300 dark:border-gray-600">
                                            <span class="ml-2 text-gray-700 dark:text-gray-300">{{ __('No') }}</span>
                                        </label>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        </div>
                        
                        <div class="flex justify-end space-x-4">
                            <a 
                                href="{{ route('personal-histories-iii.update', $patient_id) }}"
                                class="px-4 py-2 bg-amber-500 text-white rounded-md hover:bg-amber-600 transition-colors inline-flex items-center gap-2">
                                <span class="h-7 w-7">{{ svg('emoji-left-arrow') }}</span>
                                Atrás
                            </a>
                            <button 
                                type="submit" 
                                class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition-colors inline-flex items-center gap-2">
                                Siguiente
                                <span class="h-7 w-7">{{ svg('emoji-right-arrow') }}</span>
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>