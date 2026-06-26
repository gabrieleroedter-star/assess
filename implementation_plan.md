# Implementation Plan — Executive and Talent Assessment Intelligence

## 1. Objective

Build the first usable prototype of **Executive and Talent Assessment Intelligence** as an internal advisor workbench for Dr. Gabriele Rödter.

The prototype must support two separated workflows:

1. **Assessment Workspace**  
   Integrates anonymized BIP, Hogan, adPersonam Ist-Profil, and the adPersonam Soll-Profil collected through the role questionnaire into a Schluchter, Licci & Partner-style personality and leadership assessment report.

2. **Research Workspace**  
   Performs source-based background research for a person, role, company, and context, producing a separate background-check report with sources, red flags, and interview questions.

The final client-facing assessment report must follow the uploaded anonymized report as a whole-document template. Branding must be selectable per case/export: **Schluchter, Licci & Partner** is the default, **Dr. Rödter Consulting** with the supplied logo/icon is an alternative, **Chefärzte-Consulting** is reserved for later, and **Your Personality Counts** is reserved for private-client reports later.

## 2. What Already Exists

- `.agents/rules/10_project.md`: project identity, goals, users, constraints.
- `.agents/rules/11_design.md`: dashboard/report design decisions.
- `.agents/rules/20_stack.md`: Laravel/Nuxt monorepo stack.
- `.agents/rules/21_standards_laravel.md`: backend architecture rules.
- `.agents/rules/22_standards_nuxt.md`: frontend architecture rules.
- `.agents/rules/23_design_system.md`: UI implementation rules.
- `.agents/rules/24_accessibility.md`: WCAG AA rules.
- Uploaded anonymized assessment report: structural and visual target template for report output.
- `docs/knowledge/reference-reports/assessment_input_examples.md`: structural reference for Hogan, BIP, and adPersonam input examples.
- Uploaded icon and palette references: approved for dashboard use and for the Dr. Rödter Consulting report branding profile.
- `docs/solutions/`: no existing compounded learnings found.

## 3. Target Architecture

Use the required monorepo shape:

```text
project root
├── app/                         Laravel backend
│   ├── Actions/
│   ├── DTO/
│   ├── Enums/
│   ├── Http/Controllers/Api/V1/
│   ├── Http/Requests/
│   ├── Models/
│   ├── Policies/
│   └── Services/
├── database/migrations/
├── routes/api/v1.php
├── tests/
├── frontend/                    Nuxt 4 dashboard
│   ├── app/
│   ├── server/
│   ├── shared/
│   ├── stores/
│   └── tests/
└── storage/app/private/reports/
```

Backend responsibilities:
- Store projects/cases, anonymized assessment inputs, research inputs, generated report drafts, source records, and export metadata.
- Extract text from uploaded assessment files.
- Normalize BIP, Hogan, adPersonam Ist-Profil, and adPersonam Soll-Profil data into typed structures.
- Generate report sections through explicit actions.
- Generate report variants for Auftraggeber/selection and assessed-person/development feedback from the same underlying findings.
- Produce DOCX and PDF exports using the whole-report template with selectable branding profiles.
- Run research jobs through an interchangeable research-provider interface.

Frontend responsibilities:
- Provide a dashboard with two workspaces.
- Allow upload/paste/structured entry for anonymized assessment inputs.
- Show parsed assessment summaries and missing-data warnings.
- Provide research job setup, source review, red-flag review, and background-check draft preview.
- Preview and export reports.

## 4. Data Flow

```text
Assessment Workspace
────────────────────
Anonymized input files/text
        │
        ▼
Text extraction + instrument detection
        │
        ▼
BIP / Hogan / adPersonam Ist-Profil / adPersonam Soll-Profil DTOs
        │
        ▼
Role requirement mapping
        │
        ▼
Leadership interpretation engine
        │
        ▼
Assessment report draft
        │
        ▼
Human review in dashboard
        │
        ▼
DOCX/PDF export under selected report branding profile


Research Workspace
──────────────────
Person/company/role research identity
        │
        ▼
Research provider search + source fetch
        │
        ▼
Source records with URLs, dates, snippets, and reliability flags
        │
        ▼
Background-check synthesis
        │
        ▼
Red flags + open questions + source citations
        │
        ▼
Separate background-check report
```

## 5. Core Data Model

