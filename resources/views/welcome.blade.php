<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>Clinica Odontológica</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />

        <!-- Styles / Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        
        <!-- Alpine JS -->
        <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
        
        @fluxAppearance
    </head>
    <body class="bg-[#FDFDFC] dark:bg-[#0a0a0a] text-[#1b1b18] flex p-6 lg:p-8 items-center lg:justify-center min-h-screen flex-col"
          x-data="themeManager()"
          x-init="initTheme()">

        <header class="w-full lg:max-w-4xl max-w-[335px] text-sm mb-6">
            <nav class="flex items-center justify-between">
                <!-- Selector de tema -->
                <div class="flex items-center gap-3">
                    <span class="text-xs font-medium dark:text-[#EDEDEC] hidden sm:inline">TEMA:</span>
                    <div class="flex bg-[#EDEDEC] dark:bg-[#3E3E3A] p-1 rounded-lg divide-x divide-[#D4D4D4] dark:divide-[#62605B] shadow-sm border border-[#E7E7E6] dark:border-[#3E3E3A]">
                        <button 
                            @click="toggleTheme()"
                            :class="{
                                'bg-white text-[#1b1b18] shadow-sm': theme === 'light',
                                'text-[#62605B] hover:bg-[#F5F5F4] dark:hover:bg-[#52524E]': theme !== 'light'
                            }"
                            class="px-3 py-1.5 rounded-l-md text-xs font-medium flex items-center gap-1.5 transition-colors"
                        >
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M10 2a1 1 0 011 1v1a1 1 0 11-2 0V3a1 1 0 011-1zm4 8a4 4 0 11-8 0 4 4 0 018 0zm-.464 4.95l.707.707a1 1 0 001.414-1.414l-.707-.707a1 1 0 00-1.414 1.414zm2.12-10.607a1 1 0 010 1.414l-.706.707a1 1 0 11-1.414-1.414l.707-.707a1 1 0 011.414 0zM17 11a1 1 0 100-2h-1a1 1 0 100 2h1zm-7 4a1 1 0 011 1v1a1 1 0 11-2 0v-1a1 1 0 011-1zM5.05 6.464A1 1 0 106.465 5.05l-.708-.707a1 1 0 00-1.414 1.414l.707.707zm1.414 8.486l-.707.707a1 1 0 01-1.414-1.414l.707-.707a1 1 0 011.414 1.414zM4 11a1 1 0 100-2H3a1 1 0 000 2h1z" clip-rule="evenodd" />
                            </svg>
                            <span>Claro</span>
                        </button>
                        
                        <button 
                            @click="toggleTheme()"
                            :class="{
                                'bg-[#3E3E3A] text-[#EDEDEC]': theme === 'dark',
                                'text-[#62605B] hover:bg-[#F5F5F4] dark:hover:bg-[#52524E]': theme !== 'dark'
                            }"
                            class="px-3 py-1.5 rounded-r-md text-xs font-medium flex items-center gap-1.5 transition-colors"
                        >
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                                <path d="M17.293 13.293A8 8 0 016.707 2.707a8.001 8.001 0 1010.586 10.586z" />
                            </svg>
                            <span>Oscuro</span>
                        </button>
                    </div>
                </div>

                <!-- Menú de navegación -->
                <div class="flex items-center justify-end gap-4">
                    @auth
                        <a
                            href="{{ url('/dashboard') }}"
                            class="inline-block px-5 py-1.5 dark:text-[#EDEDEC] border-[#19140035] hover:border-[#1915014a] border text-[#1b1b18] dark:border-[#3E3E3A] dark:hover:border-[#62605b] rounded-sm text-sm leading-normal transition-colors"
                        >
                            Dashboard
                        </a>
                    @else
                        <a
                            href="{{ route('login') }}"
                            class="inline-block px-5 py-1.5 dark:text-[#EDEDEC] text-[#1b1b18] border border-transparent hover:border-[#19140035] dark:hover:border-[#3E3E3A] rounded-sm text-sm leading-normal transition-colors"
                        >
                            Iniciar Sesión
                        </a>

                        @if (Route::has('register'))
                            <a
                                href="{{ route('register') }}"
                                class="inline-block px-5 py-1.5 dark:text-[#EDEDEC] border-[#19140035] hover:border-[#1915014a] border text-[#1b1b18] dark:border-[#3E3E3A] dark:hover:border-[#62605b] rounded-sm text-sm leading-normal transition-colors">
                                Registrarse
                            </a>
                        @endif
                    @endauth
                </div>
            </nav>
        </header>
        
        <div class="flex items-center justify-center w-full transition-opacity opacity-100 duration-750 lg:grow starting:opacity-0">
            <main class="flex max-w-[335px] w-full flex-col-reverse lg:max-w-4xl lg:flex-row lg:items-center lg:gap-12">
                <div class="mt-8 lg:mt-0 lg:w-1/2">
                    <h1 class="text-4xl lg:text-5xl font-bold mb-4 dark:text-[#EDEDEC]">
                        Sistema <span class="text-[#3E3E3A] dark:text-[#EDEDEC]">Clínico Odontológico</span>
                    </h1>
                    <p class="text-lg mb-6 dark:text-[#EDEDEC]">
                        Optimiza la gestión de tu consultorio dental con nuestra solución integral para profesionales.
                    </p>
                    
                    <div class="flex flex-col sm:flex-row gap-4">
                        <a href="{{ route('login') }}" 
                           class="bg-[#1b1b18] hover:bg-[#3E3E3A] text-[#FDFDFC] dark:bg-[#EDEDEC] dark:hover:bg-[#d6d6d4] dark:text-[#1b1b18] px-6 py-3 rounded-sm text-center font-medium transition-colors">
                           Acceder al Sistema
                        </a>
                    </div>
                    
                    <div class="mt-8 grid grid-cols-2 gap-4">
                        <div class="bg-[#EDEDEC] dark:bg-[#3E3E3A] p-4 rounded-lg transition-colors">
                            <h3 class="font-semibold mb-2 dark:text-[#EDEDEC]">Gestión de Pacientes</h3>
                            <p class="text-sm dark:text-[#d6d6d4]">Historiales completos y seguimiento de tratamientos</p>
                        </div>
                        <div class="bg-[#EDEDEC] dark:bg-[#3E3E3A] p-4 rounded-lg transition-colors">
                            <h3 class="font-semibold mb-2 dark:text-[#EDEDEC]">Gestión de Tratamientos</h3>
                            <p class="text-sm dark:text-[#d6d6d4]">Organización eficiente de tratamientos</p>
                        </div>
                    </div>
                </div>
                
                <div class="lg:w-1/2">
                    <div class="bg-[#EDEDEC] dark:bg-[#3E3E3A] p-6 rounded-lg shadow-md transition-colors">
                        <img src="{{ asset('storage/portadadental.jpg') }}" alt="Descripción de la imagen" width="400px" height="auto" class="rounded-xl border-8 border-white">                    
                    </div>
                </div>
            </main>
        </div>

        @if (Route::has('login'))
            <div class="h-14.5 hidden lg:block"></div>
        @endif

        <script>
            function themeManager() {
                return {
                    theme: 'light',
                    
                    initTheme() {
                        // Verificar tema guardado en localStorage
                        if (localStorage.getItem('theme')) {
                            this.theme = localStorage.getItem('theme');
                        } else if (window.matchMedia('(prefers-color-scheme: dark)').matches) {
                            this.theme = 'dark';
                        }
                        
                        this.applyTheme();
                    },
                    
                    toggleTheme() {
                        this.theme = this.theme === 'light' ? 'dark' : 'light';
                        localStorage.setItem('theme', this.theme);
                        this.applyTheme();
                    },
                    
                    applyTheme() {
                        if (this.theme === 'dark') {
                            document.documentElement.classList.add('dark');
                        } else {
                            document.documentElement.classList.remove('dark');
                        }
                        
                        // Si Flux está instalado, actualizamos su estado
                        if (typeof $flux !== 'undefined') {
                            $flux.appearance = this.theme;
                        }
                    }
                }
            }

            // Fallback adicional para asegurar funcionamiento
            document.addEventListener('DOMContentLoaded', function() {
                // Verificar si el tema está aplicado
                if (!document.documentElement.classList.contains('dark') && 
                    (localStorage.getItem('theme') === 'dark' || 
                    (window.matchMedia('(prefers-color-scheme: dark)').matches && !localStorage.getItem('theme')))) {
                    document.documentElement.classList.add('dark');
                }
            });
        </script>
    </body>
</html>