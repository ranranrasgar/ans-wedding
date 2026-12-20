<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $alertTitle }}</title>
</head>
<body style="margin:0;padding:24px;background-color:#FFF8F8;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,Helvetica,Arial,sans-serif;color:#1F1B1C;">
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="max-width:560px;margin:0 auto;background-color:#FFFFFF;border:1px solid #EFE3E5;border-radius:16px;overflow:hidden;">
        <tr>
            <td style="background-color:#470519;padding:22px 28px;color:#FFFFFF;">
                <p style="margin:0;font-size:11px;letter-spacing:0.14em;text-transform:uppercase;color:#E9C99A;">{{ $siteName }}</p>
                <h1 style="margin:6px 0 0;font-size:20px;line-height:1.3;font-weight:700;color:#FFFFFF;">{{ $alertTitle }}</h1>
            </td>
        </tr>
        <tr>
            <td style="padding:26px 28px;font-size:14px;line-height:1.65;color:#2A1C1F;">
                <div style="white-space:pre-line;">{{ $alertMessage }}</div>

                @if(! empty($actionUrl))
                <div style="margin-top:24px;">
                    <a href="{{ $actionUrl }}"
                       style="display:inline-block;padding:12px 24px;background-color:#470519;color:#FFFFFF;text-decoration:none;border-radius:999px;font-size:13px;font-weight:600;">
                        {{ $actionLabel }} &rarr;
                    </a>
                </div>
                @endif
            </td>
        </tr>
        <tr>
            <td style="padding:16px 28px;background-color:#FBF6F6;border-top:1px solid #F0E6E7;font-size:12px;color:#7D6B6E;">
                Email ini dikirim secara otomatis oleh sistem {{ $siteName }}. Mohon tidak membalas langsung jika tidak diperlukan.
            </td>
        </tr>
    </table>
</body>
</html>
