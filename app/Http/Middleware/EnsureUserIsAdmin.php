<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Дозволяє доступ лише користувачам із роллю admin.
 * Неавторизованих користувачів попередньо перенаправляє middleware auth.
 */
class EnsureUserIsAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->user()?->isAdmin()) {
            abort(403, 'Доступ дозволено лише адміністратору.');
        }

        return $next($request);
    }
}
