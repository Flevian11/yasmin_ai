<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\OnboardingProfile;

class EnsureUserIsOnboarded
{
    public function handle(Request $request, Closure $next)
    {
        $user = $request->user();

        if (!$user) {
            return redirect()->route('login');
        }

        // Allow these routes even if not onboarded (avoid loops / allow setup)
        if (
            $request->routeIs('onboarding.*') ||
            $request->routeIs('otp.*') ||
            $request->routeIs('logout') ||
            $request->routeIs('profile.*') ||
            $request->routeIs('landing') ||
            $request->routeIs('offline')
        ) {
            return $next($request);
        }

        $hasProfile = OnboardingProfile::where('user_id', $user->id)->exists();

        if (!$hasProfile) {
            return redirect()->route('onboarding.purpose');
        }

        return $next($request);
    }
}