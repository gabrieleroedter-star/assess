# 2026-06-26 — Path-to-10 Prototype Hardening

## Summary

This release hardens the Executive and Talent Assessment Intelligence prototype after the path-to-10 review. It improves authorization structure, prepares the research provider seam, extracts the first frontend sidebar component, and documents the current release and pilot readiness state.

## Changes

- Backend security
  - Added internal API principal abstraction for prototype role-based Policy checks.
  - Added Policies for cases, assessment exports, and background-check exports.
  - Added explicit authorization calls across the versioned API controllers.

- Research workflow
  - Added `ResearchProvider` interface and research DTOs.
  - Added `ManualSourceProvider` for human-reviewed source storage.
  - Added first-pass `RunResearchSearch` action and `ResearchRunController`.
  - Added explicit `provider_not_configured` response until a live search provider is connected.

- Frontend structure
  - Extracted `CaseSidebar` from the large Nuxt root component.
  - Kept profile, case metadata, report type, branding, and workspace navigation behind typed props/events.

- Verification and documentation
  - Added backend policy/provider tests.
  - Added progressive testing and code-review documentation.
  - Added deployment-readiness notes and this release document.
  - Added root `README.md` with local start, environment, quality checks, and caveats.

## Notes

- Latest checks passed: backend tests, Pint, frontend Vitest, Nuxt typecheck, and Nuxt build.
- `phpstan` is not installed yet, so static analysis remains an open quality-gate item.
- The review identified follow-ups: replace broad research-provider exception handling, make manual source writes transactional, and add frontend component test tooling.
- There is no `origin` remote configured at wrap time, so pushing requires adding a Git remote first.
