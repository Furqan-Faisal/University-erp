<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: sans-serif; color: #333; }
        .header { background: #1e40af; color: white; padding: 20px; text-align: center; }
        .content { padding: 20px; }
        .footer { padding: 15px; text-align: center; font-size: 12px; color: #888; }
    </style>
</head>
<body>
    <div class="header">
        <h2>University ERP</h2>
    </div>
    <div class="content">
        <p>{!! nl2br(e($emailBody)) !!}</p>
        <p style="margin-top: 20px; color: #666;">— {{ $senderName }}</p>
    </div>
    <div class="footer">
        This is an automated message from University ERP. Please do not reply directly to this email.
    </div>
</body>
</html>
