<!DOCTYPE html>
@php($isRtl = app()->getLocale() === 'ar')
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ $isRtl ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name') }} — {{ __('Your links, one page') }}</title>
    <meta name="description" content="{{ __('Gather all your links in one professional page and track your audience.') }}">

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=cairo:400,500,600,700|figtree:400,500,600&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased text-gray-900 bg-slate-50">

    {{-- شريط التنقل --}}
    <header class="sticky top-0 z-50 bg-white/80 backdrop-blur-md border-b border-gray-100">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 h-16 flex items-center justify-between">
            <a href="/" class="text-xl font-bold text-indigo-600">{{ config('app.name') }}</a>

            <nav class="hidden md:flex items-center gap-8 text-sm font-medium text-gray-600">
                <a href="#features" class="hover:text-indigo-600 transition">{{ __('Features') }}</a>
                <a href="#how-it-works" class="hover:text-indigo-600 transition">{{ __('How it works') }}</a>
                <a href="#pricing" class="hover:text-indigo-600 transition">{{ __('Pricing') }}</a>
            </nav>

            <div class="flex items-center gap-3">
                @auth
                    <a href="{{ route('dashboard') }}" class="btn-primary text-sm py-2">{{ __('Dashboard') }}</a>
                @else
                    <a href="{{ route('login') }}" class="text-sm font-medium text-gray-600 hover:text-indigo-600 transition hidden sm:inline">{{ __('Log in') }}</a>
                    <a href="{{ route('register') }}" class="btn-primary text-sm py-2">{{ __('Get started free') }}</a>
                @endauth
            </div>
        </div>
    </header>

    {{-- القسم الرئيسي --}}
    <section class="relative overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-bl from-indigo-600 via-violet-600 to-purple-700"></div>
        <div class="absolute inset-0 opacity-20" style="background-image: radial-gradient(circle at 25% 25%, white 1px, transparent 1px); background-size: 24px 24px;"></div>

        <div class="relative max-w-6xl mx-auto px-4 sm:px-6 py-20 lg:py-28">
            <div class="grid lg:grid-cols-2 gap-12 items-center">
                <div class="text-white">
                    <span class="inline-block px-3 py-1 rounded-full bg-white/15 text-sm font-medium mb-6 border border-white/20">
                        {{ __('Smart Link Platform') }}
                    </span>
                    <h1 class="text-4xl sm:text-5xl lg:text-6xl font-bold leading-tight mb-6">
                        {{ __('All your links in one professional page') }}
                    </h1>
                    <p class="text-lg text-indigo-100 leading-relaxed mb-8 max-w-lg">
                        {{ __('Create a stunning bio page, share it anywhere, and track every click with powerful analytics.') }}
                    </p>
                    <div class="flex flex-wrap gap-4">
                        @auth
                            <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-2 px-6 py-3 bg-white text-indigo-700 rounded-xl font-bold text-sm hover:bg-indigo-50 transition shadow-lg">
                                {{ __('Go to Dashboard') }}
                            </a>
                        @else
                            <a href="{{ route('register') }}" class="inline-flex items-center gap-2 px-6 py-3 bg-white text-indigo-700 rounded-xl font-bold text-sm hover:bg-indigo-50 transition shadow-lg">
                                {{ __('Create your page — it\'s free') }}
                            </a>
                            <a href="{{ route('login') }}" class="inline-flex items-center gap-2 px-6 py-3 bg-white/10 text-white border border-white/30 rounded-xl font-semibold text-sm hover:bg-white/20 transition">
                                {{ __('Log in') }}
                            </a>
                        @endauth
                    </div>
                    <p class="mt-6 text-sm text-indigo-200">{{ __('No credit card required · Setup in 2 minutes') }}</p>
                </div>

                {{-- معاينة الهاتف --}}
                <div class="flex justify-center lg:justify-end">
                    <div class="relative w-72 sm:w-80">
                        <div class="absolute -inset-4 bg-white/10 rounded-3xl blur-2xl"></div>
                        <div class="relative bg-gray-900 rounded-[2.5rem] p-3 shadow-2xl border border-white/10">
                            <div class="bg-gradient-to-b from-indigo-500 to-purple-600 rounded-[2rem] p-6 min-h-[420px] flex flex-col items-center text-white text-center">
                                <div class="w-20 h-20 rounded-full bg-white/20 border-2 border-white/40 mb-4 flex items-center justify-center text-3xl">👤</div>
                                <p class="font-bold text-lg">@username</p>
                                <p class="text-sm text-indigo-100 mt-1 mb-6">{{ __('Content creator & designer') }}</p>
                                <div class="w-full space-y-3">
                                    <div class="bg-white/20 backdrop-blur rounded-full py-3 px-4 text-sm font-medium">Instagram</div>
                                    <div class="bg-white/20 backdrop-blur rounded-full py-3 px-4 text-sm font-medium">YouTube</div>
                                    <div class="bg-white/20 backdrop-blur rounded-full py-3 px-4 text-sm font-medium">WhatsApp</div>
                                    <div class="bg-white/20 backdrop-blur rounded-full py-3 px-4 text-sm font-medium">My Website</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- إحصائيات --}}
    <section class="bg-white border-b border-gray-100">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 py-12">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-8 text-center">
                <div>
                    <p class="text-3xl font-bold text-indigo-600">1</p>
                    <p class="text-sm text-gray-500 mt-1">{{ __('Link for everything') }}</p>
                </div>
                <div>
                    <p class="text-3xl font-bold text-indigo-600">QR</p>
                    <p class="text-sm text-gray-500 mt-1">{{ __('Auto-generated code') }}</p>
                </div>
                <div>
                    <p class="text-3xl font-bold text-indigo-600">📊</p>
                    <p class="text-sm text-gray-500 mt-1">{{ __('Real-time analytics') }}</p>
                </div>
                <div>
                    <p class="text-3xl font-bold text-indigo-600">⚡</p>
                    <p class="text-sm text-gray-500 mt-1">{{ __('Launch in minutes') }}</p>
                </div>
            </div>
        </div>
    </section>

    {{-- المميزات --}}
    <section id="features" class="py-20">
        <div class="max-w-6xl mx-auto px-4 sm:px-6">
            <div class="text-center mb-14">
                <h2 class="text-3xl font-bold text-gray-900 mb-3">{{ __('Everything you need to grow') }}</h2>
                <p class="text-gray-500 max-w-xl mx-auto">{{ __('A complete platform to showcase your brand and understand your audience.') }}</p>
            </div>

            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach ([
                    ['icon' => '🔗', 'title' => __('Unlimited-style links'), 'desc' => __('Add social media, websites, stores, and custom buttons.')],
                    ['icon' => '🎨', 'title' => __('Custom design'), 'desc' => __('Choose colors, fonts, and cover to match your brand.')],
                    ['icon' => '📱', 'title' => __('QR Code'), 'desc' => __('Share your page offline with an auto-generated QR code.')],
                    ['icon' => '📊', 'title' => __('Advanced analytics'), 'desc' => __('Track visitors, clicks, countries, devices, and traffic sources.')],
                    ['icon' => '⚡', 'title' => __('Fast & responsive'), 'desc' => __('Your page looks great on mobile, tablet, and desktop.')],
                    ['icon' => '🔒', 'title' => __('Secure & reliable'), 'desc' => __('Your data is protected with industry-standard security.')],
                ] as $feature)
                    <div class="dashboard-card hover:border-indigo-200 hover:shadow-md transition group">
                        <span class="text-3xl">{{ $feature['icon'] }}</span>
                        <h3 class="font-bold text-gray-900 mt-4 group-hover:text-indigo-700">{{ $feature['title'] }}</h3>
                        <p class="text-sm text-gray-500 mt-2 leading-relaxed">{{ $feature['desc'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- كيف يعمل --}}
    <section id="how-it-works" class="py-20 bg-white border-y border-gray-100">
        <div class="max-w-6xl mx-auto px-4 sm:px-6">
            <div class="text-center mb-14">
                <h2 class="text-3xl font-bold text-gray-900 mb-3">{{ __('How it works') }}</h2>
                <p class="text-gray-500">{{ __('Three simple steps to launch your page') }}</p>
            </div>

            <div class="grid md:grid-cols-3 gap-8">
                @foreach ([
                    ['step' => '1', 'title' => __('Create your account'), 'desc' => __('Sign up for free in less than a minute.')],
                    ['step' => '2', 'title' => __('Build your page'), 'desc' => __('Add your links, photo, bio, and choose your design.')],
                    ['step' => '3', 'title' => __('Share & grow'), 'desc' => __('Share your unique link and track your audience.')],
                ] as $item)
                    <div class="text-center">
                        <div class="w-14 h-14 rounded-2xl bg-indigo-600 text-white text-xl font-bold flex items-center justify-center mx-auto mb-5 shadow-lg shadow-indigo-200">
                            {{ $item['step'] }}
                        </div>
                        <h3 class="font-bold text-gray-900 text-lg mb-2">{{ $item['title'] }}</h3>
                        <p class="text-sm text-gray-500 leading-relaxed">{{ $item['desc'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- الأسعار --}}
    <section id="pricing" class="py-20">
        <div class="max-w-6xl mx-auto px-4 sm:px-6">
            <div class="text-center mb-14">
                <h2 class="text-3xl font-bold text-gray-900 mb-3">{{ __('Simple, transparent pricing') }}</h2>
                <p class="text-gray-500">{{ __('Start free, upgrade when you need more') }}</p>
            </div>

            <div class="grid md:grid-cols-2 gap-6 max-w-3xl mx-auto">
                <div class="dashboard-card">
                    <p class="text-sm font-semibold text-indigo-600 mb-1">{{ __('Free') }}</p>
                    <p class="text-4xl font-bold text-gray-900 mb-4">$0</p>
                    <ul class="space-y-3 text-sm text-gray-600 mb-8">
                        <li class="flex items-center gap-2"><span class="text-emerald-500">✓</span> {{ __('1 page') }}</li>
                        <li class="flex items-center gap-2"><span class="text-emerald-500">✓</span> {{ __('Up to 5 links') }}</li>
                        <li class="flex items-center gap-2"><span class="text-emerald-500">✓</span> {{ __('Basic analytics') }}</li>
                        <li class="flex items-center gap-2"><span class="text-emerald-500">✓</span> {{ __('QR Code') }}</li>
                    </ul>
                    <a href="{{ route('register') }}" class="btn-secondary w-full justify-center">{{ __('Get started') }}</a>
                </div>

                <div class="dashboard-card ring-2 ring-indigo-500 relative">
                    <span class="absolute -top-3 start-6 px-3 py-0.5 bg-indigo-600 text-white text-xs font-bold rounded-full">{{ __('Most popular') }}</span>
                    <p class="text-sm font-semibold text-indigo-600 mb-1">Premium</p>
                    <p class="text-4xl font-bold text-gray-900 mb-1">$9.99 <span class="text-base font-normal text-gray-400">/ {{ __('month') }}</span></p>
                    <ul class="space-y-3 text-sm text-gray-600 mb-8 mt-4">
                        <li class="flex items-center gap-2"><span class="text-emerald-500">✓</span> {{ __('5 pages') }}</li>
                        <li class="flex items-center gap-2"><span class="text-emerald-500">✓</span> {{ __('Up to 50 links') }}</li>
                        <li class="flex items-center gap-2"><span class="text-emerald-500">✓</span> {{ __('Full analytics') }}</li>
                        <li class="flex items-center gap-2"><span class="text-emerald-500">✓</span> {{ __('Priority support') }}</li>
                    </ul>
                    <a href="{{ route('register') }}" class="btn-primary w-full justify-center">{{ __('Upgrade now') }}</a>
                </div>
            </div>
        </div>
    </section>

    {{-- دعوة للعمل --}}
    <section class="py-20">
        <div class="max-w-4xl mx-auto px-4 sm:px-6">
            <div class="rounded-2xl bg-gradient-to-l from-indigo-600 to-violet-600 p-10 sm:p-14 text-center text-white shadow-xl">
                <h2 class="text-3xl font-bold mb-4">{{ __('Ready to launch your page?') }}</h2>
                <p class="text-indigo-100 mb-8 max-w-md mx-auto">{{ __('Join creators, businesses, and influencers who use :name to connect with their audience.', ['name' => config('app.name')]) }}</p>
                <a href="{{ route('register') }}" class="inline-flex items-center gap-2 px-8 py-3.5 bg-white text-indigo-700 rounded-xl font-bold text-sm hover:bg-indigo-50 transition shadow-lg">
                    {{ __('Create your free page now') }}
                </a>
            </div>
        </div>
    </section>

    {{-- التذييل --}}
    <footer class="bg-gray-900 text-gray-400 py-10">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 flex flex-col sm:flex-row items-center justify-between gap-4">
            <div class="text-center sm:text-start">
                <p class="text-white font-bold text-lg">{{ config('app.name') }}</p>
                <p class="text-sm mt-1">{{ __('Your links, one page.') }}</p>
            </div>
            <div class="flex gap-6 text-sm">
                <a href="{{ route('login') }}" class="hover:text-white transition">{{ __('Log in') }}</a>
                <a href="{{ route('register') }}" class="hover:text-white transition">{{ __('Register') }}</a>
            </div>
            <p class="text-xs text-gray-500">&copy; {{ date('Y') }} {{ config('app.name') }}</p>
        </div>
    </footer>

</body>
</html>
