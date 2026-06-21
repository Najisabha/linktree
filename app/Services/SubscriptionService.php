<?php

namespace App\Services;

use App\Models\Payment;
use App\Models\Plan;
use App\Models\Subscription;
use App\Models\User;
use Illuminate\Support\Str;

class SubscriptionService
{
    public function assignPlan(User $user, Plan $plan, bool $recordPayment = false): Subscription
    {
        $subscription = Subscription::create([
            'user_id' => $user->id,
            'plan_id' => $plan->id,
            'start_date' => now()->toDateString(),
            'end_date' => $plan->isFree() ? null : now()->addMonth()->toDateString(),
            'status' => true,
        ]);

        $user->update(['plan_id' => $plan->id]);

        if ($recordPayment && ! $plan->isFree()) {
            Payment::create([
                'user_id' => $user->id,
                'subscription_id' => $subscription->id,
                'amount' => $plan->price,
                'status' => 'completed',
                'reference' => 'PAY-'.Str::upper(Str::random(10)),
            ]);
        }

        return $subscription;
    }

    public function upgrade(User $user, Plan $plan): Subscription
    {
        Subscription::query()
            ->where('user_id', $user->id)
            ->where('status', true)
            ->update(['status' => false]);

        return $this->assignPlan($user, $plan, recordPayment: ! $plan->isFree());
    }

    public function freePlan(): ?Plan
    {
        return Plan::query()->where('price', 0)->first()
            ?? Plan::query()->where('name', 'Free')->first();
    }
}
