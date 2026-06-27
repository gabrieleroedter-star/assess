# Deployment Readiness

## Current Phase D Status

Implemented for prototype hardening:

- Internal API access gate via `X-Internal-Api-Key`.
- Internal API role gate for write actions (`viewer`, `operator`, `admin`).
- First-pass resource Policy gates for cases, assessment exports, and background-check exports.
- Research provider seam with manual source provider and explicit `provider_not_configured` response for live search.
- Local startup script with port checks, migrations, Laravel API boot, Nuxt boot, and cleanup.
- Server-side Nuxt proxy forwarding of the internal API key without exposing it to the browser.
- Security headers for all Laravel responses.
- API rate limiting.
- SSRF guard for manually entered research source URLs.
- Background-check PDF export with explicit final approval, source review, and identity-match review.
- Private local storage for assessment and background-check exports.
- SQLite backup before structural migration.
- Dependency audits for Composer and npm.
- Phase D runbook and demo script.
- Automated local Phase D readiness script: `./scripts/check-phase-d.sh`.

## Phase D Etappen

1. Release-Baseline: tests, typecheck, build, local sanity.
2. Security und Privacy Check: env, private storage, no sensitive tracked files, anonymized-only demo.
3. Deployment-Paket: docs, start/check scripts, demo script, repository readiness.
4. Online-Schaltung: GitHub push, hosting configuration, public demo URL.
5. Demo-Abnahme: guided walkthrough, browser checks, stakeholder feedback.

## Required Before Real Sensitive Data Goes Online

- Configure a non-empty `INTERNAL_API_KEY` and matching `NUXT_INTERNAL_API_KEY`.
- Configure `INTERNAL_API_ROLE=operator` or `admin` for the deployed internal dashboard; use `viewer` for read-only review environments.
- Set `APP_ENV=production`, `APP_DEBUG=false`, and HTTPS `APP_URL`.
- Move from local SQLite to PostgreSQL.
- Configure private object storage or protected server storage for uploads and exports.
- Add named user accounts or SSO if more than one operator will use the system; replace the prototype internal principal with named production users.
- Add production backup policy and restore test.
- Add full browser E2E tests for assessment and background-check flows.
- Add live research provider integration with request timeout, DNS pinning, fetch-layer SSRF protection, and mocked provider tests against real result shapes.
- Perform manual legal/compliance review for DSGVO/EU-AI-Act handling before processing real identifiable documents.

## Environment Variables

```env
INTERNAL_API_KEY=
INTERNAL_API_ROLE=operator
NUXT_LARAVEL_API_BASE=
NUXT_INTERNAL_API_KEY=
```

`INTERNAL_API_KEY` and `NUXT_INTERNAL_API_KEY` must match in deployed environments.

## Local Start

```bash
./start-local.sh
```

The script uses:

- Laravel API: `http://127.0.0.1:8000/api/v1/`
- Nuxt dashboard: `http://127.0.0.1:3000/`

If either port is already used, the script stops and shows the blocking process.
