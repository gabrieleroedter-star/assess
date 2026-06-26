<!doctype html>
<html lang="de">
<head>
    <meta charset="utf-8">
    <title>Background-Check Report {{ $caseFile->subject_key }}</title>
    <style>
        @page { margin: 18mm 15mm; }
        body {
            color: #1f2933;
            font-family: DejaVu Sans, Helvetica, Arial, sans-serif;
            font-size: 11px;
            line-height: 1.35;
        }
        h1 { color: #163b6d; font-size: 27px; margin: 0 0 18px; }
        h2 { color: #163b6d; font-size: 17px; margin: 18px 0 8px; }
        h3 { font-size: 13px; margin: 12px 0 5px; }
        .brand { color: #176f62; font-weight: bold; text-transform: uppercase; }
        .title-page { page-break-after: always; padding-top: 18mm; }
        .meta { margin-top: 20px; font-size: 13px; }
        .meta div { margin-bottom: 7px; }
        .executive {
            color: #ffffff;
            background: #163b6d;
            padding: 14px;
            margin: 10px 0 14px;
        }
        .executive h2 { color: #ffffff; margin-top: 0; }
        table { width: 100%; border-collapse: collapse; margin: 8px 0 14px; }
        th {
            color: #ffffff;
            background: #163b6d;
            text-align: left;
            padding: 6px;
        }
        td { border: 1px solid #d1d5db; padding: 6px; vertical-align: top; }
        ul { margin: 5px 0 10px 16px; padding: 0; }
        li { margin-bottom: 3px; }
        .callout {
            border-left: 4px solid #10a8c7;
            padding: 8px;
            background: #f8fafc;
        }
    </style>
</head>
<body>
    <section class="title-page">
        <p class="brand">Schluchter, Licci & Partner</p>
        <h1>Background-Check-Report</h1>
        <div class="meta">
            <div><strong>Profil:</strong> {{ $draft['subject']['subject_key'] ?? $caseFile->subject_key }}</div>
            <div><strong>Rolle:</strong> {{ $draft['subject']['role'] ?? $caseFile->role }}</div>
            <div><strong>Organisation:</strong> {{ $draft['subject']['organization'] ?? $caseFile->organization }}</div>
            <div><strong>Jurisdiktion:</strong> {{ $draft['subject']['jurisdiction'] ?? 'CH/EU' }}</div>
            <div><strong>Export:</strong> {{ $fileStamp }}</div>
            <div><strong>Status:</strong> {{ $draft['status'] ?? 'offen' }}</div>
        </div>
    </section>

    <section>
        <div class="executive">
            <h2>Executive Risk Assessment</h2>
            <p>{{ $draft['executive_summary'] ?? 'Noch keine belastbare Synthese vorhanden.' }}</p>
        </div>
        <p class="callout">
            <strong>Risiko:</strong> {{ $draft['risk_assessment']['level'] ?? 'unknown' }} |
            <strong>Confidence:</strong> {{ $draft['risk_assessment']['confidence'] ?? 'low' }}<br>
            {{ $draft['risk_assessment']['summary'] ?? '' }}
        </p>
    </section>

    <section>
        <h2>Quellenabdeckung</h2>
        <table>
            <tr><th>Kategorie</th><th>Status</th></tr>
            @foreach (($draft['source_coverage'] ?? []) as $coverage)
                <tr>
                    <td>{{ $coverage['category'] ?? '' }}</td>
                    <td>{{ $coverage['status'] ?? '' }}</td>
                </tr>
            @endforeach
        </table>
    </section>

    <section>
        <h2>Befunde mit Quellen</h2>
        <table>
            <tr><th>Befund</th><th>Quelle</th><th>Einordnung</th></tr>
            @foreach (($draft['findings'] ?? []) as $finding)
                <tr>
                    <td>{{ $finding['statement'] ?? '' }}</td>
                    <td>
                        {{ $finding['source']['title'] ?? '' }}<br>
                        {{ $finding['source']['publisher'] ?? '' }} |
                        {{ $finding['source']['published_at'] ?? 'Datum offen' }}<br>
                        {{ $finding['source']['url'] ?? '' }}
                    </td>
                    <td>
                        {{ $finding['fact_or_opinion'] ?? '' }}<br>
                        Glaubwürdigkeit: {{ $finding['credibility'] ?? '' }}<br>
                        Confidence: {{ $finding['confidence'] ?? '' }}<br>
                        Risiko: {{ $finding['risk_level'] ?? '' }}
                    </td>
                </tr>
            @endforeach
        </table>
    </section>

    <section>
        <h2>Red Flags und Klärungslücken</h2>
        <h3>Red Flags</h3>
        <ul>
            @forelse (($draft['red_flags'] ?? []) as $flag)
                <li>{{ $flag }}</li>
            @empty
                <li>Keine prioritaeren Red Flags aus den hinterlegten Quellen erkannt.</li>
            @endforelse
        </ul>
        <h3>Zu klären</h3>
        <ul>
            @foreach (($draft['gaps_requiring_clarification'] ?? []) as $gap)
                <li>{{ $gap }}</li>
            @endforeach
        </ul>
    </section>
</body>
</html>
