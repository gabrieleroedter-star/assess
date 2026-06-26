# Prototype Stabilization Plan

## Goal

Stabilize the current Nuxt prototype so it becomes a maintainable demo and a safe bridge into the later backend/parser phase.

This phase does not build the Laravel backend, real PDF/DOCX parsing, persistent private storage, or certified compliance. It cleans up the existing prototype, makes workflow state clearer, adds test coverage, and prevents accidental over-promising around sensitive files.

## What Already Exists

- Nuxt 4 app in `frontend/`.
- A single working workbench at `frontend/app/app.vue`.
- Workspaces:
  - Assessment
  - Anonymisierung
  - Background-Check
  - Reports & Feedback
- Branding profiles:
  - Schluchter, Licci & Partner
  - Dr. Roedter Consulting
  - Chefaerzte-Consulting placeholder
  - Your Personality Counts placeholder
- Report type selection:
  - Selektion
  - Entwicklung
  - Teampassung
- Upload slots, anonymization preview, prompt template, report preview, chapter editor, browser print/PDF flow.
- `docs/solutions/` was checked; no compounded project learnings currently exist.

## Rules Applied

- `.agents/rules/10_project.md`: German-first, anonymized assessment workflow, separate research workflow, human-in-the-loop, report quality.
- `.agents/rules/22_standards_nuxt.md`: Vue `<script setup lang="ts">`, component extraction if over 300 lines, composables for logic, SSR-safe browser APIs.
- `.agents/rules/23_design_system.md`: no toasts, inline status, loading/empty/error/success states, structured design tokens.
- `.agents/rules/24_accessibility.md`: semantic HTML, visible labels, keyboard navigation, focus, WCAG AA.
- `.agents/rules/41_workflow_testing.md`: touched features require tests.
- `.agents/rules/50_security.md`: file handling warnings, no unsafe persistence of PII, browser APIs guarded.

## Target Architecture

```text
frontend/app/
├── app.vue
├── components/
│   ├── base/
│   │   ├── BaseButton.vue
│   │   ├── BaseField.vue
│   │   ├── BasePanel.vue
│   │   ├── BaseSelect.vue
│   │   ├── BaseTextarea.vue
│   │   ├── BaseFileInput.vue
│   │   └── BaseStatusBox.vue
│   ├── shell/
│   │   ├── WorkbenchHeader.vue
│   │   ├── CaseSidebar.vue
│   │   └── WorkspaceTabs.vue
│   ├── assessment/
│   │   ├── AssessmentWorkspace.vue
│   │   ├── InstrumentStatusPanel.vue
│   │   ├── UploadSlotGrid.vue
│   │   └── ReportGeneratorPanel.vue
│   ├── anonymization/
│   │   ├── AnonymizationWorkspace.vue
│   │   ├── AnonymizationKeyEditor.vue
│   │   └── AnonymizationPreview.vue
│   ├── research/
│   │   ├── ResearchWorkspace.vue
│   │   ├── ResearchBriefPanel.vue
│   │   └── ResearchPromptPanel.vue
│   └── reports/
│       ├── ReportsWorkspace.vue
│       ├── ReportChapterEditor.vue
│       ├── ReportPreview.vue
│       └── ReportDownloadGuide.vue
├── composables/
│   ├── useCaseProfiles.ts
│   ├── useAssessmentWorkspace.ts
│   ├── useAnonymization.ts
│   ├── useResearchPrompt.ts
│   ├── useReportBuilder.ts
│   └── useTextDownload.ts
└── shared/
    └── types/
        └── prototype.ts
```

## State Flow

```text
app.vue
  owns selected workspace only
        │
        ▼
useCaseProfiles
  case metadata + profile list
        │
        ├── AssessmentWorkspace
        │     ├── upload slots
        │     ├── instrument readiness
        │     └── generator command
        │
        ├── AnonymizationWorkspace
        │     ├── private key rows
        │     ├── anonymized preview
        │     └── text/key downloads
        │
        ├── ResearchWorkspace
        │     ├── research brief
        │     └── prompt template
        │
        └── ReportsWorkspace
              ├── report type
              ├── chapter editor
              ├── report preview
              └── PDF print flow
```

## Implementation Phases

### Phase 1: Extract Types And Pure Logic

- Move all shared interfaces and union types into `frontend/app/shared/types/prototype.ts`.
- Extract pure functions:
  - `safeFilePart`
  - `adPersonamJudgement`
  - anonymized text replacement
  - anonymization key markdown generation
  - report lead/headline selection by report type
- Add unit tests for those pure functions.

### Phase 2: Extract Composables

- `useCaseProfiles`
  - profile list
  - active profile
  - create profile
  - sync case metadata
