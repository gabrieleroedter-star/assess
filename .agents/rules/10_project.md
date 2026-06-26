---
trigger: always_on
description: Project identity — vision, goals, users, and constraints.
---

# Project

> [!NOTE]
> This is a per-project template. Fill in during project onboarding via the `start-project` skill.

## Name

Executive and Talent Assessment Intelligence

## Vision

Executive and Talent Assessment Intelligence integrates anonymized BIP, Hogan, adPersonam Ist-Profil, and the adPersonam Soll-Profil collected through the role questionnaire into a professional personality and leadership assessment report following the anonymized Schluchter, Licci & Partner reference report. The product turns psychometric data, the role-specific Soll-Profil, role requirements, and leadership interpretation into a C-level-ready decision basis. It also supports a separate background-check workflow with web research, sources, red flags, and interview questions.

## Goals

- Produce a complete personality and leadership assessment briefing in no more than half a working day.
- Integrate at least four source types, such as anonymized assessment data, the adPersonam Soll-Profil, role requirements, CV/profile information, and research sources.
- Generate reports that are suitable for CHRO, CEO, or board discussions with minimal final editing by Dr. Gabriele Rödter.
- Make red flags, open questions, strengths, development areas, and recommendations explicit in every report.
- Keep sources, assumptions, and interpretation clearly separated.
- Produce polished PDF reports and support an appealing internal dashboard workflow.
- Support a binding recommendation scale: `Ja`, `Ja, aber`, `Nein, ausser`, `Nein`.
- Support separate report/feedback modes for Auftraggeber and assessed person, using the same core findings but different framing.

## Users

Primary user: Dr. Gabriele Rödter.

Secondary user: an assistant or researcher who prepares inputs and research material.

Report recipients: CHROs, CEOs, boards, and senior selection committees.

The product is not intended as a customer-facing self-service tool in the first version. It is an internal advisor production system behind Roedter Consulting's assessment offering.

## Problems & Pain Points

- Assessment reports from BIP, Hogan, and adPersonam are long and must be translated into concise C-level language.
- CV, LinkedIn/profile information, role requirements, public sources, and personality data currently sit next to each other instead of being integrated into one coherent leadership judgment.
- Red flags and open questions require systematic extraction and careful formulation.
- Manual report integration takes too much time and makes consistency harder to maintain.
- Leadership decisions are exposed to political risk when different stakeholders draw different conclusions from the same underlying data.
- Poorly integrated information increases the risk of mis-hires, delayed decisions, additional coaching costs, team conflict, turnover, and renewed recruitment processes.

## Competitive Landscape & Differentiation

Alternatives include manual Word-based report writing, generic ChatGPT prompting, standalone assessment-provider reports, executive-search notes, and separate web-research tools.

The differentiation is not text generation itself. The advantage is Dr. Rödter's assessment and leadership interpretation logic made reproducible in a structured workflow:

- Role requirements and the adPersonam Soll-Profil are compared with personality, motivation, pressure behavior, and leadership context.
- The adPersonam Soll-Profil is the explicit role-fit reference point and must be compared against the candidate's Ist-Profil.
- BIP, Hogan, and adPersonam are integrated into a consistent leadership picture instead of summarized separately.
- Leadership competencies are not fixed globally. They are derived from the Soll-Profil/job profile for the specific role. The reference report uses Hogan/BIP competency examples such as Analytik & Strategie, Umsetzungskraft, Belastbarkeit, Mitarbeiterführung, Inspirationskraft, Durchsetzungsstärke, and Kommunikation & Sichtbarkeit.
- adPersonam fit is assessed through Soll/Ist dimensions such as Belastbarkeit, Sozialmotivation, Leistungsmotivation, Machtmotivation, Dynamiker - Ehrgeiziger, Dynamiker - Innovativer, Stabiler - Verantwortungsbewusster, and Stabiler - Empathischer.
- The beginning of the assessment report must synthesize the data into an executive overview, not merely repeat instrument results. This overview includes:
  - one headline judgment on leadership potential and development perspective;
  - a short integrated paragraph explaining the overall picture;
  - three key metrics from the reports, typically adPersonam potential fit, HBRI/cognitive indicator, and dominant adPersonam type/pattern;
  - four synthesis blocks: intellectual foundation, psychoneural personality structure, critical development fields, and recommended development support.
- Detailed tables follow the overview:
  - adPersonam Soll/Ist/Delta/Beurteilung table for role fit;
  - Hogan/BIP leadership competency table with Kompetenz, Anforderung, Befund, and Niveau.
- The output uses concise C-level language without unnecessary psychological jargon.
- Red flags, open questions, strengths, development fields, and recommendations follow a repeatable report logic.
- Anonymized assessment processing is separated from person-identifying research.
- The same underlying findings may be used for different report modes:
  - Auftraggeber / Selektionsbericht: direct, decision-oriented, risk-aware language.
  - Assessed person / Development feedback: development-oriented, respectful, actionable language without hiding the core finding.
- Example language distinction:
  - Selection wording: "Kritische Luecke: geringe Mobilisierungswirkung."
  - Development wording: "Entwicklungsfeld: Mobilisierungswirkung muss gezielt aufgebaut werden."

## Constraints

- German first.
- Assessment processing must be anonymized first; personal data are only reintroduced in a controlled finalization step.
- Each case must use a separate anonymization key file outside report output. Reports use stable placeholders such as `P001`, `ORG001`, and `ROLE001`; the private key file maps these placeholders to real names, organizations, roles, locations, dates, and other identifiers. The key file must remain local/private and must not be committed or included in client reports.
- The system uses two separated workspaces:
  - Assessment Workspace: anonymized BIP, Hogan, adPersonam Ist-Profil, and adPersonam Soll-Profil data; output is the personality and leadership assessment report.
  - Research Workspace: person, company, role, and source data for web research; output is a separate background-check report.
- The uploaded anonymized assessment report is the structural and stylistic target template for the assessment report.
- The uploaded anonymized assessment report must be treated as the whole-report reference, not merely as inspiration for selected tables. Its setting, sequence, escalation logic, section hierarchy, summary-first approach, evidence tables, strategic conclusion, development recommendations, appendix logic, header/footer treatment, and confidentiality framing define the target report architecture.
- Report branding must be selectable per case/export:
  - Default: Schluchter, Licci & Partner branding and colors, following the anonymized reference report.
  - Alternative: Dr. Rödter Consulting branding with Dr. Rödter's logo/icon and brand colors.
  - Reserved future profile: Chefärzte-Consulting. Content, logo, colors, and rules will be supplied later.
  - Reserved future profile: Your Personality Counts for private clients. Content, logo, colors, tone, and rules will be supplied later.
  - The chosen branding must be applied consistently to header, footer, logo/signature, color accents, and metadata.
- The MVP must prioritize a fast, usable prototype over a fully certified compliance system.
- Web research must cite sources and clearly distinguish sourced facts from assumptions or interpretation.
- Final deliverables must be polished PDF reports; an appealing internal dashboard is desired.
- Minimum data-quality rules:
  - Soll-Profil plus at least two assessment instruments plus role description: recommendation may be generated.
  - Only one assessment instrument: hypotheses and development notes only; no final recommendation.
  - Missing Soll-Profil: no role-fit judgment.
- Human-in-the-loop rule: the tool may generate drafts, flag risks, and propose hypotheses, but final recommendation and report export require explicit approval by Dr. Gabriele Rödter.
