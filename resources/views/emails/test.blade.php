<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
</head>
<body style="font-family: Arial, sans-serif; background: #f7f3ef; padding: 30px; margin: 0;">
    <div style="max-width: 560px; margin: 0 auto; background: #ffffff; border-radius: 12px; overflow: hidden; border: 1px solid #eee;">
        <div style="background: #D62828; color: #fff; padding: 20px 28px;">
            <h1 style="margin: 0; font-size: 20px;">SMTP Configuration Test</h1>
        </div>
        <div style="padding: 28px; font-size: 15px; color: #333; line-height: 1.7;">
            <p>Congratulations — your SMTP settings are working correctly.</p>
            <p>This test email was sent from the {{ config('mail.from.name') }} admin panel at {{ now()->format('F j, Y g:i A') }}.</p>
            <p style="margin-top: 24px; font-size: 13px; color: #999;">Donation pledge and contact form notifications will now be delivered to your notification email address.</p>
        </div>
    </div>
</body>
</html>
