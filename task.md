# Task List — Executive and Talent Assessment Intelligence

## Macro Phase Map

- [x] Phase A — Prototype stabilization: dashboard structure, local workflow, safer state handling, first tests.
- [x] Phase B — Backend and parser foundation: cases, uploads, extraction, profile normalization, assessment draft intelligence, export gate.
- [x] Phase C — Professional report system: shared report template, branding selection, HTML/PDF/DOCX exports, readiness evidence, integrated tables, feedback guides, optional LINC placeholder, and export QA. Status: complete for prototype-quality handoff.
- [ ] Phase D — Product hardening: internal API protection, background-check PDF export, SSRF guard, security headers, deployment readiness, production auth/policies, and full E2E verification. Status: core hardening implemented; production user-auth and full E2E remain open.

## 0. Project Setup

- [ ] Create feature branch `feature/executive-talent-assessment-intelligence`.
- [x] Keep `private/` excluded from Git for anonymization keys and sensitive local files.
- [x] Scaffold Laravel backend at project root.
- [x] Scaffold Nuxt 4 frontend in `frontend/`.
- [ ] Configure Laravel Sail with PostgreSQL, Redis, Meilisearch, Mailpit, and Node.
- [x] Configure `.env.example` for app, database, queues, storage, Nuxt proxy, and internal API key.
- [x] Add local private storage directories for uploads and report exports.
- [x] Add baseline CI-quality scripts for backend and frontend checks.

## 1. Backend Foundation

- [x] Add versioned API route file `routes/api/v1.php`.
- [x] Configure API route loading.
- [x] Add internal API-key gate for protected dashboard/API access in deployed environments.
- [x] Add first-pass resource Policy gates for internal API roles across cases, report exports, and background-check exports.
- [ ] Add base API response/error format.
- [ ] Add architecture tests for thin controllers and strict structure.

## 2. Database And Models

- [x] Create `case_files` migration/model/factory.
- [x] Create `assessment_inputs` migration/model/factory.
- [x] Create `assessment_profiles` migration/model/factory.
- [ ] Create `role_profiles` migration/model/factory.
- [x] Create `report_drafts` migration/model/factory.
- [x] Create `report_exports` migration/model/factory.
- [x] Create `research_subjects` migration/model/factory.
- [x] Create `research_sources` migration/model/factory.
- [x] Create `research_findings` migration/model/factory.
- [x] Add first-pass internal role gate for read/write access.
- [ ] Add full model Policies for named production users.
- [ ] Add casts, fillable fields, and relationships for every model.

## 3. Assessment Workspace Backend

