# Prototype Notes

## Start

```bash
cd frontend
npm run dev -- --host 127.0.0.1 --port 3000
```

Open:

```text
http://127.0.0.1:3000/
```

Laravel API:

```bash
php artisan serve --host=127.0.0.1 --port=8000
```

Open API base:

```text
http://127.0.0.1:8000/api/v1/
```

## Current Prototype Scope

The first prototype is a Nuxt dashboard with local state only. It demonstrates the workflow, report logic, branding selection, and export gate before the Laravel backend is added.

Implemented:

- Local profile/account switcher with "new profile" creation for repeated cases.
- Case metadata panel with anonymized subject and organization keys.
- Assessment Workspace with BIP, Hogan, adPersonam Ist-Profil, and adPersonam Soll-Profil status.
- Local upload slots for Hogan, BIP, adPersonam Ist/Soll, CV, and certificates/reference documents.
- Report type menu for `Selektion`, `Entwicklung`, and `Teampassung`.
- Visible report generator command: `Bericht erstellen` creates/refreshes the report preview from the prepared document and data structures.
- Anonymization workspace for PDF/DOCX intake, private replacement-key preparation, and anonymized text preview.
- Separate anonymization downloads: anonymized preview as `.txt` and private replacement key as `.md`.
- Per-case backend storage for private anonymization-key entries, with encrypted original values and masked API responses.
- Private anonymization keys are not Assessment Inputs and are not embedded in report exports.
- Data-quality gate for recommendation readiness.
- Recommendation scale: `Ja`, `Ja, aber`, `Nein, ausser`, `Nein`.
- Human approval gate before export with reviewer, review note, anonymization confirmation, and interpretation-review confirmation.
- adPersonam Soll/Ist/Delta table.
- Background-Check Workspace with source review structure.
- Report preview following the target assessment-report logic, now including title page, table of contents, management summary, prepared chapter headings, upload/data-basis table, adPersonam Soll/Ist table, competency matrix, feedback guides, and appendix placeholders.
- Report page editor in the Reports workspace for adding, renaming, and preparing chapters before content is generated.
- Browser-based PDF export flow: completed review approval enables the print dialog; on macOS choose `PDF` -> `Als PDF sichern`.
- Safe local prototype state export/import as `.json` for demo configuration and prepared report structure.
- Branding profiles for Schluchter, Licci & Partner, Dr. Roedter Consulting, Chefärzte-Consulting, and Your Personality Counts.
- Schluchter, Licci & Partner and Dr. Roedter Consulting report logos are wired into the branding selector.
- LINC Profiler is prepared as an optional future assessment module. It can be detected and shown in report readiness without blocking current Hogan/BIP/adPersonam-based exports.

## Phase B Backend Start

Implemented backend foundation:

- Laravel 13 backend scaffolded at the project root.
- Versioned API mounted at `/api/v1`.
- `CaseFile`, `AssessmentInput`, and `ReportDraft` models, migrations, and factories.
- API endpoints for creating/listing/showing cases.
- API endpoint for storing anonymized assessment input by pasted text or upload.
- Prototype text extraction for text-like files, DOCX, and simple PDF text streams.
- Instrument detection for Hogan, BIP, adPersonam, and role/Soll-profile signals.
- Draft generation with readiness state, missing input warnings, assumptions, and prepared report sections.
- First-pass profile normalization:
  - parser structures are informed by `docs/knowledge/reference-reports/assessment_input_examples.md`
  - normalized outputs now expose explicit schema markers and DTO-backed structures for BIP, Hogan, adPersonam, adPersonam Soll, role requirements, and role-specific leadership competencies
  - Hogan: HBRI percentile and selected scale signals
  - Hogan FLASH: first-pass HPI, HDS, and MVPI scale-score extraction, including HDS moderate/high risk bands
  - BIP: work-style keyword signals plus first-pass mean-score extraction for all 14 BIP dimensions
  - adPersonam: Soll/Ist rows, delta, judgement, questionnaire-to-Soll-profile mapping, and strengths/gaps
  - Role profile: requirement signals
- `assessment_profiles` stores normalized profile data per case/input.
- First-pass draft intelligence:
  - preliminary recommendation on the binding scale `Ja`, `Ja, aber`, `Nein, ausser`, `Nein`
  - structured management summary with headline, integrated paragraph, three key metrics, and four synthesis blocks
  - integrated 7-competency matrix combining role requirements, Hogan, BIP, and adPersonam evidence
  - source coverage and confidence labels for each integrated competency finding
  - cross-instrument consistency checks for contradictory signals between BIP, Hogan, adPersonam, and the role profile
  - red flags for missing data, critical Soll/Ist gaps, and weakly evidenced mobilization/sichtbarkeit
  - open questions and development support prompts
  - first-pass Auftraggeber and assessed-person feedback guides
- Nuxt server proxy at `frontend/server/api/v1/[...path].ts`, forwarding `/api/v1/...` to Laravel so the browser does not need the Laravel URL directly.
- Dashboard actions now call the backend through the Nuxt proxy:
  - `Case im Backend sichern`
  - `Bericht erstellen`
  - upload slots for PDF, DOCX, TXT, MD, and CSV files
  - backend status display with Case ID, draft readiness, detected instruments, and missing inputs
  - explicit readiness checklist for required role profile, adPersonam, Hogan, and BIP inputs
  - readiness checklist is rendered inside HTML, PDF, and DOCX reports as decision-readiness evidence
  - normalized profile display after draft generation
  - recommendation, red-flag count, and open-question count after draft generation
  - backend-derived headline, executive summary, key metrics, synthesis blocks, recommendation, competency matrix, red flags, open questions, development support, and feedback guides inside the report preview
  - backend-derived strengths and development fields with separate Auftraggeber and assessed-person talking points
  - backend exports include a dedicated Hogan HPI/HDS/MVPI/HBRI/FLASH interpretation block
  - backend exports include a dedicated BIP interpretation block with high/low score signals
  - backend exports include a dedicated adPersonam Soll/Ist interpretation block
  - competency tables show source coverage and confidence in dashboard, HTML, PDF, and DOCX exports
  - consistency checks are shown in dashboard, HTML, PDF, and DOCX reports
