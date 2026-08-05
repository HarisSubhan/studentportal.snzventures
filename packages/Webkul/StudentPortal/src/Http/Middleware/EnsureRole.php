<?php

namespace Webkul\StudentPortal\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class EnsureRole
{
    public function handle(Request $request, Closure $next, string $role)
    {
        $user = $request->user('portal');
        if (! $user || $user->role !== $role) {
            abort(403, 'Unauthorized for this section.');
        }

        return $next($request);
    }
}
