<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administrator Invitation | Legals Forum</title>
</head>
<body style="margin: 0; padding: 0; background-color: #f8fafc; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; color: #0f172a;">
    <table border="0" cellpadding="0" cellspacing="0" width="100%" style="background-color: #f8fafc; padding: 36px 16px;">
        <tr>
            <td align="center">
                <table border="0" cellpadding="0" cellspacing="0" width="100%" style="max-width: 580px; background-color: #ffffff; border: 1px solid #e2e8f0; border-radius: 16px; overflow: hidden; box-shadow: 0 12px 30px rgba(15, 23, 42, 0.06);">
                    <tr>
                        <td style="background: linear-gradient(135deg, #0f172a 0%, #0f766e 100%); padding: 28px 32px; text-align: center;">
                            @php
                                $resolvedLogo = (isset($message) && !empty($logoPath) && is_file($logoPath))
                                    ? $message->embed($logoPath)
                                    : ($logoSrc ?? '');
                            @endphp
                            @if(!empty($resolvedLogo))
                                <div style="display: inline-block; background: #ffffff; border-radius: 12px; padding: 8px; margin-bottom: 10px;">
                                    <img src="{{ $resolvedLogo }}" alt="Legals Forum" width="34" height="34" style="display: block; width: 34px; height: 34px;">
                                </div>
                            @endif
                            <div style="font-size: 20px; font-weight: 800; color: #ffffff; letter-spacing: -0.02em;">Legals Forum</div>
                            <div style="font-size: 11px; color: #ccfbf1; letter-spacing: 1.4px; text-transform: uppercase; margin-top: 4px; font-weight: 700;">
                                Administrator Portal Invitation
                            </div>
                        </td>
                    </tr>

                    <tr>
                        <td style="padding: 34px 32px 26px 32px;">
                            <h2 style="margin: 0 0 12px 0; font-size: 21px; font-weight: 800; color: #0f172a;">
                                You're Invited as an Administrator
                            </h2>
                            <p style="margin: 0 0 20px 0; font-size: 14.5px; line-height: 1.65; color: #475569;">
                                The Main Super Admin (<strong>{{ $inviterEmail ?? \App\User::SUPER_ADMIN_EMAIL }}</strong>) has invited you to join the <strong>Legals Forum Administration Portal</strong>. Use the button below to confirm or customize your email address, complete your profile details, and set your password.
                            </p>

                            <div style="background-color: #f0fdfa; border: 1px solid #ccfbf1; border-radius: 12px; padding: 16px 18px; margin-bottom: 20px;">
                                <div style="font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.6px; color: #0f766e; margin-bottom: 6px;">
                                    Assigned Role &amp; Privileges
                                </div>
                                <div style="font-size: 15px; font-weight: 700; color: #0f172a; margin-bottom: 8px;">
                                    {{ $roleLabel }}
                                </div>
                                @if(!empty($privilegeLabels))
                                    <ul style="margin: 0; padding-left: 18px; font-size: 13px; color: #334155; line-height: 1.6;">
                                        @foreach($privilegeLabels as $label)
                                            <li>{{ $label }}</li>
                                        @endforeach
                                    </ul>
                                @else
                                    <div style="font-size: 13px; color: #64748b;">Access permissions configured by the Super Admin.</div>
                                @endif
                            </div>

                            @if(!empty($note))
                                <div style="background-color: #f8fafc; border-left: 4px solid #0f766e; border-radius: 8px; padding: 12px 16px; margin-bottom: 22px; font-size: 13.5px; color: #334155; line-height: 1.55;">
                                    <strong style="display: block; font-size: 11px; text-transform: uppercase; color: #64748b; margin-bottom: 4px;">Message from Super Admin</strong>
                                    {{ $note }}
                                </div>
                            @endif

                            <table border="0" cellpadding="0" cellspacing="0" width="100%" style="margin: 26px 0;">
                                <tr>
                                    <td align="center">
                                        <a href="{{ $setupUrl }}" style="display: inline-block; background-color: #0f766e; color: #ffffff; text-decoration: none; font-size: 15px; font-weight: 700; padding: 14px 30px; border-radius: 10px;">
                                            Set Up Your Admin Account &rarr;
                                        </a>
                                    </td>
                                </tr>
                            </table>

                            <p style="margin: 0 0 12px 0; font-size: 12.5px; color: #64748b; line-height: 1.55;">
                                This invitation link expires in <strong>7 days</strong> and can only be used once. If the button above doesn't work, copy and paste this link into your browser:
                            </p>
                            <div style="background-color: #f1f5f9; border-radius: 8px; padding: 10px 12px; font-size: 12px; color: #0f766e; word-break: break-all;">
                                <a href="{{ $setupUrl }}" style="color: #0f766e; text-decoration: underline;">{{ $setupUrl }}</a>
                            </div>
                        </td>
                    </tr>

                    <tr>
                        <td style="background-color: #f8fafc; border-top: 1px solid #e2e8f0; padding: 16px 32px; text-align: center; font-size: 12px; color: #64748b;">
                            Legals Forum Administration Portal &bull; Questions? Contact {{ \App\User::SUPER_ADMIN_EMAIL }}
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
