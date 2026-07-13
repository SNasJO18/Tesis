<?php

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Validation\Rule;
use Livewire\Volt\Component;
use Spatie\Permission\Models\Role;

new class extends Component {
    public string $name = '';
    public string $last_name = '';
    public string $dni = '';
    public int $age = 0;
    public string $gender = 'male';
    public string $place_of_birth = '';
    public string $birthdate = '';
    public string $address = '';
    public string $phone = '';
    public string $academic_year = '1er Año';
    public string $academic_section = '1';
    public string $email = '';
    public bool $showAcademicFields = true;

    /**
     * Mount the component.
     */
    public function mount(): void
    {
        $user = Auth::user();
        
        $this->name = $user->name;
        $this->last_name = $user->last_name ?? '';
        $this->dni = $user->dni ?? '';
        $this->age = $user->age ?? 0;
        $this->gender = $user->gender ?? 'male';
        $this->place_of_birth = $user->place_of_birth ?? '';
        $this->birthdate = $user->birthdate ? $user->birthdate->format('Y-m-d') : '';
        $this->address = $user->address ?? '';
        $this->phone = $user->phone ?? '';
        $this->academic_year = $user->academic_year ?? '1er Año';
        $this->academic_section = $user->academic_section ?? '1';
        $this->email = $user->email;
        
        // Determinar si mostrar campos académicos
        $this->showAcademicFields = !$user->hasAnyRole(['super-admin', 'profesor']);
    }

    /**
     * Update the profile information for the currently authenticated user.
     */
    public function updateProfileInformation(): void
    {
        $user = Auth::user();

        $validationRules = [
            'name' => ['required', 'string', 'max:255'],
            'last_name' => ['required', 'string', 'max:100'],
            'dni' => [
                'required',
                'string',
                'min:7',
                'max:8',
                Rule::unique(User::class)->ignore($user->id)
            ],
            'age' => ['required', 'integer', 'min:1'],
            'gender' => ['required', 'in:male,female'],
            'place_of_birth' => ['required', 'string', 'max:100'],
            'birthdate' => ['required', 'date'],
            'address' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:20'],
            'email' => [
                'required',
                'string',
                'lowercase',
                'email',
                'max:255',
                Rule::unique(User::class)->ignore($user->id)
            ],
        ];

        // Solo validar campos académicos si son visibles
        if ($this->showAcademicFields) {
            $validationRules['academic_year'] = ['required', 'in:1er Año,2do Año,3er Año,4to Año,5to Año'];
            $validationRules['academic_section'] = ['required', 'integer', 'min:1'];
        }

        $validated = $this->validate($validationRules);

        $user->fill($validated);

        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
        }

        $user->save();

        $this->dispatch('profile-updated', name: $user->name);
    }

    /**
     * Send an email verification notification to the current user.
     */
    public function resendVerificationNotification(): void
    {
        $user = Auth::user();

        if ($user->hasVerifiedEmail()) {
            $this->redirectIntended(default: route('dashboard', absolute: false));
            return;
        }

        $user->sendEmailVerificationNotification();

        Session::flash('status', 'verification-link-sent');
    }
}; ?>

<section class="w-full">
    @include('partials.settings-heading')

    <x-settings.layout :heading="__('Profile')" :subheading="__('Actualizar información del perfil')">
        <form wire:submit="updateProfileInformation" class="my-6 w-full space-y-6">
            <!-- Name -->
            <flux:input wire:model="name" :label="__('Name')" type="text" name="name" required autofocus autocomplete="name" />
            
            <!-- Last Name -->
            <flux:input wire:model="last_name" label="Apellidos" type="text" name="last_name" required autocomplete="family-name" maxlength="100" />
            
            <!-- DNI -->
            <flux:input readonly wire:model="dni" label="Cédula de Identidad" type="text" name="dni" required minlength="7" maxlength="8" />
            
            <!-- Age -->
            <flux:input wire:model="age" label="Edad" type="number" name="age" required min="15" max="100" />
            
            <!-- Gender -->
            <div>
                <label class="block text-sm font-medium text-zinc-700 dark:text-zinc-300">Género</label>
                <div class="mt-1 space-y-2">
                    <label class="inline-flex items-center">
                        <input type="radio" wire:model="gender" value="male" class="form-radio">
                        <span class="ml-2">Masculino</span>
                    </label>
                    <label class="inline-flex items-center ml-4">
                        <input type="radio" wire:model="gender" value="female" class="form-radio">
                        <span class="ml-2">Femenino</span>
                    </label>
                </div>
            </div>
            
            <!-- Place of Birth -->
            <flux:input wire:model="place_of_birth" label="Lugar de Nacimiento" type="text" name="place_of_birth" required maxlength="100" />
            
            <!-- Birthdate -->
            <flux:input wire:model="birthdate" label="Fecha de Nacimiento" type="date" name="birthdate" required />
            
            <!-- Address -->
            <flux:input wire:model="address" label="Dirección" type="text" name="address" required maxlength="255" />
            
            <!-- Phone -->
            <flux:input wire:model="phone" label="Teléfono" type="tel" name="phone" required maxlength="20" />
            
            <!-- Academic Year (solo visible para estudiantes) -->
            @if($showAcademicFields)
                <div>
                    <label class="block text-sm font-medium text-zinc-700 dark:text-zinc-300">Año Académico</label>
                    <select wire:model="academic_year" name="academic_year" required
                        class="mt-1 block w-full rounded-md border-zinc-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-zinc-600 dark:bg-zinc-700 dark:text-zinc-300">
                        <option value="1er Año">1er Año</option>
                        <option value="2do Año">2do Año</option>
                        <option value="3er Año">3er Año</option>
                        <option value="4to Año">4to Año</option>
                        <option value="5to Año">5to Año</option>
                    </select>
                </div>
                
                <!-- Academic Section (solo visible para estudiantes) -->
                <flux:input wire:model="academic_section" label="Sección Académica" type="number" name="academic_section" required min="1" />
            @endif
            
            <!-- Email -->
            <div>
                <flux:input readonly wire:model="email" :label="__('Email')" type="email" name="email" required autocomplete="email" />

                @if (auth()->user() instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && !auth()->user()->hasVerifiedEmail())
                    <div>
                        <flux:text class="mt-4">
                            {{ __('Your email address is unverified.') }}

                            <flux:link class="text-sm cursor-pointer" wire:click.prevent="resendVerificationNotification">
                                {{ __('Click here to re-send the verification email.') }}
                            </flux:link>
                        </flux:text>

                        @if (session('status') === 'verification-link-sent')
                            <flux:text class="mt-2 font-medium !dark:text-green-400 !text-green-600">
                                {{ __('A new verification link has been sent to your email address.') }}
                            </flux:text>
                        @endif
                    </div>
                @endif
            </div>

            <div class="flex items-center gap-4">
                <div class="flex items-center justify-end">
                    <flux:button variant="primary" type="submit" class="w-full">{{ __('Save') }}</flux:button>
                </div>

                <x-action-message class="me-3" on="profile-updated">
                    {{ __('Saved.') }}
                </x-action-message>
            </div>
        </form>

      {{--   <livewire:settings.delete-user-form /> --}}
    </x-settings.layout>
</section>