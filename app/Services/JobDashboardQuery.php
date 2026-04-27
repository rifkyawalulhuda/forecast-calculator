<?php

namespace App\Services;

use App\Models\Job;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;

class JobDashboardQuery
{
    public function filtered(User $user, array $filters = []): Builder
    {
        $query = $this->base($user)->latest('id');

        $search = trim((string) ($filters['search'] ?? ''));
        $status = (string) ($filters['status'] ?? '');

        if ($search !== '') {
            $query->where('name', 'like', '%'.$search.'%');
        }

        if (in_array($status, ['estimated', 'completed'], true)) {
            $query->where('status', $status);
        }

        return $query;
    }

    public function kpis(User $user): array
    {
        $base = $this->base($user);

        $allJobs = (clone $base)->selectRaw('
            COUNT(*) as total_jobs,
            SUM(CASE WHEN status = \'estimated\' THEN 1 ELSE 0 END) as estimated_jobs,
            SUM(CASE WHEN status = \'completed\' THEN 1 ELSE 0 END) as completed_jobs,
            COALESCE(SUM(actual_profit), 0) as total_actual_profit,
            COALESCE(AVG(CASE WHEN status = \'completed\' THEN actual_profit END), 0) as avg_actual_profit,
            COALESCE(AVG(CASE WHEN status = \'completed\' THEN actual_hourly_rate END), 0) as avg_actual_hourly_rate,
            COALESCE(SUM(estimated_profit), 0) as total_estimated_profit
        ')->first();

        return [
            'total_jobs' => (int) ($allJobs->total_jobs ?? 0),
            'estimated_jobs' => (int) ($allJobs->estimated_jobs ?? 0),
            'completed_jobs' => (int) ($allJobs->completed_jobs ?? 0),
            'total_actual_profit' => (float) ($allJobs->total_actual_profit ?? 0),
            'avg_actual_profit' => (float) ($allJobs->avg_actual_profit ?? 0),
            'avg_actual_hourly_rate' => (float) ($allJobs->avg_actual_hourly_rate ?? 0),
            'total_estimated_profit' => (float) ($allJobs->total_estimated_profit ?? 0),
        ];
    }

    private function base(User $user): Builder
    {
        return Job::query()->whereBelongsTo($user);
    }
}
