<div>
    <div class="py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center mb-6">
                <h1 class="text-2xl font-semibold text-gray-900 dark:text-white">Editar Periodontograma #{{ $periodontogram->pd_history }}</h1>
                <a href="{{ route('periodontograms.index') }}" class="px-4 py-2 bg-gray-600 text-white rounded-md hover:bg-gray-700 transition-colors">Atrás</a>
            </div>

            @if (session()->has('message'))
                <div class="mb-4 p-4 bg-green-100 text-green-700 rounded">{{ session('message') }}</div>
            @endif

            <form wire:submit.prevent="update">
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6 mb-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="pd_history" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Historia PD</label>
                            <input wire:model="pd_history" type="text" id="pd_history"
                                   class="w-full px-4 py-2 border border-gray-300 dark:border-gray-700 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white">
                            @error('pd_history') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label for="patient_dni" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Cédula del Paciente</label>
                            <input wire:model="patient_dni" type="text" list="patients" id="patient_dni"
                                   class="w-full px-4 py-2 border border-gray-300 dark:border-gray-700 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white">
                            <datalist id="patients">
                                @foreach($patients as $patient)
                                    <option value="{{ $patient->dni }}">{{ $patient->first_name }} {{ $patient->last_name }}</option>
                                @endforeach
                            </datalist>
                            @error('patient_dni') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-4">
                        @if(!$isStudent)
                        <div>
                            <label for="student_user_dni" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Cédula del Estudiante</label>
                            <input wire:model="student_user_dni" list="students" id="student_user_dni" type="text"
                                   class="w-full px-4 py-2 border border-gray-300 dark:border-gray-700 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white">
                            <datalist id="students">
                                @foreach($students as $student)
                                    <option value="{{ $student->dni }}">{{ $student->name }} {{ $student->last_name }}</option>
                                @endforeach
                            </datalist>
                            @error('student_user_dni') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                        </div>
                        @endif
                        @if(!$isTeacher)
                        <div>
                            <label for="teacher_user_name" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Profesor Evaluador</label>
                            <input wire:model="teacher_user_name" list="teachers" id="teacher_user_name" type="text"
                                   class="w-full px-4 py-2 border border-gray-300 dark:border-gray-700 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white">
                            <datalist id="teachers">
                                @foreach($teachers as $teacher)
                                    <option value="{{ $teacher->name }} {{ $teacher->last_name }}">{{ $teacher->name }} {{ $teacher->last_name }}</option>
                                @endforeach
                            </datalist>
                            @error('teacher_user_name') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                        </div>
                        @endif
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-4">
                        <div>
                            <label for="classification_seibert" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Clasificación Seibert</label>
                            <select wire:model="classification_seibert" id="classification_seibert"
                                    class="w-full px-4 py-2 border border-gray-300 dark:border-gray-700 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white">
                                <option value="">Seleccionar...</option>
                                <option value="Clase I">Clase I</option>
                                <option value="Clase II">Clase II</option>
                                <option value="Clase III">Clase III</option>
                            </select>
                        </div>
                        <div>
                            <label for="biotype_gingival" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Biotipo Gingival</label>
                            <select wire:model="biotype_gingival" id="biotype_gingival"
                                    class="w-full px-4 py-2 border border-gray-300 dark:border-gray-700 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white">
                                <option value="">Seleccionar...</option>
                                <option value="Delgado">Delgado</option>
                                <option value="Medio">Medio</option>
                                <option value="Grueso">Grueso</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6 mb-6">
                    <label for="observations" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Observaciones</label>
                    <textarea wire:model="observations" id="observations" rows="3"
                              class="w-full px-4 py-2 border border-gray-300 dark:border-gray-700 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white"></textarea>
                </div>

                <div class="flex justify-end gap-3">
                    <a href="{{ route('periodontograms.index') }}"
                       class="px-4 py-2 bg-gray-200 text-gray-700 rounded-md hover:bg-gray-300">Cancelar</a>
                    <button type="submit"
                            class="px-6 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition-colors">
                        Actualizar Periodontograma
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
