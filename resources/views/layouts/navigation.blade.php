<nav x-data="{ open: false }" class="bg-white border-b border-gray-100 shadow-sm">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex items-center gap-8">
                <a href="{{ route('dashboard') }}" class="text-lg font-bold text-indigo-600 shrink-0">
                    {{ config('app.name') }}
                </a>

                <div class="hidden sm:flex items-center gap-6">
                    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard') && ! request()->routeIs('admin.*')">
                        {{ __('Dashboard') }}
                    </x-nav-link>
                    @if (Auth::user()->page())
                        <x-nav-link :href="route('dashboard.pages.edit', Auth::user()->page())" :active="request()->routeIs('dashboard.pages.*')">
                            {{ __('My Page') }}
                        </x-nav-link>
                    @else
                        <x-nav-link :href="route('dashboard.pages.create')" :active="request()->routeIs('dashboard.pages.*')">
                            {{ __('Create Page') }}
                        </x-nav-link>
                    @endif
                    <x-nav-link :href="route('dashboard.subscription')" :active="request()->routeIs('dashboard.subscription')">
                        {{ __('Subscription') }}
                    </x-nav-link>
                    @if (Auth::user()->isAdmin())
                        <x-nav-link :href="route('admin.dashboard')" :active="request()->routeIs('admin.*')">
                            {{ __('Admin Panel') }}
                        </x-nav-link>
                    @endif
                </div>
            </div>

            <div class="hidden sm:flex sm:items-center gap-3">
                @if (Auth::user()->isAdmin())
                    <div x-data="{ open: false }" class="relative">
                        <button @click="open = !open" type="button" class="relative inline-flex items-center justify-center w-10 h-10 rounded-lg text-gray-500 hover:bg-gray-100 hover:text-gray-700 transition" aria-label="{{ __('Notifications') }}">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                            @if (($adminAlertCount ?? 0) > 0)
                                <span class="absolute -top-0.5 -start-0.5 flex h-5 min-w-5 items-center justify-center rounded-full bg-red-500 px-1 text-[10px] font-bold text-white">
                                    {{ $adminAlertCount > 9 ? '9+' : $adminAlertCount }}
                                </span>
                            @endif
                        </button>
                        <div x-show="open" @click.outside="open = false" x-transition class="absolute start-0 mt-2 w-80 rounded-xl bg-white shadow-lg ring-1 ring-black/5 z-50 overflow-hidden" style="display: none;">
                            <div class="px-4 py-3 border-b border-gray-100 bg-gray-50">
                                <p class="font-semibold text-gray-900">{{ __('Notifications') }}</p>
                            </div>
                            @if (($adminNotifications ?? collect())->isEmpty())
                                <p class="px-4 py-6 text-sm text-gray-500 text-center">{{ __('No new notifications') }}</p>
                            @else
                                <div class="max-h-80 overflow-y-auto divide-y divide-gray-100">
                                    @foreach ($adminNotifications as $notification)
                                        <a href="{{ $notification['url'] }}" class="block px-4 py-3 hover:bg-gray-50 transition">
                                            <p class="text-sm font-semibold text-gray-900">{{ $notification['title'] }}</p>
                                            <p class="text-xs text-gray-500 truncate">{{ $notification['message'] }}</p>
                                        </a>
                                    @endforeach
                                </div>
                            @endif
                            <a href="{{ route('admin.dashboard') }}" class="block px-4 py-3 text-center text-sm font-semibold text-indigo-600 bg-gray-50 hover:bg-indigo-50 border-t border-gray-100">
                                {{ __('View all notifications') }}
                            </a>
                        </div>
                    </div>
                @endif
                <x-dropdown align="left" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center gap-2 px-3 py-2 text-sm font-medium rounded-lg text-gray-600 hover:text-gray-900 hover:bg-gray-50 transition">
                            <span class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-indigo-100 text-indigo-700 font-semibold text-xs">
                                {{ mb_substr(Auth::user()->name, 0, 1) }}
                            </span>
                            <span>{{ Auth::user()->name }}</span>
                            <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                            </svg>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')">
                            {{ __('Profile') }}
                        </x-dropdown-link>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link :href="route('logout')"
                                onclick="event.preventDefault(); this.closest('form').submit();">
                                {{ __('Log Out') }}
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            <div class="flex items-center sm:hidden">
                <button @click="open = ! open" class="p-2 rounded-lg text-gray-500 hover:bg-gray-100">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden border-t border-gray-100">
        <div class="pt-2 pb-3 space-y-1 px-2">
            <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">{{ __('Dashboard') }}</x-responsive-nav-link>
            @if (Auth::user()->page())
                <x-responsive-nav-link :href="route('dashboard.pages.edit', Auth::user()->page())" :active="request()->routeIs('dashboard.pages.*')">{{ __('My Page') }}</x-responsive-nav-link>
            @else
                <x-responsive-nav-link :href="route('dashboard.pages.create')" :active="request()->routeIs('dashboard.pages.*')">{{ __('Create Page') }}</x-responsive-nav-link>
            @endif
            <x-responsive-nav-link :href="route('dashboard.subscription')" :active="request()->routeIs('dashboard.subscription')">{{ __('Subscription') }}</x-responsive-nav-link>
            @if (Auth::user()->isAdmin())
                <x-responsive-nav-link :href="route('admin.dashboard')" :active="request()->routeIs('admin.*')">{{ __('Admin Panel') }}</x-responsive-nav-link>
            @endif
        </div>
        <div class="pt-4 pb-3 border-t border-gray-100 px-4">
            <div class="font-medium text-gray-800">{{ Auth::user()->name }}</div>
            <div class="text-sm text-gray-500">{{ Auth::user()->email }}</div>
            <div class="mt-3 space-y-1">
                <x-responsive-nav-link :href="route('profile.edit')">{{ __('Profile') }}</x-responsive-nav-link>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <x-responsive-nav-link :href="route('logout')" onclick="event.preventDefault(); this.closest('form').submit();">{{ __('Log Out') }}</x-responsive-nav-link>
                </form>
            </div>
        </div>
    </div>
</nav>
