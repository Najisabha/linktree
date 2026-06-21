<?php

namespace App\Http\Controllers;

use App\Models\Page;
use App\Services\AnalyticsService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PublicPageController extends Controller
{
    public function __invoke(string $slug, Request $request, AnalyticsService $analyticsService): View
    {
        $page = Page::query()
            ->where('slug', $slug)
            ->where('is_active', true)
            ->with(['activeLinks', 'theme'])
            ->firstOrFail();

        $analyticsService->recordPageView($page, $request);

        return view('public.page', compact('page'));
    }
}
