<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\AdminDashboardService;
use Illuminate\View\View;

class AdminDashboardController extends Controller
{
    public function __invoke(AdminDashboardService $dashboardService): View
    {
        return view('admin.dashboard', [
            'stats' => $dashboardService->stats(),
            'notifications' => $dashboardService->notifications(),
            'alertCount' => $dashboardService->alertCount(),
        ]);
    }
}
