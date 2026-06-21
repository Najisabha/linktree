<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <a href="{{ route('admin.dashboard') }}" class="admin-back-link mb-2">
                    <svg class="h-4 w-4 rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    {{ __('Admin Home') }}
                </a>
                <p class="text-indigo-200 text-sm font-medium">{{ __('Admin Panel') }}</p>
                <h2 class="text-2xl sm:text-3xl font-bold text-white">{{ __('Users') }}</h2>
                <p class="text-indigo-100/90 text-sm mt-1">{{ __('Manage all platform users') }}</p>
            </div>
            @if ($stats['pending'] > 0)
                <div class="self-start rounded-2xl bg-white/15 backdrop-blur-sm border border-white/20 px-4 py-3 text-sm font-semibold text-white">
                    {{ $stats['pending'] }} {{ __('Pending approval') }}
                </div>
            @endif
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            @if (session('status'))
                <div class="rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 px-5 py-3 text-sm font-medium flex items-center gap-2">
                    <svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    {{ session('status') }}
                </div>
            @endif

            {{-- إحصائيات --}}
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
                <div class="admin-stat-card admin-stat-card--indigo">
                    <div class="flex items-center gap-3">
                        <span class="admin-stat-icon admin-stat-icon--indigo">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        </span>
                        <div>
                            <p class="text-xs font-medium text-slate-500">{{ __('Total Users') }}</p>
                            <p class="text-2xl font-bold text-slate-800 tabular-nums">{{ number_format($stats['total']) }}</p>
                        </div>
                    </div>
                </div>
                <div class="admin-stat-card admin-stat-card--violet">
                    <div class="flex items-center gap-3">
                        <span class="admin-stat-icon admin-stat-icon--emerald">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </span>
                        <div>
                            <p class="text-xs font-medium text-slate-500">{{ __('Active') }}</p>
                            <p class="text-2xl font-bold text-slate-800 tabular-nums">{{ number_format($stats['active']) }}</p>
                        </div>
                    </div>
                </div>
                <div class="admin-stat-card admin-stat-card--amber">
                    <div class="flex items-center gap-3">
                        <span class="admin-stat-icon admin-stat-icon--amber">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </span>
                        <div>
                            <p class="text-xs font-medium text-slate-500">{{ __('Pending approval') }}</p>
                            <p class="text-2xl font-bold text-slate-800 tabular-nums">{{ number_format($stats['pending']) }}</p>
                        </div>
                    </div>
                </div>
                <div class="admin-stat-card admin-stat-card--rose">
                    <div class="flex items-center gap-3">
                        <span class="admin-stat-icon admin-stat-icon--rose">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"/></svg>
                        </span>
                        <div>
                            <p class="text-xs font-medium text-slate-500">{{ __('Banned Users') }}</p>
                            <p class="text-2xl font-bold text-slate-800 tabular-nums">{{ number_format($stats['banned']) }}</p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- جدول المستخدمين --}}
            <div class="admin-table-wrap">
                <div class="px-5 py-4 border-b border-indigo-100/80 bg-gradient-to-l from-indigo-50/80 to-violet-50/50">
                    <h3 class="font-bold text-slate-800">{{ __('Users') }}</h3>
                    <p class="text-xs text-slate-500 mt-0.5">{{ __('Review, approve, or manage user accounts') }}</p>
                </div>

                <div class="overflow-x-auto">
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th>{{ __('Name') }}</th>
                                <th>{{ __('Email') }}</th>
                                <th>{{ __('Plan') }}</th>
                                <th>{{ __('Status') }}</th>
                                <th class="text-end">{{ __('Actions') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($users as $user)
                                <tr>
                                    <td>
                                        <div class="flex items-center gap-3">
                                            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-gradient-to-bl from-indigo-500 to-violet-600 text-sm font-bold text-white shadow-sm">
                                                {{ mb_substr($user->name, 0, 1) }}
                                            </span>
                                            <div class="min-w-0">
                                                <p class="font-semibold text-slate-800">{{ $user->name }}</p>
                                                <p class="text-xs text-slate-400">{{ $user->created_at->diffForHumans() }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="text-slate-600">{{ $user->email }}</span>
                                    </td>
                                    <td>
                                        @if ($user->plan)
                                            <span class="admin-badge admin-badge--plan">{{ $user->plan->name }}</span>
                                        @else
                                            <span class="text-slate-400">—</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if (! $user->status)
                                            <span class="admin-badge admin-badge--banned">{{ __('Banned') }}</span>
                                        @elseif ($user->isPendingApproval())
                                            <span class="admin-badge admin-badge--pending">{{ __('Pending approval') }}</span>
                                        @else
                                            <span class="admin-badge admin-badge--active">{{ __('Active') }}</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="flex flex-wrap items-center justify-end gap-2">
                                            <a href="{{ route('admin.users.dashboard', $user) }}" class="admin-action-btn admin-action-btn--primary">
                                                {{ __('Dashboard') }}
                                            </a>
                                            @if ($user->isPendingApproval())
                                                <form method="POST" action="{{ route('admin.users.approve', $user) }}" class="inline">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit" class="admin-action-btn admin-action-btn--success">
                                                        {{ __('Approve') }}
                                                    </button>
                                                </form>
                                            @endif
                                            <form method="POST" action="{{ route('admin.users.toggle-ban', $user) }}" class="inline">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="admin-action-btn {{ $user->status ? 'admin-action-btn--danger' : 'admin-action-btn--success' }}">
                                                    {{ $user->status ? __('Ban') : __('Unban') }}
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="py-16 text-center">
                                        <div class="mx-auto mb-3 flex h-14 w-14 items-center justify-center rounded-2xl bg-indigo-50 text-indigo-300">
                                            <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                        </div>
                                        <p class="text-slate-500 font-medium">{{ __('No users found.') }}</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            @if ($users->hasPages())
                <div class="admin-panel-card px-4 py-3">
                    {{ $users->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
