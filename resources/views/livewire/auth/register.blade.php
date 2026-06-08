<?php

use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;
use Illuminate\Validation\Rules\Password;
use Spatie\Permission\Models\Role;

new #[Layout('components.layouts.auth')] class extends Component {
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
    public string $password = '';
    public string $password_confirmation = '';
    public string $selectedRole = 'estudiante';

    /**
     * Handle an incoming registration request.
     */
    public function register(): void
    {
        $validated = $this->validate([
            'name' => ['required', 'string', 'max:255'],
            'last_name' => 'required|string|max:100',
            'dni' => ['required', 'string', 'min:7', 'max:8', 'unique:' . User::class],
            'age' => 'required|integer|min:1',
            'gender' => 'required|in:male,female',
            'place_of_birth' => 'required|string|max:100',
            'birthdate' => 'required|date',
            'address' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'academic_year' => 'required|in:1er Año,2do Año,3er Año,4to Año,5to Año',
            'academic_section' => 'required|integer|min:1',
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:' . User::class],
            'password' => ['required', 'string', 'confirmed', Rules\Password::defaults()],
        ]);

        $validated['password'] = Hash::make($validated['password']);

        event(new Registered(($user = User::create($validated))));

        $user->assignRole($this->selectedRole);

        Auth::login($user);
        
        $this->redirect(route('dashboard', absolute: false), navigate: true);
    }
}; ?>

<div class="flex flex-col gap-6">
    <x-auth-header title="Crear una cuenta" description="Ingresa tus datos para crear tu cuenta" />

    <!-- Session Status -->
    <x-auth-session-status class="text-center" :status="session('status')" />

    <form wire:submit="register" class="flex flex-col gap-6">
        <!-- Nombre -->
        <flux:input
            wire:model="name"
            id="name"
            label="Nombres"
            type="text"
            name="name"
            required
            autofocus
            autocomplete="off"
            placeholder="Nombres"
             maxlength="100"
        />

        <!-- Apellido -->
        <flux:input
            wire:model="last_name"
            id="last_name"
            label="Apellidos"
            type="text"
            name="last_name"
            required
            autocomplete="off"
            placeholder="Apellidos"
            maxlength="100"
        />

        <!-- DNI -->
        <flux:input
            wire:model="dni"
            id="dni"
            label="Cédula de Identidad"
            type="text"
            name="dni"
            required
            autocomplete="off"
            placeholder="Número de Cédula de Identidad"
            minlength="7"
            maxlength="8"
        />

        <!-- Edad -->
        <flux:input
            wire:model="age"
            id="age"
            label="Edad"
            type="number"
            name="age"
            required
            min="15"
            max="100"
            placeholder="Edad"
        />

        <!-- Género -->
        <div>
            <label class="block text-sm font-medium text-zinc-700 dark:text-zinc-300">Género</label>
            <div class="mt-1 space-y-2">
                <label class="inline-flex items-center">
                    <input type="radio" wire:model="gender" value="male" class="form-radio" checked>
                    <span class="ml-2">Masculino</span>
                </label>
                <label class="inline-flex items-center ml-4">
                    <input type="radio" wire:model="gender" value="female" class="form-radio">
                    <span class="ml-2">Femenino</span>
                </label>
            </div>
        </div>

        <!-- Lugar de Nacimiento -->
        <flux:input
            wire:model="place_of_birth"
            id="place_of_birth"
            label="Lugar de Nacimiento"
            type="text"
            name="place_of_birth"
            required
            placeholder="Ciudad/País de nacimiento"
            maxlength="100"
        />

        <!-- Fecha de Nacimiento -->
        <flux:input
            wire:model="birthdate"
            id="birthdate"
            label="Fecha de Nacimiento"
            type="date"
            name="birthdate"
            required
        />

        <!-- Dirección -->
        <flux:input
            wire:model="address"
            id="address"
            label="Dirección"
            type="text"
            name="address"
            required
            placeholder="Dirección completa"
            maxlength="255"
        />

        <!-- Teléfono -->
        <flux:input
            wire:model="phone"
            id="phone"
            label="Teléfono"
            type="tel"
            name="phone"
            required
            placeholder="Número de teléfono"
            maxlength="20"
        />

        <!-- Año Académico -->
        <div>
            <label class="block text-sm font-medium text-zinc-700 dark:text-zinc-300">Año Académico</label>
            <select wire:model="academic_year" id="academic_year" name="academic_year" required
                class="mt-1 block w-full rounded-md border-zinc-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-zinc-600 dark:bg-zinc-700 dark:text-zinc-300">
                <option value="1er Año">1er Año</option>
                <option value="2do Año">2do Año</option>
                <option value="3er Año">3er Año</option>
                <option value="4to Año">4to Año</option>
                <option value="5to Año">5to Año</option>
            </select>
        </div>

        <!-- Sección Académica -->
        <flux:input
            wire:model="academic_section"
            id="academic_section"
            label="Sección Académica"
            type="number"
            name="academic_section"
            required
            min="1"
            placeholder="Número de sección"
        />

        <!-- Correo Electrónico -->
        <flux:input
            wire:model="email"
            id="email"
            label="Correo Electrónico"
            type="email"
            name="email"
            required
            autocomplete="email"
            placeholder="correo@ejemplo.com"
        />

        <!-- Contraseña -->
        <flux:input
            wire:model="password"
            id="password"
            label="Contraseña"
            type="password"
            name="password"
            required
            autocomplete="new-password"
            placeholder="Contraseña"
        />

        <!-- Confirmar Contraseña -->
        <flux:input
            wire:model="password_confirmation"
            id="password_confirmation"
            label="Confirmar Contraseña"
            type="password"
            name="password_confirmation"
            required
            autocomplete="new-password"
            placeholder="Repite tu contraseña"
        />

        <input type="hidden" wire:model="selectedRole" value="estudiante">

        <div class="flex items-center justify-end">
            <flux:button type="submit" variant="primary" class="w-full">
                Crear cuenta
            </flux:button>
        </div>
    </form>

    <div class="space-x-1 text-center text-sm text-zinc-600 dark:text-zinc-400">
        ¿Ya tienes una cuenta?
        <flux:link :href="route('login')" wire:navigate>Iniciar sesión</flux:link>
    </div>
</div>