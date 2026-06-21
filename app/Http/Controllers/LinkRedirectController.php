<?php

namespace App\Http\Controllers;

use App\Models\Link;
use App\Services\AnalyticsService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class LinkRedirectController extends Controller
{
    public function __invoke(Link $link, Request $request, AnalyticsService $analyticsService): RedirectResponse
    {
        $page = $link->page;

        abort_unless($page->is_active && $link->is_active, 404);

        $analyticsService->recordLinkClick($page, $link, $request);

        return redirect()->away($link->url);
    }
}
