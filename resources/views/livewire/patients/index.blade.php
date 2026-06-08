<div class="py-6">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-semibold text-gray-900 dark:text-white">Historias Pacientes (pac.)</h1>
            
            @if(auth()->user()->can('create patients'))
            <a href="{{ route('patients.create') }}" class="px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700 transition-colors inline-flex items-center gap-2">
                <span class="h-7 w-7">{{ svg('emoji-card-index-dividers') }}</span>
                Crear Paciente
            </a>
            @endif
        </div>
        
        <!-- Search -->
        <div class="mb-6">
            <input 
                wire:model.live="search" 
                type="text" 
                placeholder="Buscar por nombre, cédula o historial médico..." 
                class="w-full px-4 py-2 border border-gray-300 dark:border-gray-700 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-800 dark:text-white"
            >
        </div>
        
        <!-- Flash Message -->
        @if (session()->has('message'))
            <div class="mb-6 bg-green-100 dark:bg-green-900 border border-green-400 dark:border-green-700 text-green-700 dark:text-green-300 px-4 py-3 rounded relative" role="alert">
                <span class="block sm:inline">{{ session('message') }}</span>
            </div>
        @endif
        
        <!-- Patients List -->
        <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                    <thead class="bg-gray-50 dark:bg-gray-700">
                        <tr>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Historia Paciente</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Datos</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Estudiante</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Profesor</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Sello</th>
                            <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                        @forelse ($patients as $patient)
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900 dark:text-white">
                                    {{ $patient->first_name }} {{ $patient->last_name }} <br>
                                  
                                    pac. {{ $patient->medical_history }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm font-medium text-gray-900 dark:text-white">  C.I. {{ $patient->dni }}</div>
                                    <div class="text-xs text-gray-500 dark:text-gray-400">{{ $patient->gender == 'male' ? 'Masculino' : 'Femenino' }} {{ $patient->age }} años</div>
                                </td>

                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">
                                    @if($patient->student)
                                        {{ $patient->student->name }} {{ $patient->student->last_name }} <br>
                                        C.I. {{ $patient->student->dni }}
                                        <br> {{ $patient->student->academic_year}} Sección {{ $patient->student->academic_section}} 
                                    @else
                                        <span class="text-red-500">Sin asignar</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">
                                    @if($patient->teacher)
                                        {{ $patient->teacher->name }} {{ $patient->teacher->last_name }}
                                    @else
                                        <span class="text-red-500">Sin asignar</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @if(auth()->user()->hasRole('profesor') || auth()->user()->hasRole('super-admin'))
                                        @if($patient->teacher_seal)
                                            <button wire:click="toggleTeacherSeal({{ $patient->id }})" 
                                                    class="flex items-center justify-center px-3 py-1 bg-yellow-600 hover:bg-yellow-700 text-white rounded-md transition-colors">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 11V7a4 4 0 118 0m-4 8v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2z" />
                                                </svg>
                                                Des-sellar
                                            </button>
                                        @else
                                            <button wire:click="toggleTeacherSeal({{ $patient->id }})" 
                                                    class="flex items-center justify-center px-3 py-1 bg-green-600 hover:bg-green-700 text-white rounded-md transition-colors">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                                                </svg>
                                                Sellar
                                            </button>
                                        @endif
                                    @else
                                        @if($patient->teacher_seal)
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200">
                                                Aprobado
                                            </span>
                                        @else
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200">
                                                Pendiente
                                            </span>
                                        @endif
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                    <div class="flex justify-end space-x-2">
                                        <a href="{{ route('patients.show', $patient->id) }}" class="h-7 w-7">
                                            {{ svg('emoji-magnifying-glass-tilted-left') }}
                                        </a>
                                        
                                        @if((auth()->user()->hasRole('super-admin') || 
                                            (auth()->user()->hasRole('profesor') && $patient->teacher_user_id == auth()->id()) || 
                                            (auth()->user()->hasRole('estudiante') && $patient->student_user_id == auth()->id())))
                                            @if(!$patient->teacher_seal)
                                                <a href="{{ route('patients.update', $patient->id) }}" class="h-7 w-7">
                                                    {{ svg('emoji-pencil') }}
                                                </a>
                                            @endif
                                        @endif
                                        
                                        @if((auth()->user()->hasRole('super-admin') || 
                                            (auth()->user()->hasRole('profesor') && $patient->teacher_user_id == auth()->id()) || 
                                            (auth()->user()->hasRole('estudiante') && $patient->student_user_id == auth()->id())))
                                            @if(!$patient->teacher_seal)
                                                <button wire:click="confirmPatientDeletion({{ $patient->id }})" class="h-7 w-7">
                                                    {{ svg('emoji-cross-mark') }}
                                                </button>
                                            @endif
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400 text-center">
                                    No se encontraron pacientes
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            <div class="px-6 py-4">
                {{ $patients->links() }}
            </div>
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    @if($confirmingPatientDeletion)
        <div class="fixed inset-0 bg-gray-500 dark:bg-gray-900 bg-opacity-75 dark:bg-opacity-75 flex items-center justify-center z-50">
            <div class="bg-white dark:bg-gray-800 rounded-lg overflow-hidden shadow-xl transform transition-all sm:max-w-lg sm:w-full">
                <div class="bg-white dark:bg-gray-800 px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                    <div class="sm:flex sm:items-start">
                        <div class="mx-auto flex-shrink-0 flex items-center justify-center h-12 w-12 rounded-full bg-red-100 dark:bg-red-900 sm:mx-0 sm:h-10 sm:w-10">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-red-600 dark:text-red-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                            </svg>
                        </div>
                        <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left">
                            <h3 class="text-lg leading-6 font-medium text-gray-900 dark:text-white">
                                Eliminar paciente
                            </h3>
                            <div class="mt-2">
                                <p class="text-sm text-gray-500 dark:text-gray-400">
                                    ¿Estás seguro de que deseas eliminar este paciente? Todos los datos asociados serán eliminados permanentemente.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="bg-gray-50 dark:bg-gray-700 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                    <button wire:click="deletePatient" type="button" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-red-600 text-base font-medium text-white hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 sm:ml-3 sm:w-auto sm:text-sm transition-colors">
                        Eliminar
                    </button>
                    <button wire:click="$set('confirmingPatientDeletion', false)" type="button" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 dark:border-gray-600 shadow-sm px-4 py-2 bg-white dark:bg-gray-800 text-base font-medium text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm transition-colors">
                        Cancelar
                    </button>
                </div>
            </div>
        </div>
    @endif
</div>