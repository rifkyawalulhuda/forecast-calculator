<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CalculatorRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['nullable', 'string', 'max:255'],
            'quote_price' => ['required', 'numeric', 'min:0'],
            'tax_percent' => ['nullable', 'numeric', 'min:0'],
            'estimated_labor_hours' => ['required', 'numeric', 'min:0'],
            'estimated_materials' => ['required', 'numeric', 'min:0'],
            'estimated_distance_km' => ['required', 'numeric', 'min:0'],
            'vehicle_cost_per_km' => ['required', 'numeric', 'min:0'],
            'target_hourly_rate' => ['required', 'numeric', 'min:0'],
            'overhead_amount' => ['required', 'numeric', 'min:0'],
            'assistant_required' => ['required', 'boolean'],
            'assistant_method' => [
                Rule::requiredIf(fn () => $this->boolean('assistant_required')),
                Rule::in(['daily', 'hourly']),
            ],
            'assistant_rate' => [
                Rule::requiredIf(fn () => $this->boolean('assistant_required')),
                'nullable',
                'numeric',
                'min:0',
            ],
            'assistant_estimated_days' => [
                Rule::requiredIf(fn () => $this->boolean('assistant_required') && $this->input('assistant_method') === 'daily'),
                'nullable',
                'numeric',
                'min:0',
            ],
            'assistant_estimated_hours' => [
                Rule::requiredIf(fn () => $this->boolean('assistant_required') && $this->input('assistant_method') === 'hourly'),
                'nullable',
                'numeric',
                'min:0',
            ],
            'destination' => ['nullable', Rule::in(['login', 'register'])],
        ];
    }
}
