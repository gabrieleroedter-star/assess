<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureInternalApiRole
{
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->isMethodSafe()) {
            return $next($request);
        }

        $role = config('services.internal_api.role', 'operator');

        abort_unless(in_array($role, ['admin', 'operator'], true), 403, 'Internal API role may not perform write actions.');

        return $next($request);
    }
}
