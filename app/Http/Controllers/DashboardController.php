<?php

namespace App\Http\Controllers;

use App\Services\JobDashboardQuery;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(private readonly JobDashboardQuery $jobs)
    {
    }

    public function index(Request $request): View
    {
        $user = $request->user();

        return view('dashboard.index', [
            'title' => 'Dashboard',
            'jobs' => $this->jobs->filtered($user, $request->only(['search', 'status']))->paginate(8)->withQueryString(),
            'kpis' => $this->jobs->kpis($user),
            'filters' => [
                'search' => trim($request->string('search')->toString()),
                'status' => $request->string('status')->toString(),
            ],
        ]);
    }
}
