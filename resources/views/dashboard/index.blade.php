<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-2xl font-bold text-gray-900">
                    @if (! empty($isAdminView) && isset($viewingUser))
                        @if ($page)
                            {{ __('Welcome to :name', ['name' => $page->title]) }}
                        @else
                            {{ __('Viewing dashboard for :name', ['name' => $viewingUser->name]) }}
                        @endif
                    @elseif ($page)
                        {{ __('Welcome to :name', ['name' => $page->title]) }}
                    @else
                        {{ __('Hello, :name', ['name' => auth()->user()->name]) }}
                    @endif
                </h2>
                <p class="text-sm text-gray-500 mt-1">
                    @if ($page)
                        {{ __('Here is an overview of your page performance') }}
                    @else
                        {{ __('Start by creating your personal links page') }}
                    @endif
                </p>
            </div>

            @if ($page)
                <div class="flex flex-wrap gap-2">
                    @if (! empty($isAdminView))
                        <a href="{{ route('admin.users.index') }}" class="btn-secondary">{{ __('Back to Users') }}</a>
                    @endif
                    <a href="{{ route('page.show', $page->slug) }}" target="_blank" class="btn-secondary">{{ __('Preview Page') }}</a>
                    @if (empty($isAdminView))
                        <a href="{{ route('dashboard.pages.edit', $page) }}" class="btn-primary">{{ __('Edit Page') }}</a>
                    @endif
                </div>
            @endif
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            @if (session('status'))
                <div class="rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 text-sm">
                    {{ session('status') }}
                </div>
            @endif

            @if (! empty($isAdminView))
                <div class="rounded-xl bg-amber-50 border border-amber-200 text-amber-800 px-4 py-3 text-sm">
                    {{ __('Admin view — you are viewing this user\'s dashboard.') }}
                </div>
            @endif

            {{-- الباقة الحالية --}}
            @if (empty($isAdminView) && auth()->user()->plan)
                <div class="dashboard-card flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 bg-gradient-to-l from-indigo-50 to-white">
                    <div>
                        <p class="text-sm text-gray-500">{{ __('Current Plan') }}</p>
                        <p class="text-lg font-bold text-indigo-700">{{ auth()->user()->plan->name }}</p>
                    </div>
                    <a href="{{ route('dashboard.subscription') }}" class="btn-secondary text-indigo-700 border-indigo-200">
                        {{ __('Manage Subscription') }}
                    </a>
                </div>
            @endif

            {{-- لوحة الأدمن السريعة --}}
            @if (empty($isAdminView) && auth()->user()->isAdmin())
                <a href="{{ route('admin.dashboard') }}" class="dashboard-card block hover:border-indigo-200 hover:shadow-md transition group">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="font-bold text-gray-900 group-hover:text-indigo-700">{{ __('Admin Panel') }}</p>
                            <p class="text-sm text-gray-500 mt-1">{{ __('Manage users, subscriptions, and requests') }}</p>
                        </div>
                        <span class="text-indigo-600 text-xl">&larr;</span>
                    </div>
                </a>
            @endif

            @if (! $page)
                {{-- بطاقة البدء --}}
                <div class="dashboard-card text-center py-10">
                    <div class="mx-auto w-16 h-16 rounded-full bg-indigo-100 flex items-center justify-center text-3xl mb-4">🔗</div>
                    <h3 class="text-xl font-bold text-gray-900 mb-2">{{ __('Create your first page') }}</h3>
                    <p class="text-gray-500 max-w-md mx-auto mb-6">{{ __('Gather all your links in one place and share a single URL with your audience.') }}</p>

                    @if (empty($isAdminView))
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 max-w-2xl mx-auto mb-8 text-sm text-gray-600">
                            <div class="p-4 rounded-lg bg-slate-50">
                                <span class="font-bold text-indigo-600">1</span>
                                <p class="mt-1">{{ __('Choose a unique link') }}</p>
                            </div>
                            <div class="p-4 rounded-lg bg-slate-50">
                                <span class="font-bold text-indigo-600">2</span>
                                <p class="mt-1">{{ __('Add your social links') }}</p>
                            </div>
                            <div class="p-4 rounded-lg bg-slate-50">
                                <span class="font-bold text-indigo-600">3</span>
                                <p class="mt-1">{{ __('Share your page') }}</p>
                            </div>
                        </div>
                        <a href="{{ route('dashboard.pages.create') }}" class="btn-primary text-base px-8 py-3">
                            {{ __('Create Your Page') }}
                        </a>
                    @else
                        <p class="text-gray-500">{{ __('This user has no page yet.') }}</p>
                    @endif
                </div>
            @else
                {{-- إجراءات سريعة --}}
                @if (empty($isAdminView))
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
                        <a href="{{ route('dashboard.pages.edit', $page) }}" class="dashboard-card text-center hover:border-indigo-200 transition py-4">
                            <span class="text-2xl">✏️</span>
                            <p class="text-sm font-semibold mt-2">{{ __('Edit Page') }}</p>
                        </a>
                        <a href="{{ route('page.show', $page->slug) }}" target="_blank" class="dashboard-card text-center hover:border-indigo-200 transition py-4">
                            <span class="text-2xl">👁️</span>
                            <p class="text-sm font-semibold mt-2">{{ __('Preview Page') }}</p>
                        </a>
                        <a href="{{ route('dashboard.subscription') }}" class="dashboard-card text-center hover:border-indigo-200 transition py-4">
                            <span class="text-2xl">⭐</span>
                            <p class="text-sm font-semibold mt-2">{{ __('Subscription') }}</p>
                        </a>
                        @if ($page->qrCode)
                            <a href="{{ route('dashboard.pages.qr.download', $page) }}" class="dashboard-card text-center hover:border-indigo-200 transition py-4">
                                <span class="text-2xl">📱</span>
                                <p class="text-sm font-semibold mt-2">{{ __('QR Code') }}</p>
                            </a>
                        @endif
                    </div>
                @endif

                @if ($summary)
                    <div>
                        <h3 class="section-title">{{ __('Statistics') }}</h3>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <div class="stat-card border-s-4 border-s-indigo-500">
                                <p class="text-sm text-gray-500">{{ __('Visitors') }}</p>
                                <p class="text-3xl font-bold text-gray-900">{{ $summary['unique_visitors'] ?? 0 }}</p>
                            </div>
                            <div class="stat-card border-s-4 border-s-blue-500">
                                <p class="text-sm text-gray-500">{{ __('Page Views') }}</p>
                                <p class="text-3xl font-bold text-gray-900">{{ $summary['page_views'] ?? 0 }}</p>
                            </div>
                            <div class="stat-card border-s-4 border-s-emerald-500">
                                <p class="text-sm text-gray-500">{{ __('Total Clicks') }}</p>
                                <p class="text-3xl font-bold text-gray-900">{{ $summary['total_clicks'] ?? 0 }}</p>
                            </div>
                        </div>
                    </div>

                    <div>
                        <h3 class="section-title">{{ __('Analytics Details') }}</h3>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <a href="{{ route('dashboard.analytics.sources') }}" class="dashboard-card hover:border-indigo-200 hover:shadow-md transition group">
                                <p class="font-bold text-gray-900 group-hover:text-indigo-700">{{ __('Traffic Sources') }}</p>
                                <p class="text-sm text-gray-500 mt-1">{{ __('See where your visitors come from') }}</p>
                            </a>
                            <a href="{{ route('dashboard.analytics.countries') }}" class="dashboard-card hover:border-indigo-200 hover:shadow-md transition group">
                                <p class="font-bold text-gray-900 group-hover:text-indigo-700">{{ __('Countries') }}</p>
                                <p class="text-sm text-gray-500 mt-1">{{ __('Visitor countries breakdown') }}</p>
                            </a>
                            <a href="{{ route('dashboard.analytics.devices') }}" class="dashboard-card hover:border-indigo-200 hover:shadow-md transition group">
                                <p class="font-bold text-gray-900 group-hover:text-indigo-700">{{ __('Devices') }}</p>
                                <p class="text-sm text-gray-500 mt-1">{{ __('Desktop, mobile, and tablet stats') }}</p>
                            </a>
                        </div>
                    </div>

                    <div class="dashboard-card">
                        <h3 class="section-title">{{ __('Link Performance (CTR)') }}</h3>
                        @if (($summary['links'] ?? collect())->isEmpty())
                            <p class="text-gray-500 text-sm">{{ __('No links yet. Add links from the page editor.') }}</p>
                        @else
                            <div class="overflow-x-auto rounded-lg border border-gray-100">
                                <table class="min-w-full divide-y divide-gray-200 text-sm">
                                    <thead class="bg-slate-50">
                                        <tr>
                                            <th class="px-4 py-3 text-start font-semibold text-gray-600">{{ __('Link') }}</th>
                                            <th class="px-4 py-3 text-start font-semibold text-gray-600">{{ __('Clicks') }}</th>
                                            <th class="px-4 py-3 text-start font-semibold text-gray-600">{{ __('CTR') }}</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-gray-100">
                                        @foreach ($summary['links'] as $linkStat)
                                            <tr class="hover:bg-slate-50">
                                                <td class="px-4 py-3 font-medium">{{ $linkStat['title'] }}</td>
                                                <td class="px-4 py-3">{{ $linkStat['clicks'] }}</td>
                                                <td class="px-4 py-3">
                                                    @if ($linkStat['ctr'] !== null)
                                                        <span class="inline-flex px-2 py-0.5 rounded-full bg-indigo-50 text-indigo-700 text-xs font-semibold">{{ $linkStat['ctr'] }}%</span>
                                                    @else
                                                        —
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @endif
                    </div>
                @elseif (empty($isAdminView) && ! auth()->user()->hasAnalytics())
                    <div class="dashboard-card text-center py-8">
                        <p class="text-gray-600 mb-3">{{ __('Analytics are not available on your current plan.') }}</p>
                        <a href="{{ route('dashboard.subscription') }}" class="btn-primary">{{ __('Upgrade your plan') }}</a>
                    </div>
                @endif

                @if ($page->qrCode && empty($isAdminView))
                    <div class="dashboard-card flex flex-col sm:flex-row items-center gap-6">
                        <img src="{{ $page->qrCode->url }}" alt="QR" class="w-36 h-36 rounded-lg border border-gray-100 p-2">
                        <div class="text-center sm:text-start">
                            <h3 class="font-bold text-gray-900 mb-1">{{ __('QR Code') }}</h3>
                            <p class="text-sm text-gray-500 mb-4">{{ __('Scan or download your page QR code') }}</p>
                            <a href="{{ route('dashboard.pages.qr.download', $page) }}" class="btn-primary">{{ __('Download QR Code') }}</a>
                        </div>
                    </div>
                @endif
            @endif

            {{-- الدعم والتواصل --}}
            @if (empty($isAdminView) && $page)
                <div>
                    <h3 class="section-title">{{ __('Support & Feedback') }}</h3>
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                        <div class="dashboard-card">
                            <h4 class="font-bold text-gray-900 mb-1">{{ __('Submit a Request') }}</h4>
                            <p class="text-sm text-gray-500 mb-4">{{ __('Need help? Send us a support request.') }}</p>
                            <form method="POST" action="{{ route('dashboard.requests.store') }}" class="space-y-4">
                                @csrf
                                <div>
                                    <x-input-label for="subject" :value="__('Subject')" />
                                    <x-text-input id="subject" name="subject" class="block mt-1 w-full" required />
                                </div>
                                <div>
                                    <x-input-label for="message" :value="__('Message')" />
                                    <textarea id="message" name="message" rows="3" class="mt-1 block w-full border-gray-300 rounded-lg shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required></textarea>
                                </div>
                                <x-primary-button>{{ __('Submit Request') }}</x-primary-button>
                            </form>
                        </div>

                        <div class="dashboard-card">
                            <h4 class="font-bold text-gray-900 mb-1">{{ __('Leave a Comment') }}</h4>
                            <p class="text-sm text-gray-500 mb-4">{{ __('Share your feedback or suggestions with us.') }}</p>
                            <form method="POST" action="{{ route('dashboard.comments.store') }}" class="space-y-4">
                                @csrf
                                <div>
                                    <x-input-label for="comment" :value="__('Comment')" />
                                    <textarea id="comment" name="comment" rows="3" class="mt-1 block w-full border-gray-300 rounded-lg shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required></textarea>
                                </div>
                                <x-primary-button>{{ __('Submit Comment') }}</x-primary-button>
                            </form>
                        </div>
                    </div>
                </div>
            @endif

        </div>
    </div>
</x-app-layout>
