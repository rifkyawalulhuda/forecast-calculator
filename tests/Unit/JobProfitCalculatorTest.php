<?php

use App\Models\Job;
use App\Models\UserSetting;
use App\Services\JobProfitCalculator;

function calculator_settings(array $overrides = []): UserSetting
{
    return new UserSetting(array_merge(UserSetting::defaults(), $overrides));
}

function calculator_job(array $overrides = []): Job
{
    return new Job($overrides);
}

test('estimate calculation matches the prd scenario', function () {
    $service = new JobProfitCalculator();
    $settings = calculator_settings([
        'target_hourly_rate' => 100000,
        'vehicle_cost_per_km' => 3000,
        'monthly_overhead' => 3000000,
        'jobs_per_month' => 20,
        'default_tax_percent' => 11,
    ]);

    $result = $service->calculateEstimate([
        'quote_price' => 2500000,
        'estimated_labor_hours' => 10,
        'estimated_materials' => 500000,
        'estimated_distance_km' => 20,
        'assistant_required' => false,
        'use_default_overhead' => true,
    ], $settings);

    expect($result['tax_amount'])->toBe(275000.0);
    expect($result['total_invoice_amount'])->toBe(2775000.0);
    expect($result['estimated_labor_cost'])->toBe(1000000.0);
    expect($result['estimated_vehicle_cost'])->toBe(60000.0);
    expect($result['estimated_overhead_cost'])->toBe(150000.0);
    expect($result['estimated_assistant_cost'])->toBe(0.0);
    expect($result['estimated_total_cost'])->toBe(1710000.0);
    expect($result['estimated_profit'])->toBe(790000.0);
    expect($result['estimated_margin_percent'])->toBe(31.6);
    expect($result['estimated_hourly_return'])->toBe(79000.0);
});

test('estimate calculation supports assistant daily mode', function () {
    $service = new JobProfitCalculator();

    $result = $service->calculateEstimate([
        'quote_price' => 1000000,
        'tax_percent' => 0,
        'estimated_labor_hours' => 0,
        'estimated_materials' => 0,
        'estimated_distance_km' => 0,
        'assistant_required' => true,
        'assistant_method' => 'daily',
        'assistant_daily_rate' => 150000,
        'assistant_estimated_days' => 2,
        'use_default_overhead' => false,
        'custom_overhead_amount' => 0,
        'target_hourly_rate' => 0,
        'vehicle_cost_per_km' => 0,
    ]);

    expect($result['estimated_assistant_cost'])->toBe(300000.0);
    expect($result['assistant_daily_rate_used'])->toBe(150000.0);
    expect($result['assistant_method'])->toBe('daily');
    expect($result['estimated_total_cost'])->toBe(300000.0);
    expect($result['estimated_profit'])->toBe(700000.0);
});

test('estimate calculation supports assistant hourly mode', function () {
    $service = new JobProfitCalculator();

    $result = $service->calculateEstimate([
        'quote_price' => 1000000,
        'tax_percent' => 0,
        'estimated_labor_hours' => 0,
        'estimated_materials' => 0,
        'estimated_distance_km' => 0,
        'assistant_required' => true,
        'assistant_method' => 'hourly',
        'assistant_hourly_rate' => 25000,
        'assistant_estimated_hours' => 8,
        'use_default_overhead' => false,
        'custom_overhead_amount' => 0,
        'target_hourly_rate' => 0,
        'vehicle_cost_per_km' => 0,
    ]);

    expect($result['estimated_assistant_cost'])->toBe(200000.0);
    expect($result['assistant_hourly_rate_used'])->toBe(25000.0);
    expect($result['assistant_method'])->toBe('hourly');
    expect($result['estimated_total_cost'])->toBe(200000.0);
    expect($result['estimated_profit'])->toBe(800000.0);
});

