<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $subject }}</title>
</head>
<body style="margin: 0; padding: 0; background-color: #f1f5f9; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; color: #0f172a;">
    @if(!empty($previewText))
        <div style="display: none; font-size: 1px; color: #f1f5f9; line-height: 1px; max-height: 0px; max-width: 0px; opacity: 0; overflow: hidden;">
            {{ $previewText }}
        </div>
    @endif

    <table border="0" cellpadding="0" cellspacing="0" width="100%" style="table-layout: fixed; background-color: #f1f5f9; padding: 32px 14px;">
        <tr>
            <td align="center">
                <table border="0" cellpadding="0" cellspacing="0" width="100%" style="max-width: 620px; background-color: #ffffff; border: 1px solid #e2e8f0; border-radius: 16px; overflow: hidden; box-shadow: 0 12px 32px rgba(15, 23, 42, 0.08);">

                    <!-- Branded Header -->
                    <tr>
                        <td style="background: linear-gradient(135deg, #161925 0%, #0f766e 100%); padding: 26px 32px; text-align: center;">
                            <table border="0" cellpadding="0" cellspacing="0" align="center" style="margin: 0 auto;">
                                <tr>
                                    <td align="center" valign="middle" style="padding-right: 11px;">
                                        <div style="background-color: #ffffff; border-radius: 9px; padding: 4px 5px; line-height: 0; display: inline-block;">
                                            <img src="{{ asset('images/gavel-logo.png') }}" alt="{{ $appName }} Logo" width="32" height="30" style="display: block; width: 32px; height: 30px; border: 0;">
                                        </div>
                                    </td>
                                    <td align="left" valign="middle" style="font-size: 22px; font-weight: 800; letter-spacing: 0.3px; color: #ffffff; line-height: 1.2;">
                                        {{ $appName }}
                                    </td>
                                </tr>
                            </table>
                            <div style="font-size: 11.5px; color: #ccfbf1; letter-spacing: 1.4px; text-transform: uppercase; margin-top: 8px; font-weight: 700;">
                                Ghana's Premier Legal Research Platform
                            </div>
                        </td>
                    </tr>

                    <!-- Optional Header Banner Image -->
                    @if(!empty($bannerUrl))
                        <tr>
                            <td style="padding: 0; background-color: #0f172a;">
                                <img src="{{ $bannerUrl }}" alt="{{ $subject }}" style="width: 100%; max-width: 620px; height: auto; display: block; border: 0;">
                            </td>
                        </tr>
                    @endif

                    <!-- Main Message Body -->
                    <tr>
                        <td style="padding: 32px 32px 26px 32px; font-size: 15px; line-height: 1.65; color: #334155;">
                            {!! $bodyHtml !!}
                        </td>
                    </tr>

                    <!-- Footer -->
                    <tr>
                        <td style="background-color: #f8fafc; padding: 20px 32px; text-align: center; font-size: 12px; color: #64748b; border-top: 1px solid #e2e8f0; line-height: 1.6;">
                            Sent to you by <strong style="color: #0f172a;">{{ $appName }}</strong>.<br>
                            Questions or support? Contact us at
                            <a href="mailto:{{ $fromAddress }}" style="color: #0f766e; text-decoration: none; font-weight: 600;">{{ $fromAddress }}</a>
                            &nbsp;&bull;&nbsp;
                            <a href="{{ $appUrl }}" style="color: #0f766e; text-decoration: none; font-weight: 600;">Visit Platform</a>
                            <div style="margin-top: 8px; color: #94a3b8; font-size: 11px;">
                                &copy; {{ date('Y') }} {{ $appName }}. All rights reserved.
                            </div>
                        </td>
                    </tr>

                </table>
            </td>
        </tr>
    </table>
</body>
</html>
