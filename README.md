# Executive and Talent Assessment Intelligence

Internal prototype workbench for creating anonymized executive/talent assessment reports and separate background-check reports.

The application combines a Laravel API with a Nuxt dashboard. It supports anonymized Hogan, BIP, adPersonam, role-profile, CV, and supporting-document inputs, produces review-ready assessment drafts, and exports branded HTML/PDF/DOCX reports. Background-check work is kept separate from the anonymized assessment workflow.

## Local Start

```bash
./start-local.sh
```

Local URLs:

- Dashboard: `http://127.0.0.1:3000/`
- API: `http://127.0.0.1:8000/api/v1/`

## Environment

Copy `.env.example` to `.env` for local Laravel configuration. Deployment-related keys include:

```env
INTERNAL_API_KEY=
INTERNAL_API_ROLE=operator
NUXT_LARAVEL_API_BASE=http://127.0.0.1:8000/api/v1
NUXT_INTERNAL_API_KEY=
```

For deployed environments, `INTERNAL_API_KEY` and `NUXT_INTERNAL_API_KEY` must match. Local development remains open when no internal key is configured.

## Quality Checks

Backend:

```bash
/opt/homebrew/bin/php artisan test
./vendor/bin/pint --test
```

Frontend:

```bash
cd frontend
node_modules/.bin/vitest run
node_modules/.bin/nuxi typecheck
node_modules/.bin/nuxt build
```

Full Phase D readiness check:

```bash
./scripts/check-phase-d.sh
```

## Phase D Go-Live

Phase D is tracked in:

- `docs/phase-d-go-live-runbook.md`
- `docs/demo-script.md`
- `docs/deployment-readiness.md`

Expected Phase D stages:

1. Release baseline
2. Security and privacy check
3. Deployment package
4. Online publication
5. Demo acceptance

## Current Caveats

- The prototype is suitable for anonymized pilot data, not real sensitive production data.
- Named production users/SSO are not implemented yet; current protection uses an internal API key and a prototype internal principal.
- Live web research is not connected yet. Manual source review works, and the research provider seam is prepared.
- Browser E2E and accessibility audits remain required before a client-facing pilot.
