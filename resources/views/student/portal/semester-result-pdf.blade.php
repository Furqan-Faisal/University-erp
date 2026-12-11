<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: sans-serif; font-size: 13px; color: #333; }
        .header { text-align: center; margin-bottom: 20px; border-bottom: 2px solid #333; padding-bottom: 10px; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        td, th { border: 1px solid #ccc; padding: 8px; text-align: left; }
    </style>
</head>
<body>
    <div class="header">
        <h2>University ERP — Semester Result Card</h2>
        <p>{{ $student->first_name }} {{ $student->last_name }} — {{ $student->student_reg_no }}</p>
        <p>{{ $semester->name }} ({{ $semester->academicSession->name }})</p>
    </div>

    <div class="table-responsive">
    <table>
        <thead><tr><th>#</th><th>Subject</th><th>Percentage</th><th>Grade</th></tr></thead>
        <tbody>
            @foreach ($enrollments as $en)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $en->subjectOffering->subject->name }}</td>
                    <td>{{ $en->courseResult->final_percentage }}%</td>
                    <td>{{ $en->courseResult->grade->letter ?? '-' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
    </div>

    <p style="margin-top: 20px;">
        <strong>SGPA:</strong> {{ $summary->sgpa ?? '-' }} &nbsp;&nbsp;
        <strong>CGPA:</strong> {{ $summary->cgpa ?? '-' }}
    </p>

    <p style="margin-top: 30px; font-size: 11px; color: #777;">
        Generated on {{ now()->format('d M Y, h:i A') }}. This is a computer-generated document.
    </p>
</body>
</html>
