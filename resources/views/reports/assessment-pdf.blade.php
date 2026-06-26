<!doctype html>
<html lang="de">
<head>
    <meta charset="utf-8">
    <title>{{ $brand['name'] }} - Assessment Report {{ $caseFile->subject_key }}</title>
    <style>
        @page { margin: 18mm 15mm; }
        body {
            color: #1f2933;
            font-family: DejaVu Sans, Helvetica, Arial, sans-serif;
            font-size: 11px;
            line-height: 1.35;
        }
        h1 { color: {{ $brand['primary'] }}; font-size: 27px; margin: 0 0 18px; }
        h2 { color: {{ $brand['primary'] }}; font-size: 17px; margin: 18px 0 8px; }
        h3 { font-size: 13px; margin: 12px 0 5px; }
        .brand { color: {{ $brand['secondary'] }}; font-weight: bold; text-transform: uppercase; }
        .brand-row { width: 100%; margin-bottom: 22px; }
        .brand-row td { border: 0; padding: 0; vertical-align: top; }
        .logo { width: 95px; max-height: 60px; object-fit: contain; }
        .title-page { page-break-after: always; padding-top: 18mm; }
        .meta { margin-top: 20px; font-size: 13px; }
        .meta div { margin-bottom: 7px; }
        .executive {
            color: #ffffff;
            background: {{ $brand['primary'] }};
            padding: 14px;
            margin: 10px 0 14px;
        }
        .executive h2 { color: #ffffff; margin-top: 0; }
        table { width: 100%; border-collapse: collapse; margin: 8px 0 14px; }
        th {
            color: #ffffff;
            background: {{ $brand['primary'] }};
            text-align: left;
            padding: 6px;
        }
        td { border: 1px solid #d1d5db; padding: 6px; vertical-align: top; }
        .metric td {
            text-align: center;
            background: #e8f1ff;
            font-weight: bold;
        }
        .synthesis td { width: 50%; }
        ul { margin: 5px 0 10px 16px; padding: 0; }
        li { margin-bottom: 3px; }
        .page-break { page-break-before: always; }
        .callout {
            border-left: 4px solid {{ $brand['accent'] }};
            padding: 8px;
            background: #f8fafc;
        }
    </style>
</head>
<body>
    <section class="title-page">
        <table class="brand-row">
            <tr>
                <td>
                    <p class="brand">{{ $brand['name'] }}</p>
                    @if (! empty($brand['subtitle']))
                        <p>{{ $brand['subtitle'] }}</p>
                    @endif
                </td>
                <td style="text-align: right;">
                    @if ($brandLogo)
                        <img src="{{ $brandLogo }}" alt="" class="logo">
                    @else
                        <p class="brand">{{ $brand['short_name'] ?? '' }}</p>
                    @endif
                </td>
            </tr>
        </table>
        <h1>{{ $reportTitle }}</h1>
        <div class="meta">
            <div><strong>Profil:</strong> {{ $caseFile->subject_key }}</div>
            <div><strong>Rolle:</strong> {{ $caseFile->role }}</div>
            <div><strong>Organisation:</strong> {{ $caseFile->organization }}</div>
            <div><strong>Reporttyp:</strong> {{ $caseFile->report_type->value }}</div>
            <div><strong>Analyseart:</strong> {{ $footerMeta['analysis_type'] }}</div>
            <div><strong>Export:</strong> {{ $fileStamp }}</div>
        </div>
    </section>

    <section>
        <h2>Inhaltsverzeichnis</h2>
        <table>
            @foreach ($toc as $entry)
                <tr><td>{{ $entry['number'] }}</td><td>{{ $entry['title'] }}</td></tr>
            @endforeach
        </table>
    </section>

    <section class="page-break">
        <div class="executive">
            <h2>{{ $overview['headline'] ?? 'Management Summary' }}</h2>
            <p>{{ $overview['summary'] ?? 'Die Management Summary wird aus den hochgeladenen Profilen vorbereitet.' }}</p>
        </div>

        <table class="metric">
            <tr>
                @foreach (($overview['key_metrics'] ?? []) as $metric)
                    <td>
                        <div>{{ $metric['value'] ?? 'offen' }}</div>
                        <div>{{ $metric['label'] ?? 'Kennzahl' }}</div>
                        <small>{{ $metric['detail'] ?? '' }}</small>
                    </td>
                @endforeach
            </tr>
        </table>

        <table class="synthesis">
            @foreach (collect($overview['synthesis_blocks'] ?? [])->chunk(2) as $chunk)
                <tr>
                    @foreach ($chunk as $block)
                        <td>
                            <h3>{{ $block['title'] ?? 'Synthese' }}</h3>
                            <ul>
                                @foreach (($block['bullets'] ?? []) as $bullet)
                                    <li>{{ $bullet }}</li>
                                @endforeach
                            </ul>
                        </td>
                    @endforeach
                </tr>
            @endforeach
        </table>
    </section>

    <section>
        <h2>Datenbasis, Readiness und Instrumente</h2>
        <table>
            <tr><th>Prüfpunkt</th><th>Status</th><th>Bedeutung</th></tr>
            @foreach (($dataBasis['readiness_checklist'] ?? []) as $check)
                <tr>
                    <td>{{ $check['label'] ?? $check['id'] ?? 'Pruefpunkt' }}</td>
                    <td>{{ ($check['status'] ?? '') === 'fulfilled' ? 'erfuellt' : 'offen' }}</td>
                    <td>{{ $check['detail'] ?? '' }}</td>
                </tr>
            @endforeach
        </table>
        <table>
            <tr><th>Instrument</th><th>Status</th></tr>
            @foreach ($instrumentStatus as $instrument)
                <tr>
                    <td>{{ $instrument['label'] }}</td>
                    <td>
                        @if ($instrument['status'] === 'fulfilled')
                            erkannt
                        @elseif ($instrument['status'] === 'optional')
                            optional vorbereitet
                        @else
                            fehlt / zu klaeren
                        @endif
                    </td>
                </tr>
            @endforeach
        </table>
    </section>

    <section>
        <h2>Führungskompetenzen und Soll/Ist-Passung</h2>
        <h3>Befund Hogan HPI/HDS/MVPI/HBRI/FLASH</h3>
        <p>{{ $intelligence['hogan_interpretation']['summary'] ?? 'Hogan-Befund wird nach Review befuellt.' }}</p>
        <table>
            <tr><th>Bereich</th><th>Signale</th></tr>
            <tr>
                <td>HPI</td>
                <td>
                    Niedrig: {{ implode(', ', array_keys($intelligence['hogan_interpretation']['hpi_extremes']['low'] ?? [])) ?: 'keine erkannt' }}<br>
                    Hoch: {{ implode(', ', array_keys($intelligence['hogan_interpretation']['hpi_extremes']['high'] ?? [])) ?: 'keine erkannt' }}
                </td>
            </tr>
            <tr>
                <td>HDS</td>
                <td>
                    Moderat: {{ implode(', ', array_keys($intelligence['hogan_interpretation']['hds_risks']['moderate'] ?? [])) ?: 'keine erkannt' }}<br>
                    Hoch: {{ implode(', ', array_keys($intelligence['hogan_interpretation']['hds_risks']['high'] ?? [])) ?: 'keine erkannt' }}
                </td>
            </tr>
            <tr>
                <td>MVPI</td>
                <td>{{ implode(', ', array_keys($intelligence['hogan_interpretation']['mvpi_drivers'] ?? [])) ?: 'keine erkannt' }}</td>
            </tr>
        </table>
        <h3>Befund BIP</h3>
        <p>{{ $intelligence['bip_interpretation']['summary'] ?? 'BIP-Befund wird nach Review befuellt.' }}</p>
        <table>
            <tr><th>Bereich</th><th>Signale</th></tr>
            <tr>
                <td>Hohe BIP-Werte</td>
                <td>{{ implode(', ', array_keys($intelligence['bip_interpretation']['high_scores'] ?? [])) ?: 'keine erkannt' }}</td>
            </tr>
            <tr>
                <td>Niedrige BIP-Werte</td>
                <td>{{ implode(', ', array_keys($intelligence['bip_interpretation']['low_scores'] ?? [])) ?: 'keine erkannt' }}</td>
            </tr>
        </table>
        <h3>Befund adPersonam Soll/Ist</h3>
        <p>{{ $intelligence['adpersonam_interpretation']['summary'] ?? 'adPersonam-Befund wird nach Review befuellt.' }}</p>
        <table>
            <tr><th>Dimension</th><th>Soll</th><th>Ist</th><th>Delta</th><th>Beurteilung</th></tr>
            @foreach (($intelligence['adpersonam_interpretation']['rows'] ?? []) as $row)
                <tr>
                    <td>{{ $row['dimension'] ?? '' }}</td>
                    <td>{{ $row['soll'] ?? '-' }}</td>
                    <td>{{ $row['ist'] ?? '-' }}</td>
                    <td>{{ $row['delta'] ?? '-' }}</td>
                    <td>{{ $row['judgement'] ?? '' }}</td>
                </tr>
            @endforeach
        </table>
        <table>
            <tr><th>Kompetenz</th><th>Anforderung</th><th>Befund</th><th>Niveau</th><th>Evidenzlage</th></tr>
            @foreach (($intelligence['competencies'] ?? []) as $competency)
                <tr>
                    <td>{{ $competency['competence'] ?? '' }}</td>
                    <td>{{ $competency['requirement'] ?? '' }}</td>
                    <td>{{ $competency['finding'] ?? '' }}</td>
                    <td>{{ $competency['level'] ?? '' }}</td>
                    <td>{{ implode(', ', $competency['evidence_sources'] ?? []) ?: 'offen' }} / {{ $competency['confidence'] ?? 'offen' }}</td>
                </tr>
            @endforeach
        </table>
        <h3>Stärken und Entwicklungsfelder</h3>
        <table>
            <tr><th>Priorisierte Stärken</th><th>Entwicklungsfelder</th></tr>
            <tr>
                <td>
                    <ul>
                        @foreach (($intelligence['strengths_and_development_fields']['strengths'] ?? []) as $strength)
                            <li>{{ $strength }}</li>
                        @endforeach
                    </ul>
                </td>
                <td>
                    <ul>
                        @foreach (($intelligence['strengths_and_development_fields']['development_fields'] ?? []) as $field)
                            <li>{{ $field }}</li>
                        @endforeach
                    </ul>
                </td>
            </tr>
        </table>
    </section>

    <section>
        <h2>Risiken, Red Flags und offene Fragen</h2>
        <p class="callout"><strong>Vorlaeufige Empfehlung:</strong> {{ $intelligence['recommendation'] ?? 'offen' }}</p>
        <h3>Red Flags</h3>
        <ul>
            @forelse (($intelligence['red_flags'] ?? []) as $flag)
                <li>{{ $flag }}</li>
            @empty
                <li>Keine prioritaere Red Flag aus den strukturierten Inputs erkannt.</li>
            @endforelse
        </ul>
        <h3>Konsistenzpruefung</h3>
        <ul>
            @forelse (($intelligence['consistency_checks'] ?? []) as $check)
                <li>{{ $check }}</li>
            @empty
                <li>Keine prioritaeren Widersprueche zwischen den strukturierten Profilen erkannt.</li>
            @endforelse
        </ul>
        <h3>Offene Fragen</h3>
        <ul>
            @foreach (($intelligence['open_questions'] ?? []) as $question)
                <li>{{ $question }}</li>
            @endforeach
        </ul>
    </section>

    <section>
        <h2>Feedback-Leitfäden</h2>
        <h3>Auftraggeber</h3>
        <p>{{ $intelligence['feedback_guides']['client'] ?? 'Leitfaden wird nach Review befuellt.' }}</p>
        <ul>
            @foreach (($intelligence['feedback_guides']['client_talking_points'] ?? []) as $point)
                <li>{{ $point }}</li>
            @endforeach
        </ul>
        <h3>Assessierte Person</h3>
        <p>{{ $intelligence['feedback_guides']['assessed_person'] ?? 'Feedbackleitfaden wird nach Review befuellt.' }}</p>
        <ul>
            @foreach (($intelligence['feedback_guides']['assessed_person_talking_points'] ?? []) as $point)
                <li>{{ $point }}</li>
            @endforeach
        </ul>
    </section>

    <section>
        <h2>Annahmen, Grenzen und nächste Prüfschritte</h2>
        <h3>Annahmen</h3>
        <ul>
            @foreach (($draft->assumptions ?? []) as $assumption)
                <li>{{ $assumption }}</li>
            @endforeach
        </ul>
        <h3>Warnings</h3>
        <ul>
            @foreach (($draft->warnings ?? []) as $warning)
                <li>{{ $warning }}</li>
            @endforeach
        </ul>
    </section>
</body>
</html>
