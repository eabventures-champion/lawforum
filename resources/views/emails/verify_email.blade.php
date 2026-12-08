<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verify Your Email Address — {{ config('app.name', 'Legals Forum') }}</title>
</head>
<body style="margin: 0; padding: 0; background-color: #f1f5f9; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; color: #0f172a;">
    @php
        $firstName = trim((string) ($user->name ?? ''));
        $userEmail = (string) ($user->email ?? '');
        $expireMinutes = config('auth.verification.expire', 60);
        $appName = config('app.name', 'Legals Forum');
    @endphp
    <table border="0" cellpadding="0" cellspacing="0" width="100%" style="table-layout: fixed; background-color: #f1f5f9; padding: 36px 16px;">
        <tr>
            <td align="center">
                <!-- Main Container -->
                <table border="0" cellpadding="0" cellspacing="0" width="100%" style="max-width: 600px; background-color: #ffffff; border: 1px solid #e2e8f0; border-radius: 16px; overflow: hidden; box-shadow: 0 12px 32px rgba(15, 23, 42, 0.08);">

                    <!-- Header Bar -->
                    <tr>
                        <td style="background-color: #161925; background: linear-gradient(135deg, #161925 0%, #0f766e 100%); padding: 28px 32px; text-align: center;">
                            <div style="font-size: 22px; font-weight: 800; letter-spacing: 0.4px; color: #ffffff;">
                                &#9878; {{ $appName }}
                            </div>
                            <div style="font-size: 11.5px; color: #ccfbf1; letter-spacing: 1.4px; text-transform: uppercase; margin-top: 6px; font-weight: 700;">
                                Ghana's Premier Legal Research Platform
                            </div>
                        </td>
                    </tr>

                    <!-- Body Content -->
                    <tr>
                        <td style="padding: 32px 32px 26px 32px;">
                            <!-- Pill Badge -->
                            <div style="margin-bottom: 16px;">
                                <span style="display: inline-block; background-color: #f0fdfa; border: 1px solid #99f6e4; color: #0f766e; font-size: 11px; font-weight: 800; letter-spacing: 0.08em; text-transform: uppercase; padding: 5px 12px; border-radius: 999px;">
                                    Email Verification
                                </span>
                            </div>

                            <h1 style="margin: 0 0 12px 0; font-size: 22px; font-weight: 800; color: #0f172a; line-height: 1.3;">
                                {{ $firstName !== '' ? 'Verify your email address, ' . $firstName : 'Verify your email address' }}
                            </h1>

                            <p style="margin: 0 0 22px 0; font-size: 14.5px; line-height: 1.65; color: #475569;">
                                Please confirm that <strong style="color: #0f172a;">{{ $userEmail !== '' ? $userEmail : 'your email address' }}</strong> belongs to you to activate full access to {{ $appName }}, including bookmarks, personal annotations, document downloads, and workspace tools.
                            </p>

                            <!-- Primary CTA Button -->
                            <table border="0" cellpadding="0" cellspacing="0" width="100%" style="margin: 8px 0 26px 0;">
                                <tr>
                                    <td align="center">
                                        <a href="{{ $verificationUrl }}" style="display: inline-block; background-color: #0f766e; color: #ffffff; padding: 14px 34px; border-radius: 10px; text-decoration: none; font-weight: 700; font-size: 15px; letter-spacing: 0.01em;">
                                            Verify Email Address &rarr;
                                        </a>
                                    </td>
                                </tr>
                            </table>

                            <!-- Security Notice Card -->
                            <div style="background-color: #f8fafc; border: 1px solid #e2e8f0; border-left: 4px solid #0f766e; border-radius: 10px; padding: 14px 16px; margin-bottom: 22px;">
                                <div style="font-size: 11px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.06em; color: #0f766e; margin-bottom: 6px;">
                                    Security Notice
                                </div>
                                <p style="margin: 0; font-size: 13px; color: #475569; line-height: 1.55;">
                                    This verification link will expire in <strong style="color: #0f172a;">{{ $expireMinutes }} minutes</strong>. If you did not create a {{ $appName }} account, no further action is required and you can safely ignore this message.
                                </p>
                            </div>

                            <!-- Fallback URL Box -->
                            <div style="background-color: #f8fafc; border: 1px dashed #cbd5e1; border-radius: 10px; padding: 14px 16px;">
                                <div style="font-size: 12px; font-weight: 600; color: #64748b; margin-bottom: 6px; line-height: 1.5;">
                                    Having trouble clicking the button? Copy and paste the link below into your browser:
                                </div>
                                <a href="{{ $verificationUrl }}" style="font-size: 12px; color: #0f766e; word-break: break-all; line-height: 1.5; text-decoration: underline;">{{ $verificationUrl }}</a>
                            </div>
                        </td>
                    </tr>

                    <!-- Footer -->
                    <tr>
                        <td style="background-color: #f8fafc; padding: 20px 32px; text-align: center; font-size: 12px; color: #64748b; border-top: 1px solid #e2e8f0; line-height: 1.65;">
                            Regards, <strong style="color: #0f172a;">The {{ $appName }} Team</strong><br>
                            &copy; {{ date('Y') }} {{ $appName }} &bull; Ghana's Premier Legal Research Platform
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
