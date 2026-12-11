<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        @page {
            margin: 20px 28px;
        }

        body {
            font-family: Helvetica, Arial, sans-serif;
            font-size: 11px;
            color: #2b2b2b;
        }

        .copy {
            border: 1px solid #c7ccd4;
            padding: 12px 16px;
            margin-bottom: 10px;
            page-break-inside: avoid;
        }

        .copy-head {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 8px;
        }

        .copy-head td {
            border: none;
            padding: 0;
            vertical-align: middle;
        }

        .uni-name {
            font-size: 15px;
            font-weight: bold;
            color: #1d4ed8;
        }

        .uni-sub {
            font-size: 9px;
            color: #777;
        }

        .copy-label {
            text-align: right;
        }

        .copy-label span {
            display: inline-block;
            background-color: #1d4ed8;
            color: #fff;
            font-size: 9.5px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            padding: 3px 9px;
        }

        .doc-title {
            text-align: center;
            font-size: 12px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.6px;
            color: #333;
            border-top: 1px solid #e2e5ea;
            border-bottom: 1px solid #e2e5ea;
            padding: 4px 0;
            margin-bottom: 8px;
        }

        table.info-grid {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 8px;
        }

        table.info-grid td {
            border: 1px solid #e2e5ea;
            padding: 5px 8px;
            font-size: 10.5px;
        }

        table.info-grid .lbl {
            width: 20%;
            color: #888;
            font-size: 9px;
            text-transform: uppercase;
            background-color: #f7f8fa;
        }

        .val {
            font-weight: bold;
            color: #222;
        }

        table.fee-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 8px;
        }

        table.fee-table th {
            background-color: #1d4ed8;
            color: #fff;
            font-size: 9.5px;
            text-transform: uppercase;
            padding: 6px 8px;
            text-align: left;
            border: 1px solid #1d4ed8;
        }

        table.fee-table td {
            padding: 6px 8px;
            border: 1px solid #e2e5ea;
        }

        table.fee-table td.amount, table.fee-table th.amount {
            text-align: right;
        }

        table.fee-table tr.total td {
            font-weight: bold;
            background-color: #f6f8fb;
            border-top: 2px solid #1d4ed8;
        }

        .status-badge {
            display: inline-block;
            font-size: 9.5px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            padding: 2px 8px;
        }

        .status-paid { background-color: #dff3e6; color: #1e7d3c; }
        .status-unpaid { background-color: #fdecec; color: #b30000; }
        .status-overdue { background-color: #fddede; color: #c0392b; }

        .overdue-strip {
            background-color: #fdecec;
            border: 1px solid #f3b9b9;
            color: #a12626;
            font-size: 9.5px;
            padding: 5px 8px;
            margin-bottom: 8px;
        }

        .bottom-row {
            width: 100%;
            border-collapse: collapse;
            margin-top: 6px;
        }

        .bottom-row td {
            border: none;
            vertical-align: top;
            padding: 0;
            font-size: 9px;
        }

        .bank-box {
            width: 58%;
            border: 1px solid #e2e5ea;
            background-color: #f7f8fa;
            padding: 6px 8px;
            color: #555;
        }

        .bank-box .title {
            font-weight: bold;
            color: #333;
            font-size: 9.5px;
            margin-bottom: 2px;
        }

        .sign-box {
            width: 40%;
            text-align: center;
            padding-top: 22px;
        }

        .sign-line {
            border-top: 1px solid #888;
            margin: 0 10px;
            padding-top: 3px;
            color: #666;
        }

        .cut-line {
            text-align: center;
            font-size: 9px;
            color: #aaa;
            letter-spacing: 1px;
            margin: 4px 0 10px 0;
        }
    </style>
</head>
<body>

    @php
        $totalPaid = $feeChallan->payments->sum('amount_paid');
        $balance = $feeChallan->amount - $totalPaid;
        $copies = ['Bank Copy', 'University Copy', 'Student Copy'];
    @endphp

    @foreach ($copies as $i => $copyLabel)
        <div class="copy">
            <div class="table-responsive">
            <table class="copy-head">
                <tr>
                    <td style="width: 65%;">
                        <div class="uni-name">University ERP</div>
                        <div class="uni-sub">Directorate of Finance &amp; Accounts</div>
                    </td>
                    <td style="width: 35%;" class="copy-label">
                        <span>{{ $copyLabel }}</span>
                    </td>
                </tr>
            </table>
            </div>

            <div class="doc-title">Fee Challan / Bank Deposit Slip</div>

            @if ($feeChallan->status === 'overdue')
                <div class="overdue-strip">
                    This challan is past its due date. A late payment fine may apply — please contact the accounts office before depositing.
                </div>
            @endif

            <div class="table-responsive">
            <table class="info-grid">
                <tr>
                    <td class="lbl">Challan No.</td>
                    <td class="val">{{ str_pad($feeChallan->id, 6, '0', STR_PAD_LEFT) }}</td>
                    <td class="lbl">Issue Date</td>
                    <td class="val">{{ $feeChallan->created_at->format('d M Y') }}</td>
                </tr>
                <tr>
                    <td class="lbl">Student Name</td>
                    <td class="val">{{ $feeChallan->student->first_name }} {{ $feeChallan->student->last_name }}</td>
                    <td class="lbl">Registration No.</td>
                    <td class="val">{{ $feeChallan->student->student_reg_no }}</td>
                </tr>
                <tr>
                    <td class="lbl">Program</td>
                    <td class="val">{{ $feeChallan->student->program->name ?? '-' }}</td>
                    <td class="lbl">Due Date</td>
                    <td class="val">{{ $feeChallan->due_date ? \Carbon\Carbon::parse($feeChallan->due_date)->format('d M Y') : '-' }}</td>
                </tr>
            </table>
            </div>

            <div class="table-responsive">
            <table class="fee-table">
                <thead>
                    <tr>
                        <th>Description</th>
                        <th class="amount">Amount (PKR)</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>
                            {{ $feeChallan->feeStructure->title }}
                            @if ($feeChallan->feeStructure->semester)
                                <br><span style="color:#888; font-size: 9px;">{{ $feeChallan->feeStructure->semester->name }}</span>
                            @endif
                        </td>
                        <td class="amount">{{ number_format($feeChallan->amount, 2) }}</td>
                    </tr>
                    @if ($totalPaid > 0)
                        <tr>
                            <td>Amount Paid</td>
                            <td class="amount">- {{ number_format($totalPaid, 2) }}</td>
                        </tr>
                    @endif
                    <tr class="total">
                        <td>{{ $balance > 0 ? 'Payable Amount' : 'Balance' }}</td>
                        <td class="amount">{{ number_format($balance, 2) }}</td>
                    </tr>
                </tbody>
            </table>
            </div>

            <p style="margin: 0 0 8px 0;">
                Status:
                <span class="status-badge status-{{ $feeChallan->status }}">{{ $feeChallan->status }}</span>
            </p>

            <div class="table-responsive">
            <table class="bottom-row">
                <tr>
                    <td class="bank-box">
                        <div class="title">Deposit Instructions</div>
                        Payable at any designated branch in favor of <strong>University ERP</strong>.
                        Please mention the Challan No. and Registration No. on the deposit slip.
                        Keep the stamped receipt/copy as proof of payment.
                    </td>
                    <td style="width: 2%;"></td>
                    <td class="sign-box">
                        <div class="sign-line">Bank Official Stamp &amp; Signature</div>
                    </td>
                </tr>
            </table>
            </div>
        </div>

        @if (!$loop->last)
            <div class="cut-line">- - - - - - - - - - - - - - - - - - - - &nbsp; DETACH HERE &nbsp; - - - - - - - - - - - - - - - - - - - -</div>
        @endif
    @endforeach

    <p style="margin-top: 10px; font-size: 9px; color: #999; text-align: center;">
        Generated on {{ now()->format('d M Y, h:i A') }} &middot; This is a computer-generated document and does not require a physical stamp from the university.
    </p>

</body>
</html>
