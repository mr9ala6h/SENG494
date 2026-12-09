<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Registered as the 'admin' alias in bootstrap/app.php.
 * Use after 'auth': Route::middleware(['auth', 'admin'])
 */
class EnsureUserIsAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->user()?->isAdmin()) {
            abort(403, 'Only administrators can do this.');
        }

        return $next($request);
    }
}