Minimum models:

- `CaseFile`: one assessment/research engagement.
- `AssessmentInput`: uploaded file or pasted text, always anonymized.
- `AssessmentProfile`: normalized profile per instrument.
- `RoleProfile`: role expectations, competency weighting, and adPersonam Soll-Profil.
- `ReportDraft`: generated sections and review status.
- `ReportExport`: DOCX/PDF artifacts and export metadata.
- `ResearchSubject`: person/company/role details for web research.
- `ResearchSource`: URL, title, publication date, retrieved date, source type, excerpt, reliability, and relevance.
- `ResearchFinding`: sourced fact, inference, red flag, or open question.

Key separation:
- `AssessmentInput` must not require real person identifiers.
- `ResearchSubject` may contain identifying data and must remain logically separate from anonymized assessment data.
- Internal API access currently uses a prototype `InternalApiPrincipal` plus resource Policies. This keeps local operation possible while making the eventual Sanctum/user transition explicit.
- Research now has a provider seam: `ResearchProvider` defines search/fetch, `ManualSourceProvider` stores human-reviewed sources, and the live configured provider returns an explicit not-configured response until credentials and legal operating rules are supplied.

## 6. Backend Actions

Assessment:
- `CreateCaseFile`
- `StoreAssessmentInput`
- `ExtractAssessmentText`
- `DetectAssessmentInstruments`
- `NormalizeBipProfile`
- `NormalizeHoganProfile`
- `NormalizeAdPersonamProfile`
- `NormalizeAdPersonamSollProfile`
- `MapRoleRequirements`
- `GenerateLeadershipAssessmentDraft`
- `RenderAssessmentDocx`
- `RenderAssessmentPdf`

Research:
- `CreateResearchSubject`
- `RunResearchSearch`
- `FetchResearchSource`
- `ClassifyResearchSource`
- `GenerateBackgroundCheckDraft`
- `RenderBackgroundCheckPdf`

Shared:
- `ValidateReportReadiness`
- `RecordReportExport`

## 7. API Surface

Versioned routes in `routes/api/v1.php`:

- `POST /api/v1/cases`
- `GET /api/v1/cases`
- `GET /api/v1/cases/{caseFile}`
- `POST /api/v1/cases/{caseFile}/assessment-inputs`
- `POST /api/v1/cases/{caseFile}/assessment/generate`
- `GET /api/v1/cases/{caseFile}/assessment/draft`
- `POST /api/v1/cases/{caseFile}/assessment/export`
- `POST /api/v1/cases/{caseFile}/research-subject`
- `POST /api/v1/cases/{caseFile}/research/run`
- `GET /api/v1/cases/{caseFile}/research/sources`
- `POST /api/v1/cases/{caseFile}/research/generate`
- `POST /api/v1/cases/{caseFile}/background-check/export`

All routes require validation through Form Requests. Controllers stay thin and call Actions.

## 8. Dashboard UX

Primary screens:

1. **Case Overview**  
   Case list, status, next required action, export status.

2. **Case Workspace**  
   Two tabs or split navigation:
   - Assessment Workspace
   - Research Workspace

3. **Assessment Workspace**  
   - Upload/paste anonymized BIP, Hogan, adPersonam Ist-Profil, and adPersonam Soll-Profil content.
   - Show detected instruments.
   - Show missing-data warnings.
   - Enter role profile, key role demands, and role-specific leadership competencies derived from the Soll-/job profile.
   - Generate assessment draft.
   - Review sections and export.

4. **Research Workspace**  
   - Enter person/company/role details.
   - Configure research objective.
   - Run search.
   - Review sources, red flags, open questions.
   - Generate background-check draft and export.

5. **Report Preview**  
   - Section navigation.
   - Inline warnings for assumptions and missing sources.
   - Export actions for DOCX/PDF.

Design rules:
- Dashboard may use Dr. Rödter/Roedter Consulting branding and supplied icon.
- Report exports must use one selected branding profile consistently: Schluchter, Licci & Partner by default, Dr. Rödter Consulting as alternative, Chefärzte-Consulting once its assets/rules are supplied, or Your Personality Counts once its private-client assets/rules are supplied.
- No decorative hero pages; first screen is the workbench.
- No toasts; use inline status and button state feedback.
- Keyboard-accessible navigation and form labels are required.

