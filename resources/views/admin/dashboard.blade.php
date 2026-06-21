<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="text-indigo-200 text-sm font-medium">{{ __('Admin Panel') }}</p>
                <h2 class="text-2xl sm:text-3xl font-bold text-white">{{ __('Admin Dashboard') }}</h2>
                <p class="text-indigo-100/90 text-sm mt-1">{{ __('Manage users, subscriptions, and requests') }}</p>
            </div>
            @if ($alertCount > 0)
                <div class="self-start rounded-2xl bg-white/15 backdrop-blur-sm border border-white/20 px-4 py-3 text-sm">
                    <div class="flex items-center gap-2 font-semibold">
                        <span class="flex h-8 w-8 items-center justify-center rounded-full bg-white/20 text-white text-xs font-bold">{{ $alertCount }}</span>
                        <span>{{ __(':count pending notifications', ['count' => $alertCount]) }}</span>
                    </div>
                </div>
            @endif
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">

            {{-- إحصائيات --}}
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
                <div class="admin-stat-card admin-stat-card--indigo">
                    <div class="flex items-center gap-3">
                        <span class="admin-stat-icon admin-stat-icon--indigo">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        </span>
                        <div class="min-w-0">
                            <p class="text-xs font-medium text-slate-500">{{ __('Total Users') }}</p>
                            <p class="text-2xl sm:text-3xl font-bold text-slate-800 tabular-nums">{{ number_format($stats['users']) }}</p>
                        </div>
                    </div>
                </div>

                <div class="admin-stat-card admin-stat-card--amber">
                    <div class="flex items-center gap-3">
                        <span class="admin-stat-icon admin-stat-icon--amber">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </span>
                        <div class="min-w-0">
                            <p class="text-xs font-medium text-slate-500">{{ __('Pending approval') }}</p>
                            <p class="text-2xl sm:text-3xl font-bold text-slate-800 tabular-nums">{{ number_format($stats['pending_users']) }}</p>
                        </div>
                    </div>
                </div>

                <div class="admin-stat-card admin-stat-card--violet">
                    <div class="flex items-center gap-3">
                        <span class="admin-stat-icon admin-stat-icon--violet">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/></svg>
                        </span>
                        <div class="min-w-0">
                            <p class="text-xs font-medium text-slate-500">{{ __('Pending Requests') }}</p>
                            <p class="text-2xl sm:text-3xl font-bold text-slate-800 tabular-nums">{{ number_format($stats['pending_requests']) }}</p>
                        </div>
                    </div>
                </div>

                <div class="admin-stat-card admin-stat-card--rose">
                    <div class="flex items-center gap-3">
                        <span class="admin-stat-icon admin-stat-icon--rose">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"/></svg>
                        </span>
                        <div class="min-w-0">
                            <p class="text-xs font-medium text-slate-500">{{ __('Banned Users') }}</p>
                            <p class="text-2xl sm:text-3xl font-bold text-slate-800 tabular-nums">{{ number_format($stats['banned_users']) }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 xl:grid-cols-5 gap-6">
                {{-- الإشعارات --}}
                <div class="xl:col-span-2 admin-panel-card overflow-hidden">
                    <div class="flex items-center justify-between px-5 py-4 border-b border-indigo-100/80 bg-gradient-to-l from-indigo-50/80 to-violet-50/50">
                        <div class="flex items-center gap-3">
                            <span class="admin-stat-icon admin-stat-icon--indigo">
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                            </span>
                            <div>
                                <h3 class="font-bold text-slate-800">{{ __('Notifications') }}</h3>
                                <p class="text-xs text-slate-500">{{ __('Latest activity requiring your attention') }}</p>
                            </div>
                        </div>
                        @if ($notifications->isNotEmpty())
                            <span class="rounded-full bg-indigo-600 px-2.5 py-0.5 text-xs font-bold text-white">{{ $notifications->count() }}</span>
                        @endif
                    </div>

                    @if ($notifications->isEmpty())
                        <div class="px-5 py-10 text-center">
                            <div class="mx-auto mb-3 flex h-12 w-12 items-center justify-center rounded-2xl bg-indigo-50 text-indigo-300">
                                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/></svg>
                            </div>
                            <p class="text-sm text-slate-500">{{ __('No new notifications') }}</p>
                        </div>
                    @else
                        <div class="divide-y divide-indigo-50 max-h-96 overflow-y-auto">
                            @foreach ($notifications as $notification)
                                @php
                                    $iconClass = match ($notification['color']) {
                                        'amber' => 'admin-stat-icon--amber',
                                        'indigo' => 'admin-stat-icon--indigo',
                                        'emerald' => 'admin-stat-icon--emerald',
                                        default => 'admin-stat-icon--violet',
                                    };
                                @endphp
                                <a href="{{ $notification['url'] }}" class="admin-notify-item group">
                                    <span class="admin-stat-icon {{ $iconClass }} shrink-0">
                                        @if ($notification['icon'] === 'user-plus')
                                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/></svg>
                                        @elseif ($notification['icon'] === 'inbox')
                                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/></svg>
                                        @else
                                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                                        @endif
                                    </span>
                                    <div class="min-w-0 flex-1">
                                        <p class="text-sm font-semibold text-slate-800 group-hover:text-indigo-700">{{ $notification['title'] }}</p>
                                        <p class="text-xs text-slate-500 truncate mt-0.5">{{ $notification['message'] }}</p>
                                        <p class="text-[11px] text-slate-400 mt-1">{{ $notification['time']->diffForHumans() }}</p>
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    @endif
                </div>

                {{-- وصول سريع --}}
                <div class="xl:col-span-3">
                    <h3 class="text-base font-bold text-slate-800 mb-4 flex items-center gap-2">
                        <span class="h-5 w-1 rounded-full bg-gradient-to-b from-indigo-500 to-violet-500"></span>
                        {{ __('Quick Access') }}
                    </h3>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        @php
                            $cards = [
                                ['route' => 'admin.users.index', 'title' => __('Users'), 'description' => __('Manage all platform users'), 'count' => $stats['users'], 'badge' => $stats['pending_users'] > 0 ? $stats['pending_users'].' '.__('pending') : null, 'icon' => 'users', 'bar' => 'indigo', 'iconTone' => 'indigo'],
                                ['route' => 'admin.subscriptions.index', 'title' => __('Subscriptions'), 'description' => __('View all subscriptions'), 'count' => $stats['subscriptions'], 'badge' => null, 'icon' => 'credit-card', 'bar' => 'violet', 'iconTone' => 'violet'],
                                ['route' => 'admin.banned-users.index', 'title' => __('Banned Users'), 'description' => __('View suspended accounts'), 'count' => $stats['banned_users'], 'badge' => null, 'icon' => 'ban', 'bar' => 'rose', 'iconTone' => 'rose'],
                                ['route' => 'admin.requests.index', 'title' => __('User Requests'), 'description' => __('Review user support requests'), 'count' => $stats['total_requests'], 'badge' => $stats['pending_requests'] > 0 ? $stats['pending_requests'].' '.__('Pending') : null, 'icon' => 'inbox', 'bar' => 'amber', 'iconTone' => 'amber'],
                                ['route' => 'admin.comments.index', 'title' => __('User Comments'), 'description' => __('View and reply to comments'), 'count' => $stats['user_comments'], 'badge' => null, 'icon' => 'chat', 'bar' => 'emerald', 'iconTone' => 'emerald'],
                            ];
                        @endphp

                        @foreach ($cards as $card)
                            <a href="{{ route($card['route']) }}" class="admin-access-card group">
                                <span class="admin-access-card__bar admin-access-card__bar--{{ $card['bar'] }}"></span>
                                <div class="flex items-start justify-between gap-3 pt-1">
                                    <span class="admin-stat-icon admin-stat-icon--{{ $card['iconTone'] }}">
                                        @if ($card['icon'] === 'users')
                                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                                        @elseif ($card['icon'] === 'credit-card')
                                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
                                        @elseif ($card['icon'] === 'ban')
                                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"/></svg>
                                        @elseif ($card['icon'] === 'inbox')
                                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/></svg>
                                        @else
                                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                                        @endif
                                    </span>
                                    <span class="text-3xl font-bold text-slate-800 tabular-nums leading-none">{{ number_format($card['count']) }}</span>
                                </div>
                                <h4 class="mt-4 text-base font-bold text-slate-800 group-hover:text-indigo-700 transition">{{ $card['title'] }}</h4>
                                <p class="text-xs text-slate-500 mt-1 leading-relaxed">{{ $card['description'] }}</p>
                                @if ($card['badge'])
                                    <span class="inline-flex mt-3 self-start items-center rounded-full bg-amber-50 border border-amber-200/80 px-2.5 py-0.5 text-[11px] font-semibold text-amber-700">
                                        {{ $card['badge'] }}
                                    </span>
                                @endif
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
