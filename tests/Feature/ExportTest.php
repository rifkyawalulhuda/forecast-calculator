<?php

use App\Exports\JobsExport;
use App\Models\Job;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Maatwebsite\Excel\Facades\Excel;

uses(RefreshDatabase::class);

function seedExportJobs(User $user, User $otherUser): void
{
    Job::factory()->for($user)->create([
        'name' => 'Renovasi atap',
        'status' => 'estimated',
        'quote_price' => 1500000,
        'tax_percent' => 11,
        'tax_amount' => 165000,
        'total_invoice_amount' => 1665000,
        'estimated_total_cost' => 1000000,
        'estimated_profit' => 500000,
    ]);

    Job::factory()->for($user)->create([
        'name' => 'Renovasi kamar mandi',
        'status' => 'completed',
        'quote_price' => 2000000,
        'tax_percent' => 11,
        'tax_amount' => 220000,
        'total_invoice_amount' => 2220000,
        'estimated_total_cost' => 1100000,
        'estimated_profit' => 900000,
        'estimated_margin_percent' => 45,
        'estimated_hourly_return' => 90000,
        'actual_profit' => 800000,
        'actual_hourly_rate' => 70000,
        'actual_total_cost' => 1200000,
        'completed_at' => now(),
    ]);

    Job::factory()->for($user)->create([
        'name' => 'Servis pompa',
        'status' => 'completed',
        'quote_price' => 1800000,
        'tax_percent' => 11,
        'tax_amount' => 198000,
        'total_invoice_amount' => 1998000,
        'estimated_total_cost' => 1500000,
        'estimated_profit' => 300000,
        'actual_profit' => 200000,
        'actual_hourly_rate' => 40000,
        'actual_total_cost' => 1600000,
        'completed_at' => now(),
    ]);

    $deleted = Job::factory()->for($user)->create([
        'name' => 'Renovasi tersembunyi',
        'status' => 'completed',
        'quote_price' => 1000000,
        'tax_percent' => 11,
        'tax_amount' => 110000,
        'total_invoice_amount' => 1110000,
        'estimated_total_cost' => 900000,
        'estimated_profit' => 100000,
        'actual_profit' => 90000,
        'actual_hourly_rate' => 30000,
        'actual_total_cost' => 910000,
        'completed_at' => now(),
    ]);
    $deleted->delete();

    Job::factory()->for($otherUser)->create([
        'name' => 'Renovasi milik orang lain',
        'status' => 'completed',
        'quote_price' => 5000000,
        'tax_percent' => 11,
        'tax_amount' => 550000,
        'total_invoice_amount' => 5550000,
        'estimated_total_cost' => 4000000,
        'estimated_profit' => 1000000,
        'actual_profit' => 800000,
        'actual_hourly_rate' => 80000,
        'actual_total_cost' => 4200000,
        'completed_at' => now(),
    ]);
}

test('user can export filtered jobs to xlsx and csv with idr formatted without decimals', function () {
    $user = User::factory()->create();
    $otherUser = User::factory()->create();
    seedExportJobs($user, $otherUser);

    Excel::fake();

    $filters = ['search' => 'Renovasi', 'status' => 'completed'];
    $xlsxFilename = 'jobs-export-'.now()->format('Y-m-d').'.xlsx';
    $csvFilename = 'jobs-export-'.now()->format('Y-m-d').'.csv';

    $this->actingAs($user)
        ->get(route('jobs.export.xlsx', $filters))
        ->assertOk();

    Excel::assertDownloaded($xlsxFilename, function (JobsExport $export) {
        $jobs = $export->query()->get();

        expect($jobs)->toHaveCount(1);
        expect($jobs->first()->name)->toBe('Renovasi kamar mandi');

        $mapped = $export->map($jobs->first());

        expect($mapped[3])->toBe('Rp 2.000.000');
        expect($mapped[5])->toBe('Rp 220.000');
        expect($mapped[24])->toBe('Rp 800.000');

        return true;
    });

    $this->actingAs($user)
        ->get(route('jobs.export.csv', $filters))
        ->assertOk();

    Excel::assertDownloaded($csvFilename, function (JobsExport $export) {
        $jobs = $export->query()->get();

        expect($jobs)->toHaveCount(1);
        expect($jobs->first()->name)->toBe('Renovasi kamar mandi');

        return true;
    });
});

test('export excludes soft deleted and other user jobs when no filter is applied', function () {
    $user = User::factory()->create();
    $otherUser = User::factory()->create();
    seedExportJobs($user, $otherUser);

    $export = new JobsExport($user, [], new \App\Services\JobDashboardQuery());

    $jobs = $export->query()->get();

    expect($jobs)->toHaveCount(3);
    expect($jobs->pluck('name')->all())->toEqualCanonicalizing([
        'Renovasi atap',
        'Renovasi kamar mandi',
        'Servis pompa',
    ]);
});
