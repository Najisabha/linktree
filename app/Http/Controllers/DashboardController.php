<?php

namespace App\Http\Controllers;

use App\Services\AnalyticsService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request, AnalyticsService $analyticsService): View
    {
        $page = $request->user()->page()?->load(['links', 'qrCode', 'theme']);

        $summary = $page && $request->user()->hasAnalytics()
            ? $analyticsService->getSummary($page)
            : null;

        return view('dashboard.index', [
            'page' => $page,
            'summary' => $summary,
        ]);
    }
}
