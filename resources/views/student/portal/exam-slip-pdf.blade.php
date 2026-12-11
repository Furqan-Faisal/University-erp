<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        @page {
            margin: 28px 32px;
        }

        body {
            font-family: Helvetica, Arial, sans-serif;
            font-size: 12px;
            color: #2b2b2b;
        }

        .letterhead {
            border-bottom: 3px solid #1d4ed8;
            padding-bottom: 10px;
            margin-bottom: 14px;
        }

        .letterhead table {
            width: 100%;
            border-collapse: collapse;
        }

        .letterhead td {
            border: none;
            padding: 0;
            vertical-align: middle;
        }

        .uni-name {
            font-size: 19px;
            font-weight: bold;
            color: #1d4ed8;
            letter-spacing: 0.3px;
        }

        .uni-sub {
            font-size: 10px;
            color: #666;
            margin-top: 2px;
        }

        .doc-title {
            text-align: right;
            font-size: 14px;
            font-weight: bold;
            color: #333;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .doc-subtitle {
            text-align: right;
            font-size: 9px;
            color: #888;
        }

        /* ---- Student info block ---- */
        .info-box {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 14px;
        }

        .info-box td {
            border: 1px solid #d8dde5;
            padding: 0;
            vertical-align: top;
        }

        .info-table {
            width: 100%;
            border-collapse: collapse;
        }

        .info-table td {
            border: none;
            border-bottom: 1px solid #eef0f3;
            padding: 6px 10px;
        }

        .info-table tr:last-child td {
            border-bottom: none;
        }

        .info-label {
            width: 34%;
            color: #888;
            font-size: 9.5px;
            text-transform: uppercase;
            letter-spacing: 0.4px;
        }

        .info-value {
            font-weight: bold;
            font-size: 12px;
            color: #222;
        }

        .photo-cell {
            width: 110px;
            text-align: center;
            padding: 10px !important;
        }

        .photo-box {
            width: 88px;
            height: 104px;
            border: 1px solid #b7bec9;
            background-color: #f7f8fa;
            color: #a2a9b3;
            font-size: 8.5px;
            text-align: center;
            vertical-align: middle;
            display: table-cell;
            overflow: hidden;
        }

        .photo-box img {
            width: 88px;
            height: 104px;
            object-fit: cover;
        }

        .photo-box-wrap {
            display: table;
            width: 88px;
            height: 104px;
            margin: 0 auto;
        }

        .reg-chip {
            margin-top: 8px;
            background-color: #1d4ed8;
            color: #fff;
            font-size: 10px;
            font-weight: bold;
            padding: 4px 6px;
            letter-spacing: 0.5px;
        }

        /* ---- Instructions ---- */
        .instructions {
            background-color: #fbf7ec;
            border: 1px solid #ecdfba;
            padding: 8px 12px;
            margin-bottom: 16px;
            font-size: 10px;
            color: #5a4c22;
        }

        .instructions .title {
            font-weight: bold;
            font-size: 10.5px;
            margin-bottom: 4px;
            color: #3d3213;
        }

        .instructions ul {
            margin: 0;
            padding-left: 14px;
        }

        .instructions li {
            margin-bottom: 2px;
        }

        /* ---- Schedule table ---- */
        .section-title {
            font-size: 12px;
            font-weight: bold;
            color: #1d4ed8;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 6px;
            border-bottom: 1px solid #d8dde5;
            padding-bottom: 4px;
        }

        table.schedule {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        table.schedule th {
            background-color: #1d4ed8;
            color: #fff;
            font-size: 10px;
            text-transform: uppercase;
            letter-spacing: 0.3px;
            padding: 7px 8px;
            text-align: left;
            border: 1px solid #1d4ed8;
        }

        table.schedule td {
            padding: 7px 8px;
            border: 1px solid #e2e5ea;
            font-size: 11px;
        }

        table.schedule tr:nth-child(even) td {
            background-color: #f6f8fb;
        }

        .code-pill {
            display: inline-block;
            background-color: #eef1f6;
            color: #333;
            padding: 1px 6px;
            font-size: 10px;
            font-weight: bold;
        }

        /* ---- Signatures / footer ---- */
        .signature-row {
            width: 100%;
            border-collapse: collapse;
            margin-top: 40px;
        }

        .signature-row td {
            border: none;
            width: 50%;
            text-align: center;
            font-size: 10px;
            color: #444;
        }

        .signature-line {
            border-top: 1px solid #888;
            margin: 0 40px 4px 40px;
            padding-top: 4px;
        }

        .footnote {
            margin-top: 18px;
            padding-top: 8px;
            border-top: 1px solid #eee;
            font-size: 9px;
            color: #999;
            text-align: center;
        }

        .footnote strong {
            color: #c0392b;
        }
    </style>
</head>
<body>

    <div class="letterhead">
        <div class="table-responsive">
        <table>
            <tr>
                <td style="width: 65%;">
                    <div class="uni-name">University ERP</div>
                    <div class="uni-sub">Office of the Controller of Examinations</div>
                </td>
                <td style="width: 35%;">
                    <div class="doc-title">Examination Admit Card</div>
                    <div class="doc-subtitle">Valid for the current examination term only</div>
                </td>
            </tr>
        </table>
        </div>
    </div>

    <div class="table-responsive">
    <table class="info-box">
        <tr>
            <td style="width: 76%;">
                <div class="table-responsive">
                <table class="info-table">
                    <tr>
                        <td class="info-label">Student Name</td>
                        <td class="info-value">{{ $student->first_name }} {{ $student->last_name }}</td>
                    </tr>
                    <tr>
                        <td class="info-label">Registration No.</td>
                        <td class="info-value">{{ $student->student_reg_no }}</td>
                    </tr>
                    <tr>
                        <td class="info-label">Program</td>
                        <td class="info-value">{{ $student->program->name ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td class="info-label">Current Semester</td>
                        <td class="info-value">{{ $student->currentSemester->name ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td class="info-label">Guardian Name</td>
                        <td class="info-value">{{ $student->guardian_name ?? '-' }}</td>
                    </tr>
                </table>
                </div>
            </td>
            <td class="photo-cell">
                <div class="photo-box-wrap">
                    <div class="photo-box">
                        @if ($photoDataUri)
                            <img src="{{ $photoDataUri }}" alt="Student Photo">
                        @else
                            Affix<br>Photograph
                        @endif
                    </div>
                </div>
                <div class="reg-chip">{{ $student->student_reg_no }}</div>
            </td>
        </tr>
    </table>

    <div class="instructions">
        <div class="title">Instructions to Candidates</div>
        <ul>
            <li>This admit card must be presented at the examination hall along with a valid student/CNIC card.</li>
            <li>Candidates must report at least 15 minutes before the scheduled start time.</li>
            <li>Mobile phones, smart watches, and other electronic devices are strictly prohibited in the exam hall.</li>
            <li>Use of unfair means during the examination will result in disciplinary action as per university policy.</li>
            <li>No candidate will be allowed to enter the exam hall without this slip.</li>
        </ul>
    </div>

    <div class="section-title">Examination Schedule</div>

    <div class="table-responsive">
    <table class="schedule">
        <thead>
            <tr>
                <th>Code</th>
                <th>Subject</th>
                <th>Section</th>
                <th>Date</th>
                <th>Time</th>
                <th>Room</th>
                <th>Invigilator(s)</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($schedules as $off)
                <tr>
                    <td><span class="code-pill">{{ $off->subject->code }}</span></td>
                    <td>{{ $off->subject->name }}</td>
                    <td>{{ $off->section->name }}</td>
                    <td>{{ \Carbon\Carbon::parse($off->examSchedule->exam_date)->format('d M Y') }}</td>
                    <td>
                        {{ \Carbon\Carbon::parse($off->examSchedule->start_time)->format('h:i A') }}
                        &ndash;
                        {{ \Carbon\Carbon::parse($off->examSchedule->end_time)->format('h:i A') }}
                    </td>
                    <td>{{ $off->examSchedule->room ?? 'TBA' }}</td>
                    <td>
                        @forelse ($off->examSchedule->invigilators as $inv)
                            {{ $inv->first_name }} {{ $inv->last_name }}@if (!$loop->last), @endif
                        @empty
                            &ndash;
                        @endforelse
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" style="text-align: center; color: #999;">No exam schedule published yet.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
    </div>

    <div class="table-responsive">
    <table class="signature-row">
        <tr>
            <td>
                <div class="signature-line">Student Signature</div>
            </td>
            <td>
                <div class="signature-line">Controller of Examinations</div>
            </td>
        </tr>
    </table>
    </div>

    <div class="footnote">
        Generated on {{ now()->format('d M Y, h:i A') }} &middot; This is a computer-generated document and does not require a physical stamp.<br>
        <strong>No entry to the exam hall without a valid, original admit card.</strong>
    </div>

</body>
</html>
