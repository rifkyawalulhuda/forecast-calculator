<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;

uses(RefreshDatabase::class);

test('guest can register and reach the dashboard', function () {
    $response = $this->post(route('register.store'), [
        'name' => 'Budi',
        'email' => 'budi@example.com',
        'password' => 'password',
        'password_confirmation' => 'password',
    ]);

    $response->assertRedirect(route('dashboard'));
    $this->assertAuthenticated();
});

test('registered user can login and logout', function () {
    $user = User::factory()->create([
        'email' => 'siti@example.com',
        'password' => Hash::make('password'),
    ]);

    $this->post(route('login.attempt'), [
        'email' => $user->email,
        'password' => 'password',
    ])->assertRedirect(route('dashboard'));

    $this->assertAuthenticatedAs($user);

    $this->post(route('logout'))
        ->assertRedirect(route('calculator.index'));

    $this->assertGuest();
});
