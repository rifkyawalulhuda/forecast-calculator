<?php

use App\Models\User;
use App\Models\UserSetting;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('new user automatically receives default settings', function () {
    $user = User::factory()->create();

    $settings = $user->setting()->first();

    expect($settings)->not->toBeNull();
    expect($settings?->currency_code)->toBe('IDR');
    expect($settings?->tax_country_code)->toBe('ID');
    expect($settings?->tax_label)->toBe('PPN');
    expect((float) $settings?->default_tax_percent)->toBe(11.0);
    expect((int) $settings?->jobs_per_month)->toBe(1);
});

test('authenticated user can update settings', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->post(route('settings.update'), [
        'currency_code' => 'USD',
        'tax_country_code' => 'ID',
        'tax_label' => 'PPN',
        'default_tax_percent' => 11,
        'tax_technical_rate' => 12,
        'tax_dpp_multiplier' => 0.9166667,
        'use_country_default_tax' => true,
        'target_hourly_rate' => 150000,
        'vehicle_cost_per_km' => 3500,
        'monthly_overhead' => 3000000,
        'jobs_per_month' => 6,
        'assistant_daily_rate' => 200000,
        'assistant_hourly_rate' => 25000,
    ]);

    $response->assertRedirect(route('settings.edit'));
    $response->assertSessionHas('status', 'Pengaturan berhasil disimpan.');

    $this->assertDatabaseHas((new UserSetting())->getTable(), [
        'user_id' => $user->id,
        'currency_code' => 'USD',
        'tax_label' => 'PPN',
        'jobs_per_month' => 6,
    ]);
});

test('jobs per month must be at least one', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->post(route('settings.update'), [
            'currency_code' => 'IDR',
            'tax_country_code' => 'ID',
            'tax_label' => 'PPN',
            'default_tax_percent' => 11,
            'tax_technical_rate' => null,
            'tax_dpp_multiplier' => null,
            'use_country_default_tax' => true,
            'target_hourly_rate' => 0,
            'vehicle_cost_per_km' => 0,
            'monthly_overhead' => 0,
            'jobs_per_month' => 0,
            'assistant_daily_rate' => null,
            'assistant_hourly_rate' => null,
        ])
        ->assertSessionHasErrors(['jobs_per_month']);
});

test('updating one user settings does not touch another user', function () {
    $firstUser = User::factory()->create();
    $secondUser = User::factory()->create();

    $this->actingAs($firstUser)->post(route('settings.update'), [
        'currency_code' => 'EUR',
        'tax_country_code' => 'ID',
        'tax_label' => 'PPN',
        'default_tax_percent' => 11,
        'tax_technical_rate' => null,
        'tax_dpp_multiplier' => null,
        'use_country_default_tax' => true,
        'target_hourly_rate' => 1000,
        'vehicle_cost_per_km' => 100,
        'monthly_overhead' => 5000,
        'jobs_per_month' => 2,
        'assistant_daily_rate' => null,
        'assistant_hourly_rate' => null,
    ]);

    expect($secondUser->setting()->first()?->currency_code)->toBe('IDR');
    expect($secondUser->setting()->first()?->jobs_per_month)->toBe(1);
});
