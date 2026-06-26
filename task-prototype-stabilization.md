# Task List — Prototype Stabilization

Status: A-stabilization complete for the current demo baseline. Larger feature extraction remains intentionally visible as follow-up refactoring once backend/parser work starts.

## 1. Preparation

- [x] Keep current dev server running or restart after larger extraction steps.
- [x] Confirm current baseline with `cd frontend && npm run build`.
- [x] Add `frontend/app/shared/types/prototype.ts`.
- [x] Move all shared interfaces/types from `app.vue` into shared types.

## 2. Pure Utilities

- [x] Add `frontend/app/utils/report-formatting.ts`.
- [x] Move `safeFilePart`.
- [x] Move `adPersonamJudgement`.
- [x] Move report headline/lead-text generation.
- [x] Add `frontend/app/utils/anonymization.ts`.
- [x] Move anonymized text replacement.
- [x] Move anonymization key markdown generation.
- [x] Add tests for report formatting utilities.
- [x] Add tests for anonymization utilities.
- [x] Add `frontend/app/utils/prototype-state.ts`.
- [x] Add tests for safe prototype state export/import.

## 3. Composables

- [ ] Add `frontend/app/composables/useCaseProfiles.ts`.
- [ ] Add `frontend/app/composables/useAssessmentWorkspace.ts`.
- [ ] Add `frontend/app/composables/useAnonymization.ts`.
- [ ] Add `frontend/app/composables/useResearchPrompt.ts`.
- [ ] Add `frontend/app/composables/useReportBuilder.ts`.
- [ ] Add `frontend/app/composables/useTextDownload.ts`.
- [ ] Replace equivalent logic in `app.vue` with composables.
- [ ] Add composable tests for profile creation.
- [ ] Add composable tests for data-quality gate.
- [ ] Add composable tests for report chapter add/remove/renumber.
- [ ] Add composable tests for report type switching.

## 4. Base Components

- [ ] Add `BaseButton.vue`.
- [ ] Add `BasePanel.vue`.
- [ ] Add `BaseField.vue`.
- [ ] Add `BaseTextarea.vue`.
- [ ] Add `BaseSelect.vue`.
- [ ] Add `BaseFileInput.vue`.
- [ ] Add `BaseStatusBox.vue`.
- [ ] Add `BaseTable.vue`.
- [ ] Replace repeated raw controls in feature components where practical.

## 5. Feature Components

- [x] Add `WorkbenchHeader.vue`.
- [ ] Add `CaseSidebar.vue`.
- [x] Add `WorkspaceTabs.vue`.
- [ ] Add `AssessmentWorkspace.vue`.
- [ ] Add `InstrumentStatusPanel.vue`.
- [ ] Add `UploadSlotGrid.vue`.
- [ ] Add `ReportGeneratorPanel.vue`.
- [ ] Add `AnonymizationWorkspace.vue`.
- [ ] Add `AnonymizationKeyEditor.vue`.
- [ ] Add `AnonymizationPreview.vue`.
- [ ] Add `ResearchWorkspace.vue`.
- [ ] Add `ResearchBriefPanel.vue`.
- [ ] Add `ResearchPromptPanel.vue`.
- [ ] Add `ReportsWorkspace.vue`.
- [ ] Add `ReportChapterEditor.vue`.
- [ ] Add `ReportPreview.vue`.
- [ ] Add `ReportDownloadGuide.vue`.
- [ ] Reduce `frontend/app/app.vue` to shell/composition only.

## 6. UI States And Safety Copy

- [ ] Add empty/partial/ready status to Assessment uploads.
- [ ] Add explicit prototype warning to upload slots.
- [ ] Add explicit non-certified compliance wording to Anonymization.
- [x] Add download success/error inline status.
- [ ] Add export blocked/ready inline status.
- [x] Add no-auto-persist warning for private anonymization key.

## 7. Optional Safe Prototype Persistence

- [x] Add explicit `Prototype-Zustand exportieren`.
- [x] Add explicit `Prototype-Zustand importieren`.
- [x] Exclude original names, private key, uploaded file contents, CV text, and research real names from automatic persistence.
- [x] Add test verifying export payload excludes sensitive fields.

## 8. Accessibility Pass

- [x] Ensure exactly one `h1`.
- [x] Ensure all dynamic controls have stable labels/ids.
- [x] Add `aria-live` to generation/download status.
- [ ] Verify keyboard navigation across tabs, upload buttons, chapter editor, and report export.
- [ ] Check touch targets are at least 44x44px.
- [ ] Check contrast for status pills and disabled buttons.

## 9. Verification

- [x] Run `cd frontend && npm run build`.
- [x] Run `cd frontend && npm run typecheck`.
- [x] Run `cd frontend && npm run test`.
- [ ] Browser test: create profile.
- [x] Browser test: switch report type.
- [ ] Browser test: upload placeholder file.
- [ ] Browser test: generate report preview.
- [ ] Browser test: prepare anonymization.
- [ ] Browser test: download anonymized preview and key.
- [ ] Browser test: PDF export blocked until approval.
- [ ] Manually inspect mobile viewport around 390px width.

## 10. Documentation

- [x] Update `PROTOTYPE.md` with new component/composable structure.
- [x] Update `PROTOTYPE.md` with safe persistence limitations.
- [ ] Update main `task.md` to mark stabilized frontend items complete where applicable.
