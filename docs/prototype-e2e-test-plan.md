# Prototype E2E Test Plan

## Scope

Der Test prueft den aktuellen Prototyp aus Sicht der internen Anwenderin:

- Dashboard oeffnet und ist bedienbar.
- Case-/Profil-Workflow ist sichtbar.
- Assessment Workspace ist auffindbar.
- Upload-/Textinput-Bereiche fuer Hogan, BIP, adPersonam, Sollprofil, CV und Dokumente sind vorhanden.
- `Bericht erstellen` ist als zentraler Befehl auffindbar.
- Report-Vorschau enthaelt Titelblatt-/TOC-/Management-Summary-Logik.
- Exportsteuerung ist sichtbar.
- Background-Check Workspace ist getrennt erkennbar.
- Branding-Auswahl ist sichtbar.
- Keine offensichtlichen Layout-Ueberlagerungen im ersten Desktop-Viewport.

## Nicht im Scope

- Keine echten personenbezogenen Daten.
- Keine Live-Websuche.
- Kein abschliessendes DSGVO-/EU-AI-Act-Audit.
- Keine mobile Vollpruefung in diesem Zwischenhalt.

## Testdaten

Wenn im Browser ein manueller Testcase benoetigt wird:

- Titel: `Prototype Checkpoint Case`
- Profil: `P-CHECK / XY`
- Rolle: `Head International Sales`
- Organisation: `ORG-CHECK / Zielunternehmen`
- Rollenprofil: `Zielrolle mit internationaler Steuerung, Stakeholder-Mobilisierung, Transformation und Umsetzung.`
- Hogan: `Hogan FLASH HBRI 92. Perzentil. HPI Anerkennung 29. HDS Vorsichtig 72. MVPI Macht 75.`
- BIP: `BIP Handlungsorientierung 5.07. Gewissenhaftigkeit 5.6. Durchsetzungsstaerke hoch. Soziale Umgaenglichkeit niedrig.`
- adPersonam: `adPersonam Soll-Profil: Belastbarkeit 73. Sozialmotivation 87. Leistungsmotivation 93. Machtmotivation 70. adPersonam Ist-Profil: Belastbarkeit 83. Sozialmotivation 80. Leistungsmotivation 90. Machtmotivation 75.`

## Erwartetes Ergebnis

- Die Oberflaeche ist fuer einen anonymisierten Pilot grundsaetzlich benutzbar.
- Offene UX-/Report-Luecken werden als konkrete Liste dokumentiert.
- Es gibt eine klare Empfehlung: Pilot bereit, Pilot nach kleinen Korrekturen, oder weiter bauen vor Pilot.
