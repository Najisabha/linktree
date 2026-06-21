<?php

namespace App\Services;

use App\Enums\AnalyticsEventType;
use App\Models\AnalyticsEvent;
use App\Models\Link;
use App\Models\Page;
use App\Support\CountryNames;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Jenssegers\Agent\Agent;
use Stevebauman\Location\Facades\Location;
use Stevebauman\Location\Position;

class AnalyticsService
{
    public function recordPageView(Page $page, Request $request): void
    {
        $this->recordEvent($page, null, AnalyticsEventType::PageView, $request);
    }

    public function recordLinkClick(Page $page, Link $link, Request $request): void
    {
        $this->recordEvent($page, $link, AnalyticsEventType::LinkClick, $request);
        $link->increment('clicks');
    }

    protected function recordEvent(
        Page $page,
        ?Link $link,
        AnalyticsEventType $eventType,
        Request $request
    ): void {
        $agent = new Agent;
        $agent->setUserAgent($request->userAgent() ?? '');

        $ip = $request->ip();
        $geo = $this->resolveGeoData($request);

        AnalyticsEvent::create([
            'page_id' => $page->id,
            'link_id' => $link?->id,
            'event_type' => $eventType,
            'ip' => $ip,
            'country' => $geo['country'],
            'city' => $geo['city'],
            'device' => $this->resolveDevice($agent),
            'browser' => $agent->browser() ?: null,
            'referrer' => $request->headers->get('referer'),
            'created_at' => now(),
        ]);
    }

    /**
     * @return array{country: ?string, city: ?string}
     */
    protected function resolveGeoData(Request $request): array
    {
        $country = null;
        $city = null;

        try {
            $position = $this->lookupLocation($request);

            if ($position instanceof Position) {
                $country = CountryNames::fromCode(
                    $position->countryCode,
                    $position->countryName ?? $position->countryCode
                );
                $city = $position->cityName ?? null;
            }
        } catch (\Throwable) {
            // Geo lookup is best-effort only.
        }

        return compact('country', 'city');
    }

    protected function lookupLocation(Request $request): Position|false
    {
        $ip = $request->ip();

        if (! $ip) {
            return false;
        }

        if ($this->isLocalOrPrivateIp($ip)) {
            $publicIp = $this->resolvePublicIp();

            if ($publicIp) {
                return Location::get($publicIp);
            }

            if (config('location.testing.enabled') && config('location.testing.ip')) {
                return Location::get((string) config('location.testing.ip'));
            }

            return false;
        }

        return Location::get($ip);
    }

    protected function isLocalOrPrivateIp(string $ip): bool
    {
        if (in_array($ip, ['127.0.0.1', '::1'], true)) {
            return true;
        }

        return filter_var(
            $ip,
            FILTER_VALIDATE_IP,
            FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE
        ) === false;
    }

    protected function resolvePublicIp(): ?string
    {
        return Cache::remember('analytics:public_ip', now()->addHour(), function () {
            try {
                $response = Http::timeout(3)->get('https://api.ipify.org', [
                    'format' => 'json',
                ]);

                if ($response->failed()) {
                    return null;
                }

                $ip = $response->json('ip');

                if (! is_string($ip) || $this->isLocalOrPrivateIp($ip)) {
                    return null;
                }

                return $ip;
            } catch (\Throwable) {
                return null;
            }
        });
    }

    protected function resolveDevice(Agent $agent): ?string
    {
        if ($agent->isTablet()) {
            return 'tablet';
        }

        if ($agent->isMobile()) {
            return 'mobile';
        }

        if ($agent->isDesktop()) {
            return 'desktop';
        }

        return null;
    }

    public function getSummary(Page $page): array
    {
        $pageViews = AnalyticsEvent::query()
            ->where('page_id', $page->id)
            ->where('event_type', AnalyticsEventType::PageView)
            ->count();

        $uniqueVisitors = AnalyticsEvent::query()
            ->where('page_id', $page->id)
            ->where('event_type', AnalyticsEventType::PageView)
            ->whereNotNull('ip')
            ->distinct('ip')
            ->count('ip');

        $totalClicks = AnalyticsEvent::query()
            ->where('page_id', $page->id)
            ->where('event_type', AnalyticsEventType::LinkClick)
            ->count();

        $linkStats = $page->links()
            ->withCount([
                'analyticsEvents as click_count' => function ($query) {
                    $query->where('event_type', AnalyticsEventType::LinkClick);
                },
            ])
            ->orderBy('position')
            ->get()
            ->map(function (Link $link) use ($pageViews) {
                $ctr = $pageViews > 0
                    ? round(($link->click_count / $pageViews) * 100, 2)
                    : null;

                return [
                    'id' => $link->id,
                    'title' => $link->title,
                    'clicks' => $link->click_count,
                    'ctr' => $ctr,
                ];
            });

        return [
            'page_views' => $pageViews,
            'unique_visitors' => $uniqueVisitors,
            'total_clicks' => $totalClicks,
            'links' => $linkStats,
        ];
    }

    public function getReferrers(Page $page): Collection
    {
        return AnalyticsEvent::query()
            ->select('referrer', DB::raw('count(*) as total'))
            ->where('page_id', $page->id)
            ->where('event_type', AnalyticsEventType::PageView)
            ->groupBy('referrer')
            ->orderByDesc('total')
            ->get()
            ->map(fn ($row) => [
                'label' => $row->referrer ?: __('Direct / Unknown'),
                'total' => $row->total,
            ]);
    }

    public function getCountries(Page $page): Collection
    {
        return AnalyticsEvent::query()
            ->select('country', DB::raw('count(*) as total'))
            ->where('page_id', $page->id)
            ->where('event_type', AnalyticsEventType::PageView)
            ->groupBy('country')
            ->orderByDesc('total')
            ->get()
            ->map(fn ($row) => [
                'label' => $row->country ?: __('Unknown'),
                'total' => $row->total,
            ]);
    }

    public function getDevices(Page $page): Collection
    {
        return AnalyticsEvent::query()
            ->select('device', DB::raw('count(*) as total'))
            ->where('page_id', $page->id)
            ->where('event_type', AnalyticsEventType::PageView)
            ->groupBy('device')
            ->orderByDesc('total')
            ->get()
            ->map(fn ($row) => [
                'label' => $row->device ?: __('Unknown'),
                'total' => $row->total,
            ]);
    }
}
