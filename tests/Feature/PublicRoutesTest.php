<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('guest can open the public calculator page', function () {
    $this->get(route('calculator.index'))
        ->assertOk()
        ->assertSee('Hitung profit pekerjaan tanpa login');
});

test('guest is redirected from protected routes', function () {
    $this->get(route('dashboard'))->assertRedirect(route('login'));
    $this->get(route('jobs.index'))->assertRedirect(route('login'));
    $this->get(route('settings.edit'))->assertRedirect(route('login'));
});

test('authenticated user can open protected foundation pages', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->get(route('dashboard'))
        ->assertOk();

    $this->actingAs($user)
        ->get(route('jobs.index'))
        ->assertOk();

    $this->actingAs($user)
        ->get(route('jobs.create'))
        ->assertOk();

    $this->actingAs($user)
        ->get(route('settings.edit'))
        ->assertOk();
});
