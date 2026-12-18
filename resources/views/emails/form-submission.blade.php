<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $formTitle }}</title>
</head>
<body style="margin:0;padding:0;background-color:#f4f6f9;font-family:Arial,Helvetica,sans-serif;color:#1e293b;">
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="background-color:#f4f6f9;padding:24px 12px;">
        <tr>
            <td align="center">
                <table role="presentation" width="600" cellspacing="0" cellpadding="0" style="max-width:600px;width:100%;background-color:#ffffff;border-radius:8px;overflow:hidden;border:1px solid #e2e8f0;">
                    <tr>
                        <td style="background-color:#1e3a8a;padding:20px 24px;color:#ffffff;">
                            <div style="font-size:12px;text-transform:uppercase;letter-spacing:1px;opacity:0.85;margin-bottom:4px;">
                                {{ config('app.name') }}
                            </div>
                            <h1 style="margin:0;font-size:20px;line-height:1.3;font-weight:700;color:#ffffff;">
                                {{ $formTitle }}
                            </h1>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:24px;">
                            <p style="margin:0 0 16px;font-size:14px;line-height:1.5;color:#475569;">
                                A new submission was received from the website on <strong>{{ $submittedAt }}</strong>.
                            </p>
                            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="border-collapse:collapse;border:1px solid #e2e8f0;">
                                @foreach ($fields as $label => $value)
                                    @if (filled($value))
                                        <tr>
                                            <td style="width:36%;padding:10px 12px;background-color:#f8fafc;border-bottom:1px solid #e2e8f0;font-size:13px;font-weight:700;color:#334155;vertical-align:top;">
                                                {{ $label }}
                                            </td>
                                            <td style="padding:10px 12px;border-bottom:1px solid #e2e8f0;font-size:13px;color:#0f172a;vertical-align:top;line-height:1.5;">
                                                {!! nl2br(e((string) $value)) !!}
                                            </td>
                                        </tr>
                                    @endif
                                @endforeach
                            </table>
                        </td>
                    </tr>
                    <tr>
                        <td style="background-color:#f8fafc;padding:14px 24px;border-top:1px solid #e2e8f0;font-size:12px;color:#64748b;">
                            This email was automatically sent from {{ config('app.name') }} website forms.
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
