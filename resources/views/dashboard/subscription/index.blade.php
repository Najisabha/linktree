<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('Subscription Plans') }}</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if (session('status'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">{{ session('status') }}</div>
            @endif

            @if ($currentPlan)
                <div class="bg-indigo-50 border border-indigo-200 rounded-lg p-4">
                    {{ __('You are currently on the :plan plan.', ['plan' => $currentPlan->name]) }}
                </div>
            @endif

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                @foreach ($plans as $plan)
                    <div class="bg-white shadow-sm sm:rounded-lg p-6 {{ $currentPlan?->id === $plan->id ? 'ring-2 ring-indigo-500' : '' }}">
                        <h3 class="text-xl font-bold text-gray-900">{{ $plan->name }}</h3>
                        <p class="text-3xl font-bold mt-2">
                            {{ $plan->isFree() ? __('Free') : '$'.$plan->price }}
                            @if (! $plan->isFree())
                                <span class="text-sm font-normal text-gray-500">/ {{ __('month') }}</span>
                            @endif
                        </p>
                        <ul class="mt-4 space-y-2 text-sm text-gray-600">
                            <li>{{ __(':count pages', ['count' => $plan->max_pages]) }}</li>
                            <li>{{ __(':count links', ['count' => $plan->max_links]) }}</li>
                            <li>{{ $plan->analytics ? __('Analytics included') : __('No analytics') }}</li>
                        </ul>

                        @if ($currentPlan?->id !== $plan->id)
                            <form method="POST" action="{{ route('dashboard.subscription.upgrade') }}" class="mt-6">
                                @csrf
                                <input type="hidden" name="plan_id" value="{{ $plan->id }}">
                                <x-primary-button>
                                    {{ $plan->isFree() ? __('Switch to Free') : __('Upgrade to :plan', ['plan' => $plan->name]) }}
                                </x-primary-button>
                            </form>
                        @else
                            <p class="mt-6 text-sm text-indigo-600 font-medium">{{ __('Current Plan') }}</p>
                        @endif
                    </div>
                @endforeach
            </div>

            @if ($user->subscriptions->isNotEmpty())
                <div class="bg-white shadow-sm sm:rounded-lg p-6">
                    <h3 class="text-lg font-medium mb-4">{{ __('Subscription History') }}</h3>
                    <ul class="divide-y divide-gray-200">
                        @foreach ($user->subscriptions as $subscription)
                            <li class="py-3 flex justify-between text-sm">
                                <span>{{ $subscription->plan->name }} ({{ $subscription->start_date->format('Y-m-d') }})</span>
                                <span>{{ $subscription->isActive() ? __('Active') : __('Inactive') }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
