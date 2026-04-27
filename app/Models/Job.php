<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Job extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id',
        'name',
        'status',
        'currency_code',
        'tax_country_code',
        'tax_label',
        'tax_percent',
        'tax_amount',
        'total_invoice_amount',
        'quote_price',
        'target_hourly_rate_used',
        'vehicle_cost_per_km_used',
        'estimated_labor_hours',
        'estimated_materials',
        'estimated_distance_km',
        'use_default_overhead',
        'estimated_overhead_cost',
        'assistant_required',
        'assistant_method',
        'assistant_daily_rate_used',
        'assistant_hourly_rate_used',
        'assistant_estimated_days',
        'assistant_estimated_hours',
        'estimated_labor_cost',
        'estimated_vehicle_cost',
        'estimated_assistant_cost',
        'estimated_total_cost',
        'estimated_profit',
        'estimated_margin_percent',
        'estimated_hourly_return',
        'actual_labor_hours',
        'actual_materials',
        'actual_distance_km',
        'actual_overhead_cost',
        'assistant_actual_days',
        'assistant_actual_hours',
        'actual_labor_cost',
        'actual_vehicle_cost',
        'actual_assistant_cost',
        'actual_total_cost',
        'actual_profit',
        'actual_margin_percent',
        'actual_hourly_rate',
        'completed_at',
    ];

    protected function casts(): array
    {
        return [
            'tax_percent' => 'decimal:2',
            'tax_amount' => 'decimal:2',
            'total_invoice_amount' => 'decimal:2',
            'quote_price' => 'decimal:2',
            'target_hourly_rate_used' => 'decimal:2',
            'vehicle_cost_per_km_used' => 'decimal:2',
            'estimated_labor_hours' => 'decimal:2',
            'estimated_materials' => 'decimal:2',
            'estimated_distance_km' => 'decimal:2',
            'use_default_overhead' => 'boolean',
            'estimated_overhead_cost' => 'decimal:2',
            'assistant_required' => 'boolean',
            'assistant_daily_rate_used' => 'decimal:2',
            'assistant_hourly_rate_used' => 'decimal:2',
            'assistant_estimated_days' => 'decimal:2',
            'assistant_estimated_hours' => 'decimal:2',
            'estimated_labor_cost' => 'decimal:2',
            'estimated_vehicle_cost' => 'decimal:2',
            'estimated_assistant_cost' => 'decimal:2',
            'estimated_total_cost' => 'decimal:2',
            'estimated_profit' => 'decimal:2',
            'estimated_margin_percent' => 'decimal:2',
            'estimated_hourly_return' => 'decimal:2',
            'actual_labor_hours' => 'decimal:2',
            'actual_materials' => 'decimal:2',
            'actual_distance_km' => 'decimal:2',
            'actual_overhead_cost' => 'decimal:2',
            'assistant_actual_days' => 'decimal:2',
            'assistant_actual_hours' => 'decimal:2',
            'actual_labor_cost' => 'decimal:2',
            'actual_vehicle_cost' => 'decimal:2',
            'actual_assistant_cost' => 'decimal:2',
            'actual_total_cost' => 'decimal:2',
            'actual_profit' => 'decimal:2',
            'actual_margin_percent' => 'decimal:2',
            'actual_hourly_rate' => 'decimal:2',
            'completed_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
