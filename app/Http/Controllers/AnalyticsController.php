<?php

namespace App\Http\Controllers;

use App\Services\AnalyticsService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AnalyticsController extends Controller
{
    public function sources(Request $request, AnalyticsService $analyticsService): View|\Illuminate\Http\RedirectResponse
    {
        if (! $request->user()->hasAnalytics()) {
            return redirect()->route('dashboard.subscription');
        }

        $page = $request->user()->page();

        if (! $page) {
            return redirect()->route('dashboard.pages.create');
        }

        return view('dashboard.analytics.sources', [
            'page' => $page,
            'items' => $analyticsService->getReferrers($page),
        ]);
    }

    public function countries(Request $request, AnalyticsService $analyticsService): View|\Illuminate\Http\RedirectResponse
    {
        if (! $request->user()->hasAnalytics()) {
            return redirect()->route('dashboard.subscription');
        }

        $page = $request->user()->page();

        if (! $page) {
            return redirect()->route('dashboard.pages.create');
        }

        return view('dashboard.analytics.countries', [
            'page' => $page,
            'items' => $analyticsService->getCountries($page),
        ]);
    }

    public function devices(Request $request, AnalyticsService $analyticsService): View|\Illuminate\Http\RedirectResponse
    {
        if (! $request->user()->hasAnalytics()) {
            return redirect()->route('dashboard.subscription');
        }

        $page = $request->user()->page();

        if (! $page) {
            return redirect()->route('dashboard.pages.create');
        }

        return view('dashboard.analytics.devices', [
            'page' => $page,
            'items' => $analyticsService->getDevices($page),
        ]);
    }

    protected function resolvePage(Request $request)
    {
        $page = $request->user()->page();

        abort_if(! $page, 404);

        return $page;
    }
}
