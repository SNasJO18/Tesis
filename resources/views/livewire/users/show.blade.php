<div>
    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-semibold text-gray-900 dark:text-white">{{ __('Detalles del Usuario') }}</h1>
            <div class="flex space-x-2">
                @can('edit users') 
                <a href="{{ route('users.edit', $user) }}" class="px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700 transition-colors">
                    <div class="flex items-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" viewBox="0 0 20 20" fill="currentColor">
                            <path d="M13.586 3.586a2 2 0 112.828 2.828l-.793.793-2.828-2.828.793-.793zM11.379 5.793L3 14.172V17h2.828l8.38-8.379-2.83-2.828z" />
                        </svg>
                        {{ __('Editar Usuario') }}
                    </div>
                </a>
                @endcan
                <a href="{{ route('users.index') }}" class="px-4 py-2 bg-gray-600 text-white rounded-md hover:bg-gray-700 transition-colors">
                    <div class="flex items-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M9.707 16.707a1 1 0 01-1.414 0l-6-6a1 1 0 010-1.414l6-6a1 1 0 011.414 1.414L5.414 9H17a1 1 0 110 2H5.414l4.293 4.293a1 1 0 010 1.414z" clip-rule="evenodd" />
                        </svg>
                        {{ __('Regresar') }}
                    </div>
                </a>
            </div>
        </div>

        <div class="bg-white dark:bg-gray-800 shadow-md rounded-lg overflow-hidden">
            <div class="p-6">
                <div class="flex items-center mb-6">
                    <div class="flex-shrink-0 h-24 w-24 bg-blue-100 dark:bg-blue-800 rounded-full flex items-center justify-center">
                        <span class="text-3xl font-medium text-blue-700 dark:text-blue-300">
                            {{ substr($user->name, 0, 1) }}
                        </span>
                    </div>
                    <div class="ml-6">
                        <h2 class="text-2xl font-bold text-gray-900 dark:text-white">{{ $user->name }}</h2>
                        @if($user->hasRole('superadmin'))
                            <span class="px-2 py-1 text-xs font-medium rounded-full bg-red-100 dark:bg-red-800 text-red-800 dark:text-red-200 mt-1 inline-block">
                                Super Administrador
                            </span>
                        @endif
                    </div>
                </div>

                <div class="border-t border-gray-200 dark:border-gray-700 py-4">
                    <dl class="grid grid-cols-1 gap-x-4 gap-y-6 sm:grid-cols-2">
                        <!-- Información Básica -->
                        <div class="sm:col-span-1">
                            <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">{{ __('Nombres') }}</dt>
                            <dd class="mt-1 text-sm text-gray-900 dark:text-white">{{ $user->name }}</dd>
                        </div>
                        <div class="sm:col-span-1">
                            <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">{{ __('Apellidos') }}</dt>
                            <dd class="mt-1 text-sm text-gray-900 dark:text-white">{{ $user->last_name }}</dd>
                        </div>
                        <div class="sm:col-span-1">
                            <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">{{ __('Cédula de Identidad') }}</dt>
                            <dd class="mt-1 text-sm text-gray-900 dark:text-white">{{ $user->dni }}</dd>
                        </div>
                        <div class="sm:col-span-1">
                            <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">{{ __('Edad') }}</dt>
                            <dd class="mt-1 text-sm text-gray-900 dark:text-white">{{ $user->age }}</dd>
                        </div>
                        <div class="sm:col-span-1">
                            <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">{{ __('Género') }}</dt>
                            <dd class="mt-1 text-sm text-gray-900 dark:text-white">
                                {{ $user->gender == 'male' ? 'Masculino' : 'Femenino' }}
                            </dd>
                        </div>
                        <div class="sm:col-span-1">
                            <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">{{ __('Lugar de Nacimiento') }}</dt>
                            <dd class="mt-1 text-sm text-gray-900 dark:text-white">{{ $user->place_of_birth }}</dd>
                        </div>
                        <div class="sm:col-span-1">
                            <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">{{ __('Fecha de Nacimiento') }}</dt>
                            <dd class="mt-1 text-sm text-gray-900 dark:text-white">{{ $user->birthdate->format('d/m/Y') }}</dd>
                        </div>
                        <div class="sm:col-span-1">
                            <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">{{ __('Dirección') }}</dt>
                            <dd class="mt-1 text-sm text-gray-900 dark:text-white">{{ $user->address }}</dd>
                        </div>
                        <div class="sm:col-span-1">
                            <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">{{ __('Teléfono') }}</dt>
                            <dd class="mt-1 text-sm text-gray-900 dark:text-white">{{ $user->phone }}</dd>
                        </div>
                        <div class="sm:col-span-1">
                            <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">{{ __('Correo Electrónico') }}</dt>
                            <dd class="mt-1 text-sm text-gray-900 dark:text-white">{{ $user->email }}</dd>
                        </div>

                        <!-- Campos Académicos (solo para estudiantes) -->
                        @if($user->hasRole('estudiante'))
                            <div class="sm:col-span-1">
                                <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">{{ __('Año Académico') }}</dt>
                                <dd class="mt-1 text-sm text-gray-900 dark:text-white">{{ $user->academic_year }}</dd>
                            </div>
                            <div class="sm:col-span-1">
                                <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">{{ __('Sección Académica') }}</dt>
                                <dd class="mt-1 text-sm text-gray-900 dark:text-white">{{ $user->academic_section }}</dd>
                            </div>
                        @endif

                        <div class="sm:col-span-1">
                            <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">{{ __('Fecha de Creación') }}</dt>
                            <dd class="mt-1 text-sm text-gray-900 dark:text-white">{{ $user->created_at->format('d/m/Y H:i') }}</dd>
                        </div>
                        <div class="sm:col-span-1">
                            <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">{{ __('Última Actualización') }}</dt>
                            <dd class="mt-1 text-sm text-gray-900 dark:text-white">{{ $user->updated_at->format('d/m/Y H:i') }}</dd>
                        </div>
                        
                        <!-- Roles y Permisos -->
                        <div class="sm:col-span-2">
                            <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">{{ __('Roles') }}</dt>
                            <dd class="mt-1 text-sm text-gray-900 dark:text-white">
                                <div class="flex flex-wrap gap-2">
                                    @forelse($user->roles as $role)
                                        <span class="px-2 py-1 text-xs font-medium rounded-full bg-blue-100 dark:bg-blue-800 text-blue-800 dark:text-blue-200">
                                            @if($role->name == 'super-admin')
                                                Super Administrador
                                            @elseif($role->name == 'profesor')
                                                Profesor
                                            @elseif($role->name == 'estudiante')
                                                Estudiante
                                            @else
                                                {{ $role->name }}
                                            @endif
                                        </span>
                                    @empty
                                        <span class="text-gray-500 dark:text-gray-400">{{ __('No hay roles asignados') }}</span>
                                    @endforelse
                                </div>
                            </dd>
                        </div>
                        <div class="sm:col-span-2">
                            <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">{{ __('Permisos') }}</dt>
                            <dd class="mt-1 text-sm text-gray-900 dark:text-white">
                                <div class="flex flex-wrap gap-2">
                                    @forelse($user->getAllPermissions() as $permission)
                                        <span class="px-2 py-1 text-xs font-medium rounded-full bg-purple-100 dark:bg-purple-800 text-purple-800 dark:text-purple-200">
                                            {{ $permission->name }}
                                        </span>
                                    @empty
                                        <span class="text-gray-500 dark:text-gray-400">{{ __('No hay permisos asignados') }}</span>
                                    @endforelse
                                </div>
                            </dd>
                        </div>
                    </dl>
                </div>
            </div>
        </div>
    </div>
</div>