<div class="py-6">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-semibold text-gray-900 dark:text-white">Editar Paciente</h1>
            <a href="{{ route('patients.index') }}" class="px-4 py-2 bg-gray-600 text-white rounded-md hover:bg-gray-700 transition-colors">
                Volver a Pacientes
            </a>
        </div>
        
        <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6">
                <form wire:submit.prevent="update">
                    @if (session()->has('message'))
                        <div class="mb-4 p-4 bg-green-100 text-green-700 rounded">
                            {{ session('message') }}
                        </div>
                    @endif
                    
                    @if (session()->has('error'))
                        <div class="mb-4 p-4 bg-red-100 text-red-700 rounded">
                            {{ session('error') }}
                        </div>
                    @endif

                    @php
                        $readonly = !auth()->user()->hasRole('super-admin') ? 'readonly' : '';
                    @endphp

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Información Personal -->
                        <div class="space-y-6">
                            <h2 class="text-lg font-medium text-gray-900 dark:text-white">Información Personal</h2>
                            
                            <div>
                                <label for="dni" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1 ">Cédula de Identidad</label>
                                <div class="w-full px-4 py-2 border border-gray-300 dark:border-gray-700 rounded-md bg-gray-50 dark:bg-gray-700 dark:text-white">
                                    {{ $dni }}
                                </div>
                                <input type="hidden" wire:model="dni" id="dni">
                                @error('dni') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                            </div>
                            
                            <div>
                                <label for="medical_history" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Historial Médico paciente (pac.)</label>
                                <div class="w-full px-4 py-2 border border-gray-300 dark:border-gray-700 rounded-md bg-gray-50 dark:bg-gray-700 dark:text-white">
                                    {{ $medical_history }}
                                </div>
                                <input type="hidden" wire:model="medical_history" id="medical_history">
                                @error('medical_history') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                            </div>
                            
                            <div>
                                <label for="first_name" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Nombres</label>
                                <input 
                                    wire:model="first_name" 
                                    type="text" 
                                    id="first_name" 
                                    placeholder="Ingrese nombres del paciente" 
                                    @if($teacher_seal == 'true') disabled @endif
                                    class="w-full px-4 py-2 border border-gray-300 dark:border-gray-700 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white">
                                @error('first_name') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                            </div>
                            
                            <div>
                                <label for="last_name" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Apellidos</label>
                                <input                                     @if($teacher_seal == 'true') disabled @endif
 wire:model="last_name" type="text" id="last_name" placeholder="Ingrese apellidos del paciente" class="w-full px-4 py-2 border border-gray-300 dark:border-gray-700 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white">
                                @error('last_name') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                            </div>
                            
                            <div>
                                <label for="gender" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Género</label>
                                <select   @if($teacher_seal == 'true') disabled @endif wire:model="gender" id="gender" class="w-full px-4 py-2 border border-gray-300 dark:border-gray-700 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white">
                                    <option value="male">Masculino</option>
                                    <option value="female">Femenino</option>
                                </select>
                                @error('gender') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        
                        <!-- Información Adicional -->
                        <div class="space-y-6">
                            <h2 class="text-lg font-medium text-gray-900 dark:text-white">Información Adicional</h2>
                            
                            <div>
                                <label for="age" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Edad</label>
                                <input                                     @if($teacher_seal == 'true') disabled @endif
 wire:model="age" type="number" min="1" max="100" id="age" placeholder="Ingrese edad del paciente (1-100)" class="w-full px-4 py-2 border border-gray-300 dark:border-gray-700 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white">
                                @error('age') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                            </div>
                            
                            <div>
                                <label for="birthdate" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Fecha de Nacimiento</label>
                                <input   @if($teacher_seal == 'true') disabled @endif wire:model="birthdate" type="date" id="birthdate" class="w-full px-4 py-2 border border-gray-300 dark:border-gray-700 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white">
                                @error('birthdate') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                            </div>
                            
                            <div>
                                <label for="place_of_birth" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Lugar de Nacimiento</label>
                                <input   @if($teacher_seal == 'true') disabled @endif wire:model="place_of_birth" type="text" id="place_of_birth" placeholder="Ingrese lugar de nacimiento" class="w-full px-4 py-2 border border-gray-300 dark:border-gray-700 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white">
                                @error('place_of_birth') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                            </div>
                            
                            <div>
                                <label for="address" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Dirección</label>
                                <textarea   @if($teacher_seal == 'true') disabled @endif wire:model="address" id="address" rows="2" placeholder="Ingrese dirección completa" class="w-full px-4 py-2 border border-gray-300 dark:border-gray-700 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white"></textarea>
                                @error('address') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                            </div>
                            
                            <div>
                                <label for="job" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Ocupación o Profesion del paciente</label>
                                <input   @if($teacher_seal == 'true') disabled @endif wire:model="job" type="text" id="job" placeholder="Ingrese ocupación o profesión" class="w-full px-4 py-2 border border-gray-300 dark:border-gray-700 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white">
                                @error('job') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        
                        <!-- Información de Contacto -->
                        <div class="space-y-6">
                            <h2 class="text-lg font-medium text-gray-900 dark:text-white">Información de Contacto</h2>
                            
                            <div>
                                <label for="phone" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Teléfono</label>
                                <input   @if($teacher_seal == 'true') disabled @endif wire:model="phone" type="text" id="phone" pattern="[0-9]+" minlength="11" maxlength="11" autocomplete="off" placeholder="Ingrese número de teléfono (ej. 04121234567)" class="w-full px-4 py-2 border border-gray-300 dark:border-gray-700 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white">
                                @error('phone') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                            </div>
                            
                            <div>
                                <label for="email" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Email</label>
                                <input   @if($teacher_seal == 'true') disabled @endif wire:model="email" type="email" id="email" placeholder="Ingrese correo electrónico (ej. paciente@example.com)" class="w-full px-4 py-2 border border-gray-300 dark:border-gray-700 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white">
                                @error('email') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        
                        <!-- Asignación -->
                        <div class="space-y-6">
                            <h2 class="text-lg font-medium text-gray-900 dark:text-white">Asignación</h2>
                            
                            @if(auth()->user()->hasRole('estudiante'))
                                <!-- Si es estudiante, ocultamos el campo y lo pasamos como hidden -->
                                <input type="hidden" wire:model="student_user_dni" id="student_user_dni">
                            @else
                                <!-- Si no es estudiante, mostramos el campo normalmente -->
                                <div>
                                    <label for="student_user_dni" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Cédula del Estudiante Responsable</label>
                                    <input wire:model="student_user_dni" list="students" id="student_user_dni" type="text" pattern="[0-9]+" minlength="7" maxlength="9" autocomplete="off" 
                                           {{ !auth()->user()->hasRole('super-admin') ? 'readonly' : '' }}
                                           class="w-full px-4 py-2 border border-gray-300 dark:border-gray-700 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white {{ !auth()->user()->hasRole('super-admin') ? 'bg-gray-50' : '' }}"
                                           placeholder="Ingrese la cédula del estudiante (7-8 dígitos)">
                                    <datalist id="students">
                                        @foreach($students as $student)
                                            <option value="{{ $student->dni }}">{{ $student->name }} {{ $student->last_name }}</option>
                                        @endforeach
                                    </datalist>
                                    @error('student_user_dni') <span class="text-red-500 text-sm mt-1">No se encontró un estudiante con esta cédula</span> @enderror
                                </div>
                            @endif

                            <div>
                                <label for="teacher_user_name" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Profesor Evaluador</label>
                                <input wire:model="teacher_user_name" list="teachers" id="teacher_user_name" type="text" autocomplete="off" 
                                       {{ !auth()->user()->hasRole('super-admin') ? 'readonly' : '' }}
                                       class="w-full px-4 py-2 border border-gray-300 dark:border-gray-700 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white {{ !auth()->user()->hasRole('super-admin') ? 'bg-gray-50' : '' }}"
                                       placeholder="Busque por nombre y apellido del profesor">
                                <datalist id="teachers">
                                    @foreach($teachers as $teacher)
                                        <option value="{{ $teacher->name }} {{ $teacher->last_name }}">{{ $teacher->name }} {{ $teacher->last_name }}</option>
                                    @endforeach
                                </datalist>
                                @error('teacher_user_name') <span class="text-red-500 text-sm mt-1">No se encontró un profesor con este nombre</span> @enderror
                            </div>

                            <!-- Teacher Seal -->
                        
                            <input type="hidden" wire:model="teacher_seal" id="teacher_seal">
                        </div>
                    </div>
                    
                    <div class="flex justify-end mt-6">
                        <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition-colors">
                            Actualizar Paciente
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>