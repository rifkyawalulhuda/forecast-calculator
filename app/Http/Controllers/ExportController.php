<?php

namespace App\Http\Controllers;

use App\Exports\JobsExport;
use App\Services\JobDashboardQuery;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class ExportController extends Controller
{
    public function __construct(private readonly JobDashboardQuery $jobs)
    {
    }

    public function xlsx(Request $request)
    {
        $filename = 'jobs-export-'.now()->format('Y-m-d').'.xlsx';

        return Excel::download(
            new JobsExport($request->user(), $request->only(['search', 'status']), $this->jobs),
            $filename
        );
    }

    public function csv(Request $request)
    {
        $filename = 'jobs-export-'.now()->format('Y-m-d').'.csv';

        return Excel::download(
            new JobsExport($request->user(), $request->only(['search', 'status']), $this->jobs),
            $filename,
            \Maatwebsite\Excel\Excel::CSV
        );
    }
}
