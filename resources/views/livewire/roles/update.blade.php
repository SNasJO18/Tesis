<div>
    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-semibold text-gray-900 dark:text-white">{{ __('Update :name', ['name' => __('Role')]) }} </h1>
            <a href="{{ route('roles.index') }}" class="px-4 py-2 bg-gray-600 text-white rounded-md hover:bg-gray-700 transition-colors">
                <div class="flex items-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M9.707 16.707a1 1 0 01-1.414 0l-6-6a1 1 0 010-1.414l6-6a1 1 0 011.414 1.414L5.414 9H17a1 1 0 110 2H5.414l4.293 4.293a1 1 0 010 1.414z" clip-rule="evenodd" />
                    </svg>
                    {{ __('Back') }}
                </div>
            </a>
        </div>

        <div class="bg-white dark:bg-gray-800 shadow-md rounded-lg p-6">
            <form wire:submit.prevent="save">
                <div class="mb-4">
                    <label for="name" class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Name') }}</label>
                    <input type="text" id="name" wire:model="name" 
                        class="mt-1 block w-full border border-gray-300 dark:border-gray-600 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 sm:text-sm">
                    @error('name') <span class="text-red-600 dark:text-red-400 text-sm mt-1">{{ $message }}</span> @enderror
                </div>

                <div class="mb-4">
                    <label for="permissions" class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Pemissions') }}</label>
                    <div class="mt-2 grid grid-cols-1 sm:grid-cols-2 gap-4">
                        @foreach($allPermissions as $permission)
                            <div class="flex items-center">
                                <input type="checkbox" id="permission-{{ $permission->id }}" wire:model="permissions" value="{{ $permission->name }}" 
                                    class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 dark:border-gray-600 rounded">
                                <label for="permission-{{ $permission->id }}" class="ml-2 block text-sm text-gray-900 dark:text-gray-300">
                                    {{ __('permissions.' . str_replace(' ', '_', $permission->name)) }}
                                </label>
                            </div>
                        @endforeach
                    </div>
                    @error('permissions') <span class="text-red-600 dark:text-red-400 text-sm mt-1">{{ $message }}</span> @enderror
                </div>

                <div class="flex justify-end">
                    <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition-colors">
                        <div class="flex items-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M10 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V4a1 1 0 011-1z" clip-rule="evenodd" />
                            </svg>
                            {{ __('Update :name', ['name' => __('Role')]) }}                            
                        </div>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
