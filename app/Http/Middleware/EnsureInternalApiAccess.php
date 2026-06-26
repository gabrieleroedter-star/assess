<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureInternalApiAccess
{
    public function handle(Request $request, Closure $next): Response
    {
        $expectedKey = config('services.internal_api.key');

        if (! is_string($expectedKey) || $expectedKey === '') {
            abort_if(app()->isProduction(), 503, 'Internal API key is not configured.');

            return $next($request);
        }

        $providedKey = (string) $request->header('X-Internal-Api-Key', '');

        abort_unless(hash_equals($expectedKey, $providedKey), 403, 'Internal API access denied.');

        return $next($request);
    }
}
