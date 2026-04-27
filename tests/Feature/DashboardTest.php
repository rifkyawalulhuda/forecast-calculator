<?php

use App\Models\Job;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

function createDashboardJobs(User $user): void
{
    Job::factory()->for($user)->create([
        'name' => 'Renovasi atap',
        'status' => 'estimated',
        'estimated_profit' => 500000,
        'actual_profit' => null,
        'actual_hourly_rate' => null,
    ]);

    Job::factory()->for($user)->create([
        'name' => 'Servis pompa',
        'status' => 'completed',
        'estimated_profit' => 900000,
        'actual_profit' => 800000,
        'actual_hourly_rate' => 70000,
        'completed_at' => now(),
    ]);

    Job::factory()->for($user)->create([
        'name' => 'Pasang kanopi',
        'status' => 'completed',
        'estimated_profit' => 200000,
        'actual_profit' => 100000,
        'actual_hourly_rate' => 50000,
        'completed_at' => now(),
    ]);
}

test('dashboard shows kpis and job cards for active jobs only', function () {
    $user = User::factory()->create();
    createDashboardJobs($user);

    $deleted = Job::factory()->for($user)->create([
        'name' => 'Pekerjaan dihapus',
        'status' => 'completed',
        'estimated_profit' => 999999,
        'actual_profit' => 999999,
        'actual_hourly_rate' => 99999,
        'completed_at' => now(),
    ]);
    $deleted->delete();

    $this->actingAs($user)
        ->get(route('dashboard'))
        ->assertOk()
        ->assertSee('Total jobs')
        ->assertSee('3')
        ->assertSee('Jobs estimasi')
        ->assertSee('1')
        ->assertSee('Jobs selesai')
        ->assertSee('2')
        ->assertSee('Rp 900.000')
        ->assertSee('Rp 450.000')
        ->assertSee('Rp 60.000')
        ->assertSee('Rp 1.600.000')
        ->assertSee('Renovasi atap')
        ->assertSee('Servis pompa')
        ->assertSee('Pasang kanopi')
        ->assertDontSee('Pekerjaan dihapus');
});

test('dashboard search and filter can be used together', function () {
    $user = User::factory()->create();
    createDashboardJobs($user);

    $this->actingAs($user)
        ->get(route('dashboard', ['search' => 'Servis', 'status' => 'completed']))
        ->assertOk()
        ->assertSee('Servis pompa')
        ->assertDontSee('Renovasi atap')
        ->assertDontSee('Pasang kanopi');
});

test('jobs list uses the same filter behavior as dashboard', function () {
    $user = User::factory()->create();
    createDashboardJobs($user);

    $this->actingAs($user)
        ->get(route('jobs.index', ['search' => 'Pasang', 'status' => 'completed']))
        ->assertOk()
        ->assertSee('Pasang kanopi')
        ->assertDontSee('Renovasi atap')
        ->assertDontSee('Servis pompa');
});

test('dashboard shows an empty state when the user has no jobs', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->get(route('dashboard'))
        ->assertOk()
        ->assertSee('Belum ada pekerjaan. Buat pekerjaan pertama Anda.');
});

test('dashboard shows a no-results state when search does not match anything', function () {
    $user = User::factory()->create();
    createDashboardJobs($user);

    $this->actingAs($user)
        ->get(route('dashboard', ['search' => 'Tidak Ada']))
        ->assertOk()
        ->assertSee('Tidak ada pekerjaan yang cocok dengan pencarian Anda.');
});
