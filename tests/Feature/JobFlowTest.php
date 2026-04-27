<?php

use App\Models\Job;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

function jobEstimatePayload(array $overrides = []): array
{
    return array_merge([
        'name' => 'Renovasi kamar mandi',
        'quote_price' => 2500000,
        'tax_percent' => 11,
        'estimated_labor_hours' => 10,
        'estimated_materials' => 500000,
        'estimated_distance_km' => 20,
        'use_default_overhead' => true,
        'custom_overhead_amount' => 0,
        'assistant_required' => true,
        'assistant_method' => 'daily',
        'assistant_estimated_days' => 2,
        'assistant_estimated_hours' => 0,
    ], $overrides);
}

function jobActualPayload(array $overrides = []): array
{
    return array_merge([
        'actual_labor_hours' => 12,
        'actual_materials' => 600000,
        'actual_distance_km' => 30,
        'actual_overhead_cost' => 200000,
        'assistant_actual_days' => 3,
        'assistant_actual_hours' => 0,
    ], $overrides);
}

function configureJobSettings(User $user): void
{
    $user->setting()->update([
        'target_hourly_rate' => 100000,
        'vehicle_cost_per_km' => 3000,
        'monthly_overhead' => 3000000,
        'jobs_per_month' => 20,
        'assistant_daily_rate' => 150000,
        'assistant_hourly_rate' => 25000,
    ]);
}

test('user can create a job and calculated fields are stored', function () {
    $user = User::factory()->create();
    configureJobSettings($user);

    $response = $this->actingAs($user)->post(route('jobs.store'), jobEstimatePayload());

    $job = Job::query()->latest('id')->first();

    $response
        ->assertRedirect(route('jobs.show', $job))
        ->assertSessionHas('status', 'Pekerjaan berhasil disimpan.');

    $this->assertNotNull($job);
    $this->assertModelExists($job);
    $this->assertSame($user->id, $job->user_id);
    $this->assertSame('estimated', $job->status);
    $this->assertSame(490000.0, (float) $job->estimated_profit);
    $this->assertSame(19.6, (float) $job->estimated_margin_percent);
    $this->assertSame(2775000.0, (float) $job->total_invoice_amount);
    $this->assertSame(300000.0, (float) $job->estimated_assistant_cost);
});

test('user can edit an estimated job and recalculate estimate', function () {
    $user = User::factory()->create();
    configureJobSettings($user);

    $job = Job::factory()->for($user)->create([
        'name' => 'Renovasi kamar mandi',
        'status' => 'estimated',
        'assistant_required' => true,
        'assistant_method' => 'daily',
        'assistant_daily_rate_used' => 150000,
        'estimated_assistant_cost' => 300000,
        'estimated_profit' => 490000,
        'estimated_margin_percent' => 19.6,
        'estimated_hourly_return' => 49000,
        'assistant_estimated_days' => 2,
    ]);

    $response = $this->actingAs($user)->put(route('jobs.update', $job), jobEstimatePayload([
        'quote_price' => 3000000,
        'assistant_estimated_days' => 3,
    ]));

    $job->refresh();

    $response
        ->assertRedirect(route('jobs.show', $job))
        ->assertSessionHas('status', 'Estimasi pekerjaan berhasil diperbarui.');

    $this->assertSame('estimated', $job->status);
    $this->assertSame(840000.0, (float) $job->estimated_profit);
    $this->assertSame(28.0, (float) $job->estimated_margin_percent);
    $this->assertSame(84000.0, (float) $job->estimated_hourly_return);
});

test('user can close a job and completed_at is stored', function () {
    $user = User::factory()->create();
    configureJobSettings($user);

    $job = Job::factory()->for($user)->create([
        'name' => 'Renovasi kamar mandi',
        'status' => 'estimated',
        'assistant_required' => true,
        'assistant_method' => 'daily',
        'assistant_daily_rate_used' => 150000,
        'estimated_assistant_cost' => 300000,
        'estimated_profit' => 490000,
        'estimated_margin_percent' => 19.6,
        'estimated_hourly_return' => 49000,
        'assistant_estimated_days' => 2,
    ]);

    $response = $this->actingAs($user)->post(route('jobs.close', $job), jobActualPayload());

    $job->refresh();

    $response
        ->assertRedirect(route('jobs.show', $job))
        ->assertSessionHas('status', 'Pekerjaan berhasil ditutup.');

    $this->assertSame('completed', $job->status);
    $this->assertNotNull($job->completed_at);
    $this->assertSame(-40000.0, (float) $job->actual_profit);
    $this->assertSame(2540000.0, (float) $job->actual_total_cost);
});

