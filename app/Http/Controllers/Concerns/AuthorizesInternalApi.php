<?php

declare(strict_types=1);

namespace App\Http\Controllers\Concerns;

use App\Support\InternalApiPrincipal;
use Illuminate\Support\Facades\Gate;

trait AuthorizesInternalApi
{
    /**
     * @param  array<int, mixed>|mixed  $arguments
     */
    private function authorizeInternal(string $ability, mixed $arguments = []): void
    {
        Gate::forUser(InternalApiPrincipal::fromConfig())->authorize($ability, $arguments);
    }
}
