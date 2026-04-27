<?php

namespace App\Services;

use App\Models\Job;
use App\Models\UserSetting;

class JobProfitCalculator
{
    public function calculateEstimate(array $input, ?UserSetting $settings = null): array
    {
        $settings = $this->normalizeSettings($settings);
        $input = $this->mergeEstimateDefaults($input, $settings);

        $quotePrice = $this->money($input['quote_price'] ?? 0);
        $taxPercent = $this->money($input['tax_percent'] ?? $settings->default_tax_percent);
        $targetHourlyRate = $this->money($input['target_hourly_rate'] ?? $settings->target_hourly_rate);
        $vehicleCostPerKm = $this->money($input['vehicle_cost_per_km'] ?? $settings->vehicle_cost_per_km);
        $estimatedLaborHours = $this->quantity($input['estimated_labor_hours'] ?? 0);
        $estimatedMaterials = $this->money($input['estimated_materials'] ?? 0);
        $estimatedDistanceKm = $this->quantity($input['estimated_distance_km'] ?? 0);

        $tax = $this->calculateTax($quotePrice, $taxPercent);
        $estimatedOverheadCost = $this->getOverheadCost($input, $settings);
        $estimatedAssistantCost = $this->getAssistantCost($input, 'estimate');

        $estimatedLaborCost = $this->money($estimatedLaborHours * $targetHourlyRate);
        $estimatedVehicleCost = $this->money($estimatedDistanceKm * $vehicleCostPerKm);
        $estimatedTotalCost = $this->money(
            $estimatedLaborCost
            + $estimatedMaterials
            + $estimatedVehicleCost
            + $estimatedOverheadCost
            + $estimatedAssistantCost
        );
        $estimatedProfit = $this->money($quotePrice - $estimatedTotalCost);
        $estimatedMarginPercent = $quotePrice > 0
            ? $this->percent(($estimatedProfit / $quotePrice) * 100)
            : 0.0;
        $estimatedHourlyReturn = $estimatedLaborHours > 0
            ? $this->money($estimatedProfit / $estimatedLaborHours)
            : 0.0;

        $assistantRequired = $this->boolean($input['assistant_required'] ?? false);
        $assistantMethod = $assistantRequired ? ($input['assistant_method'] ?? 'daily') : null;

        return array_merge($tax, [
            'currency_code' => $input['currency_code'],
            'tax_country_code' => $input['tax_country_code'],
            'tax_label' => $input['tax_label'],
            'quote_price' => $quotePrice,
            'tax_percent' => $taxPercent,
            'target_hourly_rate_used' => $targetHourlyRate,
            'vehicle_cost_per_km_used' => $vehicleCostPerKm,
            'estimated_labor_hours' => $estimatedLaborHours,
            'estimated_materials' => $estimatedMaterials,
            'estimated_distance_km' => $estimatedDistanceKm,
            'use_default_overhead' => $this->boolean($input['use_default_overhead'] ?? true),
            'estimated_overhead_cost' => $estimatedOverheadCost,
            'assistant_required' => $assistantRequired,
            'assistant_method' => $assistantMethod,
            'assistant_daily_rate_used' => $assistantMethod === 'daily' ? $this->money($input['assistant_daily_rate'] ?? $input['assistant_rate'] ?? 0) : null,
            'assistant_hourly_rate_used' => $assistantMethod === 'hourly' ? $this->money($input['assistant_hourly_rate'] ?? $input['assistant_rate'] ?? 0) : null,
            'assistant_estimated_days' => $assistantMethod === 'daily' ? $this->quantity($input['assistant_estimated_days'] ?? 0) : null,
            'assistant_estimated_hours' => $assistantMethod === 'hourly' ? $this->quantity($input['assistant_estimated_hours'] ?? 0) : null,
            'estimated_labor_cost' => $estimatedLaborCost,
            'estimated_vehicle_cost' => $estimatedVehicleCost,
            'estimated_assistant_cost' => $estimatedAssistantCost,
            'estimated_total_cost' => $estimatedTotalCost,
            'estimated_profit' => $estimatedProfit,
            'estimated_margin_percent' => $estimatedMarginPercent,
            'estimated_hourly_return' => $estimatedHourlyReturn,
        ]);
    }

