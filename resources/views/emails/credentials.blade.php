<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Radicle Study Portal Credentials</title>
</head>

<body style="background-color:#f6f8fa;margin:0;padding:0;">
    <table width="100%" cellpadding="0" cellspacing="0" border="0" style="background-color:#f6f8fa;">
        <tr>
            <td align="center" style="padding:40px 0;">
                <table width="100%" cellpadding="0" cellspacing="0" border="0"
                    style="max-width:520px;background-color:#ffffff;border-radius:6px;box-shadow:0 1px 3px rgba(0,0,0,0.04);">
                    <tr>
                        <td align="left" style="padding:32px 0 16px 32px;">
                            <img src="https://radiclestudy.com/img/logo.png" alt="Radicle Study" width="180" style="display:block;">
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:0 32px 24px 32px;">
                            <p
                                style="font-family:Arial,Helvetica,sans-serif;font-weight:bold;font-size:18px;color:#203040;margin:0 0 20px 0;">
                                Welcome to Radicle Study Portal</p>
                            <p
                                style="font-family:Arial,Helvetica,sans-serif;font-size:15px;color:#263245;line-height:1.7;margin:0 0 18px 0;">
                                Hello {{ $name ?? $VAR1 ?? 'User' }},</p>
                            <p
                                style="font-family:Arial,Helvetica,sans-serif;font-size:15px;color:#263245;line-height:1.7;margin:0 0 18px 0;">
                                We would like to inform you that your profile has been created on the Radicle Study
                                Portal. Your login link and account credentials are provided below.</p>
                            <table width="100%" cellpadding="0" cellspacing="0" border="0"
                                style="background-color:#f0f4f8;border-radius:4px;padding:16px;margin:16px 0;">
                                <tr>
                                    <td
                                        style="font-family:Arial,Helvetica,sans-serif;font-size:15px;color:#223350;padding:8px 0; width:90px;">
                                        Portal Link:</td>
                                    <td
                                        style="font-family:Arial,Helvetica,sans-serif;font-size:15px;color:#1a76d1;padding:8px 0;">
                                        <a href="{{ $portalUrl ?? $VAR2 ?? '#' }}" target="_blank" rel="noopener noreferrer" style="color:#1a76d1;text-decoration:underline;">{{ $portalUrl ?? $VAR2 ?? '' }}</a>
                                    </td>
                                </tr>
                            </table>
                            <table width="100%" cellpadding="0" cellspacing="0" border="0"
                                style="background-color:#f0f4f8;border-radius:4px;padding:16px;margin:16px 0;">
                                <tr>
                                    <td
                                        style="font-family:Arial,Helvetica,sans-serif;font-size:14px;color:#243150;padding:8px 0;font-weight:bold;width:90px;">
                                        Username:</td>
                                    <td
                                        style="font-family:Arial,Helvetica,sans-serif;font-size:14px;color:#223350;padding:8px 0;">
                                        {{ $username ?? $VAR3 ?? '' }}</td>
                                </tr>
                                <tr>
                                    <td
                                        style="font-family:Arial,Helvetica,sans-serif;font-size:14px;color:#243150;padding:8px 0;font-weight:bold;width:90px;">
                                        Password:</td>
                                    <td
                                        style="font-family:Arial,Helvetica,sans-serif;font-size:14px;color:#223350;padding:8px 0;">
                                        {{ $password ?? $VAR4 ?? '' }}</td>
                                </tr>
                            </table>
                            
                            <p
                                style="font-family:Arial,Helvetica,sans-serif;font-size:15px;color:#263245;line-height:1.7;margin:22px 0 0 0;">
                                You can change your login credentials on your first login.<br>
                                Thanks for joining to be a part of <b>Team Radicle Study</b>
                            </p>
                        </td>
                    </tr>
                    <tr>
                        <td align="center"
                            style="font-family:Arial,Helvetica,sans-serif;font-size:13px;color:#8a99ab;padding:18px 32px 24px 32px;border-top:1px solid #e5e9f2;background-color:#f9fafb;">
                            &copy; 2026 Radicle Study. All rights reserved.
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>

</html>

