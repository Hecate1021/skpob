<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Attendance Report - {{ $project->title }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">
    <style>
        * { box-sizing: border-box; }
        body {
            font-family: 'Poppins', Arial, sans-serif;
            color: #111827;
            margin: 0;
            padding: 24px;
            background: #f3f4f6;
            font-size: 13px;
        }
        .sheet {
            max-width: 900px;
            margin: 0 auto;
            background: #fff;
            padding: 32px;
            border-radius: 12px;
            box-shadow: 0 2px 12px rgba(0, 0, 0, .08);
        }
        .toolbar {
            max-width: 900px;
            margin: 0 auto 16px;
            display: flex;
            gap: 10px;
            justify-content: flex-end;
        }
        .btn {
            display: inline-block;
            padding: 10px 18px;
            border-radius: 8px;
            font-weight: 700;
            font-size: 13px;
            text-decoration: none;
            border: 1px solid #d1d5db;
            background: #fff;
            color: #374151;
            cursor: pointer;
        }
        .btn-primary { background: #166534; border-color: #166534; color: #fff; }
        .head { display: flex; justify-content: space-between; align-items: flex-start; gap: 16px; border-bottom: 2px solid #166534; padding-bottom: 16px; }
        .brand { display: flex; align-items: center; gap: 12px; }
        .badge {
            width: 44px; height: 44px; border-radius: 50%;
            background: #166534; color: #fde047;
            display: flex; align-items: center; justify-content: center;
            font-weight: 800; font-size: 16px;
        }
        .brand h1 { font-size: 16px; margin: 0; }
        .brand p { margin: 2px 0 0; font-size: 11px; color: #6b7280; text-transform: uppercase; letter-spacing: .08em; }
        .doc-title { text-align: right; }
        .doc-title h2 { margin: 0; font-size: 18px; text-transform: uppercase; letter-spacing: .04em; }
        .doc-title p { margin: 4px 0 0; font-size: 11px; color: #6b7280; }
        .event { margin: 20px 0; }
        .event h3 { margin: 0 0 4px; font-size: 20px; }
        .event p { margin: 0; color: #4b5563; font-size: 12px; }
        .stats { display: grid; grid-template-columns: repeat(3, 1fr); gap: 12px; margin: 20px 0; }
        .stat { border: 1px solid #e5e7eb; border-radius: 10px; padding: 12px 14px; background: #f9fafb; }
        .stat span { display: block; font-size: 10px; text-transform: uppercase; letter-spacing: .08em; color: #6b7280; font-weight: 700; }
        .stat strong { display: block; font-size: 24px; margin-top: 2px; }
        .stat.ok { background: #ecfdf5; border-color: #a7f3d0; }
        .stat.ok strong { color: #047857; }
        .stat.miss { background: #fffbeb; border-color: #fde68a; }
        .stat.miss strong { color: #b45309; }
        table { width: 100%; border-collapse: collapse; margin-top: 8px; table-layout: fixed; }
        th, td { text-align: left; padding: 8px 10px; border-bottom: 1px solid #e5e7eb; font-size: 12px; vertical-align: middle; overflow: hidden; }
        th { background: #f3f4f6; font-size: 10px; text-transform: uppercase; letter-spacing: .06em; color: #4b5563; }
        tbody tr { height: 58px; }
        tbody td { height: 58px; max-height: 58px; line-height: 1.35; white-space: nowrap; text-overflow: ellipsis; }
        tbody td.sig-cell { padding-top: 6px; padding-bottom: 6px; }
        .sig-box { width: 100%; height: 40px; overflow: hidden; display: flex; align-items: center; justify-content: flex-start; }
        .sig-box img { display: block; max-height: 40px; max-width: 100%; width: auto; height: auto; object-fit: contain; object-position: left center; }
        td.mono { font-family: monospace; font-size: 11px; }
        .tag { display: inline-block; padding: 2px 8px; border-radius: 999px; font-size: 10px; font-weight: 700; text-transform: uppercase; }
        .tag-yes { background: #d1fae5; color: #047857; }
        .tag-no { background: #fef3c7; color: #b45309; }
        .empty { text-align: center; padding: 28px; color: #6b7280; }
        .sign { display: grid; grid-template-columns: 1fr 1fr; gap: 48px; margin-top: 56px; font-size: 11px; color: #4b5563; }
        .sign div { border-top: 1px solid #111827; padding-top: 6px; text-align: center; }
        .foot { margin-top: 24px; font-size: 10px; color: #9ca3af; text-align: center; }
        @media print {
            body { background: #fff; padding: 0; font-size: 11px; }
            .sheet { box-shadow: none; padding: 0; max-width: none; }
            .toolbar { display: none; }
            tr { page-break-inside: avoid; }
            thead { display: table-header-group; }
        }
    </style>
</head>

<body>
    <div class="toolbar">
        <a href="{{ route('admin.events.registrations', $project) }}" class="btn">Back to Attendance</a>
        <button type="button" class="btn btn-primary" onclick="window.print()">Print Report</button>
    </div>

    <div class="sheet">
        <div class="head">
            <div class="brand">
                <div class="badge">SK</div>
                <div>
                    <h1>Sangguniang Kabataan</h1>
                    <p>Barangay Poblacion Attendance Report</p>
                </div>
            </div>
            <div class="doc-title">
                <h2>Attendance Report</h2>
                <p>Generated: {{ now()->format('F d, Y h:i A') }}</p>
            </div>
        </div>

        <div class="event">
            <h3>{{ $project->title }}</h3>
            <p>Event date: {{ $project->event_date?->format('F d, Y') }} &nbsp;|&nbsp; Status: {{ ucfirst($project->status) }}</p>
        </div>

        <div class="stats">
            <div class="stat">
                <span>Registered</span>
                <strong>{{ $total }}</strong>
            </div>
            <div class="stat ok">
                <span>Attended</span>
                <strong>{{ $attended }}</strong>
            </div>
            <div class="stat miss">
                <span>Did not attend</span>
                <strong>{{ $total - $attended }}</strong>
            </div>
        </div>

        <table>
            <thead>
                <tr>
                    <th style="width: 36px;">#</th>
                    <th style="width: 24%;">Name</th>
                    <th style="width: 15%;">Contact Number</th>
                    <th style="width: 18%;">SK ID Number</th>
                    <th style="width: 12%;">Attendance</th>
                    <th style="width: 11%;">Time In</th>
                    <th style="width: 18%;">Signature</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($registrations as $i => $registration)
                    <tr>
                        <td>{{ $i + 1 }}</td>
                        <td>{{ $registration->user->name }}</td>
                        <td>{{ $registration->user->contact_number ?? '—' }}</td>
                        <td class="mono">{{ $registration->user->latestSkIdRequest?->idNumber() ?? 'No SK ID' }}</td>
                        <td>
                            @if ($registration->isAttended())
                                <span class="tag tag-yes">Attended</span>
                            @else
                                <span class="tag tag-no">Absent</span>
                            @endif
                        </td>
                        <td>{{ $registration->attended_at?->format('h:i A') ?? '—' }}</td>
                        <td class="sig-cell">
                            @if ($registration->user->latestSkIdRequest?->signature_path)
                                <div class="sig-box">
                                    <img src="{{ asset($registration->user->latestSkIdRequest->signature_path) }}" alt="Signature">
                                </div>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="empty">No youths registered for this event.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="sign">
            <div>Prepared by (SK Secretary / Staff)</div>
            <div>{{ $project->isCompleted() ? 'Approved by (SK Chairperson)' : 'Checked by (SK Chairperson)' }}</div>
        </div>

        <p class="foot">SK Poblacion Event Attendance Report &middot; {{ $project->title }}</p>
    </div>
</body>

</html>
