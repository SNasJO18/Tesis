<div>
    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-semibold text-gray-900 dark:text-white">{{ __(':name Details', ['name' => __('Role')]) }}</h1>
            <div class="flex space-x-2">
                @can('edit roles') 
                <a href="{{ route('roles.edit', $role) }}" class="px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700 transition-colors">
                    <div class="flex items-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" viewBox="0 0 20 20" fill="currentColor">
                            <path d="M13.586 3.586a2 2 0 112.828 2.828l-.793.793-2.828-2.828.793-.793zM11.379 5.793L3 14.172V17h2.828l8.38-8.379-2.83-2.828z" />
                        </svg>
                        {{ __('Edit :name', ['name' => __('Role')]) }}
                    </div>
                </a>
                @endcan
                <a href="{{ route('roles.index') }}" class="px-4 py-2 bg-gray-600 text-white rounded-md hover:bg-gray-700 transition-colors">
                    <div class="flex items-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M9.707 16.707a1 1 0 01-1.414 0l-6-6a1 1 0 010-1.414l6-6a1 1 0 011.414 1.414L5.414 9H17a1 1 0 110 2H5.414l4.293 4.293a1 1 0 010 1.414z" clip-rule="evenodd" />
                        </svg>
                        {{ __('Back') }}
                    </div>
                </a>
            </div>
        </div>

        <div class="bg-white dark:bg-gray-800 shadow-md rounded-lg p-6">
            <div class="mb-4">
                <h2 class="text-xl font-medium text-gray-900 dark:text-white">{{ $role->name }}</h2>
            </div>

            <div class="mb-4">
                <h3 class="text-lg font-medium text-gray-900 dark:text-white">{{ __('Permisos') }}</h3>
                <div class="mt-2 grid grid-cols-1 sm:grid-cols-2 gap-4">
                    @foreach($role->permissions as $permission)
                        <div class="flex items-center">
                            <span class="px-2 py-1 text-s font-medium rounded-full bg-blue-100 dark:bg-blue-800 text-blue-800 dark:text-blue-200">
                                {{ __('permissions.' . str_replace(' ', '_', $permission->name)) }}
                            </span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>
