<?php

namespace App\Http\Controllers;

use App\Models\Plan;
use App\Services\SubscriptionService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SubscriptionController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user()->load('plan', 'subscriptions.plan');

        $plans = Plan::query()->orderBy('price')->get();

        return view('dashboard.subscription.index', [
            'user' => $user,
            'plans' => $plans,
            'currentPlan' => $user->plan,
        ]);
    }

    public function upgrade(Request $request, SubscriptionService $subscriptionService): RedirectResponse
    {
        $request->validate([
            'plan_id' => ['required', 'exists:plans,id'],
        ]);

        $plan = Plan::findOrFail($request->input('plan_id'));
        $user = $request->user();

        if ($user->plan_id === $plan->id) {
            return back()->withErrors(['plan_id' => __('You are already on this plan.')]);
        }

        $subscriptionService->upgrade($user, $plan);

        return redirect()
            ->route('dashboard.subscription')
            ->with('status', __('Your subscription has been upgraded to :plan.', ['plan' => $plan->name]));
    }
}
