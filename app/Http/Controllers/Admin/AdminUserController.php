<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\AnalyticsService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminUserController extends Controller
{
    public function index(): View
    {
        $users = User::query()
            ->with('plan')
            ->where('role', '!=', 'admin')
            ->latest()
            ->paginate(15);

        $baseQuery = User::query()->where('role', '!=', 'admin');

        $stats = [
            'total' => (clone $baseQuery)->count(),
            'active' => (clone $baseQuery)->whereNotNull('approved_at')->where('status', true)->count(),
            'pending' => (clone $baseQuery)->whereNull('approved_at')->where('status', true)->count(),
            'banned' => (clone $baseQuery)->where('status', false)->count(),
        ];

        return view('admin.users.index', compact('users', 'stats'));
    }

    public function dashboard(User $user, AnalyticsService $analyticsService): View
    {
        abort_if($user->isAdmin(), 404);

        $page = $user->page()?->load(['links', 'qrCode', 'theme']);

        $summary = $page && $user->hasAnalytics()
            ? $analyticsService->getSummary($page)
            : null;

        return view('dashboard.index', [
            'page' => $page,
            'summary' => $summary,
            'viewingUser' => $user,
            'isAdminView' => true,
        ]);
    }

    public function toggleBan(User $user): RedirectResponse
    {
        abort_if($user->isAdmin(), 403);

        $user->update(['status' => ! $user->status]);

        $message = $user->status
            ? __('User has been unbanned.')
            : __('User has been banned.');

        return back()->with('status', $message);
    }

    public function approve(User $user): RedirectResponse
    {
        abort_if($user->isAdmin(), 403);

        if ($user->isApproved()) {
            return back()->with('status', __('User is already approved.'));
        }

        $user->update([
            'approved_at' => now(),
            'status' => true,
        ]);

        return back()->with('status', __('User has been approved.'));
    }
}
