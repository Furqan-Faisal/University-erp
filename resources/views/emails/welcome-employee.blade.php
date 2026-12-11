<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: sans-serif; color: #333; }
        .header { background: #1e40af; color: white; padding: 20px; text-align: center; }
        .content { padding: 20px; }
        .credentials { background: #f4f6f9; border: 1px solid #ddd; border-radius: 6px; padding: 15px; margin: 20px 0; }
        .credentials p { margin: 5px 0; }
        .footer { padding: 15px; text-align: center; font-size: 12px; color: #888; }
    </style>
</head>
<body>
    <div class="header">
        <h2>Welcome to University ERP</h2>
    </div>
    <div class="content">
        <p>Dear {{ $employeeName }},</p>
        <p>Your employee account has been created. You can use the following credentials to log in to the University ERP:</p>

        <div class="credentials">
            <p><strong>Employee Code:</strong> {{ $employeeCode }}</p>
            <p><strong>Login Email:</strong> {{ $loginEmail }}</p>
            <p><strong>Password:</strong> {{ $loginPassword }}</p>
            <p><strong>Assigned Role(s):</strong> {{ implode(', ', $roles) }}</p>
        </div>

        <p>For security, we recommend changing your password after your first login (use the "Forgot Password" option on the login page if needed).</p>
        <p>If you have any questions, please contact the Admin office.</p>
    </div>
    <div class="footer">
        This is an automated message from University ERP. Please do not reply directly to this email.
    </div>
</body>
</html>