test('estimate calculation respects overhead override', function () {
    $service = new JobProfitCalculator();
    $settings = calculator_settings([
        'monthly_overhead' => 3000000,
        'jobs_per_month' => 20,
    ]);

    $result = $service->calculateEstimate([
        'quote_price' => 1000000,
        'tax_percent' => 0,
        'estimated_labor_hours' => 0,
        'estimated_materials' => 0,
        'estimated_distance_km' => 0,
        'assistant_required' => false,
        'use_default_overhead' => false,
        'custom_overhead_amount' => 250000,
        'target_hourly_rate' => 0,
        'vehicle_cost_per_km' => 0,
    ], $settings);

    expect($result['estimated_overhead_cost'])->toBe(250000.0);
    expect($result['estimated_total_cost'])->toBe(250000.0);
    expect($result['estimated_profit'])->toBe(750000.0);
});

test('actual calculation uses job stored rates and falls back to estimated overhead', function () {
    $service = new JobProfitCalculator();
    $job = calculator_job([
        'quote_price' => 2500000,
        'tax_percent' => 11,
        'tax_amount' => 275000,
        'total_invoice_amount' => 2775000,
        'target_hourly_rate_used' => 100000,
        'vehicle_cost_per_km_used' => 3000,
        'estimated_overhead_cost' => 150000,
        'assistant_required' => false,
    ]);

    $result = $service->calculateActual($job, [
        'actual_labor_hours' => 8,
        'actual_materials' => 450000,
        'actual_distance_km' => 15,
        'actual_overhead_cost' => null,
    ]);

    expect($result['tax_amount'])->toBe(275000.0);
    expect($result['total_invoice_amount'])->toBe(2775000.0);
    expect($result['actual_labor_cost'])->toBe(800000.0);
    expect($result['actual_vehicle_cost'])->toBe(45000.0);
    expect($result['actual_overhead_cost'])->toBe(150000.0);
    expect($result['actual_assistant_cost'])->toBe(0.0);
    expect($result['actual_total_cost'])->toBe(1445000.0);
    expect($result['actual_profit'])->toBe(1055000.0);
    expect($result['actual_margin_percent'])->toBe(42.2);
    expect($result['actual_hourly_rate'])->toBe(131875.0);
});

test('zero labor hours does not divide by zero', function () {
    $service = new JobProfitCalculator();

    $result = $service->calculateEstimate([
        'quote_price' => 1000000,
        'tax_percent' => 11,
        'estimated_labor_hours' => 0,
        'estimated_materials' => 100000,
        'estimated_distance_km' => 10,
        'assistant_required' => false,
        'use_default_overhead' => false,
        'custom_overhead_amount' => 0,
        'target_hourly_rate' => 100000,
        'vehicle_cost_per_km' => 3000,
    ]);

    expect($result['estimated_labor_cost'])->toBe(0.0);
    expect($result['estimated_hourly_return'])->toBe(0.0);
    expect($result['estimated_total_cost'])->toBe(130000.0);
    expect($result['estimated_profit'])->toBe(870000.0);
    expect($result['estimated_margin_percent'])->toBe(87.0);
});

test('zero quote price does not divide by zero', function () {
    $service = new JobProfitCalculator();

    $result = $service->calculateEstimate([
        'quote_price' => 0,
        'tax_percent' => 11,
        'estimated_labor_hours' => 0,
        'estimated_materials' => 0,
        'estimated_distance_km' => 0,
        'assistant_required' => false,
        'use_default_overhead' => false,
        'custom_overhead_amount' => 0,
        'target_hourly_rate' => 0,
        'vehicle_cost_per_km' => 0,
    ]);

    expect($result['tax_amount'])->toBe(0.0);
    expect($result['total_invoice_amount'])->toBe(0.0);
    expect($result['estimated_total_cost'])->toBe(0.0);
    expect($result['estimated_profit'])->toBe(0.0);
    expect($result['estimated_margin_percent'])->toBe(0.0);
    expect($result['estimated_hourly_return'])->toBe(0.0);
});
