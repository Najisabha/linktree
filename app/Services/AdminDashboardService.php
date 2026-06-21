<?php

namespace App\Services;

use App\Models\Subscription;
use App\Models\User;
use App\Models\UserComment;
use App\Models\UserRequest;
use Illuminate\Support\Collection;

class AdminDashboardService
{
    public function stats(): array
    {
        return [
            'users' => User::query()->where('role', '!=', 'admin')->count(),
            'pending_users' => User::query()
                ->where('role', 'user')
                ->whereNull('approved_at')
                ->where('status', true)
                ->count(),
            'subscriptions' => Subscription::query()->where('status', true)->count(),
            'banned_users' => User::query()
                ->where('role', '!=', 'admin')
                ->where('status', false)
                ->count(),
            'pending_requests' => UserRequest::query()->where('status', 'pending')->count(),
            'total_requests' => UserRequest::query()->count(),
            'user_comments' => UserComment::query()->where('is_from_admin', false)->count(),
        ];
    }

    public function notifications(): Collection
    {
        $items = collect();

        User::query()
            ->where('role', 'user')
            ->whereNull('approved_at')
            ->where('status', true)
            ->latest()
            ->limit(5)
            ->get()
            ->each(function (User $user) use ($items) {
                $items->push([
                    'type' => 'registration',
                    'title' => __('New registration request'),
                    'message' => __(':name requested an account', ['name' => $user->name]),
                    'time' => $user->created_at,
                    'url' => route('admin.users.index'),
                    'icon' => 'user-plus',
                    'color' => 'amber',
                ]);
            });

        UserRequest::query()
            ->with('user')
            ->where('status', 'pending')
            ->latest()
            ->limit(5)
            ->get()
            ->each(function (UserRequest $request) use ($items) {
                $items->push([
                    'type' => 'request',
                    'title' => __('Support request'),
                    'message' => $request->subject,
                    'time' => $request->created_at,
                    'url' => route('admin.requests.index'),
                    'icon' => 'inbox',
                    'color' => 'indigo',
                ]);
            });

        UserComment::query()
            ->with('user')
            ->where('is_from_admin', false)
            ->latest()
            ->limit(5)
            ->get()
            ->each(function (UserComment $comment) use ($items) {
                $items->push([
                    'type' => 'comment',
                    'title' => __('New user comment'),
                    'message' => __('From :name', ['name' => $comment->user?->name ?? __('Unknown')]),
                    'time' => $comment->created_at,
                    'url' => route('admin.comments.index'),
                    'icon' => 'chat',
                    'color' => 'emerald',
                ]);
            });

        return $items->sortByDesc('time')->values()->take(8);
    }

    public function alertCount(): int
    {
        $stats = $this->stats();

        return $stats['pending_users'] + $stats['pending_requests'];
    }
}
