<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

/**
 * Refuses any URL that starts with /admin (also /ADMIN, /Admin/..., /admin.php),
 * for everyone, logged in or not, and writes the attempt to the log
 * (storage/logs/laravel.log) so you can see who tried.
 */
class BlockAdminUrls
{
    public function handle(Request $request, Closure $next): Response
    {
        $firstPart = strtolower(explode('/', trim(rawurldecode($request->path()), '/'))[0]);

        if (str_starts_with($firstPart, 'admin')) {
            Log::warning('Blocked /admin URL', [
                'url' => $request->fullUrl(),
                'ip' => $request->ip(),
                'user_id' => $request->user()?->id,
            ]);

            abort(403, 'Access denied.');
        }

        return $next($request);
    }
}
