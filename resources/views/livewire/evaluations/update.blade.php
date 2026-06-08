<div class="py-4 md:py-6">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-4 sm:mb-6 gap-3">
            <h1 class="text-xl sm:text-2xl font-semibold text-gray-900 dark:text-white">
                Actualizar Evaluación #{{ $evalNumber }}
            </h1>
            <a href="{{ route('evaluations.show', $this->evaluation->id) }}" class="w-full sm:w-auto px-4 py-2 bg-gray-600 text-white rounded-md hover:bg-gray-700 transition-colors text-center">
                Volver
            </a>
        </div>
        
        <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-4 sm:p-6">
                <form wire:submit.prevent="update">
                    <!-- Sección de Fecha y Unidad -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 sm:gap-6">
                        <!-- Date -->
                        <div class="mb-4 sm:mb-6">
                            <label for="date" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                Fecha *
                            </label>
                            <input 
                                wire:model="date" 
                                type="date" 
                                id="date" 
                                class="w-full px-3 py-2 sm:px-4 sm:py-2 border border-gray-300 dark:border-gray-700 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white"
                                required
                                @if($evaluation->{"teacher_seal_$evalNumber"} == true )
                                    disabled
                                @endif
                            >
                            @error('date') 
                                <span class="text-red-500 text-xs sm:text-sm mt-1 block">{{ $message }}</span> 
                            @enderror
                        </div>
                        
                        <!-- Unit -->
                        <div class="mb-4 sm:mb-6">
                            <label for="unit" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                UD
                            </label>
                            <input 
                                wire:model="unit" 
                                type="text" 
                                id="unit" 
                                required
                                @if($evaluation->{"teacher_seal_$evalNumber"} == true )
                                    disabled
                                @endif
                                class="w-full px-3 py-2 sm:px-4 sm:py-2 border border-gray-300 dark:border-gray-700 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white"
                            >
                            @error('unit') 
                                <span class="text-red-500 text-xs sm:text-sm mt-1 block">{{ $message }}</span> 
                            @enderror
                        </div>
                    </div>

                    <!-- Treatment Performed -->
                    <div class="mb-4 sm:mb-6">
                        <label for="treatment_performed" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                            Tratamiento Realizado *
                        </label>
                        <input 
                            wire:model="treatment_performed" 
                            type="text" 
                            id="treatment_performed" 
                            class="w-full px-3 py-2 sm:px-4 sm:py-2 border border-gray-300 dark:border-gray-700 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white"
                            required
                                @if($evaluation->{"teacher_seal_$evalNumber"} == true )
                                disabled
                            @endif
                        >
                        @error('treatment_performed') 
                            <span class="text-red-500 text-xs sm:text-sm mt-1 block">{{ $message }}</span> 
                        @enderror
                    </div>
                    
                    <!-- Evaluation Criteria -->
                    <div class="mt-6 sm:mt-8">
                        <h2 class="text-base sm:text-lg font-semibold text-gray-900 dark:text-white mb-3 sm:mb-4">Criterios de Evaluación</h2>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 sm:gap-6">
                            <!-- Punctuality -->
                            <div class="mb-4 sm:mb-6">
                                <label for="punctuality" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                    Puntualidad (Máx: 0.25)
                                </label>
                                <input 
                                    wire:model="punctuality" 
                                    type="number" 
                                    id="punctuality" 
                                    step="0.01" 
                                    min="0" 
                                    max="0.25" 
                                    @if($evaluation->{"teacher_seal_$evalNumber"} == true || $isStudent)
                                        disabled
                                    @endif
                                    class="w-full px-3 py-2 sm:px-4 sm:py-2 border border-gray-300 dark:border-gray-700 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white"
                                    required
                                >
                                @error('punctuality') 
                                    <span class="text-red-500 text-xs sm:text-sm mt-1 block">{{ $message }}</span> 
                                @enderror
                            </div>
                            
                            <!-- Biosafety -->
                            <div class="mb-4 sm:mb-6">
                                <label for="biosafety" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                    Bioseguridad (Máx: 0.5)
                                </label>
                                <input 
                                    wire:model="biosafety" 
                                    type="number" 
                                    id="biosafety" 
                                    step="0.01" 
                                    min="0" 
                                    max="0.5" 
                                    @if($evaluation->{"teacher_seal_$evalNumber"} == true || $isStudent)
                                        disabled
                                    @endif
                                    class="w-full px-3 py-2 sm:px-4 sm:py-2 border border-gray-300 dark:border-gray-700 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white"
                                    required
                                >
                                @error('biosafety') 
                                    <span class="text-red-500 text-xs sm:text-sm mt-1 block">{{ $message }}</span> 
                                @enderror
                            </div>
                            
                            <!-- Responsibility -->
                            <div class="mb-4 sm:mb-6">
                                <label for="responsibility" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                    Responsabilidad (Máx: 0.25)
                                </label>
                                <input 
                                    wire:model="responsibility" 
                                    type="number" 
                                    id="responsibility" 
                                    step="0.01" 
                                    min="0" 
                                    max="0.25" 
                                    @if($evaluation->{"teacher_seal_$evalNumber"} == true || $isStudent)
                                        disabled
                                    @endif
                                    class="w-full px-3 py-2 sm:px-4 sm:py-2 border border-gray-300 dark:border-gray-700 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white"
                                    required
                                >
                                @error('responsibility') 
                                    <span class="text-red-500 text-xs sm:text-sm mt-1 block">{{ $message }}</span> 
                                @enderror
                            </div>
                            
                            <!-- Theoretical Knowledge -->
                            <div class="mb-4 sm:mb-6">
                                <label for="theoretical_knowledge" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                    Conocimiento Teórico (Máx: 4)
                                </label>
                                <input 
                                    wire:model="theoretical_knowledge" 
                                    type="number" 
                                    id="theoretical_knowledge" 
                                    step="0.01" 
                                    min="0" 
                                    max="4" 
                                    @if($evaluation->{"teacher_seal_$evalNumber"} == true || $isStudent)
                                        disabled
                                    @endif
                                    class="w-full px-3 py-2 sm:px-4 sm:py-2 border border-gray-300 dark:border-gray-700 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white"
                                    required
                                >
                                @error('theoretical_knowledge') 
                                    <span class="text-red-500 text-xs sm:text-sm mt-1 block">{{ $message }}</span> 
                                @enderror
                            </div>
                            
                            <!-- Instrumental -->
                            <div class="mb-4 sm:mb-6">
                                <label for="instrumental" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                    Instrumental (Máx: 1)
                                </label>
                                <input 
                                    wire:model="instrumental" 
                                    type="number" 
                                    id="instrumental" 
                                    step="0.01" 
                                    min="0" 
                                    max="1" 
                                    @if($evaluation->{"teacher_seal_$evalNumber"} == true || $isStudent)
                                        disabled
                                    @endif
                                    class="w-full px-3 py-2 sm:px-4 sm:py-2 border border-gray-300 dark:border-gray-700 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white"
                                    required
                                >
                                @error('instrumental') 
                                    <span class="text-red-500 text-xs sm:text-sm mt-1 block">{{ $message }}</span> 
                                @enderror
                            </div>
                            
                            <!-- Procedure Decisions -->
                            <div class="mb-4 sm:mb-6">
                                <label for="procedure_decisions" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                    Procedimiento y Destreza (Máx: 4)
                                </label>
                                <input 
                                    wire:model="procedure_decisions" 
                                    type="number" 
                                    id="procedure_decisions" 
                                    step="0.01" 
                                    min="0" 
                                    max="4" 
                                    @if($evaluation->{"teacher_seal_$evalNumber"} == true || $isStudent)
                                        disabled
                                    @endif
                                    class="w-full px-3 py-2 sm:px-4 sm:py-2 border border-gray-300 dark:border-gray-700 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white"
                                    required
                                >
                                @error('procedure_decisions') 
                                    <span class="text-red-500 text-xs sm:text-sm mt-1 block">{{ $message }}</span> 
                                @enderror
                            </div>
                        </div>
                    </div>
                    
                    <!-- Total Score -->
                    <div class="mt-4 sm:mt-6 p-3 sm:p-4 bg-gray-50 dark:bg-gray-700 rounded-lg">
                        <label class="block text-base sm:text-lg font-semibold text-gray-900 dark:text-white mb-1 sm:mb-2">Puntuación Total</label>
                        <div class="flex flex-col sm:flex-row items-start sm:items-center gap-2 sm:gap-0">
                            <p class="text-xl sm:text-2xl font-bold text-gray-900 dark:text-white">
                                {{ number_format($this->calculateTotalScore(), 2) }}/10
                            </p>
                            <div class="sm:ml-4 w-full bg-gray-200 dark:bg-gray-600 rounded-full h-2 sm:h-3">
                                <div class="bg-green-600 h-2 sm:h-3 rounded-full" 
                                    style="width: {{ $this->calculateTotalScore() / 10 * 100 }}%">
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Submit Button -->
                    @if(!$evaluation->{"teacher_seal_$evalNumber"} && !$isStudent)
                        <div class="flex justify-end mt-6 sm:mt-8">
                            <button 
                                type="submit" 
                                class="w-full sm:w-auto px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition-colors focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2"
                            >
                                Actualizar Evaluación
                            </button>
                        </div>
                    @endif
                </form>
            </div>
        </div>
    </div>
</div>