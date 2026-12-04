<!DOCTYPE html>
<html lang="bg">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title')</title>
</head>
<body style="margin:0;padding:0;background:#f7f3ee;font-family:Arial,'Helvetica Neue',Helvetica,sans-serif;color:#212121;">
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#f7f3ee;">
    <tr>
        <td align="center" style="padding:32px 16px;">
            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width:600px;background:#ffffff;border:1px solid #ede5da;border-radius:8px;overflow:hidden;">
                <tr>
                    <td align="center" style="background:#212121;padding:24px 32px;">
                        <a href="{{ config('decorron.public_url') }}" style="text-decoration:none;color:#f7f3ee;"><img src="{{ config('decorron.public_url') }}/images/email-logo.png" width="160" height="85" alt="Decorron" style="display:block;width:160px;height:auto;border:0;outline:none;font-family:Georgia,'Times New Roman',serif;font-size:28px;color:#f7f3ee;"></a>
                    </td>
                </tr>
                <tr>
                    <td style="padding:32px;font-size:16px;line-height:1.6;color:#212121;">
                        @yield('body')
                    </td>
                </tr>
                <tr>
                    <td style="padding:20px 32px;background:#ede5da;font-size:13px;line-height:1.5;color:#4a4643;">
                        {{ config('decorron.company.name') }} · Декорация за събития · {{ $settings->city ?? 'Велико Търново' }}<br>
                        <a href="mailto:{{ $settings->email }}" style="color:#4a4643;">{{ $settings->email }}</a>
                        @if ($settings->phone) · {{ $settings->phone }} @endif
                    </td>
                </tr>
            </table>
        </td>
    </tr>
</table>
</body>
</html>
