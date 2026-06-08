<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
    <head>
        @include('partials.head')
    </head>
    <body class="min-h-screen bg-white antialiased dark:bg-linear-to-b dark:from-neutral-950 dark:to-neutral-900">
        <div class="relative grid h-dvh flex-col items-center justify-center px-8 sm:px-0 lg:max-w-none lg:grid-cols-2 lg:px-0">
            <div class="bg-muted relative hidden h-full flex-col p-10 text-white lg:flex dark:border-r dark:border-neutral-800">
                <div class="absolute inset-0 bg-cyan-500 dark:bg-neutral-500">   
                    <div class="w-full lg:p-15">
                        <div class="mx-auto flex w-full flex-col justify-center space-y-6">
                            <div class="flex flex-col items-center justify-center">
                                <img src="{{ asset('storage/portadadental.jpg') }}" alt="Descripción de la imagen" width="400px" height="auto" class="rounded-xl border-8 border-white " >
                                {{--   <h1 class="text-3xl font-bold">Potada Dental</h1>
                                <p class="mt-2 text-lg">Bienvenido a nuestra clínica dental</p>
                                <p class="mt-2 text-lg">Cuidamos de tu sonrisa</p>
                                <p class="mt-2 text-lg">Tu salud bucal es nuestra prioridad</p>  --}}
                            </div> 
                        </div>
                    </div>
                </div>
            </div>
            <div class="w-full lg:p-8">
                <div class="mx-auto flex w-full flex-col justify-center space-y-6 sm:w-[350px]">
                    <a href="{{ route('home') }}" class="z-20 flex flex-col items-center gap-2 font-medium lg:hidden" wire:navigate>
                        <span class="flex h-9 w-9 items-center justify-center rounded-md">
                            <x-app-logo-icon class="size-9 fill-current text-black dark:text-white" />
                        </span>

                        <span class="sr-only">{{ config('app.name', 'Laravel') }}</span>
                    </a>
                    <flux:radio.group x-data variant="segmented" x-model="$flux.appearance">
                        <flux:radio value="light" icon="sun"></flux:radio>
                        <flux:radio value="dark" icon="moon"></flux:radio>
                        {{-- <flux:radio value="system" icon="computer-desktop"></flux:radio> --}}
                    </flux:radio.group>
                    {{ $slot }}
                </div>
            </div>
        </div>
        @fluxScripts
    </body>
</html>
