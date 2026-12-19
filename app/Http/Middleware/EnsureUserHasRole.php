<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserHasRole
{
    /**
     * Pemakaian di route: ->middleware('role:admin') atau 'role:admin,vendor'.
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if (! $user || $user->isSuspendedOrBlocked() || ! $user->hasRole(...$roles)) {
            abort(403);
        }

        return $next($request);
    }
}
