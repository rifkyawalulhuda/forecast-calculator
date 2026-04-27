<?php

namespace Database\Factories;

use App\Models\User;
use App\Models\UserSetting;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<UserSetting>
 */
class UserSettingFactory extends Factory
{
    protected $model = UserSetting::class;

    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'currency_code' => 'IDR',
            'tax_country_code' => 'ID',
            'tax_label' => 'PPN',
            'default_tax_percent' => 11,
            'tax_technical_rate' => 12,
            'tax_dpp_multiplier' => 0.9166667,
            'use_country_default_tax' => true,
            'target_hourly_rate' => 100000,
            'vehicle_cost_per_km' => 3000,
            'monthly_overhead' => 3000000,
            'jobs_per_month' => 20,
            'assistant_daily_rate' => 150000,
            'assistant_hourly_rate' => 25000,
        ];
    }
}
