<div class="py-6">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-semibold text-gray-900 dark:text-white">{{ __('Antecedentes Personales 3/5') }}</h1>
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
                    
                    <!-- Medical History Questions -->
                    <div class="space-y-6">
                        <!-- Allergies Section -->
                        <div class="border-b border-gray-200 dark:border-gray-700 pb-6">
                            <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-4">{{ __('¿ Es usted alérgico (es decir, tiene picores, le salen manchas, se le hinchan las manos, los pies, los ojos) ?') }}</h3>
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                @foreach([
                                    'anesthetics_allergy' => 'Anestésicos locales ',
                                    'penicillin_allergy' => 'Penicilina u otro antibiótico',
                                    'sulfonamides_allergy' => 'Sulfmidas ',
                                    'sedatives_allergy' => 'Barbitúricos sedantes o pastillas para dormir',
                                    'aspirin_allergy' => 'Aspirina ',
                                    'others_allergy' => 'Otros '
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

                        <!-- Medical Conditions Section -->
                        <div class="border-b border-gray-200 dark:border-gray-700 pb-6">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                @foreach([
                                    'excessive_bleeding' => '¿ Ha experimentado alguna vez una hemorragia excesiva que haya requerido tratamiento especial ?',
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
                        
                        <!-- Medical Conditions Section -->
                        <div class="border-b border-gray-200 dark:border-gray-700 pb-6">
                            <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-4">{{ __('¿ Tiene o ha tenido alguna de las siguientes condiciones o enfermedades ?') }}</h3>
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                @foreach([
                                    'heart_failure' => 'Insuficiencia cardiaca',
                                    'tuberculosis' => 'Tuberculosis',
                                    'heart_attack' => 'Ataque al corazón',
                                    'asthma' => 'Asma',
                                    'covid_19' => 'COVID-19',
                                    'high_blood_pressure' => 'Hipertensión arterial',
                                    'arthritis' => 'Artritis',
                                    'venereal_diseases' => 'Enfermedades venéreas',
                                    'diabetes' => 'Diabetes',
                                    'heart_valves' => 'Enfermedades de las válvulas cardiacas',
                                    'thyroid_diseases' => 'Enfermedades de la tiroides',
                                    'pacemaker' => 'Marcapasos',
                                    'cancer' => 'Cáncer',
                                    'rheumatic_fever' => 'Fiebre reumática',
                                    'adrenal_diseases' => 'Enfermedades de las glándulas suprarrenales',
                                    'heart_murmur' => 'Soplo cardíaco',
                                    'radiotherapy' => 'Radioterapia',
                                    'anemia' => 'Anemia',
                                    'aids' => 'SIDA',
                                    'hepatitis' => 'Hepatitis, ictericia o enfermedad del hígado',
                                    'chemotherapy' => 'Quimioterapia',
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
                                href="{{ route('personal-histories-ii.update', $patient_id) }}"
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