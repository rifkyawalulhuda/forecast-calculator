<?php

use App\Models\Job;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('authenticated user can open job management screens', function () {
    $user = User::factory()->create();
    $job = Job::factory()->for($user)->create();

    $this->actingAs($user)
        ->get(route('jobs.edit', $job))
        ->assertOk()
        ->assertSee('Perbarui estimasi pekerjaan');

    $this->actingAs($user)
        ->get(route('jobs.close.form', $job))
        ->assertOk()
        ->assertSee('Masukkan hasil aktual lalu tutup pekerjaan');

    $this->actingAs($user)
        ->get(route('jobs.actuals.edit', $job))
        ->assertOk()
        ->assertSee('Perbarui data aktual job');
});

test('guest is redirected from job management screens', function () {
    $user = User::factory()->create();
    $job = Job::factory()->for($user)->create();

    $this->get(route('jobs.edit', $job))->assertRedirect(route('login'));
    $this->get(route('jobs.close.form', $job))->assertRedirect(route('login'));
    $this->get(route('jobs.actuals.edit', $job))->assertRedirect(route('login'));
});
