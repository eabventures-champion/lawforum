<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome to {{ config('app.name', 'Legals Forum') }}</title>
</head>
<body style="margin: 0; padding: 0; background-color: #f1f5f9; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; color: #0f172a;">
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
    @endphp
    <table border="0" cellpadding="0" cellspacing="0" width="100%" style="table-layout: fixed; background-color: #f1f5f9; padding: 36px 16px;">
        <tr>
            <td align="center">
                <!-- Main Container -->
                <table border="0" cellpadding="0" cellspacing="0" width="100%" style="max-width: 600px; background-color: #ffffff; border: 1px solid #e2e8f0; border-radius: 16px; overflow: hidden; box-shadow: 0 12px 32px rgba(15, 23, 42, 0.08);">

                    <!-- Header Bar -->
                    <tr>
                        <td style="background: linear-gradient(135deg, #161925 0%, #0f766e 100%); padding: 28px 32px; text-align: center;">
                            <div style="font-size: 22px; font-weight: 800; letter-spacing: 0.4px; color: #ffffff;">
                                &#9878; {{ config('app.name', 'Legals Forum') }}
                            </div>
                            <div style="font-size: 12px; color: #ccfbf1; letter-spacing: 1.4px; text-transform: uppercase; margin-top: 6px; font-weight: 700;">
                                Ghana's Premier Legal Research Platform
                            </div>
                        </td>
                    </tr>

                    <!-- Greeting & Welcome Message -->
                    <tr>
                        <td style="padding: 32px 32px 24px 32px;">
                            <h1 style="margin: 0 0 12px 0; font-size: 22px; font-weight: 800; color: #0f172a; line-height: 1.3;">
                                Welcome to {{ config('app.name', 'Legals Forum') }}, {{ $firstName }}!
                            </h1>
                            <p style="margin: 0 0 16px 0; font-size: 14.5px; line-height: 1.65; color: #475569;">
                                Thank you for creating an account with us. You now have access to Ghana's comprehensive cloud-based legal research platform built for lawyers, researchers, law students, and legal professionals.
                            </p>

                            <!-- Account Summary Box -->
                            <div style="background-color: #f8fafc; border: 1px solid #e2e8f0; border-left: 4px solid #0f766e; border-radius: 10px; padding: 16px 18px; margin: 20px 0 24px 0;">
                                <div style="font-size: 11px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.06em; color: #0f766e; margin-bottom: 10px;">
                                    Your Account Details
                                </div>
                                <table border="0" cellpadding="0" cellspacing="0" width="100%" style="font-size: 13px; color: #334155;">
                                    <tr>
                                        <td style="padding: 4px 0; color: #64748b; width: 115px;">Full Name:</td>
                                        <td style="padding: 4px 0; font-weight: 600; color: #0f172a;">{{ $fullName }}</td>
                                    </tr>
                                    <tr>
                                        <td style="padding: 4px 0; color: #64748b;">Email:</td>
                                        <td style="padding: 4px 0; font-weight: 600; color: #0f766e; word-break: break-all;">{{ $user->email }}</td>
                                    </tr>
                                    <tr>
                                        <td style="padding: 4px 0; color: #64748b;">Account Type:</td>
                                        <td style="padding: 4px 0; font-weight: 600; color: #0f172a;">{{ $accountType }}</td>
                                    </tr>
                                    <tr>
                                        <td style="padding: 4px 0; color: #64748b;">Country:</td>
                                        <td style="padding: 4px 0;">{{ $user->country ?: 'Ghana' }}</td>
                                    </tr>
                                </table>
                            </div>

                            <!-- Platform Overview -->
                            <div style="font-size: 14px; font-weight: 800; color: #0f172a; margin: 0 0 12px 0;">
                                What You Can Explore on {{ config('app.name', 'Legals Forum') }}
                            </div>

                            <table border="0" cellpadding="0" cellspacing="0" width="100%" style="margin-bottom: 22px;">
                                <tr>
                                    <td style="padding: 10px 12px; background-color: #f8fafc; border: 1px solid #e2e8f0; border-radius: 10px;">
                                        <div style="font-size: 13.5px; font-weight: 700; color: #0f766e; margin-bottom: 3px;">1. Constitutions</div>
                                        <div style="font-size: 13px; color: #475569; line-height: 1.5;">Read the 1992 Constitution of Ghana alongside constitutions from over 100 countries across Africa, Asia, Europe, and the Americas.</div>
                                    </td>
                                </tr>
                                <tr><td style="height: 8px;"></td></tr>
                                <tr>
                                    <td style="padding: 10px 12px; background-color: #f8fafc; border: 1px solid #e2e8f0; border-radius: 10px;">
                                        <div style="font-size: 13.5px; font-weight: 700; color: #0f766e; margin-bottom: 3px;">2. Legislation (Pre-1992 &amp; Post-1992 Laws)</div>
                                        <div style="font-size: 13px; color: #475569; line-height: 1.5;">Browse Acts of Parliament, Legislative Instruments, Constitutional &amp; Executive Instruments, Amendments, Republic Acts, Decrees, and PNDC Laws.</div>
                                    </td>
                                </tr>
                                <tr><td style="height: 8px;"></td></tr>
                                <tr>
                                    <td style="padding: 10px 12px; background-color: #f8fafc; border: 1px solid #e2e8f0; border-radius: 10px;">
                                        <div style="font-size: 13.5px; font-weight: 700; color: #0f766e; margin-bottom: 3px;">3. Case Laws &amp; Judgments</div>
                                        <div style="font-size: 13px; color: #475569; line-height: 1.5;">Search Supreme Court, Court of Appeal, and High Court judgments with structured case summaries, citations, and fast full-text lookup.</div>
                                    </td>
                                </tr>
                                <tr><td style="height: 8px;"></td></tr>
                                <tr>
                                    <td style="padding: 10px 12px; background-color: #f8fafc; border: 1px solid #e2e8f0; border-radius: 10px;">
                                        <div style="font-size: 13.5px; font-weight: 700; color: #0f766e; margin-bottom: 3px;">4. Smart Research Workspace Tools</div>
                                        <div style="font-size: 13px; color: #475569; line-height: 1.5;">Save bookmarks, write personal notes &amp; annotations, listen with the hands-free Audio Reader, and compare provisions side-by-side in Split View.</div>
                                    </td>
                                </tr>
                                <tr><td style="height: 8px;"></td></tr>
                                <tr>
                                    <td style="padding: 10px 12px; background-color: #f8fafc; border: 1px solid #e2e8f0; border-radius: 10px;">
                                        <div style="font-size: 13.5px; font-weight: 700; color: #0f766e; margin-bottom: 3px;">5. Legal Community &amp; Commentary</div>
                                        <div style="font-size: 13px; color: #475569; line-height: 1.5;">Join legal discussions in the Chatroom and read or publish case analyses in the Legal Blog.</div>
                                    </td>
                                </tr>
                            </table>

                            <!-- Verification Tip -->
                            <div style="background-color: #f0fdfa; border: 1px solid #99f6e4; border-radius: 10px; padding: 12px 14px; margin-bottom: 24px; font-size: 12.5px; color: #115e59; line-height: 1.5;">
                                <strong>Quick Tip:</strong> If prompted to verify your email address, please click the verification link in your inbox to unlock full workspace access, bookmarks, notes, and downloads.
                            </div>

                            <!-- Primary CTA -->
                            <table border="0" cellpadding="0" cellspacing="0" width="100%">
                                <tr>
                                    <td align="center" style="padding-bottom: 18px;">
                                        <a href="{{ $dashboardUrl }}" style="display: inline-block; background-color: #0f766e; color: #ffffff; padding: 13px 28px; border-radius: 10px; text-decoration: none; font-weight: 700; font-size: 14.5px;">
                                            Open My Workspace
                                        </a>
                                    </td>
                                </tr>
                                <tr>
                                    <td align="center" style="font-size: 12.5px; color: #64748b; line-height: 1.8;">
                                        <a href="{{ $constitutionUrl }}" style="color: #0f766e; text-decoration: underline; font-weight: 600;">1992 Constitution</a>
                                        &nbsp;&bull;&nbsp;
                                        <a href="{{ $newLawsUrl }}" style="color: #0f766e; text-decoration: underline; font-weight: 600;">Browse New Laws</a>
                                        &nbsp;&bull;&nbsp;
                                        <a href="{{ $caseLawsUrl }}" style="color: #0f766e; text-decoration: underline; font-weight: 600;">Case Laws</a>
                                        &nbsp;&bull;&nbsp;
                                        <a href="{{ $homeUrl }}" style="color: #0f766e; text-decoration: underline; font-weight: 600;">Homepage</a>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    <!-- Footer -->
                    <tr>
                        <td style="background-color: #f8fafc; padding: 18px 32px; text-align: center; font-size: 11.5px; color: #64748b; border-top: 1px solid #e2e8f0; line-height: 1.6;">
                            Need help getting started? Reach us at <a href="mailto:{{ config('mail.from.address') }}" style="color: #0f766e; text-decoration: none; font-weight: 600;">{{ config('mail.from.address') }}</a>.<br>
                            &copy; {{ date('Y') }} {{ config('app.name', 'Legals Forum') }} &bull; Ghana's Premier Legal Research Platform
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
