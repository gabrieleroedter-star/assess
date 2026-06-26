<?php

declare(strict_types=1);

namespace App\Support;

class InternalApiPrincipal
{
    public function __construct(
        public readonly string $role,
    ) {}

    public static function fromConfig(): self
    {
        return new self((string) config('services.internal_api.role', 'operator'));
    }

    public function canRead(): bool
    {
        return in_array($this->role, ['viewer', 'operator', 'admin'], true);
    }

    public function canWrite(): bool
    {
        return in_array($this->role, ['operator', 'admin'], true);
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }
}
