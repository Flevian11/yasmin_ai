<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class EnsureEmailOtpVerified
{
    public function handle(Request $request, Closure $next)
    {
        $user = $request->user();

        if (!$user) {
            return redirect()->route('login');
        }

        if (is_null($user->email_verified_at) && !$request->routeIs('otp.*') && !$request->routeIs('logout')) {
            return redirect()->route('otp.notice');
        }

        return $next($request);
    }
}