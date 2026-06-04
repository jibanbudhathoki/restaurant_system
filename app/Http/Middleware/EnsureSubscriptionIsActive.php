<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureSubscriptionIsActive
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $restaurant = \Filament\Facades\Filament::getTenant();

        if ($restaurant) {
            $isTrialActive = $restaurant->trial_ends_at && $restaurant->trial_ends_at->isFuture();
            $isSubscriptionActive = $restaurant->subscription_ends_at && $restaurant->subscription_ends_at->isFuture();

            if (!$isTrialActive && !$isSubscriptionActive) {
                // Allow access to auth and billing pages
                $path = $request->path();
                if (
                    str_contains($path, 'login') || 
                    str_contains($path, 'logout') || 
                    str_contains($path, 'password-reset') || 
                    str_contains($path, 'billing')
                ) {
                    return $next($request);
                }

                return redirect()->to(
                    "http://{$restaurant->subdomain}." . parse_url(config('app.url'), PHP_URL_HOST) . "/admin/billing"
                )->with('error', 'Your trial/subscription has expired. Please renew to continue.');
            }
        }

        return $next($request);
    }
}