- [x] Implement per-case anonymization key handling with placeholders for persons, organizations, roles, locations, dates, and projects.
- [x] Ensure report generation keeps private anonymization keys separate and never embeds original key values in exports.
- [x] Use `docs/knowledge/reference-reports/assessment_input_examples.md` as parser and interpretation reference for Hogan, BIP, and adPersonam input structures.
- [x] Add DTOs for BIP profile input.
- [x] Add DTOs for Hogan HPI/HDS/MVPI/HBRI input.
- [x] Add DTOs for adPersonam Ist-Profil input.
- [x] Add DTOs for adPersonam Soll-Profil input from the role questionnaire.
- [x] Add DTOs for role requirements.
- [x] Add DTOs for role-specific Hogan/BIP leadership competencies derived from the Soll-/job profile.
- [x] Implement `CreateCaseFile`.
- [x] Implement `StoreAssessmentInput`.
- [x] Implement `ExtractAssessmentText`.
- [x] Implement `DetectAssessmentInstruments`.
- [x] Implement first-pass `NormalizeBipProfile`.
- [x] Implement first-pass `NormalizeHoganProfile`.
- [x] Implement first-pass `NormalizeAdPersonamProfile`.
- [x] Implement first-pass `NormalizeAdPersonamSollProfile`.
- [x] Implement first-pass `MapRoleRequirements`.
- [x] Implement first-pass Soll/Ist comparison logic for adPersonam role fit.
- [x] Implement first-pass competency derivation logic from the Soll-/job profile.
- [x] Implement first-pass recommendation scale: `Ja`, `Ja, aber`, `Nein, ausser`, `Nein`.
- [x] Implement data-quality gate: Soll-Profil + at least two instruments + role description required for final recommendation.
- [x] Expose explicit readiness checklist for required inputs: role profile, adPersonam, Hogan, and BIP.
- [x] Implement human approval gate before final export with reviewer, review note, anonymization confirmation, and interpretation-review confirmation.
- [x] Seed first-pass Hogan/BIP competency examples: Analytik & Strategie, Umsetzungskraft, Belastbarkeit, Mitarbeiterführung, Kommunikation & Sichtbarkeit.
- [x] Seed reference adPersonam dimensions: Belastbarkeit, Sozialmotivation, Leistungsmotivation, Machtmotivation, Dynamiker - Ehrgeiziger, Dynamiker - Innovativer, Stabiler - Verantwortungsbewusster, Stabiler - Empathischer.
- [x] Implement first-pass Hogan FLASH parsing for HPI, HDS, MVPI, and HBRI signals.
- [x] Implement first-pass Hogan HDS moderate/high risk mapping.
- [x] Implement first-pass Hogan HPI visibility and communication signals.
- [x] Implement first-pass Hogan MVPI driver extraction.
- [x] Implement first-pass BIP mean-score extraction for all 14 BIP dimensions.
- [x] Implement first-pass BIP high/low score interpretation signals.
- [x] Implement first-pass adPersonam questionnaire-to-Soll-profile mapping.
- [x] Implement first-pass adPersonam Soll/Ist interpretation with strengths and gaps.
- [x] Implement integrated 7-competency matrix combining Hogan, BIP, adPersonam, and role-profile evidence.
- [x] Add evidence source coverage and confidence labels to integrated competency findings.
- [x] Add cross-instrument consistency checks for contradictory Hogan, BIP, adPersonam, and role-profile signals.
- [x] Implement `GenerateLeadershipAssessmentDraft`.
- [x] Add assumption log and missing-data warnings to draft generation.
- [x] Add first-pass red-flag/open-question detection for incomplete or inconsistent assessment signals.
- [x] Add unit tests for first-pass normalization actions.
- [x] Add feature tests for assessment API endpoints.

## 4. Report Template And Export