- `useAssessmentWorkspace`
  - upload slots
  - missing required uploads
  - instrument count
  - data quality gate
- `useAnonymization`
  - anonymization files
  - entity rows
  - anonymized preview
  - add/remove entity
  - prepare status
- `useResearchPrompt`
  - editable prompt
  - compiled prompt
  - copy feedback state
- `useReportBuilder`
  - report type
  - report chapters
  - add/remove/renumber chapters
  - report generated status
  - final approval/export gate
- `useTextDownload`
  - client-only text download helper.

Browser-only APIs must be called from user events or guarded by `import.meta.client`.

### Phase 3: Extract UI Components

Start with high-return components:

- `WorkbenchHeader`
- `CaseSidebar`
- `WorkspaceTabs`
- `AssessmentWorkspace`
- `AnonymizationWorkspace`
- `ResearchWorkspace`
- `ReportsWorkspace`
- `ReportPreview`

Then extract repeated primitives:

- `BaseButton`
- `BasePanel`
- `BaseField`
- `BaseTextarea`
- `BaseSelect`
- `BaseFileInput`
- `BaseStatusBox`
- `BaseTable`

No component should exceed 300 lines after extraction unless explicitly justified.

### Phase 4: Add Explicit UI States

For each workspace, add:

- empty state
- ready state
- incomplete state
- generated/prepared state
- export blocked state
- download success state

No toasts. Use inline state blocks and button text changes.

### Phase 5: Add Safe Prototype Persistence

Add optional local prototype persistence only for non-sensitive state:

- selected workspace
- selected branding
- selected report type
- report chapters
- anonymized preview text only after explicit user action

Do not automatically persist:

- original names
- private anonymization key
- uploaded file contents
- CV text
- research target real names

Add explicit buttons instead:

- `Prototype-Zustand exportieren`
- `Prototype-Zustand importieren`
- `Privaten Schluessel sichern`

### Phase 6: Testing And Verification

Add Vitest coverage:

- anonymized replacement handles repeated names.
- anonymization key markdown includes original and placeholder.
- data-quality gate blocks missing Soll-Profil.
- report type changes title/headline/lead text.
- chapter add/remove renumbers correctly.
- safe filename generation strips unsafe characters.

Add browser verification:

- create profile.
- switch report type.
- upload placeholder file.
- generate report preview.
- prepare anonymization.
- download preview/key files.
- print export remains blocked until final approval.

Run:

```bash
cd frontend
npm run build
npx nuxi typecheck
npx vitest run
```

## Failure Modes Registry

| Failure Mode | Stabilized Handling |
|---|---|
| User reloads page | Non-sensitive prototype state can be exported/imported; sensitive key is not silently persisted. |
| User uploads unsupported file | File input communicates accepted types; real validation remains backend scope. |
| User forgets mandatory assessment documents | Upload status and quality gate show missing required slots. |
| User expects real PDF/DOCX anonymization | UI copy explicitly says prototype is text preview/export only. |
| User tries PDF export before approval | Export remains disabled until final approval. |
| Empty anonymization original/replacement | Replacement skips incomplete rows. |
| Duplicate anonymization rows | Replacement still works; later backend phase can enforce uniqueness. |
| Browser download API unavailable | Inline error state should be shown from `useTextDownload`. |

## NOT In Scope For This Phase

- Laravel backend: deferred because user selected prototype stabilization first.
- Real PDF/DOCX parsing: requires backend/parser phase.
- Real metadata removal from documents: requires backend/parser phase.
- DSGVO/EU-AI-Act certification: this phase can improve warnings and separation, not certify compliance.
- Automatic web search execution: research prompt is prepared, provider integration comes later.
- Direct server-side PDF generation: browser print/PDF remains the prototype export.

## Review Loop Summary

### Review 1

Problem found: plan was too broad and drifted into backend.  
Correction: narrowed scope to frontend stabilization only.

### Review 2

Problem found: privacy persistence risk.  
Correction: explicit no-auto-persist rule for original names, keys, file content, CV text, and research identities.

### Review 3

Problem found: testing was too generic.  
Correction: mapped concrete functions and user flows to Vitest/browser verification.

## Review Verdict

```text
REVIEW VERDICT
─────────────
Phase 1 (Strategy):      PASS — Stabilizes the demo before backend investment.
Phase 2 (Design):        PASS — Preserves existing UI, adds states, removes monolith pressure.
Phase 3 (Engineering):   PASS — Clear extraction path, composables, typed utilities, tests.
Phase 4 (Outputs):       PASS — Scope exclusions and existing reuse are explicit.
Phase 5 (Adversarial):   PASS — Sensitive persistence and false compliance claims are addressed.

Overall: GO
Blocking Issues: None
```
