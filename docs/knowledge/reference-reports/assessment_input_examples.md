# Assessment Input Examples — Internal Knowledge Reference

This note summarizes the anonymized/sample report files supplied as background examples. It is a structural reference only. Do not copy personal identifiers or vendor report text into generated client reports.

## Source Files

Hogan examples:
- `FLASH_D.pdf`
- `Potentialbericht_D.pdf`
- `Risikobericht_D.pdf`
- `Wertebericht_D.pdf`

BIP example:
- `A BIP anonym Rep. AB Anonym.docx`

adPersonam Soll-Profil examples:
- `A_Kurzanleitung_Ad_Personam_Soll-Profil_SLuP_green.pdf`
- `Ad_Personam_Soll_Persoenlichkeitsprofil_HR_Final_v2.pdf`

## How These Examples Should Be Used

- Use these files to understand input structure, scale names, report sections, and extraction requirements.
- Treat them as a knowledge base for parser design and interpretation scaffolding.
- Do not treat them as a live case.
- Do not copy vendor narrative text into final reports.
- Do not store extracted full text in version control.
- If source files contain names, IDs, or dates, treat them as confidential examples even when otherwise described as anonymized.

## Hogan Input Pattern

The Hogan examples cover four report types:

- `FLASH`: compact score overview across HPI, HDS, and MVPI.
- `Potentialbericht`: leadership potential, everyday strengths, and competency-oriented interpretation.
- `Risikobericht`: derailers, pressure behavior, and leadership risks.
- `Wertebericht`: motives, values, preferences, culture fit, and motivational drivers.

Reference Hogan scale groups:

- HPI / Potential: Ausgeglichenheit, Ambition, Soziale Umgänglichkeit, Einfühlungsvermögen, Besonnenheit, Wissbegierde, Lernansatz.
- HDS / Risks: Sprunghaft, Skeptisch, Vorsichtig, Distanziert, Passiver Widerstand, Anmassend, Draufgängerisch, Buntschillernd, Phantasiereich, Pedantisch, Dienstbeflissen.
- MVPI / Values: Anerkennung, Machtstreben, Genussstreben, Selbstlosigkeit, Verbundenheit, Tradition, Sicherheitsstreben, Profitstreben, Ästhetik, Wissenschaftsorientierung.

Implementation implication:
- The app should support both compact score extraction from FLASH and broader narrative extraction from the longer Hogan reports.
- Hogan values should feed leadership behavior, pressure behavior, derailers, motivation, visibility, influence, and role-fit hypotheses.

## BIP Input Pattern

The BIP example is a narrative report with these main areas:

- Berufliche Orientierung: Leistungsmotivation, Gestaltungsmotivation, Führungsmotivation.
- Arbeitsverhalten: Gewissenhaftigkeit, Flexibilität, Handlungsorientierung.
- Soziale Kompetenzen: Sensitivität, Kontaktfähigkeit, Soziabilität, Teamorientierung, Durchsetzungsstärke.
- Psychische Konstitution: Emotionale Stabilität, Belastbarkeit, Selbstbewusstsein.

Implementation implication:
- BIP should be interpreted as berufliches Selbstbild and observed work-style potential.
- BIP is especially relevant for execution style, social behavior, conflict orientation, resilience, self-confidence, and leadership motivation.
- BIP should not override Hogan/adPersonam automatically; contradictions must be synthesized as tensions.

## adPersonam Soll-Profil Input Pattern

The adPersonam Soll-Profil examples define role requirements on a 1-5 scale. The key principle is:

- The Soll-Profil describes what the role needs, not an idealized person.
- High values are not always better.
- The full range should be used.
- Only a small number of traits should be marked as absolute must-haves.

Reference item examples:
- Extremsituationen aushalten
- Dauerhaften Stress aushalten
- Guter Umgang mit Stress
- Misserfolge verarbeiten
- Beruflichen und privaten Stress trennen
- Ausgeglichenheit
- Soziale Nähe aufbauen
- Soziale Interaktion
- Wohltätigkeit / Motivation aus Idealen
- Ehrgeiz
- Wetteifer
- Ausdauer
- Besitz und Geld
- Einfluss und Kontrolle
- Zielorientiert
- Respektvoll
- Ergebnisorientiert
- Durchsetzungsstark
- Erfolgsorientiert
- Spontan-flexibel
- Kontaktfreudig
- Offen für Neues
- Kreativ
- Optimistisch / zuversichtlich
- Diszipliniert
- Gründlich
- Analytisch
- Zuverlässig
- Strukturiert
- Feinfühlig
- Diplomatisch
- Geduldig
- Hilfsbereit
- Warmherzig

Implementation implication:
- The Soll-Profil must be a first-class input, not a note field.
- The assessment report must compare Soll and Ist before making a leadership-fit judgment.
- Missing Soll-Profil should block final role-fit conclusions.

## Interpretation Synthesis Rule

The generated report must not summarize each instrument separately and stop there. It must synthesize:

```text
Soll-/Jobprofil
    ↓
adPersonam Soll/Ist fit
    ↓
Hogan behavior, risks, and motives
    ↓
BIP occupational self-description
    ↓
Integrated leadership judgment
```

Where instruments diverge:
- adPersonam leads for structural role fit and psychoneural passung.
- Hogan/BIP lead for observable leadership behavior, pressure behavior, motives, and self-described work style.
- Contradictions are described as tensions, not forced into a false average.

## Product Tasks Informed By These Examples

- Parse or manually capture Hogan FLASH scores.
- Parse or manually capture Hogan report narratives by report type.
- Parse or manually capture BIP scale values and narrative paragraphs.
- Capture adPersonam Soll-Profil values as role requirements.
- Generate a unified executive overview with key metrics, synthesis blocks, and development implications.
