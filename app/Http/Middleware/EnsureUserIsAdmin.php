<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsAdmin
{
    /**
     * Allow request only if the authenticated user is an admin-type user.
     * Actual role/permission checks are handled separately by Spatie's
     * 'role' and 'permission' middleware on individual route groups.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user || ! $user->isAdmin()) {
            abort(403, 'You do not have access to the admin panel.');
        }

        if (! $user->isActive()) {
            abort(403, 'Your account has been deactivated. Please contact the administrator.');
        }

        return $next($request);
    }
}
