<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/** Portal vendor hanya untuk user yang memiliki vendor; selain itu diarahkan ke pendaftaran. */
class EnsureUserHasVendor
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user || $user->isSuspendedOrBlocked()) {
            abort(403);
        }

        if (! $user->vendor) {
            return redirect('/mitra/daftar');
        }

        return $next($request);
    }
}
