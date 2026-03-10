<?php

namespace App\Http\Middleware;

use App\Models\Setting;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RequireTwoFactor
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (
            $user
            && $user->is_admin
            && !$user->tfa_enabled
            && Setting::getBool('security.require_2fa_admin')
            && !$request->routeIs('two-factor.*')
            && !$request->routeIs('profile.*')
            && !$request->routeIs('logout')
        ) {
            return redirect()->route('two-factor.enable')
                ->with('error', 'Two-factor authentication is required for admin accounts. Please enable it to continue.');
        }

        return $next($request);
    }
}
