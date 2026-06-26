<!doctype html>
<html lang="de">
<head>
    <meta charset="utf-8">
    <title>{{ $brand['name'] }} - Assessment Report {{ $caseFile->subject_key }}</title>
    <style>
        @page { margin: 22mm 18mm; }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            color: #1f2933;
            font-family: Arial, Helvetica, sans-serif;
            font-size: 13px;
            line-height: 1.45;
            background: #ffffff;
        }
        .page { max-width: 980px; margin: 0 auto; padding: 34px 38px; }
        .title-page {
            min-height: 860px;
            display: grid;
            grid-template-rows: auto 1fr auto;
            border-top: 10px solid {{ $brand['primary'] }};
        }
        .brand-line {
            display: flex;
            align-items: center;
            justify-content: space-between;
            color: {{ $brand['secondary'] }};
            font-weight: 700;
            letter-spacing: .02em;
        }
        .brand-mark {
            width: 58px;
            height: 58px;
            border: 3px solid {{ $brand['accent'] }};
            display: grid;
            place-items: center;
            color: {{ $brand['primary'] }};
            font-weight: 800;
        }
        .brand-logo {
            width: 132px;
            max-height: 72px;
            object-fit: contain;
        }
        h1, h2, h3 { margin: 0; color: #111827; line-height: 1.12; }
        h1 { font-size: 42px; max-width: 720px; }
        h2 { font-size: 24px; margin-bottom: 14px; color: {{ $brand['primary'] }}; }
        h3 { font-size: 17px; margin-bottom: 8px; }
        .title-meta {
            display: grid;
            gap: 8px;
            margin-top: 28px;
            max-width: 620px;
            color: #4b5563;
            font-size: 16px;
        }
        .confidential {
            border-top: 1px solid #d1d5db;
            padding-top: 18px;
            color: #4b5563;
            display: flex;
            justify-content: space-between;
        }
        .section { border-top: 2px solid #d9e2ec; padding: 26px 0; break-inside: avoid; }
        .executive-band {
            background: {{ $brand['primary'] }};
            color: #ffffff;
            padding: 22px 24px;
            margin: 12px 0 18px;
        }
        .executive-band h2,
        .executive-band p { color: #ffffff; }
        .executive-band p { margin: 10px 0 0; font-size: 18px; }
        .metrics {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 0;
            border: 1px solid #c8d1dc;
            margin: 18px 0 22px;
        }
        .metric {
            padding: 16px;
            text-align: center;
            border-right: 1px solid #c8d1dc;
            background: #eff6ff;
        }
        .metric:last-child { border-right: 0; }
        .metric strong {
            display: block;
            color: {{ $brand['primary'] }};
            font-size: 28px;
            line-height: 1;
        }
        .metric span { display: block; margin-top: 8px; font-weight: 700; }
        .metric small { display: block; margin-top: 4px; color: #4b5563; }
        .synthesis-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            border: 1px solid #c8d1dc;
        }
        .synthesis-block {
            padding: 16px 18px;
            border-right: 1px solid #c8d1dc;
            border-bottom: 1px solid #c8d1dc;
            min-height: 150px;
        }
        .synthesis-block:nth-child(even) { border-right: 0; }
        .synthesis-block.blue { background: #e8f1ff; }
        .synthesis-block.green { background: #edf8ed; }
        .synthesis-block.amber { background: #fff5d6; }
        .synthesis-block.purple { background: #f5effa; }
        table { width: 100%; border-collapse: collapse; margin-top: 12px; }
        th {
            background: {{ $brand['primary'] }};
            color: #ffffff;
            text-align: left;
            padding: 9px;
        }
        td { border: 1px solid #d1d5db; padding: 9px; vertical-align: top; }
        tr:nth-child(even) td { background: #f8fafc; }
        ul, ol { margin: 8px 0 0 18px; padding: 0; }
        li { margin-bottom: 5px; }
        .toc-row {
            display: grid;
            grid-template-columns: 52px 1fr;
            gap: 12px;
            padding: 10px 0;
            border-bottom: 1px solid #e5e7eb;
        }
        .toc-row strong { color: {{ $brand['primary'] }}; }
        .split {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 18px;
        }
        .callout {
            border-left: 5px solid {{ $brand['accent'] }};
            background: #f8fafc;
            padding: 14px 16px;
        }
        .footer {
            margin-top: 34px;
            padding-top: 12px;
            border-top: 1px solid #d1d5db;
            display: flex;
            justify-content: space-between;
            color: #6b7280;
            font-size: 11px;
        }
    </style>
</head>
<body>
    <main class="page">
        <section class="title-page">
            <div class="brand-line">
                <span>
                    {{ $brand['name'] }}
                    @if (! empty($brand['subtitle']))
                        <small>{{ $brand['subtitle'] }}</small>
                    @endif
                </span>
                @if ($brandLogo)
                    <img src="{{ $brandLogo }}" alt="" class="brand-logo">
                @else
                    <span class="brand-mark">{{ $brand['short_name'] ?? mb_substr($brand['name'], 0, 2) }}</span>
                @endif
            </div>

            <div>
                <h1>{{ $reportTitle }}</h1>
                <div class="title-meta">
                    <span><strong>Profil:</strong> {{ $caseFile->subject_key }}</span>
                    <span><strong>Rolle:</strong> {{ $caseFile->role }}</span>
                    <span><strong>Organisation:</strong> {{ $caseFile->organization }}</span>
                    <span><strong>Reporttyp:</strong> {{ $caseFile->report_type->value }}</span>
                    <span><strong>Analyseart:</strong> {{ $footerMeta['analysis_type'] }}</span>
                    <span><strong>Export:</strong> {{ $fileStamp }}</span>
                </div>
            </div>

            <div class="confidential">
                <span>Vertraulich</span>
                <span>{{ $caseFile->subject_key }}</span>
            </div>
        </section>

        <section class="section">
            <h2>Inhaltsverzeichnis</h2>
            @foreach ($toc as $entry)
                <div class="toc-row">
                    <strong>{{ $entry['number'] }}</strong>
                    <span>{{ $entry['title'] }}</span>
                </div>
            @endforeach
        </section>

        <section class="section">
            <div class="executive-band">
                <h2>{{ $overview['headline'] ?? 'Management Summary' }}</h2>
                <p>{{ $overview['summary'] ?? 'Die Management Summary wird aus den hochgeladenen Profilen vorbereitet.' }}</p>
            </div>

            <div class="metrics">
                @foreach (($overview['key_metrics'] ?? []) as $metric)
                    <article class="metric">
                        <strong>{{ $metric['value'] ?? 'offen' }}</strong>
                        <span>{{ $metric['label'] ?? 'Kennzahl' }}</span>
                        <small>{{ $metric['detail'] ?? '' }}</small>
                    </article>
                @endforeach
            </div>

            <div class="synthesis-grid">
                @foreach (($overview['synthesis_blocks'] ?? []) as $block)
                    <article class="synthesis-block {{ $block['tone'] ?? 'blue' }}">
                        <h3>{{ $block['title'] ?? 'Synthese' }}</h3>
                        <ul>
                            @foreach (($block['bullets'] ?? []) as $bullet)
                                <li>{{ $bullet }}</li>
                            @endforeach
                        </ul>
                    </article>
                @endforeach
            </div>
        </section>

        <section class="section">
            <h2>Datenbasis, Readiness und Instrumente</h2>
            <table>
                <thead>
                    <tr>
                        <th>Prüfpunkt</th>
                        <th>Status</th>
                        <th>Bedeutung</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach (($dataBasis['readiness_checklist'] ?? []) as $check)
                        <tr>
                            <td>{{ $check['label'] ?? $check['id'] ?? 'Pruefpunkt' }}</td>
                            <td>{{ ($check['status'] ?? '') === 'fulfilled' ? 'erfuellt' : 'offen' }}</td>
                            <td>{{ $check['detail'] ?? '' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <table>
                <thead>
                    <tr>
                        <th>Instrument</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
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
                </tbody>
            </table>
            <h3>Stärken und Entwicklungsfelder</h3>
            <div class="split">
                <article class="callout">
                    <h3>Priorisierte Stärken</h3>
                    <ul>
                        @foreach (($intelligence['strengths_and_development_fields']['strengths'] ?? []) as $strength)
                            <li>{{ $strength }}</li>
                        @endforeach
                    </ul>
                </article>
                <article class="callout">
                    <h3>Entwicklungsfelder</h3>
                    <ul>
                        @foreach (($intelligence['strengths_and_development_fields']['development_fields'] ?? []) as $field)
                            <li>{{ $field }}</li>
                        @endforeach
                    </ul>
                </article>
            </div>
        </section>

        <section class="section">
            <h2>Führungskompetenzen und Soll/Ist-Passung</h2>
            <h3>Befund Hogan HPI/HDS/MVPI/HBRI/FLASH</h3>
            <p>{{ $intelligence['hogan_interpretation']['summary'] ?? 'Hogan-Befund wird nach Review befuellt.' }}</p>
            <table>
                <thead>
                    <tr>
                        <th>Bereich</th>
                        <th>Signale</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>HPI niedrige/hohe Werte</td>
                        <td>
                            Niedrig: {{ implode(', ', array_keys($intelligence['hogan_interpretation']['hpi_extremes']['low'] ?? [])) ?: 'keine erkannt' }}<br>
                            Hoch: {{ implode(', ', array_keys($intelligence['hogan_interpretation']['hpi_extremes']['high'] ?? [])) ?: 'keine erkannt' }}
                        </td>
                    </tr>
                    <tr>
                        <td>HDS Risiken</td>
                        <td>
                            Moderat: {{ implode(', ', array_keys($intelligence['hogan_interpretation']['hds_risks']['moderate'] ?? [])) ?: 'keine erkannt' }}<br>
                            Hoch: {{ implode(', ', array_keys($intelligence['hogan_interpretation']['hds_risks']['high'] ?? [])) ?: 'keine erkannt' }}
                        </td>
                    </tr>
                    <tr>
                        <td>MVPI Treiber</td>
                        <td>{{ implode(', ', array_keys($intelligence['hogan_interpretation']['mvpi_drivers'] ?? [])) ?: 'keine erkannt' }}</td>
                    </tr>
                </tbody>
            </table>
            <h3>Befund BIP</h3>
            <p>{{ $intelligence['bip_interpretation']['summary'] ?? 'BIP-Befund wird nach Review befuellt.' }}</p>
            <table>
                <thead>
                    <tr>
                        <th>Bereich</th>
                        <th>Signale</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Hohe BIP-Werte</td>
                        <td>{{ implode(', ', array_keys($intelligence['bip_interpretation']['high_scores'] ?? [])) ?: 'keine erkannt' }}</td>
                    </tr>
                    <tr>
                        <td>Niedrige BIP-Werte</td>
                        <td>{{ implode(', ', array_keys($intelligence['bip_interpretation']['low_scores'] ?? [])) ?: 'keine erkannt' }}</td>
                    </tr>
                </tbody>
            </table>
            <h3>Befund adPersonam Soll/Ist</h3>
            <p>{{ $intelligence['adpersonam_interpretation']['summary'] ?? 'adPersonam-Befund wird nach Review befuellt.' }}</p>
            <table>
                <thead>
                    <tr>
                        <th>Dimension</th>
                        <th>Soll</th>
                        <th>Ist</th>
                        <th>Delta</th>
                        <th>Beurteilung</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach (($intelligence['adpersonam_interpretation']['rows'] ?? []) as $row)
                        <tr>
                            <td>{{ $row['dimension'] ?? '' }}</td>
                            <td>{{ $row['soll'] ?? '-' }}</td>
                            <td>{{ $row['ist'] ?? '-' }}</td>
                            <td>{{ $row['delta'] ?? '-' }}</td>
                            <td>{{ $row['judgement'] ?? '' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <table>
                <thead>
                    <tr>
                        <th>Kompetenz</th>
                        <th>Anforderung</th>
                        <th>Befund</th>
                        <th>Niveau</th>
                        <th>Evidenzlage</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach (($intelligence['competencies'] ?? []) as $competency)
                        <tr>
                            <td>{{ $competency['competence'] ?? '' }}</td>
                            <td>{{ $competency['requirement'] ?? '' }}</td>
                            <td>{{ $competency['finding'] ?? '' }}</td>
                            <td>{{ $competency['level'] ?? '' }}</td>
                            <td>{{ implode(', ', $competency['evidence_sources'] ?? []) ?: 'offen' }} / {{ $competency['confidence'] ?? 'offen' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </section>

        <section class="section">
            <h2>Risiken, Red Flags und offene Fragen</h2>
            <div class="split">
                <article class="callout">
                    <h3>Vorlaeufige Empfehlung</h3>
                    <p>{{ $intelligence['recommendation'] ?? 'offen' }}</p>
                </article>
                <article class="callout">
                    <h3>Entwicklungsunterstuetzung</h3>
                    <ul>
                        @foreach (($intelligence['development_support'] ?? []) as $item)
                            <li>{{ $item }}</li>
                        @endforeach
                    </ul>
                </article>
            </div>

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

        <section class="section">
            <h2>Feedback-Leitfäden</h2>
            <div class="split">
                <article class="callout">
                    <h3>Auftraggeber</h3>
                    <p>{{ $intelligence['feedback_guides']['client'] ?? 'Leitfaden wird nach Review befuellt.' }}</p>
                    <ul>
                        @foreach (($intelligence['feedback_guides']['client_talking_points'] ?? []) as $point)
                            <li>{{ $point }}</li>
                        @endforeach
                    </ul>
                </article>
                <article class="callout">
                    <h3>Assessierte Person</h3>
                    <p>{{ $intelligence['feedback_guides']['assessed_person'] ?? 'Feedbackleitfaden wird nach Review befuellt.' }}</p>
                    <ul>
                        @foreach (($intelligence['feedback_guides']['assessed_person_talking_points'] ?? []) as $point)
                            <li>{{ $point }}</li>
                        @endforeach
                    </ul>
                </article>
            </div>
        </section>

        <section class="section">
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

        <footer class="footer">
            <span>{{ $footerMeta['confidentiality'] }}</span>
            <span>{{ $footerMeta['brand'] }}</span>
            <span>{{ $footerMeta['subject'] }}</span>
            <span>{{ $footerMeta['analysis_type'] }}</span>
            <span>{{ $footerMeta['organization'] }}</span>
        </footer>
    </main>
</body>
</html>
