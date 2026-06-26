---
title: Internal API policy bridge and research provider seam
category: security
date: 2026-06-26
components: [Laravel API, Policies, ResearchProvider, Background Check]
tags: [internal-api, policies, research-provider, prototype-auth, background-check]
---

# Internal API Policy Bridge And Research Provider Seam

## Symptom

The prototype needed stronger authorization and a path toward automated background-check research, but production user authentication and a live search provider were not yet decided. A direct jump to full user/SSO and live web search would have slowed the anonymized pilot and risked pretending that production compliance was already complete.

## Root Cause

The earlier prototype protected routes primarily through an internal API key and role middleware. That was useful for local operation, but resource authorization was not explicit at the model/action level. The background-check workflow also stored manual research sources directly through an action, leaving no clean place to connect a future search API.

## Solution

Add a temporary internal principal that can be passed through Laravel Gates, then bind resource Policies to that principal:

```php
Gate::forUser(InternalApiPrincipal::fromConfig())->authorize($ability, $arguments);
```

The principal keeps local roles explicit:

```php
public function canWrite(): bool
{
    return in_array($this->role, ['operator', 'admin'], true);
}
```

For research, introduce a provider interface and keep manual reviewed sources as one provider path:

```php
interface ResearchProvider
{
    public function search(SearchRequest $request): array;

    public function fetch(FetchRequest $request): FetchedSource;
}
```

The current configured provider fails explicitly until real credentials and legal rules exist:

```php
throw new RuntimeException('No live research provider is configured for this prototype environment.');
```

## What Didn't Work

- Treating the internal role middleware as sufficient authorization: it protects broad HTTP methods but does not express resource-level intent.
- Connecting a live research provider too early: without provider credentials, DNS pinning/fetch-layer SSRF handling, and lawful-source rules, this would create a false sense of production readiness.
- Hiding background-check automation behind the manual source action: that makes later provider integration harder to test and reason about.

## Prevention

- Keep prototype auth and production auth clearly separated in docs and code.
- Add Policy tests for every new protected resource.
- Require a provider interface before integrating any external search API.
- For future live fetching, add timeout, retry, DNS pinning, fetch-layer SSRF protection, and mocked provider tests before enabling the provider in deployment.

## Related

- `.agents/rules/50_security.md`
- `.agents/rules/21_standards_laravel.md`
- `docs/deployment-readiness.md`
- `docs/reviews/path-to-10-implementation-review.md`