## 9. Report Generation

The uploaded anonymized assessment report is the full report architecture reference. The implementation must preserve its setting, sequence, hierarchy, summary-first logic, evidence tables, strategic conclusion, development recommendations, appendix logic, header/footer treatment, confidentiality framing, and overall report rhythm.

Assessment report sections:

1. Management Summary & Empfehlung
   - headline judgment on leadership potential;
   - integrated summary paragraph;
   - three key metrics from the underlying reports;
   - four synthesis blocks: intellectual foundation, psychoneural personality structure, critical development fields, recommended development support.
2. Ausgangslage / Potenzialanalyse Führung
3. Werdegang und Qualifikationsprofil
4. Persönlichkeitsstruktur & Führungsverhalten
5. Detaillierte Befunde
   - Hogan & BIP
   - adPersonam
   - Führungskompetenzen derived from the role-specific Soll-/job profile
   - Stärken und Entwicklungsfelder
6. Fazit und Empfehlung
   - Zusammenfassung Stärken und Entwicklungsfelder
   - Strategisches Fazit
   - Entwicklungsempfehlungen
7. Anhang
   - Score tables
   - Source list where relevant
   - Assumption log

Output rules:
- Use German first.
- Avoid psychological jargon unless required by the instrument.
- Separate sourced facts, assumptions, and interpretation.
- Include explicit recommendation and development support.
- Use the binding recommendation scale: `Ja`, `Ja, aber`, `Nein, ausser`, `Nein`.
- Support two audience framings:
  - Auftraggeber / Selektionsbericht: direct, decision-oriented, risk-aware. Example: "Kritische Luecke: geringe Mobilisierungswirkung."
  - Assessed person / Development feedback: development-oriented, respectful, actionable. Example: "Entwicklungsfeld: Mobilisierungswirkung muss gezielt aufgebaut werden."
- Generate the assessed-person feedback as a separate report/guide derived from the same core findings, not as a simple copy of the Auftraggeber report.
- Do not force a fixed competency list onto every role. Derive Hogan/BIP leadership competencies from the Soll-/job profile. The reference set includes Analytik & Strategie, Umsetzungskraft, Belastbarkeit, Mitarbeiterführung, Inspirationskraft, Durchsetzungsstärke, and Kommunikation & Sichtbarkeit.
- Compare adPersonam Soll/Ist dimensions explicitly. The reference dimensions are Belastbarkeit, Sozialmotivation, Leistungsmotivation, Machtmotivation, Dynamiker - Ehrgeiziger, Dynamiker - Innovativer, Stabiler - Verantwortungsbewusster, and Stabiler - Empathischer.
- The report opening must merge the results into an executive overview. It must not be a copy-paste of source reports. It must derive a headline, integrated paragraph, key metric tiles, and four synthesis blocks from the assessment data.
- The adPersonam table must include columns: Kompetenz/Bereich, Soll, Ist, Delta, Beurteilung.
- The Hogan/BIP competency table must include columns: Kompetenz, Anforderung, Befund, Niveau.
- Use the uploaded anonymized report as whole-document visual and structural target.
- Apply the selected report branding consistently. Do not mix Schluchter, Licci & Partner and Dr. Rödter Consulting in the same report unless explicitly requested as co-branding.

## 10. Research Provider Strategy

Implement a `ResearchProvider` interface:

```text
SearchRequest → SearchResult[]
FetchRequest  → FetchedSource
```

Provider implementations:
- `ConfiguredSearchApiProvider`: for a search API key when available.
- `ManualSourceProvider`: for user-provided URLs/sources when no search API is configured.

The dashboard can show whether automatic search is active. This avoids hard-coding one vendor and keeps secrets out of frontend code.

## 11. Security And Privacy

- Assessment workspace stores anonymized data only.
- Research workspace stores identifying research data separately.
- Each case has a separate private anonymization key file. Report text uses stable placeholders such as `P001`, `ORG001`, and `ROLE001`; the key file stores the real names and final replacement values. Key files live under `private/` and are excluded from version control.
- Never log raw assessment text, personal identifiers, API keys, or full report content.
- File uploads: validate type, size, and extension; store outside public web root.
- Research fetching must protect against SSRF:
  - validate URL scheme and host,
  - resolve DNS A/AAAA records,
  - block private/local IP ranges,
  - bind validated IP for fetch where supported.
