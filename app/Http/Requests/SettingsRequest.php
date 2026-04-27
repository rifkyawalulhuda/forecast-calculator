<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SettingsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'currency_code' => ['required', 'string', 'size:3', Rule::in(['IDR', 'USD', 'SGD', 'MYR', 'AUD', 'GBP', 'EUR'])],
            'tax_country_code' => ['required', 'string', 'size:2'],
            'tax_label' => ['required', 'string', 'max:20'],
            'default_tax_percent' => ['required', 'numeric', 'min:0'],
            'tax_technical_rate' => ['nullable', 'numeric', 'min:0'],
            'tax_dpp_multiplier' => ['nullable', 'numeric', 'min:0'],
            'use_country_default_tax' => ['required', 'boolean'],
            'target_hourly_rate' => ['required', 'numeric', 'min:0'],
            'vehicle_cost_per_km' => ['required', 'numeric', 'min:0'],
            'monthly_overhead' => ['required', 'numeric', 'min:0'],
            'jobs_per_month' => ['required', 'integer', 'min:1'],
            'assistant_daily_rate' => ['nullable', 'numeric', 'min:0'],
            'assistant_hourly_rate' => ['nullable', 'numeric', 'min:0'],
        ];
    }
}