test('user can edit actuals on a completed job', function () {
    $user = User::factory()->create();
    configureJobSettings($user);

    $job = Job::factory()->for($user)->create([
        'name' => 'Renovasi kamar mandi',
        'status' => 'completed',
        'assistant_required' => true,
        'assistant_method' => 'daily',
        'assistant_daily_rate_used' => 150000,
        'estimated_assistant_cost' => 300000,
        'estimated_profit' => 490000,
        'estimated_margin_percent' => 19.6,
        'estimated_hourly_return' => 49000,
        'assistant_estimated_days' => 2,
        'completed_at' => now(),
        'actual_labor_hours' => 12,
        'actual_materials' => 600000,
        'actual_distance_km' => 30,
        'actual_overhead_cost' => 200000,
        'assistant_actual_days' => 3,
        'actual_labor_cost' => 1200000,
        'actual_vehicle_cost' => 90000,
        'actual_assistant_cost' => 450000,
        'actual_total_cost' => 2540000,
        'actual_profit' => 460000,
        'actual_margin_percent' => 18.4,
        'actual_hourly_rate' => 38333.33,
    ]);

    $response = $this->actingAs($user)->put(route('jobs.actuals.update', $job), jobActualPayload([
        'actual_labor_hours' => 11,
        'actual_materials' => 650000,
        'actual_distance_km' => 25,
        'actual_overhead_cost' => null,
        'assistant_actual_days' => 4,
    ]));

    $job->refresh();

    $response
        ->assertRedirect(route('jobs.show', $job))
        ->assertSessionHas('status', 'Data aktual berhasil diperbarui.');

    $this->assertSame('completed', $job->status);
    $this->assertSame(-75000.0, (float) $job->actual_profit);
    $this->assertSame(2575000.0, (float) $job->actual_total_cost);
});

test('user can edit estimate on a completed job and keep it completed', function () {
    $user = User::factory()->create();
    configureJobSettings($user);

    $job = Job::factory()->for($user)->create([
        'name' => 'Renovasi kamar mandi',
        'status' => 'completed',
        'assistant_required' => true,
        'assistant_method' => 'daily',
        'assistant_daily_rate_used' => 150000,
        'estimated_assistant_cost' => 300000,
        'estimated_profit' => 490000,
        'estimated_margin_percent' => 19.6,
        'estimated_hourly_return' => 49000,
        'assistant_estimated_days' => 2,
        'completed_at' => now(),
        'actual_labor_hours' => 12,
        'actual_materials' => 600000,
        'actual_distance_km' => 30,
        'actual_overhead_cost' => 200000,
        'assistant_actual_days' => 3,
        'actual_labor_cost' => 1200000,
        'actual_vehicle_cost' => 90000,
        'actual_assistant_cost' => 450000,
        'actual_total_cost' => 2540000,
        'actual_profit' => 460000,
        'actual_margin_percent' => 18.4,
        'actual_hourly_rate' => 38333.33,
    ]);

    $response = $this->actingAs($user)->put(route('jobs.update', $job), jobEstimatePayload([
        'quote_price' => 3000000,
        'assistant_estimated_days' => 3,
    ]));

    $job->refresh();

    $response
        ->assertRedirect(route('jobs.show', $job))
        ->assertSessionHas('status', 'Estimasi pekerjaan berhasil diperbarui.');

    $this->assertSame('completed', $job->status);
    $this->assertNotNull($job->completed_at);
    $this->assertSame(840000.0, (float) $job->estimated_profit);
    $this->assertSame(28.0, (float) $job->estimated_margin_percent);
});

test('user cannot access another users job', function () {
    $owner = User::factory()->create();
    configureJobSettings($owner);

    $intruder = User::factory()->create();
    configureJobSettings($intruder);

    $job = Job::factory()->for($owner)->create();

    $this->actingAs($intruder)->get(route('jobs.show', $job))->assertForbidden();
    $this->actingAs($intruder)->put(route('jobs.update', $job), jobEstimatePayload())->assertForbidden();
    $this->actingAs($intruder)->post(route('jobs.close', $job), jobActualPayload())->assertForbidden();
    $this->actingAs($intruder)->delete(route('jobs.destroy', $job))->assertForbidden();
});

test('soft deleted jobs do not appear in the default list', function () {
    $user = User::factory()->create();
    configureJobSettings($user);

    $job = Job::factory()->for($user)->create([
        'name' => 'Job Rahasia',
    ]);

    $this->actingAs($user)
        ->delete(route('jobs.destroy', $job))
        ->assertRedirect(route('jobs.index'))
        ->assertSessionHas('status', 'Pekerjaan berhasil dihapus.');

    $this->assertSoftDeleted($job);

    $this->actingAs($user)
        ->get(route('jobs.index'))
        ->assertOk()
        ->assertDontSee('Job Rahasia');
});
