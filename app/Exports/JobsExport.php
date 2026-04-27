<?php

namespace App\Exports;

use App\Models\Job;
use App\Models\User;
use App\Services\JobDashboardQuery;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Carbon;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithCustomCsvSettings;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class JobsExport implements FromQuery, WithHeadings, WithMapping, WithCustomCsvSettings, ShouldAutoSize
{
    private readonly JobDashboardQuery $query;

    public function __construct(
        private readonly User $user,
        private readonly array $filters = [],
        ?JobDashboardQuery $query = null,
    ) {
        $this->query = $query ?? new JobDashboardQuery();
    }

    public function query(): Builder
    {
        return $this->query->filtered($this->user, $this->filters)->with('user.setting');
    }

    public function headings(): array
    {
        return [
            'Nama pekerjaan',
            'Status',
            'Currency',
            'Harga penawaran',
            'Pajak %',
            'Nilai pajak',
            'Total tagihan',
            'Estimasi jam kerja',
            'Estimasi biaya bahan',
            'Estimasi jarak KM',
            'Estimasi biaya kendaraan',
            'Estimasi overhead',
            'Estimasi biaya asisten',
            'Estimasi total biaya',
            'Estimasi laba',
            'Estimasi margin %',
            'Estimasi penghasilan per jam',
            'Jam kerja aktual',
            'Biaya bahan aktual',
            'Jarak aktual KM',
            'Biaya kendaraan aktual',
            'Overhead aktual',
            'Biaya asisten aktual',
            'Total biaya aktual',
            'Laba aktual',
            'Margin aktual %',
            'Penghasilan per jam aktual',
            'Tanggal dibuat',
            'Tanggal selesai',
        ];
    }

    /**
     * @param  Job  $job
     */
    public function map($job): array
    {
        return [
            $job->name,
            $this->statusLabel($job->status),
            $job->currency_code,
            $this->formatMoney($job->quote_price, $job->currency_code),
            $this->formatDecimal($job->tax_percent),
            $this->formatMoney($job->tax_amount, $job->currency_code),
            $this->formatMoney($job->total_invoice_amount, $job->currency_code),
            $this->formatDecimal($job->estimated_labor_hours),
            $this->formatMoney($job->estimated_materials, $job->currency_code),
            $this->formatDecimal($job->estimated_distance_km),
            $this->formatMoney($job->estimated_vehicle_cost, $job->currency_code),
            $this->formatMoney($job->estimated_overhead_cost, $job->currency_code),
            $this->formatMoney($job->estimated_assistant_cost, $job->currency_code),
            $this->formatMoney($job->estimated_total_cost, $job->currency_code),
            $this->formatMoney($job->estimated_profit, $job->currency_code),
            $this->formatPercent($job->estimated_margin_percent),
            $this->formatMoney($job->estimated_hourly_return, $job->currency_code),
            $this->formatDecimal($job->actual_labor_hours),
            $this->formatMoney($job->actual_materials, $job->currency_code),
            $this->formatDecimal($job->actual_distance_km),
            $this->formatMoney($job->actual_vehicle_cost, $job->currency_code),
            $this->formatMoney($job->actual_overhead_cost, $job->currency_code),
            $this->formatMoney($job->actual_assistant_cost, $job->currency_code),
            $this->formatMoney($job->actual_total_cost, $job->currency_code),
            $this->formatMoney($job->actual_profit, $job->currency_code),
            $this->formatPercent($job->actual_margin_percent),
            $this->formatMoney($job->actual_hourly_rate, $job->currency_code),
            $this->formatDate($job->created_at),
            $this->formatDate($job->completed_at),
        ];
    }

    public function getCsvSettings(): array
    {
        return [
            'delimiter' => ';',
            'use_bom' => true,
            'line_ending' => "\r\n",
        ];
    }

    private function statusLabel(?string $status): string
    {
        return $status === 'completed' ? 'Selesai' : 'Estimasi';
    }

    private function formatMoney(mixed $value, string $currencyCode): string
    {
        if ($value === null) {
            return '';
        }

        $amount = round((float) ($value ?? 0), 2);

        if ($currencyCode === 'IDR') {
            return 'Rp '.number_format((int) round($amount), 0, ',', '.');
        }

        return number_format($amount, 2, ',', '.').' '.$currencyCode;
    }

    private function formatDecimal(mixed $value): string
    {
        if ($value === null) {
            return '';
        }

        $amount = round((float) ($value ?? 0), 2);

        return number_format($amount, 2, ',', '.');
    }

    private function formatPercent(mixed $value): string
    {
        if ($value === null) {
            return '';
        }

        $amount = round((float) ($value ?? 0), 2);

        return number_format($amount, 2, ',', '.').' %';
    }

    private function formatDate(?Carbon $date): string
    {
        if (! $date) {
            return '';
        }

        return $date?->timezone(config('app.timezone'))->format('Y-m-d H:i') ?? '';
    }
}
