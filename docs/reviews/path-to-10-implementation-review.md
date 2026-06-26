# Review: Path-to-10 Implementation Block
**Date:** 2026-06-26
**Files reviewed:** 18

---

## 🚨 Critical (P0)

No findings.

## 🔴 High (P1)

### Research search endpoint masks real runtime errors as provider-not-configured
**File(s):** `app/Http/Controllers/Api/V1/ResearchRunController.php`
**Class:** `safe_auto`

**Issue:** The controller catches every `RuntimeException` and converts it to `501 provider_not_configured`. `RunResearchSearch` calls `firstOrFail()` for the research subject, and Laravel's model-not-found path is runtime-exception based. That means a missing research subject, and potentially unrelated runtime defects in a future provider, can be reported as "provider not configured" instead of the correct 404/500. This weakens API correctness and can hide real failures during provider rollout.

**Recommended Fix:** Introduce a specific `ResearchProviderNotConfiguredException`, throw only that from `ConfiguredSearchApiProvider`, and catch only that exception in `ResearchRunController`. Let missing research subjects and unexpected runtime defects follow Laravel's normal exception handling.

## 🟡 Moderate (P2)

### Manual research source writes are not transactional
**File(s):** `app/Research/ManualSourceProvider.php`
**Class:** `safe_auto`

**Issue:** The provider creates a `ResearchSource` and then creates findings in a loop. If any finding insert fails, the source remains persisted without the intended findings. The public API Form Request reduces this risk, but the provider is now a reusable domain seam and can be called from tests, imports, or future tools outside that request boundary.

**Recommended Fix:** Wrap source creation and finding creation in `DB::transaction()` and return the loaded source from inside/after the transaction.

### New Vue feature component has no component-level test coverage
**File(s):** `frontend/app/components/case/CaseSidebar.vue`
**Class:** `manual`

**Issue:** `CaseSidebar` now owns profile selection, case metadata event emission, report type selection, branding selection, and workspace navigation, but the frontend test setup currently covers only utilities. The component is typechecked and built, but there is no regression test that verifies emitted events and form wiring.

**Recommended Fix:** Add a component testing setup using `@vue/test-utils` or Nuxt test utilities, then add tests for `selectProfile`, `createProfile`, `updateCaseField`, `updateReportType`, `updateBranding`, and `selectWorkspace`.

## 🟢 Low (P3) / Advisory

### Production auth remains a documented but real gap
**File(s):** `app/Support/InternalApiPrincipal.php`, `docs/deployment-readiness.md`
**Class:** `advisory`

**Issue:** The new policy layer is a meaningful improvement, but it still uses a config-derived internal principal, not named users. This is acceptable for local prototype and anonymized pilot use, but not for real multi-user production workflows.

**Recommended Fix:** Keep the current bridge for prototype work, but replace it with Sanctum/SSO-backed users before real sensitive data or multiple operators go online.

---

## Pass Summary

- Standards: Mostly compliant. Backend uses Actions/Policies/Requests; Frontend uses `<script setup lang="ts">` and props/events.
- Security: Improved versus previous state. No exposed secrets or new XSS vectors found. Production auth remains advisory gap.
- Performance: No significant hot-path issue found in this scope. Manual finding writes are bounded by validation but should be transactional.
- Architecture: Research provider seam is good. One exception-class issue weakens API correctness.
- Accessibility/UI: Sidebar keeps labels and semantic controls. No browser/keyboard audit was run in this review.
- Testing: Backend coverage improved. Frontend component coverage missing because component test tooling is not installed yet.
