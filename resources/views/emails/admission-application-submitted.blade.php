<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: sans-serif; color: #2B2B2B; background: #FAF8F4; margin:0; padding:0; }
        .header { background: #0A1F44; color: #fff; padding: 28px; text-align: center; }
        .header h2 { margin:0; font-weight:600; }
        .content { padding: 28px; background: #fff; }
        .reference-box { background: #FAF8F4; border: 1px solid #E4D5B7; border-radius: 8px; padding: 20px; margin: 20px 0; text-align: center; }
        .reference-box .label { font-size: 12px; text-transform: uppercase; letter-spacing: 1px; color: #5C6470; margin-bottom: 6px; }
        .reference-box .value { font-size: 22px; font-weight: 700; color: #0A1F44; letter-spacing: 1px; }
        .footer { padding: 18px; text-align: center; font-size: 12px; color: #888; }
    </style>
</head>
<body>
    <div class="header"><h2>University ERP — Admissions</h2></div>
    <div class="content">
        <p>Dear {{ $application->fullName() }},</p>
        <p>Thank you for applying to <strong>{{ $application->program?->name }}</strong>. Your application has been received and will be reviewed by our admissions team.</p>

        <div class="reference-box">
            <div class="label">Your Application Reference Number</div>
            <div class="value">{{ $application->reference_number }}</div>
        </div>

        <p>Please keep this reference number safe. We'll email you whenever your application status changes.</p>
        <p>If you have any questions, feel free to reach out to our admissions office.</p>
    </div>
    <div class="footer">This is an automated message from University ERP. Please do not reply directly to this email.</div>
</body>
</html>
