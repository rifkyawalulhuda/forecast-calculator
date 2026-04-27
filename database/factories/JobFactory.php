<?php

namespace Database\Factories;

use App\Models\Job;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Job>
 */
class JobFactory extends Factory
{
    protected $model = Job::class;

    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'name' => fake()->sentence(3),
            'status' => 'estimated',
            'currency_code' => 'IDR',
            'tax_country_code' => 'ID',
            'tax_label' => 'PPN',
            'tax_percent' => 11,
            'tax_amount' => 275000,
            'total_invoice_amount' => 2775000,
            'quote_price' => 2500000,
            'target_hourly_rate_used' => 100000,
            'vehicle_cost_per_km_used' => 3000,
            'estimated_labor_hours' => 10,
            'estimated_materials' => 500000,
            'estimated_distance_km' => 20,
            'use_default_overhead' => true,
            'estimated_overhead_cost' => 150000,
            'assistant_required' => false,
            'assistant_method' => null,
            'assistant_daily_rate_used' => null,
            'assistant_hourly_rate_used' => null,
            'assistant_estimated_days' => null,
            'assistant_estimated_hours' => null,
            'estimated_labor_cost' => 1000000,
            'estimated_vehicle_cost' => 60000,
            'estimated_assistant_cost' => 0,
            'estimated_total_cost' => 1710000,
            'estimated_profit' => 790000,
            'estimated_margin_percent' => 31.6,
            'estimated_hourly_return' => 79000,
            'actual_labor_hours' => null,
            'actual_materials' => null,
            'actual_distance_km' => null,
            'actual_overhead_cost' => null,
            'assistant_actual_days' => null,
            'assistant_actual_hours' => null,
            'actual_labor_cost' => null,
            'actual_vehicle_cost' => null,
            'actual_assistant_cost' => null,
            'actual_total_cost' => null,
            'actual_profit' => null,
            'actual_margin_percent' => null,
            'actual_hourly_rate' => null,
            'completed_at' => null,
        ];
    }
}