- [x] Extract structural reference from the anonymized assessment report.
- [x] Extract whole-report architecture from the anonymized assessment report: setting, sequence, hierarchy, summary-first logic, evidence tables, strategic conclusion, development recommendations, appendix logic, header/footer treatment, confidentiality framing, and overall report rhythm.
- [x] Create report branding profile for Schluchter, Licci & Partner in private app resources.
- [x] Create report branding profile for Dr. Rödter Consulting using supplied logo/icon and brand colors.
- [x] Reserve inactive report branding profile for Chefärzte-Consulting.
- [x] Reserve inactive report branding profile for Your Personality Counts private-client reports.
- [x] Add per-case/per-export branding selection.
- [x] Add optional LINC Profiler placeholder for later parser and interpretation integration without blocking current readiness.
- [x] Implement first-pass assessment report section renderer.
- [x] Add Hogan HPI/HDS/MVPI/HBRI/FLASH interpretation block to report exports.
- [x] Add BIP interpretation block to report exports.
- [x] Add adPersonam Soll/Ist interpretation block to report exports.
- [x] Add integrated multi-source evidence to competency findings.
- [x] Show evidence source coverage and confidence in dashboard, HTML, PDF, and DOCX competency tables.
- [x] Show cross-instrument consistency checks in dashboard, HTML, PDF, and DOCX reports.
- [x] Store export approval audit metadata with reviewer, review note, approval timestamp, anonymization confirmation, and interpretation-review confirmation.
- [x] Block final PDF/DOCX exports when draft readiness is incomplete; allow HTML as review-only export.
- [x] Show readiness checklist in dashboard/backend status and include it in export metadata.
- [x] Render readiness checklist inside HTML, PDF, and DOCX reports as explicit decision-readiness evidence.
- [x] Implement executive overview renderer with headline judgment, integrated paragraph, three key metric tiles, and four synthesis blocks.
- [x] Implement key metric selection logic for adPersonam fit, HBRI/cognitive indicator, and dominant adPersonam type/pattern.
- [x] Implement synthesis block generation for intellectual foundation, psychoneural personality structure, critical development fields, and recommended development support.
- [x] Implement first-pass Auftraggeber/Selektionsbericht wording profile.
- [x] Implement first-pass assessed-person development-feedback wording profile.
- [x] Implement separate feedback guide/report section for the assessed person.
- [x] Implement feedback guide for Auftraggeber with decision-oriented talking points.
- [x] Implement table renderer for adPersonam Soll/Ist/Delta.
- [x] Implement table renderer for leadership competencies.
- [x] Implement strengths/development-fields renderer.
- [x] Implement footer with page number, report type, subject placeholder, analysis type, organization placeholder, and confidentiality marker.
- [x] Ensure report output applies exactly one selected branding profile consistently through a shared report template service.
- [x] Implement first-pass `RenderAssessmentDocx`.
- [x] Implement first-pass `RenderAssessmentPdf`.
- [x] Implement `RecordReportExport`.
- [x] Add export tests verifying private storage and report metadata.
- [x] Add export QA tests verifying PDF pages, A4 media box, valid DOCX package, title structure, optional LINC placeholder, and selected report branding.

## 5. Research Workspace Backend

- [x] Define `ResearchProvider` interface.
- [ ] Implement `ConfiguredSearchApiProvider`.
- [x] Implement `ManualSourceProvider`.
- [x] Add URL validation and first-pass SSRF protection for research source URLs.
- [x] Implement `CreateResearchSubject`.
- [x] Implement first-pass `RunResearchSearch` action against a `ResearchProvider` interface.
- [ ] Implement `FetchResearchSource`.
- [x] Implement first-pass manual source/finding storage for reviewed research sources.
- [x] Implement first-pass source/finding classification through validated manual source entries.
- [x] Implement `GenerateBackgroundCheckDraft`.
- [x] Implement `RenderBackgroundCheckPdf`.
- [x] Add source citation fields and retrieved-at metadata.
- [x] Add source/inference/finding classification.
- [x] Add mocked/provider-shape tests for the first-pass research provider seam.
- [x] Add SSRF guard tests.
- [x] Add research API feature tests.

## 6. API Controllers And Requests

- [x] Add `CaseFileController`.
- [x] Add `AssessmentInputController`.
- [x] Add `AssessmentDraftController`.
- [x] Add `AssessmentExportController`.
- [x] Add `ResearchSubjectController`.
- [x] Add `ResearchRunController` with explicit not-configured response until a live provider is connected.
- [x] Add `ResearchSourceController`.
- [x] Add `BackgroundCheckDraftController`.
- [x] Add `BackgroundCheckExportController`.
- [x] Add Form Requests for every implemented write endpoint.
- [x] Add API Resources for case, assessment input, and assessment draft responses.

## 7. Frontend Foundation

- [x] Scaffold Nuxt 4 app in `frontend/`.
- [ ] Configure TypeScript strict mode.
- [ ] Configure Tailwind CSS 4 tokens from `.agents/rules/11_design.md`.
- [ ] Add base layout with skip link, header, main landmark, and status region.
- [x] Add supplied icon as dashboard asset and Dr. Rödter Consulting report-branding asset.
- [ ] Add Pinia store setup.
- [x] Add server API proxy routes so the client does not call Laravel directly.
- [x] Wire dashboard case save to Laravel via Nuxt proxy.
- [x] Wire anonymized assessment text sync to Laravel via Nuxt proxy.
- [x] Wire dashboard PDF/DOCX/TXT/MD/CSV upload slots to Laravel multipart upload.
- [x] Wire dashboard report-generation button to backend draft generation.
- [x] Show backend case id, draft readiness, detected instruments, and missing inputs in the dashboard.
- [x] Render backend-derived recommendation, competency matrix, red flags, open questions, and development support in the report preview.
- [x] Render backend-derived executive headline, summary, key metrics, synthesis blocks, and feedback guides in the report preview.

