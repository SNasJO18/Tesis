<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
    <head>
        @include('partials.head')
    </head>
    <body class="min-h-screen bg-white dark:bg-zinc-800">
        <flux:sidebar sticky stashable class="border-r border-zinc-200 bg-zinc-50 dark:border-zinc-700 dark:bg-zinc-900">
            <flux:sidebar.toggle class="lg:hidden" icon="x-mark" />

            <a href="{{ route('dashboard') }}" class="mr-5 flex items-center space-x-2" wire:navigate>
                <x-app-logo />
            </a>

                <flux:radio.group x-data variant="segmented" x-model="$flux.appearance">
                    <flux:radio value="light" icon="sun"></flux:radio>
                    <flux:radio value="dark" icon="moon"></flux:radio>
                    {{-- <flux:radio value="system" icon="computer-desktop"></flux:radio> --}}
                </flux:radio.group>

            <flux:navlist variant="outline">
       
     
            @can('show users')   
            <flux:navlist.item :href="route('users.index')" :current="request()->routeIs('users.*')" wire:navigate>
    <span class="inline-flex items-center gap-2">
        <span class="h-5 w-5">{{ svg('emoji-busts-in-silhouette') }}</span>
       Usuarios
    </span>
</flux:navlist.item>
@endcan



{{--    @can('show patients')   @endcan --}}
@can('show patients') 
<flux:navlist.item :href="route('patients.index')" :current="request()->routeIs('patients.*')" wire:navigate>
    <span class="inline-flex items-center gap-2">
        <span class="h-5 w-5">{{ svg('emoji-card-index-dividers') }}</span>
        Pacientes
    </span>
</flux:navlist.item>
@endcan 

@can('show triages') 
<flux:navlist.item :href="route('triages.index')" :current="request()->routeIs('triages.*')" wire:navigate>
    <span class="inline-flex items-center gap-2">
        <span class="h-5 w-5">{{ svg('emoji-clipboard') }}</span>
       Triajes
    </span>
</flux:navlist.item>
@endcan 


@can('show rx_images') 
<flux:navlist.item :href="route('rx-images.index')" :current="request()->routeIs('rx-images.*')" wire:navigate>
    <span class="inline-flex items-center gap-2">
        <span class="h-5 w-5">{{ svg('emoji-x-ray') }}</span>
       Imagenología (Rx)
    </span>
</flux:navlist.item> 
@endcan 




@can('show dental_surgeries') 
<flux:navlist.item :href="route('dental-surgeries.index')" :current="request()->routeIs('dental-surgeries.*')" wire:navigate>
    <span class="inline-flex items-center gap-2">
        <span class="h-5 w-5">{{ svg('emoji-tooth') }}</span>
       Operatorias Dentales
    </span>
</flux:navlist.item>
@endcan 


@can('show evaluations') 
<flux:navlist.item :href="route('evaluations.index')" :current="request()->routeIs('evaluations.*')" wire:navigate>
    <span class="inline-flex items-center gap-2">
        <span class="h-5 w-5">{{ svg('emoji-bookmark-tabs') }}</span>
       Evaluaciones
    </span>
</flux:navlist.item>
@endcan 

@can('show periodontograms') 
<flux:navlist.item :href="route('periodontograms.index')" :current="request()->routeIs('periodontograms.*')" wire:navigate>
    <span class="inline-flex items-center gap-2">
        <span class="h-5 w-5">{{ svg('emoji-microscope') }}</span>
       Periodontogramas Digitales
    </span>
</flux:navlist.item>
@endcan 

