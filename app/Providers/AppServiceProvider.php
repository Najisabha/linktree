<?php

namespace App\Providers;

use App\Models\Link;
use App\Models\Page;
use App\Policies\LinkPolicy;
use App\Policies\PagePolicy;
use App\Services\AdminDashboardService;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Gate::policy(Page::class, PagePolicy::class);
        Gate::policy(Link::class, LinkPolicy::class);

        View::composer('layouts.navigation', function ($view) {
            $user = auth()->user();

            if ($user?->isAdmin()) {
                $dashboardService = app(AdminDashboardService::class);

                $view->with([
                    'adminAlertCount' => $dashboardService->alertCount(),
                    'adminNotifications' => $dashboardService->notifications()->take(5),
                ]);
            }
        });
    }
}

