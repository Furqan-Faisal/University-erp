<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: sans-serif; color: #2B2B2B; background: #FAF8F4; margin:0; padding:0; }
        .header { background: #0A1F44; color: #fff; padding: 28px; text-align: center; }
        .header h2 { margin:0; font-weight:600; }
        .content { padding: 28px; background: #fff; }
        .status-badge { display:inline-block; padding: 6px 16px; border-radius: 999px; font-weight:600; font-size: 13px; margin: 10px 0 20px; }
        .status-approved { background:#DFF3E6; color:#2F6B47; }
        .status-rejected { background:#FBE4E8; color:#B3475B; }
        .status-default { background:#EFE6D2; color:#8A6D2F; }
        .reason-box { background: #FAF8F4; border: 1px solid #E4D5B7; border-radius: 8px; padding: 16px; margin: 16px 0; }
        .footer { padding: 18px; text-align: center; font-size: 12px; color: #888; }
    </style>
</head>
<body>
    <div class="header"><h2>University ERP — Admissions</h2></div>
    <div class="content">
        <p>Dear {{ $application->fullName() }},</p>
        <p>There's an update on your application <strong>{{ $application->reference_number }}</strong> for <strong>{{ $application->program?->name }}</strong>.</p>

        <span class="status-badge {{ $application->status === 'approved' ? 'status-approved' : ($application->status === 'rejected' ? 'status-rejected' : 'status-default') }}">
            {{ ucfirst(str_replace('_', ' ', $application->status)) }}
        </span>

       @if($application->status === 'approved')
    <p>Congratulations! Your application has been approved. Please find your <strong>admission confirmation &amp; semester fee challan</strong> attached to this email — paying it confirms your seat and completes your enrollment.</p>
    
        @elseif($application->status === 'rejected')
            <p>We regret to inform you that your application was not successful at this time.</p>
            @if($application->rejection_reason)
                <div class="reason-box"><strong>Reason:</strong> {{ $application->rejection_reason }}</div>
            @endif
        @else
            <p>We'll continue to keep you updated as your application moves through the review process.</p>
        @endif
    </div>
    <div class="footer">This is an automated message from University ERP. Please do not reply directly to this email.</div>
</body>
</html>
