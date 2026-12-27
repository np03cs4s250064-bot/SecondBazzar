<!DOCTYPE html>
<html>
<body style="margin:0;padding:32px 16px;background:#f1f5f9;font-family:Arial,Helvetica,sans-serif;color:#0f172a;">
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0">
        <tr><td align="center">
            <table role="presentation" width="480" cellpadding="0" cellspacing="0" style="max-width:480px;background:#ffffff;border-radius:12px;overflow:hidden;">
                <tr><td style="background:#4f46e5;padding:20px 32px;color:#ffffff;font-size:18px;font-weight:bold;">SecondBazzar</td></tr>
                <tr><td style="padding:32px;">
                    <p style="margin:0 0 12px;font-size:16px;">Hi {{ $name }},</p>
                    <p style="margin:0 0 24px;font-size:14px;color:#475569;">Use this code to reset your SecondBazzar password:</p>
                    <div style="margin:0 0 24px;padding:16px;background:#eef2ff;border-radius:8px;text-align:center;font-size:32px;font-weight:bold;letter-spacing:8px;color:#4f46e5;">{{ $code }}</div>
                    <p style="margin:0;font-size:13px;color:#64748b;">The code expires in 10 minutes. If you didn't ask for this, you can ignore this email and your password will stay the same.</p>
                </td></tr>
            </table>
        </td></tr>
    </table>
</body>
</html>
