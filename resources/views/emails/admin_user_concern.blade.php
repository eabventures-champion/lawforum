<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Platform Concern Report — {{ config('app.name', 'Legals Forum') }}</title>
</head>
<body style="margin: 0; padding: 0; background-color: #f1f5f9; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; color: #0f172a;">
    @php
        $appName = config('app.name', 'Legals Forum');
        $priorityLower = strtolower((string) ($priority ?? 'normal'));
        if ($priorityLower === 'urgent') {
            $priorityBg = '#fef2f2';
            $priorityBorder = '#fecaca';
            $priorityColor = '#dc2626';
            $priorityLabel = 'Urgent';
        } elseif ($priorityLower === 'low') {
            $priorityBg = '#f1f5f9';
            $priorityBorder = '#cbd5e1';
            $priorityColor = '#475569';
            $priorityLabel = 'Low Priority';
        } else {
            $priorityBg = '#f0fdfa';
            $priorityBorder = '#99f6e4';
            $priorityColor = '#0f766e';
            $priorityLabel = 'Normal';
        }

        $accountType = !empty($user->user_type) ? ucfirst($user->user_type) : 'Member';
        $safePageUrl = '';
        if (!empty($pageUrl) && preg_match('/^https?:\/\//i', $pageUrl)) {
            $safePageUrl = $pageUrl;
        }
        $replySubject = rawurlencode('Re: ' . ($concernSubject ?? 'Platform Concern') . ' [' . ($reference ?? '') . ']');
    @endphp
    <table border="0" cellpadding="0" cellspacing="0" width="100%" style="table-layout: fixed; background-color: #f1f5f9; padding: 36px 16px;">
        <tr>
            <td align="center">
                <!-- Main Container -->
                <table border="0" cellpadding="0" cellspacing="0" width="100%" style="max-width: 600px; background-color: #ffffff; border: 1px solid #e2e8f0; border-radius: 16px; overflow: hidden; box-shadow: 0 12px 32px rgba(15, 23, 42, 0.08);">

                    <!-- Header Bar -->
                    <tr>
                        <td style="background-color: #161925; background: linear-gradient(135deg, #161925 0%, #0f766e 100%); padding: 26px 32px; text-align: center;">
                            <div style="font-size: 22px; font-weight: 800; letter-spacing: 0.4px; color: #ffffff;">
                                &#9878; {{ $appName }}
                            </div>
                            <div style="font-size: 11.5px; color: #ccfbf1; letter-spacing: 1.4px; text-transform: uppercase; margin-top: 6px; font-weight: 700;">
                                Platform Concern Report
                            </div>
                        </td>
                    </tr>

                    <!-- Body Content -->
                    <tr>
                        <td style="padding: 30px 32px 26px 32px;">
                            <!-- Badges Row -->
                            <div style="margin-bottom: 16px;">
                                <span style="display: inline-block; background-color: {{ $priorityBg }}; border: 1px solid {{ $priorityBorder }}; color: {{ $priorityColor }}; font-size: 11px; font-weight: 800; letter-spacing: 0.06em; text-transform: uppercase; padding: 4px 11px; border-radius: 999px; margin-right: 6px;">
                                    {{ $priorityLabel }}
                                </span>
                                <span style="display: inline-block; background-color: #eff6ff; border: 1px solid #bfdbfe; color: #1d4ed8; font-size: 11px; font-weight: 700; padding: 4px 11px; border-radius: 999px; margin-right: 6px;">
                                    {{ $category }}
                                </span>
                                <span style="display: inline-block; background-color: #f8fafc; border: 1px solid #e2e8f0; color: #475569; font-size: 11px; font-weight: 700; padding: 4px 10px; border-radius: 999px;">
                                    Ref: {{ $reference }}
                                </span>
                            </div>

                            <h1 style="margin: 0 0 14px 0; font-size: 21px; font-weight: 800; color: #0f172a; line-height: 1.3;">
                                {{ $concernSubject }}
                            </h1>

                            <!-- Concern Message Card -->
                            <div style="background-color: #f8fafc; border: 1px solid #e2e8f0; border-left: 4px solid #0f766e; border-radius: 10px; padding: 16px 18px; margin-bottom: 22px;">
                                <div style="font-size: 11px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.06em; color: #0f766e; margin-bottom: 8px;">
                                    Reported Concern
                                </div>
                                <div style="font-size: 14px; color: #1e293b; line-height: 1.65;">
                                    {!! nl2br(e($concernMessage)) !!}
                                </div>
                            </div>

                            <!-- Reporter Details Table -->
                            <div style="background-color: #ffffff; border: 1px solid #e2e8f0; border-radius: 12px; padding: 16px 18px; margin-bottom: 24px;">
                                <div style="font-size: 11px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.06em; color: #64748b; margin-bottom: 10px;">
                                    Reporter Details
                                </div>
                                <table border="0" cellpadding="0" cellspacing="0" width="100%" style="font-size: 13px; color: #334155;">
                                    <tr>
                                        <td style="padding: 6px 0; color: #64748b; width: 120px; vertical-align: top;">Full Name:</td>
                                        <td style="padding: 6px 0; font-weight: 700; color: #0f172a;">{{ $fullName }}</td>
                                    </tr>
                                    <tr>
                                        <td style="padding: 6px 0; color: #64748b; vertical-align: top;">Email:</td>
                                        <td style="padding: 6px 0;">
                                            <a href="mailto:{{ $user->email }}" style="color: #0f766e; font-weight: 600; text-decoration: underline; word-break: break-all;">{{ $user->email }}</a>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td style="padding: 6px 0; color: #64748b; vertical-align: top;">Account Type:</td>
                                        <td style="padding: 6px 0; font-weight: 600;">{{ $accountType }}</td>
                                    </tr>
                                    <tr>
                                        <td style="padding: 6px 0; color: #64748b; vertical-align: top;">Phone:</td>
                                        <td style="padding: 6px 0;">{{ !empty($user->phone) ? $user->phone : 'N/A' }}</td>
                                    </tr>
                                    <tr>
                                        <td style="padding: 6px 0; color: #64748b; vertical-align: top;">Page URL:</td>
                                        <td style="padding: 6px 0; word-break: break-all;">
                                            @if($safePageUrl !== '')
                                                <a href="{{ $safePageUrl }}" style="color: #0f766e; text-decoration: underline;">{{ $safePageUrl }}</a>
                                            @else
                                                {{ !empty($pageUrl) ? $pageUrl : 'Dashboard' }}
                                            @endif
                                        </td>
                                    </tr>
                                    <tr>
                                        <td style="padding: 6px 0; color: #64748b; vertical-align: top;">Submitted At:</td>
                                        <td style="padding: 6px 0;">{{ $submittedAt }}</td>
                                    </tr>
                                </table>
                            </div>

                            <!-- Action Buttons -->
                            <table border="0" cellpadding="0" cellspacing="0" width="100%">
                                <tr>
                                    <td align="center" style="padding-bottom: 12px;">
                                        <a href="mailto:{{ $user->email }}?subject={{ $replySubject }}" style="display: inline-block; background-color: #0f766e; color: #ffffff; padding: 12px 28px; border-radius: 10px; text-decoration: none; font-weight: 700; font-size: 14px;">
                                            Reply to User &rarr;
                                        </a>
                                    </td>
                                </tr>
                                <tr>
                                    <td align="center">
                                        <a href="{{ $notificationsUrl }}" style="font-size: 13px; color: #0f766e; font-weight: 600; text-decoration: underline;">
                                            Open Admin Notifications
                                        </a>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    <!-- Footer -->
                    <tr>
                        <td style="background-color: #f8fafc; padding: 18px 32px; text-align: center; font-size: 12px; color: #64748b; border-top: 1px solid #e2e8f0; line-height: 1.6;">
                            <strong style="color: #0f172a;">{{ $appName }}</strong> Administration Alerts &bull; Sent via Dashboard Concern Reporter
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