    public function calculateActual(Job $job, array $input): array
    {
        $input = $this->mergeActualDefaults($input, $job);

        $quotePrice = $this->money($job->quote_price ?? 0);
        $taxPercent = $this->money($job->tax_percent ?? 0);
        $tax = $this->calculateTax($quotePrice, $taxPercent);

        $actualLaborHours = $this->quantity($input['actual_labor_hours'] ?? 0);
        $actualMaterials = $this->money($input['actual_materials'] ?? 0);
        $actualDistanceKm = $this->quantity($input['actual_distance_km'] ?? 0);
        $actualOverheadCost = array_key_exists('actual_overhead_cost', $input) && $input['actual_overhead_cost'] !== null && $input['actual_overhead_cost'] !== ''
            ? $this->money($input['actual_overhead_cost'])
            : $this->money($job->estimated_overhead_cost ?? 0);
        $actualAssistantCost = $this->getAssistantCost($input, 'actual');

        $actualLaborCost = $this->money($actualLaborHours * $this->money($job->target_hourly_rate_used ?? 0));
        $actualVehicleCost = $this->money($actualDistanceKm * $this->money($job->vehicle_cost_per_km_used ?? 0));
        $actualTotalCost = $this->money(
            $actualLaborCost
            + $actualMaterials
            + $actualVehicleCost
            + $actualOverheadCost
            + $actualAssistantCost
        );
        $actualProfit = $this->money($quotePrice - $actualTotalCost);
        $actualMarginPercent = $quotePrice > 0
            ? $this->percent(($actualProfit / $quotePrice) * 100)
            : 0.0;
        $actualHourlyRate = $actualLaborHours > 0
            ? $this->money($actualProfit / $actualLaborHours)
            : 0.0;

        return array_merge($tax, [
            'quote_price' => $quotePrice,
            'tax_percent' => $taxPercent,
            'actual_labor_hours' => $actualLaborHours,
            'actual_materials' => $actualMaterials,
            'actual_distance_km' => $actualDistanceKm,
            'actual_overhead_cost' => $actualOverheadCost,
            'assistant_actual_days' => array_key_exists('assistant_actual_days', $input) && $input['assistant_actual_days'] !== null && $input['assistant_actual_days'] !== ''
                ? $this->quantity($input['assistant_actual_days'])
                : null,
            'assistant_actual_hours' => array_key_exists('assistant_actual_hours', $input) && $input['assistant_actual_hours'] !== null && $input['assistant_actual_hours'] !== ''
                ? $this->quantity($input['assistant_actual_hours'])
                : null,
            'actual_labor_cost' => $actualLaborCost,
            'actual_vehicle_cost' => $actualVehicleCost,
            'actual_assistant_cost' => $actualAssistantCost,
            'actual_total_cost' => $actualTotalCost,
            'actual_profit' => $actualProfit,
            'actual_margin_percent' => $actualMarginPercent,
            'actual_hourly_rate' => $actualHourlyRate,
        ]);
    }

    public function calculateTax(float $quotePrice, float $taxPercent): array
    {
        $quotePrice = $this->money($quotePrice);
        $taxPercent = $this->percent($taxPercent);
        $taxAmount = $this->money($quotePrice * $taxPercent / 100);

        return [
            'tax_amount' => $taxAmount,
            'total_invoice_amount' => $this->money($quotePrice + $taxAmount),
        ];
    }

    public function getOverheadCost(array $input, ?UserSetting $settings = null): float
    {
        $settings = $this->normalizeSettings($settings);

        if (! $this->boolean($input['use_default_overhead'] ?? true)) {
            return $this->money(
                $input['custom_overhead_amount']
                    ?? $input['overhead_amount']
                    ?? 0
            );
        }

        $monthlyOverhead = $this->money($settings->monthly_overhead ?? 0);
        $jobsPerMonth = max(1, (int) ($settings->jobs_per_month ?? 1));

        return $this->money($monthlyOverhead / $jobsPerMonth);
    }

    public function getAssistantCost(array $input, string $mode): float
    {
        if (! $this->boolean($input['assistant_required'] ?? false)) {
            return 0.0;
        }

        $method = $input['assistant_method'] ?? 'daily';

        if ($method === 'daily') {
            $daysKey = $mode === 'actual' ? 'assistant_actual_days' : 'assistant_estimated_days';
            $rate = $this->money($input['assistant_daily_rate'] ?? $input['assistant_rate'] ?? 0);

            return $this->money($this->quantity($input[$daysKey] ?? 0) * $rate);
        }

        if ($method === 'hourly') {
            $hoursKey = $mode === 'actual' ? 'assistant_actual_hours' : 'assistant_estimated_hours';
            $rate = $this->money($input['assistant_hourly_rate'] ?? $input['assistant_rate'] ?? 0);

            return $this->money($this->quantity($input[$hoursKey] ?? 0) * $rate);
        }

        return 0.0;
    }

    private function normalizeSettings(?UserSetting $settings): UserSetting
    {
        return $settings ?? new UserSetting(UserSetting::defaults());
    }

    private function mergeEstimateDefaults(array $input, UserSetting $settings): array
    {
        return array_merge([
            'currency_code' => $settings->currency_code ?? 'IDR',
            'tax_country_code' => $settings->tax_country_code ?? 'ID',
            'tax_label' => $settings->tax_label ?? 'PPN',
            'default_tax_percent' => $this->money($settings->default_tax_percent ?? 11),
            'target_hourly_rate' => $this->money($settings->target_hourly_rate ?? 0),
            'vehicle_cost_per_km' => $this->money($settings->vehicle_cost_per_km ?? 0),
            'assistant_daily_rate' => $this->money($settings->assistant_daily_rate ?? 0),
            'assistant_hourly_rate' => $this->money($settings->assistant_hourly_rate ?? 0),
            'assistant_required' => false,
            'assistant_method' => 'daily',
            'use_default_overhead' => true,
        ], $input);
    }

    private function mergeActualDefaults(array $input, Job $job): array
    {
        return array_merge($input, [
            'assistant_required' => $this->boolean($job->assistant_required ?? false),
            'assistant_method' => $job->assistant_method,
            'assistant_daily_rate' => $this->money($job->assistant_daily_rate_used ?? 0),
            'assistant_hourly_rate' => $this->money($job->assistant_hourly_rate_used ?? 0),
        ]);
    }

    private function money(mixed $value): float
    {
        return round((float) ($value ?? 0), 2);
    }

    private function quantity(mixed $value): float
    {
        return round((float) ($value ?? 0), 2);
    }

    private function percent(mixed $value): float
    {
        return round((float) ($value ?? 0), 2);
    }

    private function boolean(mixed $value): bool
    {
        if (is_bool($value)) {
            return $value;
        }

        if ($value === null || $value === '') {
            return false;
        }

        return filter_var($value, FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE) ?? false;
    }
}