- First-pass backend report export:
  - shared report template service controls report title, table of contents, branding, analysis type, and footer metadata across HTML, PDF, and DOCX
  - export requires explicit final approval with reviewer, review note, anonymization confirmation, and interpretation-review confirmation
  - PDF and DOCX exports require `ready_for_review`; incomplete drafts can only be exported as HTML review files
  - export metadata includes the readiness checklist and final-export permission flag
  - creates private PDF, DOCX, or HTML report artifacts in Laravel storage
  - records export metadata, selected branding, report type, checksum, readiness, detected instruments, missing inputs, and approval audit details
  - exposes only a download URL, not the private storage path
  - PDF/DOCX footers include confidentiality, brand, subject placeholder, analysis type, organization, and page numbering
  - HTML, PDF, and DOCX reports include adPersonam Soll/Ist/Delta tables, integrated leadership competency tables, strengths/development-field tables, and distinct feedback guidance for Auftraggeber and assessed person
  - report exports include backend-side Schluchter, Licci & Partner and Dr. Roedter Consulting logo assets with fallback placeholders for reserved future brands
  - PDF/DOCX export QA now verifies non-empty PDF pages, A4 page geometry, valid DOCX package structure, report title, optional LINC placeholder, and selected branding
  - dashboard button opens the generated report download when a backend case exists

## Phase Overview

- Phase A is complete: prototype stabilization, local dashboard workflow, state handling, and frontend unit tests.
- Phase B is complete as backend/parser foundation: cases, uploads, extraction, profile normalization, assessment draft generation, readiness gate, and private export recording.
- Phase C is complete for prototype-quality handoff: the shared report system renders branding, logos/fallbacks, title/TOC logic, readiness evidence, optional LINC placeholder, competency/adPersonam tables, consistency checks, feedback guides, structured strengths/development fields, and validated HTML/PDF/DOCX exports.
- Phase D core hardening has started and now includes internal API protection, server-side Nuxt API-key forwarding, security headers, API rate limiting, SSRF protection for research source URLs, background-check PDF export, dependency audits, and deployment-readiness documentation. Remaining production scope includes full user authentication/roles, PostgreSQL deployment, live search provider integration, fetch-layer SSRF pinning, and full browser E2E verification.
- Local operations now include `./start-local.sh` for reproducible local startup with port checks, migrations, Laravel API boot, Nuxt boot, and cleanup.

## Background-Check Backend Foundation

Implemented:

- Research subject endpoint for the anonymized person/role/company context.
- Manual reviewed-source endpoint for public-source evidence, including URL, title, publisher, publication date, retrieval timestamp, source category, source credibility, excerpt, and structured findings.
- Finding classification for facts, opinions, inferences, inconsistencies, gaps, red flags, and positive signals.
- Draft synthesis for executive background-risk assessment with source coverage, confidence, clarification gaps, red flags, positive signals, and an embedded improved research prompt.
- Background-check PDF export with final approval, source-review confirmation, identity-match confirmation, private storage, checksum, and download endpoint.
- Feature tests for the first background-check API flow.
- Backend feature/unit tests for the assessment API and detector.

## Stabilization Structure

The frontend is still a prototype, but the most fragile logic is now split out and testable:

- `frontend/app/shared/types/prototype.ts` contains the shared prototype types.
- `frontend/app/utils/report-formatting.ts` contains report labels, lead text, file-name safety, and adPersonam judgement logic.
- `frontend/app/utils/anonymization.ts` contains text replacement and private key generation.
- `frontend/app/utils/prototype-state.ts` contains the safe local export/import payload.
- `frontend/app/components/shell/WorkbenchHeader.vue` and `frontend/app/components/shell/WorkspaceTabs.vue` are the first extracted shell components.
- `frontend/tests/utils/` contains Vitest coverage for report formatting, anonymization, and safe prototype export.

## Important Limitations

- No persistent database yet.
- Persistent backend storage has started for cases, anonymized assessment inputs, and report drafts. The Nuxt dashboard can now push the current anonymized text inputs into Laravel and request a backend draft.
- Upload slots in the dashboard now send selected files to Laravel when the report is generated. Current supported file types are PDF, DOCX, TXT, MD, and CSV.
- The safe prototype export deliberately excludes uploaded document contents, raw assessment text, original anonymization names, CV text, private keys, and research real names.
- Anonymization currently previews and exports text replacement only; real PDF/DOCX rewriting and metadata removal belong to a later backend/parser subphase.
- No automatic web research yet.
- Backend export now produces first-pass PDF, DOCX, and reviewable HTML report artifacts. Browser print/export remains available as a fallback when no backend case exists.
- Final report generation logic now has a first backend draft action, first-pass profile normalization, and first-pass recommendation/red-flag/open-question logic. Deep interpretation rules, richer conflict synthesis, and branded DOCX/PDF rendering are still upcoming.

## Next Implementation Step

Continue Phase D: add protected access/auth, production data/security controls, live background-search provider plumbing, and full E2E verification before online use with sensitive data.