## 8. Base UI Components

- [ ] Create `BaseButton`.
- [ ] Create `BaseInput`.
- [ ] Create `BaseTextarea`.
- [ ] Create `BaseSelect`.
- [ ] Create `BaseFileUpload`.
- [ ] Create `BaseTabs`.
- [ ] Create `BasePanel`.
- [ ] Create `BaseStatusMessage`.
- [ ] Create `BaseProgress`.
- [ ] Create `BaseTable`.
- [ ] Add loading, empty, error, success, and partial states.
- [ ] Add component tests for key base components.

## 9. Dashboard Screens

- [ ] Build Case Overview page.
- [ ] Build Create Case flow.
- [ ] Build Case Workspace shell.
- [ ] Build Assessment Workspace page.
- [ ] Build instrument detection and missing-data status panel.
- [ ] Build role-profile form.
- [ ] Build assessment draft preview.
- [x] Build first-pass assessment export controls.
- [ ] Build Research Workspace page.
- [ ] Build research-subject form.
- [ ] Build research run status panel.
- [ ] Build source review table.
- [ ] Build red flags/open questions review.
- [ ] Build background-check draft preview.
- [ ] Build background-check export controls.

## 10. Accessibility And UX Verification

- [ ] Ensure one `h1` per page.
- [ ] Ensure all inputs have visible labels.
- [ ] Ensure errors use `aria-describedby`.
- [ ] Ensure icon-only controls have accessible names.
- [ ] Ensure keyboard navigation works across tabs, forms, uploads, and exports.
- [ ] Ensure focus states are visible.
- [ ] Ensure text contrast meets WCAG AA.
- [ ] Add reduced-motion handling.

## 11. End-To-End Tests

- [ ] Add E2E test: create case.
- [ ] Add E2E test: upload/paste assessment input.
- [ ] Add E2E test: generate assessment draft.
- [ ] Add E2E test: export assessment report.
- [ ] Add E2E test: create research subject.
- [ ] Add E2E test: run mocked research.
- [ ] Add E2E test: review sources and generate background-check draft.
- [ ] Add E2E test: export background-check report.

## 11.5 Review Follow-Ups

- [ ] Replace broad `RuntimeException` handling in `ResearchRunController` with a dedicated research-provider-not-configured exception.
- [ ] Wrap `ManualSourceProvider` source and finding creation in a database transaction.
- [ ] Add frontend component test tooling and cover `CaseSidebar` event emission.

## 12. Quality Gates

- [ ] Run `./vendor/bin/phpstan analyse`.
- [x] Run `./vendor/bin/pint --test`.
- [x] Run `php artisan test`.
- [ ] Run `cd frontend && npx eslint .`.
- [x] Run `cd frontend && npx nuxi typecheck`.
- [x] Run `cd frontend && npx vitest`.
- [x] Run Composer and npm dependency audits.
- [ ] Run browser E2E tests.
- [x] Technically inspect exported DOCX/PDF against the report template structure.
- [x] Verify exported reports use exactly one selected branding profile.
- [ ] Verify dashboard and Dr. Rödter Consulting report profile use approved Roedter assets.

## 13. Delivery

- [ ] Start local dev server.
- [x] Add local startup script for dashboard and API.
- [x] Provide dashboard URL.
- [ ] Provide sample assessment report export.
- [ ] Provide sample background-check export.
- [ ] Document required environment variables.
- [ ] Document how to add or change a research provider.
