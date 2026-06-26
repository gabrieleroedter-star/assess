<?php

declare(strict_types=1);

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class PublicResearchUrl implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! is_string($value) || $value === '') {
            return;
        }

        $host = parse_url($value, PHP_URL_HOST);
        $scheme = parse_url($value, PHP_URL_SCHEME);

        if (! is_string($host) || ! in_array($scheme, ['http', 'https'], true)) {
            $fail('Die Quellen-URL muss eine gueltige HTTP- oder HTTPS-Adresse sein.');

            return;
        }

        if ($this->isBlockedHost($host)) {
            $fail('Die Quellen-URL darf nicht auf lokale oder private Netzwerkadressen zeigen.');
        }
    }

    private function isBlockedHost(string $host): bool
    {
        $normalizedHost = strtolower(trim($host, '[]'));

        if (in_array($normalizedHost, ['localhost', 'localhost.localdomain'], true)) {
            return true;
        }

        if (filter_var($normalizedHost, FILTER_VALIDATE_IP)) {
            return ! $this->isPublicIp($normalizedHost);
        }

        foreach ($this->resolveHost($normalizedHost) as $ip) {
            if (! $this->isPublicIp($ip)) {
                return true;
            }
        }

        return false;
    }

    private function isPublicIp(string $ip): bool
    {
        return filter_var(
            $ip,
            FILTER_VALIDATE_IP,
            FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE,
        ) !== false;
    }

    /**
     * @return list<string>
     */
    private function resolveHost(string $host): array
    {
        if (app()->runningUnitTests() && ($host === 'example.com' || str_ends_with($host, '.example.com'))) {
            return ['93.184.216.34'];
        }

        $records = dns_get_record($host, DNS_A | DNS_AAAA);

        if ($records === false) {
            return [];
        }

        return collect($records)
            ->map(fn (array $record): ?string => $record['ip'] ?? $record['ipv6'] ?? null)
            ->filter()
            ->values()
            ->all();
    }
}
