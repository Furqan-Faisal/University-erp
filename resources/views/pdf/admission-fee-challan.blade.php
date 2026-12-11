<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <style>
        body {
            font-family: sans-serif;
            color: #2B2B2B;
            font-size: 13px;
        }

        .header {
            background: #0A1F44;
            color: #fff;
            padding: 20px;
            text-align: center;
        }

        .header h2 {
            margin: 0;
        }

        .header p {
            margin: 4px 0 0;
            color: #E4D5B7;
            font-size: 12px;
        }

        .box {
            border: 1px solid #C9A55C;
            border-radius: 6px;
            padding: 16px;
            margin-top: 20px;
        }

        table.details {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        table.details td {
            padding: 8px;
            border-bottom: 1px solid #eee;
        }

        table.details td:first-child {
            color: #5C6470;
            width: 45%;
        }

        .amount-box {
            text-align: center;
            background: #FAF8F4;
            border: 1px solid #E4D5B7;
            border-radius: 6px;
            padding: 16px;
            margin-top: 20px;
        }

        .amount-box .label {
            font-size: 11px;
            text-transform: uppercase;
            color: #5C6470;
            letter-spacing: 1px;
        }

        .amount-box .value {
            font-size: 26px;
            font-weight: bold;
            color: #0A1F44;
        }

        .note {
            margin-top: 20px;
            font-size: 11px;
            color: #5C6470;
        }
    </style>
</head>

<body>
    <div class="header">
        <h2>University ERP</h2>
        <p>{{ $challan->type === 'confirmation' ? 'Admission Confirmation & Semester Fee Challan' : 'Application Processing Fee Challan' }}
        </p>
    </div>

    <div class="box">
        <table class="details">
            <tr>
                <td>Challan No.</td>
                <td>{{ $challan->challan_no }}</td>
            </tr>
            <tr>
                <td>Application Reference</td>
                <td>{{ $application->reference_number }}</td>
            </tr>
            <tr>
                <td>Applicant Name</td>
                <td>{{ $application->fullName() }}</td>
            </tr>
            <tr>
                <td>Program</td>
                <td>{{ $application->program?->name }}</td>
            </tr>
            @if ($challan->type === 'confirmation')
                <tr>
                    <td>Semester</td>
                    <td>{{ $challan->semester?->name }}</td>
                </tr>
            @endif
            <tr>
                <td>Issue Date</td>
                <td>{{ $challan->created_at->format('d M Y') }}</td>
            </tr>
            <tr>
                <td>Due Date</td>
                <td>{{ $challan->due_date?->format('d M Y') }}</td>
            </tr>
            <tr>
                <td>Status</td>
                <td>{{ ucfirst($challan->status) }}</td>
            </tr>
        </table>
    </div>

    @if ($challan->type === 'confirmation')
        <div class="box">
            <table class="details">
                <tr>
                    <td>Admission Confirmation Fee</td>
                    <td>Rs. {{ number_format($challan->admission_fee_amount, 2) }}</td>
                </tr>
                <tr>
                    <td>Semester Fee</td>
                    <td>Rs. {{ number_format($challan->semester_fee_amount, 2) }}</td>
                </tr>
            </table>
        </div>
    @endif

    <div class="amount-box">
        <div class="label">Total Amount Payable</div>
        <div class="value">Rs. {{ number_format($challan->amount, 2) }}</div>
    </div>

    <p class="note">
        Please pay this amount at any designated bank branch before the due date using the challan number above,
        or through the university's online payment portal.
        @if ($challan->type === 'confirmation')
            Paying this challan confirms your seat and completes your enrollment as a student.
        @else
            This challan confirms your application is in the review queue.
        @endif
    </p>
</body>

</html>
