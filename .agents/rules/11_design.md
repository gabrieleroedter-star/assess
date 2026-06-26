---
trigger: model_decision
description: Apply when implementing UI, writing Tailwind classes, or making visual design decisions.
---

# Design System

> [!NOTE]
> This is a per-project template. Run the `design-consultation` skill to fill it in through a guided consultation.

- **This file** defines *what* the design looks like (aesthetics, brand identity).
- **`.agents/rules/23_design_system.md`** defines *how* those choices are implemented technically.

## Product Context
Executive and Talent Assessment Intelligence is an internal advisor production system for Dr. Gabriele Rödter. It integrates anonymized BIP, Hogan, and adPersonam assessment inputs into a C-level-ready personality and leadership assessment report, and supports a separate research workspace for background checks.

The product must feel precise, confidential, executive, and calm. It should support senior judgment, not look like a generic HR SaaS tool.

## Aesthetic Direction
Two visual modes apply:

1. **PDF / Word report mode:** Follow the uploaded anonymized assessment report as the whole-document target, not just as table inspiration. Preserve the setting, sequence, escalation logic, formal cover/header treatment, structured table of contents, management summary, numbered sections, tabular score views, clear strengths/development fields, strategic conclusion, development recommendations, appendix logic, footer with page number/report metadata/confidentiality, and overall report rhythm. Report branding must be selectable per case/export: default is Schluchter, Licci & Partner branding and colors following the anonymized template; alternative is Dr. Rödter Consulting with the supplied logo/icon and Roedter brand colors; Chefärzte-Consulting is reserved as a future inactive profile; Your Personality Counts is reserved as a future private-client profile. Do not invent content, logo, colors, tone, or rules for reserved profiles until supplied.

2. **Dashboard mode:** Use the Roedter Consulting brand identity. The dashboard may show Dr. Gabriele Rödter / Roedter Consulting branding and should feel like a quiet executive workbench: precise, restrained, and trustworthy.

## Typography
Dashboard:
- Display/headlines: Playfair Display or Georgia fallback, regular weight.
- Body/UI: IBM Plex Sans or Calibri/Arial fallback.
- Labels: small uppercase IBM Plex Sans style with generous tracking.

Reports:
- Match the anonymized report template as closely as practical.
- Prioritize executive readability over decoration.
- Use clear hierarchy for management summary, section headings, tables, and recommendations.

## Color
Dashboard:
- Deep navy / brand purple: `#2D2A7A`
- Warm stone / taupe: `#C8BFB0`
- Linen background: `#FAF9F6`
- Near black: `#1A1A18`
- Charcoal: `#444444`
- Light divider grey: `#BBBBBB`
- Optional dark dashboard reference from supplied palette image:
  - Black / dark workbench background: approximately `#000000` to `#1A1A18`
  - Purple accent: approximately `#A840F8`
  - Warm brown/taupe accent: approximately `#704828`
  - Off-white: approximately `#F0F0F0`
  - Neutral grey: approximately `#909090` to `#B8B8B8`

Reports:
- Follow the anonymized assessment report template.
- Treat the uploaded anonymized report as a whole-document template. Preserve its report setting, sequence, hierarchy, summary-first logic, evidence tables, strategic conclusion, development recommendations, appendix logic, header/footer treatment, and confidentiality framing.
- Use restrained business-report colors only.
- Support report branding profiles:
  - Schluchter, Licci & Partner: default branding, colors, header/footer, and logo treatment from the anonymized template.
  - Dr. Rödter Consulting: alternative branding using the supplied two-profile logo/icon, deep navy/purple `#2D2A7A`, warm stone `#C8BFB0`, linen `#FAF9F6`, and the Roedter Consulting typography rules.
  - Chefärzte-Consulting: reserved future profile; placeholder only until content, logo, colors, and rules are provided.
  - Your Personality Counts: reserved future profile for private clients; placeholder only until content, logo, colors, tone, and rules are provided.
- Apply only one branding profile per exported report; do not mix both brands in the same final client report unless explicitly requested for a co-branded document.

## Spacing
Dashboard:
- Use generous whitespace and a quiet grid.
- Prefer dense but readable work surfaces over marketing-style sections.
- Keep cards and panels functional, not decorative.

Reports:
- Preserve formal report rhythm: title/metadata block, table of contents, clear section breaks, readable tables, and footer metadata.

## Layout
Dashboard:
- Primary layout should separate the two workspaces:
  - Assessment Workspace: anonymized assessment inputs and integrated assessment report generation.
  - Research Workspace: person/company/role research, source tracking, red flags, and questions.
- Provide a clear report preview/export path.
- The supplied two-profile icon may be used as dashboard app icon or signet. Treat it as a symbol of dialogue, reflection, and diagnostic seeing.

Reports:
- Use the uploaded anonymized assessment report as the structural template:
  - Management Summary & Empfehlung
  - Ausgangslage / Rollen- und Potenzialanalyse
  - Werdegang und Qualifikationsprofil
  - Persönlichkeitsstruktur & Führungsverhalten
  - Instrument-specific findings for Hogan/BIP and adPersonam
  - Führungskompetenzen
  - Stärken und Entwicklungsfelder
  - Strategisches Fazit
  - Entwicklungsempfehlungen
  - Anhang / score tables / sources where applicable
- The generated report should feel like the same report family as the anonymized example, not like a new generic consulting template.
- Footer must include page number, report type, subject placeholder/identifier, analysis type, organization placeholder if needed, and confidentiality marker.
- Report header/footer/body branding must follow the selected report branding profile.
- Default report branding is Schluchter, Licci & Partner. Alternative report branding is Dr. Rödter Consulting with supplied logo/icon. Chefärzte-Consulting and Your Personality Counts are reserved but inactive until specified.

## Motion
Motion should be minimal and utilitarian. Use subtle state transitions only for dashboard navigation, upload progress, source checks, and export status. Reports are static.

## Decisions Log
- 2026-06-25: Report output follows the anonymized assessment report as target template, including header/footer/logo treatment. Report branding is selectable per case/export: Schluchter, Licci & Partner by default, Dr. Rödter Consulting as an alternative, Chefärzte-Consulting reserved for later, Your Personality Counts reserved for private-client reports later.
- 2026-06-25: Dashboard may use Roedter Consulting branding because it is an internal workbench.
- 2026-06-25: Assessment and research workflows remain visually and logically separated to support anonymized assessment processing and controlled person-identifying research.
- 2026-06-25: Supplied two-profile icon is approved for dashboard branding/signature use and for the Dr. Rödter Consulting report branding profile. Supplied dark palette image may inform dashboard accents; report design remains governed by the anonymized assessment-report structure.
