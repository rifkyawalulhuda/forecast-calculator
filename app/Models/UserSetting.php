<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Model;

class UserSetting extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'currency_code',
        'tax_country_code',
        'tax_label',
        'default_tax_percent',
        'tax_technical_rate',
        'tax_dpp_multiplier',
        'use_country_default_tax',
        'target_hourly_rate',
        'vehicle_cost_per_km',
        'monthly_overhead',
        'jobs_per_month',
        'assistant_daily_rate',
        'assistant_hourly_rate',
    ];

    protected function casts(): array
    {
        return [
            'default_tax_percent' => 'decimal:2',
            'tax_technical_rate' => 'decimal:2',
            'tax_dpp_multiplier' => 'decimal:7',
            'use_country_default_tax' => 'boolean',
            'target_hourly_rate' => 'decimal:2',
            'vehicle_cost_per_km' => 'decimal:2',
            'monthly_overhead' => 'decimal:2',
            'jobs_per_month' => 'integer',
            'assistant_daily_rate' => 'decimal:2',
            'assistant_hourly_rate' => 'decimal:2',
        ];
    }

    public static function defaults(): array
    {
        return [
            'currency_code' => 'IDR',
            'tax_country_code' => 'ID',
            'tax_label' => 'PPN',
            'default_tax_percent' => 11.00,
            'tax_technical_rate' => null,
            'tax_dpp_multiplier' => null,
            'use_country_default_tax' => true,
            'target_hourly_rate' => 0,
            'vehicle_cost_per_km' => 0,
            'monthly_overhead' => 0,
            'jobs_per_month' => 1,
            'assistant_daily_rate' => null,
            'assistant_hourly_rate' => null,
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
