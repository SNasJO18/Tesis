<div class="py-6">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-semibold text-gray-900 dark:text-white">Detalles del Paciente</h1>
            <div class="flex space-x-2">
                <a href="{{ route('patients.index') }}" class="px-4 py-2 bg-gray-600 text-white rounded-md hover:bg-gray-700 transition-colors inline-flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M9.707 16.707a1 1 0 01-1.414 0l-6-6a1 1 0 010-1.414l6-6a1 1 0 011.414 1.414L5.414 9H17a1 1 0 110 2H5.414l4.293 4.293a1 1 0 010 1.414z" clip-rule="evenodd" />
                    </svg>
                    Volver
                </a>
                 @if(!$patient->teacher_seal)
                <a href="{{ route('patients.update', $patient->id) }}" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition-colors inline-flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                        <path d="M13.586 3.586a2 2 0 112.828 2.828l-.793.793-2.828-2.828.793-.793zM11.379 5.793L3 14.172V17h2.828l8.38-8.379-2.83-2.828z" />
                    </svg>
                    Editar
                </a>
                 @endif

            </div>
        </div>
        
        <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Información Personal -->
                    <div class="space-y-4">
                        <h2 class="text-lg font-semibold text-gray-900 dark:text-white border-b border-gray-200 dark:border-gray-700 pb-2">Información Personal</h2>
                        
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-500 dark:text-gray-400">Cédula de Identidad</label>
                                <p class="text-gray-900 dark:text-white font-medium">C.I. {{ $patient->dni }}</p>
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-500 dark:text-gray-400">Historial Médico</label>
                                <p class="text-gray-900 dark:text-white font-medium">pac. {{ $patient->medical_history }}</p>
                            </div>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-500 dark:text-gray-400">Nombre Completo</label>
                            <p class="text-gray-900 dark:text-white font-medium">{{ $patient->first_name }} {{ $patient->last_name }}</p>
                        </div>
                        
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-500 dark:text-gray-400">Género</label>
                                <p class="text-gray-900 dark:text-white font-medium">{{ $patient->gender == 'male' ? 'Masculino' : 'Femenino' }}</p>
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-500 dark:text-gray-400">Edad</label>
                                <p class="text-gray-900 dark:text-white font-medium">{{ $patient->age }} años</p>
                            </div>
                        </div>
                        
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-500 dark:text-gray-400">Fecha de Nacimiento</label>
                                <p class="text-gray-900 dark:text-white font-medium">{{ $patient->birthdate->format('d/m/Y') }}</p>
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-500 dark:text-gray-400">Lugar de Nacimiento</label>
                                <p class="text-gray-900 dark:text-white font-medium">{{ $patient->place_of_birth }}</p>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Información de Contacto y Asignación -->
                    <div class="space-y-4">
                        <h2 class="text-lg font-semibold text-gray-900 dark:text-white border-b border-gray-200 dark:border-gray-700 pb-2">Información de Contacto</h2>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-500 dark:text-gray-400">Dirección</label>
                            <p class="text-gray-900 dark:text-white font-medium">{{ $patient->address }}</p>
                        </div>
                        
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-500 dark:text-gray-400">Teléfono</label>
                                <p class="text-gray-900 dark:text-white font-medium">{{ $patient->phone }}</p>
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-500 dark:text-gray-400">Email</label>
                                <p class="text-gray-900 dark:text-white font-medium">{{ $patient->email ?? 'No especificado' }}</p>
                            </div>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-500 dark:text-gray-400">Ocupación</label>
                            <p class="text-gray-900 dark:text-white font-medium">{{ $patient->job ?? 'No especificado' }}</p>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-500 dark:text-gray-400">Estudiante Asignado</label>
                            @if($patient->student)
                                <p class="text-gray-900 dark:text-white font-medium">{{ $patient->student->name }} {{ $patient->student->last_name }}</p>
                                <p class="text-sm text-gray-500 dark:text-gray-400">C.I. {{ $patient->student->dni }}
                                              <br> {{ $patient->student->academic_year}} Sección {{ $patient->student->academic_section}} </p>
                            @else
                                <p class="text-red-500 font-medium">No asignado</p>
                            @endif
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-500 dark:text-gray-400">Profesor Evaluador</label>
                            @if($patient->teacher)
                                <p class="text-gray-900 dark:text-white font-medium">{{ $patient->teacher->name }} {{ $patient->teacher->last_name }}</p>
                            @else
                                <p class="text-red-500 font-medium">No asignado</p>
                            @endif
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-500 dark:text-gray-400">Sello del Profesor</label>
                            @if($patient->teacher_seal)
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200">
                                    Aprobado
                                </span>
                            @else
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200">
                                    Pendiente
                                </span>
                            @endif
                        </div>
                    </div>
                </div>
                
                <div class="flex justify-end mt-8 space-x-3">
                    <a href="{{ route('patients.pdf', $patient->id) }}" target="_blank" class="px-4 py-2 bg-red-600 text-white rounded-md hover:bg-red-700 transition-colors inline-flex items-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M3 17a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm3.293-7.707a1 1 0 011.414 0L9 10.586V3a1 1 0 112 0v7.586l1.293-1.293a1 1 0 111.414 1.414l-3 3a1 1 0 01-1.414 0l-3-3a1 1 0 010-1.414z" clip-rule="evenodd" />
                        </svg>
                        Descargar PDF
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>