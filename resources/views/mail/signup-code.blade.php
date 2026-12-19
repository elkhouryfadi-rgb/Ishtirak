<!doctype html>
<html lang="en">
<body style="margin:0; padding:24px; background:#f2f3f6; font-family:Inter,system-ui,-apple-system,'Segoe UI',Roboto,sans-serif; color:#161b25;">
    <div style="max-width:440px; margin:0 auto; background:#FFFFFF; border:1px solid #d9dde4; border-radius:16px; overflow:hidden;">
        <div style="background:#161b25; padding:18px 28px;">
            <span style="font-family:'Space Grotesk',Inter,sans-serif; font-size:20px; font-weight:700; color:#e09200;">Ishtirak</span>
        </div>
        <div style="padding:28px;">
            <p style="margin:0 0 12px;">Hello {{ $name }},</p>
            <p style="margin:0 0 20px;">An account is being created for you. Give this code to the person creating it:</p>
            <p style="font-family:'Space Grotesk',Inter,sans-serif; font-size:32px; font-weight:700; letter-spacing:8px; text-align:center; margin:0 0 20px; padding:14px; background:#f2f3f6; border-radius:12px; border-bottom:4px solid #e09200;">{{ $code }}</p>
            <p style="margin:0; color:#5e6778; font-size:14px;">This code works for {{ $minutes }} minutes. If you did not expect this, you can ignore this email.</p>
        </div>
    </div>
</body>
</html>
