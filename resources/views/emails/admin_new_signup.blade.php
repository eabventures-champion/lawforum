<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>New User Signup Notification</title>
</head>
<body style="margin: 0; padding: 0; background-color: #0b0f19; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; color: #f3f4f6;">
    @php
        $accountType = $user->user_type ? ucfirst($user->user_type) : 'Standard User';
        if (strtolower((string) $user->user_type) === 'researcher') {
            $subType = $user->researcher_type === 'Other'
                ? ($user->researcher_type_other ?: 'Other')
                : $user->researcher_type;
            if (!empty($subType)) {
                $accountType .= ' (' . $subType . ')';
            }
        }
        $registeredAt = $user->created_at
            ? $user->created_at->format('M d, Y \a\t H:i:s T')
            : now()->format('M d, Y \a\t H:i:s T');
    @endphp
    <table border="0" cellpadding="0" cellspacing="0" width="100%" style="table-layout: fixed; background-color: #0b0f19; padding: 40px 16px;">
        <tr>
            <td align="center">
                <!-- Main Container -->
                <table border="0" cellpadding="0" cellspacing="0" width="100%" style="max-width: 560px; background-color: #111827; border: 1px solid rgba(255, 255, 255, 0.08); border-radius: 16px; overflow: hidden; box-shadow: 0 20px 40px rgba(0, 0, 0, 0.6);">

                    <!-- Header Bar -->
                    <tr>
                        <td style="background: linear-gradient(135deg, #059669 0%, #10b981 100%); padding: 24px 32px; text-align: center;">
                            <div style="font-size: 20px; font-weight: 800; letter-spacing: 0.5px; color: #ffffff; text-transform: uppercase;">
                                &#9878; Legals Forum
                            </div>
                            <div style="font-size: 12px; color: rgba(255, 255, 255, 0.9); letter-spacing: 1.5px; text-transform: uppercase; margin-top: 4px; font-weight: 600;">
                                New User Signup Alert
                            </div>
                        </td>
                    </tr>

                    <!-- Body Content -->
                    <tr>
                        <td style="padding: 34px 32px 28px 32px;">
                            <div style="text-align: center; margin-bottom: 14px;">
                                <span style="display: inline-block; padding: 4px 12px; border-radius: 999px; font-size: 11px; font-weight: 700; letter-spacing: 0.6px; text-transform: uppercase; background-color: rgba(16, 185, 129, 0.14); color: #34d399; border: 1px solid rgba(16, 185, 129, 0.3);">
                                    User Signup
                                </span>
                            </div>
                            <h2 style="margin: 0 0 10px 0; font-size: 20px; font-weight: 700; color: #ffffff; text-align: center;">
                                A New User Has Registered
                            </h2>
                            <p style="margin: 0 0 24px 0; font-size: 14px; line-height: 1.6; color: #9ca3af; text-align: center;">
                                <strong style="color: #f3f4f6;">{{ $fullName }}</strong> just created an account on {{ config('app.name', 'Legals Forum') }}. Here are the registration details:
                            </p>

                            <!-- Signup Details Card -->
                            <div style="background-color: rgba(255, 255, 255, 0.03); border: 1px solid rgba(255, 255, 255, 0.08); border-radius: 12px; padding: 18px 20px; margin-bottom: 26px;">
                                <div style="font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.6px; color: #9ca3af; margin-bottom: 12px;">
                                    Account Summary
                                </div>
                                <table border="0" cellpadding="0" cellspacing="0" width="100%" style="font-size: 13px; color: #e5e7eb;">
                                    <tr>
                                        <td style="padding: 6px 0; color: #64748b; width: 125px; vertical-align: top;">Full Name:</td>
                                        <td style="padding: 6px 0; font-weight: 600; color: #ffffff;">{{ $fullName }}</td>
                                    </tr>
                                    <tr>
                                        <td style="padding: 6px 0; color: #64748b; vertical-align: top;">Email:</td>
                                        <td style="padding: 6px 0; color: #60a5fa; word-break: break-all;">{{ $user->email }}</td>
                                    </tr>
                                    <tr>
                                        <td style="padding: 6px 0; color: #64748b; vertical-align: top;">Phone:</td>
                                        <td style="padding: 6px 0;">{{ $user->phone ?: 'N/A' }}</td>
                                    </tr>
                                    <tr>
                                        <td style="padding: 6px 0; color: #64748b; vertical-align: top;">Country:</td>
                                        <td style="padding: 6px 0;">{{ $user->country ?: 'N/A' }}</td>
                                    </tr>
                                    <tr>
                                        <td style="padding: 6px 0; color: #64748b; vertical-align: top;">Account Type:</td>
                                        <td style="padding: 6px 0; font-weight: 600; color: #34d399;">{{ $accountType }}</td>
                                    </tr>
                                    @if(strtolower((string) $user->user_type) === 'student')
                                        @if(!empty($user->institution))
                                        <tr>
                                            <td style="padding: 6px 0; color: #64748b; vertical-align: top;">Institution (School):</td>
                                            <td style="padding: 6px 0;">{{ $user->institution }}</td>
                                        </tr>
                                        @endif
                                        @if(!empty($user->id_card_no))
                                        <tr>
                                            <td style="padding: 6px 0; color: #64748b; vertical-align: top;">ID Card No.:</td>
                                            <td style="padding: 6px 0;">{{ $user->id_card_no }}</td>
                                        </tr>
                                        @endif
                                        @if(!empty($user->year_of_completion))
                                        <tr>
                                            <td style="padding: 6px 0; color: #64748b; vertical-align: top;">Year of Completion:</td>
                                            <td style="padding: 6px 0;">{{ $user->year_of_completion }}</td>
                                        </tr>
                                        @endif
                                    @endif
                                    <tr>
                                        <td style="padding: 6px 0; color: #64748b; vertical-align: top;">Account Status:</td>
                                        <td style="padding: 6px 0; font-weight: 600; color: {{ $user->hasVerifiedEmail() ? '#34d399' : '#fbbf24' }};">
                                            {{ $user->hasVerifiedEmail() ? 'Verified' : 'Pending Email Verification' }}
                                        </td>
                                    </tr>
                                    <tr>
                                        <td style="padding: 6px 0; color: #64748b; vertical-align: top;">Registered At:</td>
                                        <td style="padding: 6px 0;">{{ $registeredAt }}</td>
                                    </tr>
                                </table>
                            </div>

                            <!-- Action Buttons -->
                            <table border="0" cellpadding="0" cellspacing="0" width="100%">
                                <tr>
                                    <td align="center" style="padding-bottom: 14px;">
                                        <a href="{{ $notificationsUrl }}" style="display: inline-block; background: linear-gradient(135deg, #059669 0%, #10b981 100%); color: #ffffff; padding: 13px 28px; border-radius: 10px; text-decoration: none; font-weight: 700; font-size: 14px;">
                                            View in Notifications Center
                                        </a>
                                    </td>
                                </tr>
                                <tr>
                                    <td align="center">
                                        <a href="{{ $usersUrl }}" style="font-size: 12.5px; color: #60a5fa; text-decoration: underline;">
                                            Manage Users
                                        </a>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    <!-- Footer -->
                    <tr>
                        <td style="background-color: rgba(0, 0, 0, 0.3); padding: 18px 32px; text-align: center; font-size: 11px; color: #64748b; border-top: 1px solid rgba(255, 255, 255, 0.05);">
                            Legals Forum Administration Portal &bull; Ghana's Premier Legal Community
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
