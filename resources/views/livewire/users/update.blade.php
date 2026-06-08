<div>
    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-semibold text-gray-900 dark:text-white">{{ __('Actualizar Usuario') }}</h1>
            <a href="{{ route('users.index') }}" class="px-4 py-2 bg-gray-600 text-white rounded-md hover:bg-gray-700 transition-colors">
                <div class="flex items-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M9.707 16.707a1 1 0 01-1.414 0l-6-6a1 1 0 010-1.414l6-6a1 1 0 011.414 1.414L5.414 9H17a1 1 0 110 2H5.414l4.293 4.293a1 1 0 010 1.414z" clip-rule="evenodd" />
                    </svg>
                    {{ __('Regresar') }}
                </div>
            </a>
        </div>

        <div class="bg-white dark:bg-gray-800 shadow-md rounded-lg p-6">
            <div class="flex items-center mb-6">
                <div class="flex-shrink-0 h-16 w-16 bg-blue-100 dark:bg-blue-800 rounded-full flex items-center justify-center">
                    <span class="text-2xl font-medium text-blue-700 dark:text-blue-300">{{ $user->initials() }}</span>
                </div>
                <div class="ml-4">
                    <h2 class="text-xl font-medium text-gray-900 dark:text-white">{{ $user->name }}</h2>
                    <p class="text-sm text-gray-500 dark:text-gray-400">{{ $user->email }}</p>
                </div>
            </div>

            <form wire:submit.prevent="update">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <!-- Nombre -->
                    <div class="mb-4">
                        <label for="name" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                            {{ __('Nombres') }} <span class="text-red-500">*</span>
                        </label>
                        <input type="text" id="name" wire:model="name" 
                            class="mt-1 block w-full border border-gray-300 dark:border-gray-600 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 sm:text-sm"
                            required>
                        @error('name') 
                            <span class="text-red-600 dark:text-red-400 text-sm mt-1">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Apellidos -->
                    <div class="mb-4">
                        <label for="last_name" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                            {{ __('Apellidos') }} <span class="text-red-500">*</span>
                        </label>
                        <input type="text" id="last_name" wire:model="last_name" 
                            class="mt-1 block w-full border border-gray-300 dark:border-gray-600 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 sm:text-sm"
                            required>
                        @error('last_name') 
                            <span class="text-red-600 dark:text-red-400 text-sm mt-1">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <!-- Cédula -->
                    <div class="mb-4">
                        <label for="dni" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                            {{ __('Cédula de Identidad') }} <span class="text-red-500">*</span>
                        </label>
                        <input type="text" id="dni" wire:model="dni" minlength="7" maxlength="8" 
                            class="mt-1 block w-full border border-gray-300 dark:border-gray-600 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 sm:text-sm"
                            required>
                        @error('dni') 
                            <span class="text-red-600 dark:text-red-400 text-sm mt-1">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Edad -->
                    <div class="mb-4">
                        <label for="age" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                            {{ __('Edad') }} <span class="text-red-500">*</span>
                        </label>
                        <input type="number" id="age" wire:model="age" min="15" max="100"
                            class="mt-1 block w-full border border-gray-300 dark:border-gray-600 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 sm:text-sm"
                            required>
                        @error('age') 
                            <span class="text-red-600 dark:text-red-400 text-sm mt-1">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <!-- Género -->
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                        {{ __('Género') }} <span class="text-red-500">*</span>
                    </label>
                    <div class="mt-2 space-y-2">
                        <label class="inline-flex items-center">
                            <input type="radio" wire:model="gender" value="male" 
                                class="text-blue-600 focus:ring-blue-500 dark:focus:ring-blue-600 dark:bg-gray-700">
                            <span class="ml-2 text-gray-700 dark:text-gray-300">{{ __('Masculino') }}</span>
                        </label>
                        <label class="inline-flex items-center ml-4">
                            <input type="radio" wire:model="gender" value="female" 
                                class="text-blue-600 focus:ring-blue-500 dark:focus:ring-blue-600 dark:bg-gray-700">
                            <span class="ml-2 text-gray-700 dark:text-gray-300">{{ __('Femenino') }}</span>
                        </label>
                    </div>
                    @error('gender') 
                        <span class="text-red-600 dark:text-red-400 text-sm mt-1">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Lugar de Nacimiento -->
                <div class="mb-4">
                    <label for="place_of_birth" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                        {{ __('Lugar de Nacimiento') }} <span class="text-red-500">*</span>
                    </label>
                    <input type="text" id="place_of_birth" wire:model="place_of_birth" 
                        class="mt-1 block w-full border border-gray-300 dark:border-gray-600 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 sm:text-sm"
                        required>
                    @error('place_of_birth') 
                        <span class="text-red-600 dark:text-red-400 text-sm mt-1">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Fecha de Nacimiento -->
                <div class="mb-4">
                    <label for="birthdate" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                        {{ __('Fecha de Nacimiento') }} <span class="text-red-500">*</span>
                    </label>
                    <input type="date" id="birthdate" wire:model="birthdate" 
                        class="mt-1 block w-full border border-gray-300 dark:border-gray-600 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 sm:text-sm"
                        required>
                    @error('birthdate') 
                        <span class="text-red-600 dark:text-red-400 text-sm mt-1">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Dirección -->
                <div class="mb-4">
                    <label for="address" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                        {{ __('Dirección') }} <span class="text-red-500">*</span>
                    </label>
                    <input type="text" id="address" wire:model="address" 
                        class="mt-1 block w-full border border-gray-300 dark:border-gray-600 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 sm:text-sm"
                        required>
                    @error('address') 
                        <span class="text-red-600 dark:text-red-400 text-sm mt-1">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Teléfono -->
                <div class="mb-4">
                    <label for="phone" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                        {{ __('Teléfono') }} <span class="text-red-500">*</span>
                    </label>
                    <input type="text" id="phone" wire:model="phone" 
                        class="mt-1 block w-full border border-gray-300 dark:border-gray-600 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 sm:text-sm"
                        required>
                    @error('phone') 
                        <span class="text-red-600 dark:text-red-400 text-sm mt-1">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Correo Electrónico -->
                <div class="mb-4">
                    <label for="email" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                        {{ __('Correo Electrónico') }} <span class="text-red-500">*</span>
                    </label>
                    <input type="email" id="email" wire:model="email" 
                        class="mt-1 block w-full border border-gray-300 dark:border-gray-600 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 sm:text-sm"
                        required>
                    @error('email') 
                        <span class="text-red-600 dark:text-red-400 text-sm mt-1">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Rol -->
                <div class="mb-6">
                    <label for="selectedRole" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                        {{ __('Rol') }} <span class="text-red-500">*</span>
                    </label>
                    <select id="selectedRole" wire:model="selectedRole"
                        class="mt-1 block w-full border border-gray-300 dark:border-gray-600 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 sm:text-sm"
                        required>
                        <option value="">{{ __('Seleccionar Rol') }}</option>
                       @foreach($allRoles as $role)
                        @if(in_array($role->name, ['super-admin', 'profesor']))
                            <option value="{{ $role->name }}">
                                {{ $role->name === 'super-admin' ? 'Super Administrador' : 'Profesor' }}
                            </option>
                        @endif
                        @endforeach
                    </select>
                    @error('selectedRole')
                        <span class="text-red-600 dark:text-red-400 text-sm mt-1">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Campos Académicos (solo para estudiantes) -->
                <div x-data="{ showAcademicFields: @entangle('selectedRole') === 'estudiante' }" 
                     x-show="showAcademicFields">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <!-- Año Académico -->
                        <div class="mb-4">
                            <label for="academic_year" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                {{ __('Año Académico') }} <span class="text-red-500">*</span>
                            </label>
                            <select id="academic_year" wire:model="academic_year" 
                                class="mt-1 block w-full border border-gray-300 dark:border-gray-600 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 sm:text-sm">
                                <option value="1er Año">1er Año</option>
                                <option value="2do Año">2do Año</option>
                                <option value="3er Año">3er Año</option>
                                <option value="4to Año">4to Año</option>
                                <option value="5to Año">5to Año</option>
                            </select>
                            @error('academic_year') 
                                <span class="text-red-600 dark:text-red-400 text-sm mt-1">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Sección Académica -->
                        <div class="mb-4">
                            <label for="academic_section" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                {{ __('Sección Académica') }} <span class="text-red-500">*</span>
                            </label>
                            <input type="number" id="academic_section" wire:model="academic_section" min="1"
                                class="mt-1 block w-full border border-gray-300 dark:border-gray-600 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 sm:text-sm">
                            @error('academic_section') 
                                <span class="text-red-600 dark:text-red-400 text-sm mt-1">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Actualizar Contraseña -->
                <div class="mb-4">
                    <div class="flex items-center">
                        <input id="updatePassword" type="checkbox" wire:model.live="updatePassword" 
                            class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 dark:border-gray-600 rounded">
                        <label for="updatePassword" class="ml-2 block text-sm text-gray-900 dark:text-gray-300">
                            {{ __('Actualizar contraseña') }}
                        </label>
                    </div>
                </div>

                @if($updatePassword)
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="mb-4">
                            <label for="password" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                {{ __('Nueva Contraseña') }} <span class="text-red-500">*</span>
                            </label>
                            <input type="password" id="password" wire:model="password" 
                                class="mt-1 block w-full border border-gray-300 dark:border-gray-600 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 sm:text-sm"
                                required>
                            @error('password') 
                                <span class="text-red-600 dark:text-red-400 text-sm mt-1">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="password_confirmation" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                {{ __('Confirmar Nueva Contraseña') }} <span class="text-red-500">*</span>
                            </label>
                            <input type="password" id="password_confirmation" wire:model="password_confirmation" 
                                class="mt-1 block w-full border border-gray-300 dark:border-gray-600 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 sm:text-sm"
                                required>
                        </div>
                    </div>
                @endif

                <div class="flex justify-end">
                    <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition-colors">
                        <div class="flex items-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" viewBox="0 0 20 20" fill="currentColor">
                                <path d="M13.586 3.586a2 2 0 112.828 2.828l-.793.793-2.828-2.828.793-.793zM11.379 5.793L3 14.172V17h2.828l8.38-8.379-2.83-2.828z" />
                            </svg>
                            {{ __('Actualizar Usuario') }}
                        </div>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>