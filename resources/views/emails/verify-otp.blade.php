<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
</head>
<body style="margin:0;background:#fcf6f0;font-family:Arial,Helvetica,sans-serif;color:#2c241e;">
<div style="max-width:560px;margin:0 auto;padding:24px;">
    <div style="background:rgba(255,255,255,.75);border:1px solid #e7cfbe;border-radius:22px;padding:22px;">
        <div style="display:flex;align-items:center;gap:12px;">
            <img src="{{ asset('brand/yasmin-icon.png') }}" alt="Yasmin AI"
                 style="width:44px;height:44px;border-radius:16px;border:1px solid rgba(255,255,255,.7);">
            <div>
                <div style="font-weight:800;font-size:18px;line-height:1;">Yasmin AI</div>
                <div style="font-size:12px;color:#6a5649;margin-top:4px;">Email verification</div>
            </div>
        </div>

        <h1 style="margin:18px 0 6px;font-size:20px;">Hi {{ $name }},</h1>
        <p style="margin:0 0 14px;color:#5a4537;font-size:14px;line-height:1.5;">
            Use the code below to verify your email and continue setting up Yasmin.
        </p>

        <div style="background:#ffffff;border:1px solid #e7cfbe;border-radius:16px;padding:16px;text-align:center;">
            <div style="font-size:12px;color:#6a5649;margin-bottom:6px;">Your verification code</div>
            <div style="font-size:34px;letter-spacing:6px;font-weight:900;color:#2e221b;">{{ $code }}</div>
        </div>

        <p style="margin:14px 0 0;color:#6a5649;font-size:12px;line-height:1.5;">
            This code expires in {{ $minutesValid }} minutes.
            If you didn’t request this, you can ignore this email.
        </p>

        <div style="margin-top:18px;border-top:1px solid #e7cfbe;padding-top:12px;font-size:11px;color:#6a5649;">
            Sent by Yasmin AI · {{ config('app.url') }}
        </div>
    </div>
</div>
</body>
</html>