@can('show plaque_controls') 
<flux:navlist.item :href="route('plaque-controls.index')" :current="request()->routeIs('plaque-controls.*')" wire:navigate>
    <span class="inline-flex items-center gap-2">
        <span class="h-5 w-5">{{ svg('emoji-toothbrush') }}</span>
       Control de Placa (O'Leary)
    </span>
</flux:navlist.item>
@endcan 



@can('show reports') 
<flux:navlist.item :href="route('reports.index')" :current="request()->routeIs('reports.*')" wire:navigate>
    <span class="inline-flex items-center gap-2">
        <span class="h-5 w-5">{{ svg('emoji-chart-increasing') }}</span>
       Reportes
    </span>
</flux:navlist.item>

@endcan 


{{-- <flux:navlist.item icon="document-text" :href="route('dental-surgeries.index')" :current="request()->routeIs('dental-surgeries.*')" wire:navigate>{{ __('Dental Surgeries') }}</flux:navlist.item>
                  <flux:navlist.item icon="document-text" :href="route('evaluations.index')" :current="request()->routeIs('evaluations.*')" wire:navigate>{{ __('Evaluations') }}</flux:navlist.item>
                   <flux:navlist.item icon="document-text" :href="route('evolutions.index')" :current="request()->routeIs('evolutions.*')" wire:navigate>{{ __('Evolutions') }}</flux:navlist.item>
 --}}

{{-- 
            @canany(['show users', 'show roles'])
                <flux:navlist.group heading="{{ __('Users') }}" class="grid">
                    @can('show users')
                        <flux:navlist.item icon="document-text" :href="route('users.index')" :current="request()->routeIs('users.*')" wire:navigate>{{ __('Users') }}</flux:navlist.item>
                    @endcan
                    @can('show roles')
                        <flux:navlist.item icon="document-text" :href="route('roles.index')" :current="request()->routeIs('roles.*')" wire:navigate>{{ __('Roles') }}</flux:navlist.item>
                    @endcan
                </flux:navlist.group>
            @endcanany --}}


           {{--  <flux:navlist.group  heading="{{ __('Reg. Pacientes') }}" class="grid">
                @can('show patients')              
                    <flux:navlist.item icon="document-text" :href="route('patients.index')" :current="request()->routeIs('patients.*')" wire:navigate>{{ __('Patients') }}</flux:navlist.item>
                @endcan
                <flux:navlist.item icon="document-text" :href="route('clinical-datas.index')" :current="request()->routeIs('clinical-datas.*')" wire:navigate>{{ __('Clinical datas') }}</flux:navlist.item>
                <flux:navlist.item icon="document-text" :href="route('family-histories.index')" :current="request()->routeIs('family-histories.*')" wire:navigate>{{ __('Family histories') }}</flux:navlist.item>
                <flux:navlist.item icon="document-text" :href="route('personal-histories-i.index')" :current="request()->routeIs('personal-histories-i.*')" wire:navigate>{{ __('Personal histories I') }}</flux:navlist.item>
                <flux:navlist.item icon="document-text" :href="route('personal-histories-ii.index')" :current="request()->routeIs('personal-histories-ii.*')" wire:navigate>{{ __('Personal histories II') }}</flux:navlist.item>
                <flux:navlist.item icon="document-text" :href="route('personal-histories-iii.index')" :current="request()->routeIs('personal-histories-iii.*')" wire:navigate>{{ __('Personal histories III') }}</flux:navlist.item>
                <flux:navlist.item icon="document-text" :href="route('personal-histories-iv.index')" :current="request()->routeIs('personal-histories-iv.*')" wire:navigate>{{ __('Personal histories IV') }}</flux:navlist.item>
                <flux:navlist.item icon="document-text" :href="route('personal-histories-v.index')" :current="request()->routeIs('personal-histories-v.*')" wire:navigate>{{ __('Personal histories V') }}</flux:navlist.item>
                <flux:navlist.item icon="document-text" :href="route('clinical-findings.index')" :current="request()->routeIs('clinical-findings.*')" wire:navigate>{{ __('Clinical Findings') }}</flux:navlist.item>
                <flux:navlist.item icon="document-text" :href="route('tissues.index')" :current="request()->routeIs('tissues.*')" wire:navigate>{{ __('Tissues') }}</flux:navlist.item>
                <flux:navlist.item icon="document-text" :href="route('gum-etiological-factors.index')" :current="request()->routeIs('gum-etiological-factors.*')" wire:navigate>{{ __('Gum and Etiological factors') }}</flux:navlist.item>
                <flux:navlist.item icon="document-text" :href="route('mandibular-disorders.index')" :current="request()->routeIs('mandibular-disorders.*')" wire:navigate>{{ __('Mandibular disorders') }}</flux:navlist.item>
                <flux:navlist.item icon="document-text" :href="route('occlusal-examinations.index')" :current="request()->routeIs('occlusal-examinations.*')" wire:navigate>{{ __('Occlusal examinations') }}</flux:navlist.item>
                <flux:navlist.item icon="document-text" :href="route('other-records.index')" :current="request()->routeIs('other-records.*')" wire:navigate>{{ __('Other Records') }}</flux:navlist.item>
                <flux:navlist.item icon="document-text" :href="route('imaging-exams.index')" :current="request()->routeIs('imaging-exams.*')" wire:navigate>{{ __('Imaging Examss') }}</flux:navlist.item>
                 <flux:navlist.item icon="document-text" :href="route('dental-surgeries.index')" :current="request()->routeIs('dental-surgeries.*')" wire:navigate>{{ __('Dental Surgeries') }}</flux:navlist.item>
                  <flux:navlist.item icon="document-text" :href="route('evaluations.index')" :current="request()->routeIs('evaluations.*')" wire:navigate>{{ __('Evaluations') }}</flux:navlist.item>
                   <flux:navlist.item icon="document-text" :href="route('evolutions.index')" :current="request()->routeIs('evolutions.*')" wire:navigate>{{ __('Evolutions') }}</flux:navlist.item>
            </flux:navlist.group> --}}


         
          
               
            </flux:navlist>

            <flux:spacer />

        {{--     <flux:navlist variant="outline">
                <flux:navlist.item icon="folder-git-2" href="https://github.com/laravel/livewire-starter-kit" target="_blank">
                {{ __('Repository') }}
                </flux:navlist.item>

                <flux:navlist.item icon="book-open-text" href="https://laravel.com/docs/starter-kits" target="_blank">
                {{ __('Documentation') }}
                </flux:navlist.item>
            </flux:navlist> --}}

            @auth
            <!-- Desktop User Menu -->
            <flux:dropdown position="bottom" align="start">
                <flux:profile
                    :name="auth()->user()->name"
                    :initials="auth()->user()->initials()"
                    icon-trailing="chevrons-up-down"
                />

                <flux:menu class="w-[220px]">
                    <flux:menu.radio.group>
                        <div class="p-0 text-sm font-normal">
                            <div class="flex items-center gap-2 px-1 py-1.5 text-left text-sm">
                                <span class="relative flex h-8 w-8 shrink-0 overflow-hidden rounded-lg">
                                    <span
                                        class="flex h-full w-full items-center justify-center rounded-lg bg-neutral-200 text-black dark:bg-neutral-700 dark:text-white"
                                    >
                                        {{ auth()->user()->initials() }}
                                    </span>
                                </span>

                                <div class="grid flex-1 text-left text-sm leading-tight">
                                    <span class="truncate font-semibold">{{ auth()->user()->name }}</span>
                                    <span class="truncate text-xs">{{ auth()->user()->email }}</span>
                                </div>
                            </div>
                        </div>
                    </flux:menu.radio.group>

                    <flux:menu.separator />

                    <flux:menu.radio.group>
                        <flux:menu.item href="/settings/profile" icon="cog" wire:navigate>{{ __('Settings') }}</flux:menu.item>
                    </flux:menu.radio.group>

                    <flux:menu.separator />

                    <form method="POST" action="{{ route('logout') }}" class="w-full">
                        @csrf
                        <flux:menu.item as="button" type="submit" icon="arrow-right-start-on-rectangle" class="w-full">
                            {{ __('Log Out') }}
                        </flux:menu.item>
                    </form>
                </flux:menu>
            </flux:dropdown>
            @endauth
        </flux:sidebar>

        <!-- Mobile User Menu -->
        <flux:header class="lg:hidden">
            <flux:sidebar.toggle class="lg:hidden" icon="bars-2" inset="left" />

            <flux:spacer />

            @auth
            <flux:dropdown position="top" align="end">
                <flux:profile
                    :initials="auth()->user()->initials()"
                    icon-trailing="chevron-down"
                />

                <flux:menu>
                    <flux:menu.radio.group>
                        <div class="p-0 text-sm font-normal">
                            <div class="flex items-center gap-2 px-1 py-1.5 text-left text-sm">
                                <span class="relative flex h-8 w-8 shrink-0 overflow-hidden rounded-lg">
                                    <span
                                        class="flex h-full w-full items-center justify-center rounded-lg bg-neutral-200 text-black dark:bg-neutral-700 dark:text-white"
                                    >
                                        {{ auth()->user()->initials() }}
                                    </span>
                                </span>

                                <div class="grid flex-1 text-left text-sm leading-tight">
                                    <span class="truncate font-semibold">{{ auth()->user()->name }}</span>
                                    <span class="truncate text-xs">{{ auth()->user()->email }}</span>
                                </div>
                            </div>
                        </div>
                    </flux:menu.radio.group>

                    <flux:menu.separator />

                    <flux:menu.radio.group>
                        <flux:menu.item href="/settings/profile" icon="cog" wire:navigate>Settings</flux:menu.item>
                    </flux:menu.radio.group>

                    <flux:menu.separator />

                    <form method="POST" action="{{ route('logout') }}" class="w-full">
                        @csrf
                        <flux:menu.item as="button" type="submit" icon="arrow-right-start-on-rectangle" class="w-full">
                            {{ __('Log Out') }}
                        </flux:menu.item>
                    </form>
                </flux:menu>
            </flux:dropdown>
            @endauth
        </flux:header>

        {{ $slot }}

        @fluxScripts
        <script>
            var themeToggleDarkIcon = document.getElementById('theme-toggle-dark-icon');
            var themeToggleLightIcon = document.getElementById('theme-toggle-light-icon');
        
            // Cambia los íconos dentro del botón según la configuración previa
            if (localStorage.getItem('color-theme') === 'dark' || 
                (!('color-theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
                themeToggleLightIcon.classList.remove('hidden');
            } else {
                themeToggleDarkIcon.classList.remove('hidden');
            }
        
            var themeToggleBtn = document.getElementById('theme-toggle');
        
            themeToggleBtn.addEventListener('click', function() {
                // Alterna los íconos dentro del botón
                themeToggleDarkIcon.classList.toggle('hidden');
                themeToggleLightIcon.classList.toggle('hidden');
        
                // Cambia el tema y guarda la preferencia en localStorage
                if (localStorage.getItem('color-theme')) {
                    if (localStorage.getItem('color-theme') === 'light') {
                        document.documentElement.classList.add('dark');
                        localStorage.setItem('color-theme', 'dark');
                    } else {
                        document.documentElement.classList.remove('dark');
                        localStorage.setItem('color-theme', 'light');
                    }
                } else {
                    if (document.documentElement.classList.contains('dark')) {
                        document.documentElement.classList.remove('dark');
                        localStorage.setItem('color-theme', 'light');
                    } else {
                        document.documentElement.classList.add('dark');
                        localStorage.setItem('color-theme', 'dark');
                    }
                }
            });
        </script>
    </body>
</html>
