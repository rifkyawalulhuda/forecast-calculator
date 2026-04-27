<?php

namespace App\Http\Controllers;

use App\Http\Requests\JobActualRequest;
use App\Http\Requests\JobEstimateRequest;
use App\Models\Job;
use App\Models\UserSetting;
use App\Services\JobDashboardQuery;
use App\Services\JobProfitCalculator;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class JobController extends Controller
{
    public function __construct(
        private readonly JobProfitCalculator $calculator,
        private readonly JobDashboardQuery $jobs,
    )
    {
    }

    public function index(Request $request): View
    {
        return view('jobs.index', [
            'title' => 'Daftar Pekerjaan',
            'jobs' => $this->jobs->filtered($request->user(), $request->only(['search', 'status']))->paginate(10)->withQueryString(),
            'filters' => [
                'search' => trim($request->string('search')->toString()),
                'status' => $request->string('status')->toString(),
            ],
        ]);
    }

    public function create(Request $request): View
    {
        return view('jobs.form', [
            'title' => 'Pekerjaan Baru',
            'job' => null,
            'settings' => $this->userSettings($request),
        ]);
    }

    public function edit(Request $request, Job $job): View
    {
        $this->authorize('update', $job);
        $job->loadMissing('user.setting');

        return view('jobs.edit', [
            'title' => 'Edit Estimasi',
            'job' => $job,
            'settings' => $job->user->setting ?? $this->userSettings($request),
        ]);
    }

    public function closeForm(Request $request, Job $job): View
    {
        $this->authorize('update', $job);
        $job->loadMissing('user.setting');

        return view('jobs.close', [
            'title' => 'Tutup Pekerjaan',
            'job' => $job,
            'settings' => $job->user->setting ?? $this->userSettings($request),
        ]);
    }

    public function editActuals(Request $request, Job $job): View
    {
        $this->authorize('update', $job);
        $job->loadMissing('user.setting');

        return view('jobs.actuals-edit', [
            'title' => 'Edit Aktual',
            'job' => $job,
            'settings' => $job->user->setting ?? $this->userSettings($request),
        ]);
    }

    public function store(JobEstimateRequest $request): RedirectResponse
    {
        $user = $request->user();
        $settings = $this->userSettings($request);
        $validated = $request->validated();
        $estimate = $this->calculator->calculateEstimate(
            $this->estimatePayload($validated, $settings),
            $settings
        );

        $job = Job::create(array_merge([
            'user_id' => $user->id,
            'name' => $validated['name'],
            'status' => 'estimated',
        ], $this->estimateAttributes($estimate)));

        return redirect()
            ->route('jobs.show', $job)
            ->with('status', 'Pekerjaan berhasil disimpan.');
    }

    public function show(Job $job): View
    {
        $this->authorize('view', $job);
        $job->loadMissing('user.setting');

        return view('jobs.show', [
            'title' => 'Detail Pekerjaan',
            'job' => $job,
            'settings' => $job->user->setting,
            'comparison' => $this->comparison($job),
        ]);
    }

    public function update(JobEstimateRequest $request, Job $job): RedirectResponse
    {
        $this->authorize('update', $job);

        $settings = $this->userSettings($request);
        $validated = $request->validated();
        $estimate = $this->calculator->calculateEstimate(
            $this->estimatePayload($validated, $settings),
            $settings
        );

        $job->fill(array_merge([
            'name' => $validated['name'],
            'status' => $job->status,
        ], $this->estimateAttributes($estimate)));
        $job->save();

        return redirect()
            ->route('jobs.show', $job)
            ->with('status', 'Estimasi pekerjaan berhasil diperbarui.');
    }

    public function close(JobActualRequest $request, Job $job): RedirectResponse
    {
        $this->authorize('update', $job);

        $this->saveActuals($job, $request->validated());

        return redirect()
            ->route('jobs.show', $job)
            ->with('status', 'Pekerjaan berhasil ditutup.');
    }

    public function updateActuals(JobActualRequest $request, Job $job): RedirectResponse
    {
        $this->authorize('update', $job);

        $this->saveActuals($job, $request->validated());

        return redirect()
            ->route('jobs.show', $job)
            ->with('status', 'Data aktual berhasil diperbarui.');
    }

    public function destroy(Job $job): RedirectResponse
    {
        $this->authorize('delete', $job);

        $job->delete();

        return redirect()
            ->route('jobs.index')
            ->with('status', 'Pekerjaan berhasil dihapus.');
    }

    private function userSettings(Request $request): UserSetting
    {
        return $request->user()
            ->setting()
            ->firstOrCreate(['user_id' => $request->user()->id], UserSetting::defaults());
    }

    private function estimatePayload(array $validated, UserSetting $settings): array
    {
        return [
            'name' => $validated['name'],
            'quote_price' => $validated['quote_price'],
            'tax_percent' => $validated['tax_percent'] ?? null,
            'estimated_labor_hours' => $validated['estimated_labor_hours'],
            'estimated_materials' => $validated['estimated_materials'],
            'estimated_distance_km' => $validated['estimated_distance_km'],
            'use_default_overhead' => $validated['use_default_overhead'],
            'custom_overhead_amount' => $validated['custom_overhead_amount'] ?? null,
            'assistant_required' => $validated['assistant_required'],
            'assistant_method' => $validated['assistant_required'] ? $validated['assistant_method'] : null,
            'assistant_estimated_days' => $validated['assistant_estimated_days'] ?? null,
            'assistant_estimated_hours' => $validated['assistant_estimated_hours'] ?? null,
            'assistant_daily_rate' => $settings->assistant_daily_rate,
            'assistant_hourly_rate' => $settings->assistant_hourly_rate,
        ];
    }

    private function estimateAttributes(array $estimate): array
    {
        return [
            'currency_code' => $estimate['currency_code'],
            'tax_country_code' => $estimate['tax_country_code'],
            'tax_label' => $estimate['tax_label'],
            'tax_percent' => $estimate['tax_percent'],
            'tax_amount' => $estimate['tax_amount'],
            'total_invoice_amount' => $estimate['total_invoice_amount'],
            'quote_price' => $estimate['quote_price'],
            'target_hourly_rate_used' => $estimate['target_hourly_rate_used'],
            'vehicle_cost_per_km_used' => $estimate['vehicle_cost_per_km_used'],
            'estimated_labor_hours' => $estimate['estimated_labor_hours'],
            'estimated_materials' => $estimate['estimated_materials'],
            'estimated_distance_km' => $estimate['estimated_distance_km'],
            'use_default_overhead' => $estimate['use_default_overhead'],
            'estimated_overhead_cost' => $estimate['estimated_overhead_cost'],
            'assistant_required' => $estimate['assistant_required'],
            'assistant_method' => $estimate['assistant_method'],
            'assistant_daily_rate_used' => $estimate['assistant_daily_rate_used'],
            'assistant_hourly_rate_used' => $estimate['assistant_hourly_rate_used'],
            'assistant_estimated_days' => $estimate['assistant_estimated_days'],
            'assistant_estimated_hours' => $estimate['assistant_estimated_hours'],
            'estimated_labor_cost' => $estimate['estimated_labor_cost'],
            'estimated_vehicle_cost' => $estimate['estimated_vehicle_cost'],
            'estimated_assistant_cost' => $estimate['estimated_assistant_cost'],
            'estimated_total_cost' => $estimate['estimated_total_cost'],
            'estimated_profit' => $estimate['estimated_profit'],
            'estimated_margin_percent' => $estimate['estimated_margin_percent'],
            'estimated_hourly_return' => $estimate['estimated_hourly_return'],
        ];
    }

    private function saveActuals(Job $job, array $validated): void
    {
        $actual = $this->calculator->calculateActual($job, $validated);

        $job->fill(array_merge([
            'status' => 'completed',
            'completed_at' => $job->completed_at ?? now(),
        ], $this->actualAttributes($actual)));
        $job->save();
    }

    private function actualAttributes(array $actual): array
    {
        return [
            'actual_labor_hours' => $actual['actual_labor_hours'],
            'actual_materials' => $actual['actual_materials'],
            'actual_distance_km' => $actual['actual_distance_km'],
            'actual_overhead_cost' => $actual['actual_overhead_cost'],
            'assistant_actual_days' => $actual['assistant_actual_days'],
            'assistant_actual_hours' => $actual['assistant_actual_hours'],
            'actual_labor_cost' => $actual['actual_labor_cost'],
            'actual_vehicle_cost' => $actual['actual_vehicle_cost'],
            'actual_assistant_cost' => $actual['actual_assistant_cost'],
            'actual_total_cost' => $actual['actual_total_cost'],
            'actual_profit' => $actual['actual_profit'],
            'actual_margin_percent' => $actual['actual_margin_percent'],
            'actual_hourly_rate' => $actual['actual_hourly_rate'],
        ];
    }

    private function comparison(Job $job): ?array
    {
        if ($job->status !== 'completed' || $job->actual_total_cost === null) {
            return null;
        }

        return [
            'cost_delta' => (float) $job->actual_total_cost - (float) $job->estimated_total_cost,
            'profit_delta' => (float) $job->actual_profit - (float) $job->estimated_profit,
            'hourly_delta' => (float) $job->actual_hourly_rate - (float) $job->estimated_hourly_return,
            'margin_delta' => (float) $job->actual_margin_percent - (float) $job->estimated_margin_percent,
        ];
    }
}
