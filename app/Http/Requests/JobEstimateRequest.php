<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class JobEstimateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'quote_price' => ['required', 'numeric', 'min:0'],
            'tax_percent' => ['nullable', 'numeric', 'min:0'],
            'estimated_labor_hours' => ['required', 'numeric', 'min:0'],
            'estimated_materials' => ['required', 'numeric', 'min:0'],
            'estimated_distance_km' => ['required', 'numeric', 'min:0'],
            'use_default_overhead' => ['required', 'boolean'],
            'custom_overhead_amount' => [
                Rule::requiredIf(fn () => ! $this->boolean('use_default_overhead')),
                'nullable',
                'numeric',
                'min:0',
            ],
            'assistant_required' => ['required', 'boolean'],
            'assistant_method' => [
                Rule::requiredIf(fn () => $this->boolean('assistant_required')),
                'nullable',
                Rule::in(['daily', 'hourly']),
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
        ];
    }
}
