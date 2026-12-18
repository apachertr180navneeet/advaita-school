<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $formTitle }}</title>
</head>
<body style="margin:0;padding:0;background-color:#eef2f7;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,Helvetica,Arial,sans-serif;color:#1e293b;">
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="background-color:#eef2f7;padding:32px 14px;">
        <tr>
            <td align="center">
                <table role="presentation" width="620" cellspacing="0" cellpadding="0" style="max-width:620px;width:100%;background-color:#ffffff;border-radius:14px;overflow:hidden;border:1px solid #dbe4f0;box-shadow:0 8px 24px rgba(15,36,84,0.08);">
                    <!-- Top Accent Strip -->
                    <tr>
                        <td style="height:5px;background-color:#f59e0b;font-size:0;line-height:0;">&nbsp;</td>
                    </tr>

                    <!-- Header -->
                    <tr>
                        <td style="background-color:#0f2454;padding:26px 30px;color:#ffffff;">
                            <table role="presentation" width="100%" cellspacing="0" cellpadding="0">
                                <tr>
                                    <td>
                                        <span style="display:inline-block;padding:4px 10px;background-color:#1e3a8a;border:1px solid #3b82f6;border-radius:999px;font-size:11px;font-weight:700;letter-spacing:0.8px;text-transform:uppercase;color:#dbeafe;margin-bottom:10px;">
                                            {{ $formSource ?? $formTitle }}
                                        </span>
                                        <h1 style="margin:0;font-size:22px;line-height:1.3;font-weight:700;color:#ffffff;">
                                            {{ $formTitle }}
                                        </h1>
                                        <p style="margin:6px 0 0;font-size:13px;line-height:1.4;color:#cbd5e1;">
                                            {{ config('app.name') }}
                                        </p>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    <!-- Timestamp & Status Bar -->
                    <tr>
                        <td style="background-color:#f8fafc;padding:12px 30px;border-bottom:1px solid #e2e8f0;">
                            <table role="presentation" width="100%" cellspacing="0" cellpadding="0">
                                <tr>
                                    <td style="font-size:12px;color:#475569;">
                                        <strong style="color:#0f172a;">Form:</strong> {{ $formSource ?? $formTitle }}<br>
                                        <strong style="color:#0f172a;">Received:</strong> {{ $submittedAt }}
                                    </td>
                                    <td align="right">
                                        <span style="display:inline-block;padding:3px 10px;background-color:#dcfce7;color:#166534;border-radius:999px;font-size:11px;font-weight:700;">
                                            New Submission
                                        </span>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    <!-- Body Content -->
                    <tr>
                        <td style="padding:26px 30px 20px;">
                            <p style="margin:0 0 18px;font-size:14px;line-height:1.6;color:#475569;">
                                Hello Admissions Team, a new entry has been submitted on the website. Here are the complete details:
                            </p>

                            <!-- Details Card -->
                            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="border-collapse:separate;border-spacing:0;border:1px solid #e2e8f0;border-radius:10px;overflow:hidden;">
                                @php $rowIndex = 0; @endphp
                                @foreach ($fields as $label => $value)
                                    @if (filled($value))
                                        @php
                                            $bg = $rowIndex % 2 === 0 ? '#ffffff' : '#f8fafc';
                                            $rowIndex++;
                                        @endphp
                                        <tr>
                                            <td style="width:36%;padding:12px 16px;background-color:{{ $bg }};border-bottom:1px solid #e2e8f0;font-size:13px;font-weight:700;color:#334155;vertical-align:top;">
                                                {{ $label }}
                                            </td>
                                            <td style="padding:12px 16px;background-color:{{ $bg }};border-bottom:1px solid #e2e8f0;font-size:13.5px;color:#0f172a;vertical-align:top;line-height:1.55;">
                                                {!! nl2br(e((string) $value)) !!}
                                            </td>
                                        </tr>
                                    @endif
                                @endforeach
                            </table>

                            @if (!empty($replyToEmail) || !empty($attachmentCount))
                                <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="margin-top:18px;background-color:#eff6ff;border:1px solid #bfdbfe;border-radius:8px;">
                                    <tr>
                                        <td style="padding:12px 16px;font-size:12.5px;line-height:1.5;color:#1e40af;">
                                            @if (!empty($replyToEmail))
                                                <strong>Quick Reply:</strong> Click <em>Reply</em> in Gmail to respond directly to <strong>{{ $replyToEmail }}</strong>.
                                            @endif
                                            @if (!empty($replyToEmail) && !empty($attachmentCount))
                                                <br>
                                            @endif
                                            @if (!empty($attachmentCount))
                                                <strong>Attachments:</strong> {{ $attachmentCount }} {{ $attachmentCount === 1 ? 'file' : 'files' }} attached to this email.
                                            @endif
                                        </td>
                                    </tr>
                                </table>
                            @endif

                            <!-- Action Button -->
                            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="margin-top:22px;">
                                <tr>
                                    <td align="center">
                                        <a href="{{ url('/admin/login') }}" style="display:inline-block;padding:11px 24px;background-color:#0f2454;color:#ffffff;text-decoration:none;font-size:13px;font-weight:700;border-radius:8px;">
                                            View in Admin Portal &rarr;
                                        </a>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    <!-- Footer -->
                    <tr>
                        <td style="background-color:#f8fafc;padding:16px 30px;border-top:1px solid #e2e8f0;text-align:center;">
                            <p style="margin:0;font-size:12px;line-height:1.5;color:#64748b;">
                                Automated notification from <strong style="color:#334155;">{{ config('app.name') }}</strong>
                            </p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
