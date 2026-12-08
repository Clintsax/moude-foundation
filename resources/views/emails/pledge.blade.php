<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
</head>
<body style="font-family: Arial, sans-serif; background: #f7f3ef; padding: 30px; margin: 0;">
    <div style="max-width: 560px; margin: 0 auto; background: #ffffff; border-radius: 12px; overflow: hidden; border: 1px solid #eee;">
        <div style="background: #D62828; color: #fff; padding: 20px 28px;">
            <h1 style="margin: 0; font-size: 20px;">New Donation Pledge</h1>
        </div>
        <div style="padding: 28px;">
            <table style="width: 100%; border-collapse: collapse; font-size: 15px; color: #333;">
                <tr><td style="padding: 8px 0; color: #888; width: 120px;">Name</td><td style="padding: 8px 0; font-weight: bold;">{{ $pledge->name }}</td></tr>
                <tr><td style="padding: 8px 0; color: #888;">Email</td><td style="padding: 8px 0;">{{ $pledge->email }}</td></tr>
                @if($pledge->phone)
                <tr><td style="padding: 8px 0; color: #888;">Phone</td><td style="padding: 8px 0;">{{ $pledge->phone }}</td></tr>
                @endif
                @if($pledge->amount)
                <tr><td style="padding: 8px 0; color: #888;">Amount</td><td style="padding: 8px 0; font-weight: bold; color: #D62828;">{{ number_format((float) $pledge->amount) }}</td></tr>
                @endif
                @if($pledge->message)
                <tr><td style="padding: 8px 0; color: #888; vertical-align: top;">Message</td><td style="padding: 8px 0;">{{ $pledge->message }}</td></tr>
                @endif
            </table>
            <p style="margin-top: 24px; font-size: 13px; color: #999;">View and manage pledges in the admin panel.</p>
        </div>
    </div>
</body>
</html>
