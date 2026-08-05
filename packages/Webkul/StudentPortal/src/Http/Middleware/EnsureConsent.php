<?php

namespace Webkul\StudentPortal\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class EnsureConsent
{
    public function handle(Request $request, Closure $next)
    {
        $user = $request->user('portal');
        if ($user && $user->role === 'student' && ! $user->consent_accepted_at) {
            return redirect()->route('consent.show');
        }

        return $next($request);
    }
}
