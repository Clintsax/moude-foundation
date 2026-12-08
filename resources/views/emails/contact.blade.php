<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
</head>
<body style="font-family: Arial, sans-serif; background: #f7f3ef; padding: 30px; margin: 0;">
    <div style="max-width: 560px; margin: 0 auto; background: #ffffff; border-radius: 12px; overflow: hidden; border: 1px solid #eee;">
        <div style="background: #D62828; color: #fff; padding: 20px 28px;">
            <h1 style="margin: 0; font-size: 20px;">New Contact Message</h1>
        </div>
        <div style="padding: 28px;">
            <table style="width: 100%; border-collapse: collapse; font-size: 15px; color: #333;">
                <tr><td style="padding: 8px 0; color: #888; width: 120px;">Name</td><td style="padding: 8px 0; font-weight: bold;">{{ $contactMessage->name }}</td></tr>
                <tr><td style="padding: 8px 0; color: #888;">Email</td><td style="padding: 8px 0;">{{ $contactMessage->email }}</td></tr>
                @if($contactMessage->subject)
                <tr><td style="padding: 8px 0; color: #888;">Subject</td><td style="padding: 8px 0;">{{ $contactMessage->subject }}</td></tr>
                @endif
            </table>
            <div style="margin-top: 18px; padding: 16px; background: #faf6f2; border-radius: 8px; font-size: 15px; line-height: 1.6; color: #333; white-space: pre-wrap;">{{ $contactMessage->message }}</div>
            <p style="margin-top: 24px; font-size: 13px; color: #999;">View and manage messages in the admin panel.</p>
        </div>
    </div>
</body>
</html>
