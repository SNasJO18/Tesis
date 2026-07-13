<?php

use Livewire\Volt\Volt;
use Spatie\Permission\Models\Role;

uses(\Illuminate\Foundation\Testing\RefreshDatabase::class);

beforeEach(function () {
    Role::firstOrCreate(['name' => 'estudiante', 'guard_name' => 'web']);
});

test('registration screen can be rendered', function () {
    $response = $this->get('/register');

    $response->assertStatus(200);
});

test('new users can register', function () {
    $response = Volt::test('auth.register')
        ->set('name', 'Test')
        ->set('last_name', 'User')
        ->set('dni', '12345678')
        ->set('age', 20)
        ->set('gender', 'male')
        ->set('place_of_birth', 'La Paz')
        ->set('birthdate', '2004-01-15')
        ->set('address', 'Av. 6 de Agosto 123')
        ->set('phone', '76543210')
        ->set('email', 'test@example.com')
        ->set('password', 'password')
        ->set('password_confirmation', 'password')
        ->call('register');

    $response
        ->assertHasNoErrors()
        ->assertRedirect(route('dashboard', absolute: false));

    $this->assertAuthenticated();
});