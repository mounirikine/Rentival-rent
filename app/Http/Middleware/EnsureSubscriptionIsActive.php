<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureSubscriptionIsActive
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user || $user->is_super_admin || ! $user->agency) {
            return $next($request);
        }

        $subscription = $user->agency->currentSubscription;

        abort_if(
            ! $subscription || $subscription->status !== 'active',
            423,
            'Your subscription is not active yet. Please complete the manual payment review workflow.'
        );

        return $next($request);
    }
}
