# Phase D Go-Live Runbook

## Ziel

Phase D macht aus dem lokalen Prototyp eine vorfuehrbare, kontrolliert veroeffentlichbare Demo-Version. Der Stand ist fuer anonymisierte Pilotdaten gedacht, nicht fuer produktive Verarbeitung identifizierbarer Assessment-Dokumente.

## Etappen

### D1 - Release-Baseline

Ziel: Nachweisen, dass der lokale Stand stabil ist.

Erforderlich:

- Backend-Tests laufen gruen.
- Frontend-Tests laufen gruen.
- Nuxt Typecheck laeuft gruen.
- Nuxt Production Build laeuft gruen.
- Arbeitsbaum ist bewusst sortiert.

Aktueller Stand:

- Backend: `42` Tests, `267` Assertions bestanden.
- Frontend: `9` Tests bestanden.
- Typecheck: bestanden.

### D2 - Security und Privacy Check

Ziel: Keine versehentliche Freigabe sensibler Daten oder unsicherer Konfiguration.

Erforderlich vor Online-Pilot:

- `.env` bleibt lokal und wird nicht versioniert.
- `INTERNAL_API_KEY` und `NUXT_INTERNAL_API_KEY` sind gesetzt und identisch.
- `APP_ENV=production`.
- `APP_DEBUG=false`.
- Uploads und Exporte bleiben in privatem Storage.
- Keine identifizierbaren Originaldaten in Demo-Daten, Screenshots, Docs oder Git.
- Anonymisierungsschluessel bleibt privat und wird nicht exportiert.

Aktueller Stand:

- Lokaler Prototyp ist auf anonymisierte Datenfuehrung ausgelegt.
- Interner API-Key-Mechanismus ist vorbereitet.
- Named Users/SSO sind noch nicht implementiert.

### D3 - Deployment-Paket

Ziel: Repository und Start-/Deploy-Anleitung sind bereit.

Erforderlich:

- README beschreibt lokalen Start, Checks und Caveats.
- Deployment-Readiness ist dokumentiert.
- Demo-Skript ist vorhanden.
- Phase-D-Check kann lokal ausgefuehrt werden.

### D4 - Online-Schaltung

Ziel: Ein teilbarer Link existiert.

Schritte:

1. GitHub-Repository verbinden und Push ausfuehren.
2. Hosting-Ziel waehlen.
3. Environment-Variablen im Hosting setzen.
4. Build und Runtime pruefen.
5. Demo-Link in einem frischen Browserfenster testen.

Blocker:

- GitHub-Push benoetigt noch lokale GitHub-Anmeldung oder einen Personal Access Token.

### D5 - Demo-Abnahme

Ziel: Demo ist fuer Gespraech und Feedback nutzbar.

Abnahmecheck:

- Dashboard zeigt Case Cockpit, Governance-Gates und naechste Aktion.
- Assessment-Workflow zeigt Dokumenten-Intake und Bericht-Generator.
- Background-Check zeigt Research-Workflow und Prompt.
- Reports zeigen Readiness, Feedback-Leitfaeden und Reportvorschau.
- Export ist erst nach Freigaben moeglich.
- Die Demo wird mit anonymisierten Beispieldaten gezeigt.

## Nicht fuer ersten Online-Demo-Link erforderlich

- Vollautomatische Live-Web-Recherche.
- Named user accounts oder SSO.
- PostgreSQL-Produktionsbetrieb.
- Verarbeitung realer identifizierbarer Assessment-Dateien.
- Vollstaendige E2E-Testabdeckung.
