<div>
    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-semibold text-gray-900 dark:text-white">{{ __('Crear Usuario') }}</h1>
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
            <form wire:submit.prevent="save">
                <!-- Campos ocultos académicos -->
                <input type="hidden" wire:model="academic_year" value="1er Año">
                <input type="hidden" wire:model="academic_section" value="1">

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <!-- Name -->
                    <div class="mb-4">
                        <label for="name" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                            {{ __('Nombres') }} <span class="text-red-500">*</span>
                        </label>
                        <input type="text" id="name" wire:model="name" 
                            class="mt-1 block w-full border border-gray-300 dark:border-gray-600 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 sm:text-sm"
                            placeholder="Ingrese nombres" 
                            required
                            autofocus>
                        @error('name') 
                            <span class="text-red-600 dark:text-red-400 text-sm mt-1">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Last Name -->
                    <div class="mb-4">
                        <label for="last_name" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                            {{ __('Apellidos') }} <span class="text-red-500">*</span>
                        </label>
                        <input type="text" id="last_name" wire:model="last_name" 
                            class="mt-1 block w-full border border-gray-300 dark:border-gray-600 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 sm:text-sm"
                            placeholder="Ingrese apellidos"
                            required>
                        @error('last_name') 
                            <span class="text-red-600 dark:text-red-400 text-sm mt-1">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <!-- DNI -->
                    <div class="mb-4">
                        <label for="dni" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                            {{ __('Cédula de Identidad') }} <span class="text-red-500">*</span>
                        </label>
                        <input type="text" id="dni" wire:model="dni" type="text" pattern="[0-9]+" minlength="7" maxlength="8" autocomplete="off"
                            class="w-full px-4 py-2 border border-gray-300 dark:border-gray-700 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white"
                            placeholder="Ingrese la cédula (7-8 dígitos)" required>
                        @error('dni') 
                            <span class="text-red-600 dark:text-red-400 text-sm mt-1">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Age -->
                    <div class="mb-4">
                        <label for="age" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                            {{ __('Edad') }} <span class="text-red-500">*</span>
                        </label>
                        <input type="number" id="age" wire:model="age" min="15" max="100"
                            class="mt-1 block w-full border border-gray-300 dark:border-gray-600 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 sm:text-sm"
                            placeholder="Ingrese edad (1-100)" required>
                        @error('age') 
                            <span class="text-red-600 dark:text-red-400 text-sm mt-1">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <!-- Gender -->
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

                <!-- Place of Birth -->
                <div class="mb-4">
                    <label for="place_of_birth" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                        {{ __('Lugar de Nacimiento') }} <span class="text-red-500">*</span>
                    </label>
                    <input type="text" id="place_of_birth" wire:model="place_of_birth" 
                        class="mt-1 block w-full border border-gray-300 dark:border-gray-600 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 sm:text-sm"
                        placeholder="Lugar de nacimiento"
                        required>
                    @error('place_of_birth') 
                        <span class="text-red-600 dark:text-red-400 text-sm mt-1">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Birthdate -->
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

                <!-- Address -->
                <div class="mb-4">
                    <label for="address" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                        {{ __('Dirección') }} <span class="text-red-500">*</span>
                    </label>
                    <input type="text" id="address" wire:model="address" 
                        class="mt-1 block w-full border border-gray-300 dark:border-gray-600 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 sm:text-sm"
                        placeholder="Ingrese dirección"
                        required>
                    @error('address') 
                        <span class="text-red-600 dark:text-red-400 text-sm mt-1">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Phone -->
                <div class="mb-4">
                    <label for="phone" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                        {{ __('Teléfono') }} <span class="text-red-500">*</span>
                    </label>
                    <input type="text" id="phone" wire:model="phone" 
                        class="mt-1 block w-full border border-gray-300 dark:border-gray-600 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 sm:text-sm"
                        pattern="[0-9]+" minlength="11" maxlength="11" autocomplete="off" placeholder="Ingrese número de teléfono (ej. 04121234567)"
                        required>
                    @error('phone') 
                        <span class="text-red-600 dark:text-red-400 text-sm mt-1">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Email -->
                <div class="mb-4">
                    <label for="email" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                        {{ __('Correo Electrónico') }} <span class="text-red-500">*</span>
                    </label>
                    <input type="email" id="email" wire:model="email" 
                        class="mt-1 block w-full border border-gray-300 dark:border-gray-600 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 sm:text-sm"
                        placeholder="Ingrese correo electrónico (ej. paciente@example.com)"
                        required>
                    @error('email') 
                        <span class="text-red-600 dark:text-red-400 text-sm mt-1">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Password -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="mb-4">
                        <label for="password" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                            {{ __('Contraseña') }} <span class="text-red-500">*</span>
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
                            {{ __('Confirmar Contraseña') }} <span class="text-red-500">*</span>
                        </label>
                        <input type="password" id="password_confirmation" wire:model="password_confirmation" 
                            class="mt-1 block w-full border border-gray-300 dark:border-gray-600 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 sm:text-sm"
                            required>
                    </div>
                </div>

                <!-- Role -->
                <div class="mb-6">
                    <label for="selectedRole" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                        {{ __('Rol') }} <span class="text-red-500">*</span>
                    </label>
                    <select wire:model="selectedRole" id="selectedRole"
                        class="mt-1 block w-full border border-gray-300 dark:border-gray-600 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 sm:text-sm"
                        required>
                        <option value="">{{ __('Seleccionar Rol') }}</option>
                        @foreach($allRoles as $role)
                        <option value="{{ $role->name }}">
                            {{ $role->name === 'super-admin' ? 'Super Administrador' : ($role->name === 'profesor' ? 'Profesor' : $role->name) }}
                        </option>
                        @endforeach
                    </select>
                    @error('selectedRole')
                        <span class="text-red-600 dark:text-red-400 text-sm mt-1">{{ $message }}</span>
                    @enderror
                </div>

                <div class="flex justify-end">
                    <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition-colors">
                        <div class="flex items-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M10 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V4a1 1 0 011-1z" clip-rule="evenodd" />
                            </svg>
                            {{ __('Crear Usuario') }}
                        </div>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>