- All user input validated through Form Requests.
- Reports marked confidential.
- Export artifacts stored in private storage.

## 12. Failure Modes Registry

| Failure mode | Handling |
|---|---|
| Empty assessment upload | Reject with field-level error and example input guidance. |
| Unsupported file type | Reject before storage; show accepted formats. |
| Instrument not detected | Allow manual instrument selection and mark draft as incomplete. |
| Conflicting instrument signals | Generate a conflict warning and require human review before export. |
| Missing role profile | Block final assessment export; allow draft preview with warning. |
| Missing adPersonam Soll-Profil | Block role-fit judgment; allow descriptive personality draft with explicit limitation. |
| Only one assessment instrument available | Allow hypotheses and development notes; block final recommendation. |
| Final recommendation not approved by Dr. Rödter | Block final export; allow draft preview only. |
| Search API unavailable | Mark automatic research unavailable and allow manual source import. |
| Source fetch timeout | Record timeout status; continue with other sources. |
| Source has no date | Mark date unknown; do not imply recency. |
| Research finding lacks source | Mark as inference or block from sourced-fact section. |
| PDF render failure | Keep DOCX draft and show retryable export error. |
| Unauthorized case access | Return 403 and log denial without sensitive data. |

## 13. Test Coverage Map

Backend Pest:
- Actions for instrument normalization.
- Report generation actions with fixture inputs.
- Form Request validation for uploads, role profiles, research subjects.
- API controller feature tests for happy paths and validation failures.
- Research provider tests with mocked search/fetch responses.
- SSRF guard tests for blocked private/local URLs.
- Export tests verifying files are written to private storage.

Frontend Vitest/Nuxt:
- Workspace navigation.
- Upload/paste forms and validation states.
- Missing-data warnings.
- Report preview section rendering.
- Export button states.
- Research source review states.

E2E:
- Create case → add assessment input → generate draft → export report.
- Create research subject → run mocked research → review sources → export background-check report.

## 14. Verification Commands

Backend:

```bash
./vendor/bin/phpstan analyse
./vendor/bin/pint --test
./vendor/bin/pest
```

Frontend:

```bash
cd frontend
npx eslint .
npx nuxi typecheck
npx vitest
```

Browser:

```bash
cd frontend
npx playwright test
```

## 15. NOT In Scope For The First Build

- Legal certification of EU AI Act or GDPR compliance: the prototype implements privacy-oriented separation, but legal validation remains external.
- Customer-facing self-service access: first version is an internal advisor workbench.
- Multi-tenant billing/subscriptions: not required for the internal workflow.
- Automatic re-identification/final insertion of personal data into anonymized reports: finalization remains controlled by Dr. Rödter.
- Chefärzte-Consulting report branding: reserved placeholder only until logo, colors, tone, and content rules are supplied.
- Your Personality Counts report branding for private clients: reserved placeholder only until logo, colors, tone, and content rules are supplied.

## 16. Three-Loop Self Review

### Loop 1 — Strategy

Finding: The original scope risked mixing anonymized assessment processing and identifiable research.  
Revision: Plan now separates Assessment Workspace and Research Workspace, with different data models and output reports.

### Loop 2 — Design

Finding: Report and dashboard branding could be confused.  
Revision: Report output now uses explicit selectable branding profiles: Schluchter, Licci & Partner by default, Dr. Rödter Consulting as alternative, Chefärzte-Consulting reserved, and Your Personality Counts reserved for private-client reports.

### Loop 3 — Engineering

Finding: Fully automatic web research requires a provider and cannot assume a secret API key.  
Revision: Added a `ResearchProvider` abstraction with configured automatic search and manual source fallback, plus failure handling.

## 17. Review Verdict

```text
REVIEW VERDICT
─────────────
Phase 1 (Strategy):      PASS — Scope matches the core value: assessment integration plus separate research.
Phase 2 (Design):        PASS — Dashboard and report branding are explicitly separated.
Phase 3 (Engineering):   PASS — Data flow, models, API, tests, security, and failure modes are covered.
Phase 4 (Outputs):       PASS — Includes what exists, not-in-scope boundaries, and task artifact.
Phase 5 (Adversarial):   PASS — Search downtime, source gaps, upload failures, and render failures are handled.

Overall: GO
Blocking Issues: None
```
