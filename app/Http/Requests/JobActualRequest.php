<?php

namespace App\Http\Requests;

use App\Models\Job;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class JobActualRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $job = $this->route('job');

        if (! $job instanceof Job) {
            $job = null;
        }

        return [
            'actual_labor_hours' => ['required', 'numeric', 'min:0'],
            'actual_materials' => ['required', 'numeric', 'min:0'],
            'actual_distance_km' => ['required', 'numeric', 'min:0'],
            'actual_overhead_cost' => ['nullable', 'numeric', 'min:0'],
            'assistant_actual_days' => [
                Rule::requiredIf(fn () => (bool) $job?->assistant_required && $job?->assistant_method === 'daily'),
                'nullable',
                'numeric',
                'min:0',
            ],
            'assistant_actual_hours' => [
                Rule::requiredIf(fn () => (bool) $job?->assistant_required && $job?->assistant_method === 'hourly'),
                'nullable',
                'numeric',
                'min:0',
            ],
        ];
    }
}
