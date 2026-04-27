<?php

use App\Models\Job;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;

uses(RefreshDatabase::class);

function publicCalculatorPayload(array $overrides = []): array
{
    return array_merge([
        'name' => 'Renovasi kamar mandi',
        'quote_price' => 2500000,
        'tax_percent' => 11,
        'estimated_labor_hours' => 10,
        'estimated_materials' => 500000,
        'estimated_distance_km' => 20,
        'vehicle_cost_per_km' => 3000,
        'target_hourly_rate' => 100000,
        'overhead_amount' => 150000,
        'assistant_required' => false,
        'assistant_method' => 'daily',
        'assistant_rate' => 0,
        'assistant_estimated_days' => 0,
        'assistant_estimated_hours' => 0,
    ], $overrides);
}

test('guest can calculate a public estimate without saving it', function () {
    $response = $this->postJson(route('calculator.calculate'), publicCalculatorPayload());

    $response
        ->assertOk()
        ->assertJsonPath('result.estimated_labor_cost', 1000000)
        ->assertJsonPath('result.estimated_vehicle_cost', 60000)
        ->assertJsonPath('result.estimated_overhead_cost', 150000)
        ->assertJsonPath('result.estimated_assistant_cost', 0)
        ->assertJsonPath('result.estimated_total_cost', 1710000)
        ->assertJsonPath('result.estimated_profit', 790000)
        ->assertJsonPath('result.estimated_margin_percent', 31.6)
        ->assertJsonPath('result.estimated_hourly_return', 79000)
        ->assertJsonPath('result.tax_amount', 275000)
        ->assertJsonPath('result.total_invoice_amount', 2775000)
        ->assertJsonPath('status.label', 'Di bawah target');

    $this->assertDatabaseCount('jobs', 0);
});

test('guest can store a calculation payload for login and register flow', function () {
    $response = $this->postJson(route('calculator.store-guest-payload'), publicCalculatorPayload([
        'destination' => 'register',
    ]));

    $response
        ->assertOk()
        ->assertJsonPath('redirect_url', route('register', ['guest_save' => 1]));

    $guestPayload = session()->get('guest_calculation_payload');

    $this->assertIsArray($guestPayload);
    $this->assertSame('Renovasi kamar mandi', $guestPayload['input']['name']);
    $this->assertSame(790000.0, (float) $guestPayload['result']['estimated_profit']);
    $this->assertSame('Di bawah target', $guestPayload['status']['label']);
});

test('guest payload can be saved as a job after register', function () {
    $this->postJson(route('calculator.store-guest-payload'), publicCalculatorPayload([
        'destination' => 'register',
    ]));

    $response = $this->post(route('register.store', ['guest_save' => 1]), [
        'name' => 'Rina',
        'email' => 'rina@example.com',
        'password' => 'password',
        'password_confirmation' => 'password',
    ]);

    $job = Job::query()->latest('id')->first();

    $response
        ->assertRedirect(route('jobs.show', $job))
        ->assertSessionHas('status', 'Kalkulasi tamu berhasil disimpan sebagai pekerjaan.');

    $this->assertAuthenticated();
    $this->assertNotNull($job);
    $this->assertSame('Renovasi kamar mandi', $job->name);
    $this->assertSame('estimated', $job->status);
    $this->assertSame(790000.0, (float) $job->estimated_profit);
    $this->assertSame(2775000.0, (float) $job->total_invoice_amount);
    $this->assertFalse(session()->has('guest_calculation_payload'));
});

test('guest payload can be saved as a job after login', function () {
    $user = User::factory()->create([
        'email' => 'sinta@example.com',
        'password' => Hash::make('password'),
    ]);

    $this->postJson(route('calculator.store-guest-payload'), publicCalculatorPayload([
        'destination' => 'login',
    ]));

    $response = $this->post(route('login.attempt', ['guest_save' => 1]), [
        'email' => $user->email,
        'password' => 'password',
    ]);

    $job = Job::query()->latest('id')->first();

    $response
        ->assertRedirect(route('jobs.show', $job))
        ->assertSessionHas('status', 'Kalkulasi tamu berhasil disimpan sebagai pekerjaan.');

    $this->assertAuthenticatedAs($user);
    $this->assertNotNull($job);
    $this->assertSame('Renovasi kamar mandi', $job->name);
    $this->assertSame('estimated', $job->status);
    $this->assertSame(790000.0, (float) $job->estimated_profit);
});

test('expired guest payload shows a clear message after auth', function () {
    $user = User::factory()->create([
        'email' => 'dina@example.com',
        'password' => Hash::make('password'),
    ]);

    $response = $this->post(route('login.attempt', ['guest_save' => 1]), [
        'email' => $user->email,
        'password' => 'password',
    ]);

    $response
        ->assertRedirect(route('calculator.index'))
        ->assertSessionHas('status', 'Data kalkulasi sebelumnya sudah kedaluwarsa. Silakan hitung ulang.');

    $this->assertAuthenticatedAs($user);
    $this->assertDatabaseCount('jobs', 0);
});
