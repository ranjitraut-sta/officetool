<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Password Reset Request</title>
</head>

<body
    style="margin: 0; padding: 0; background-color: #f4f6f9; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; -webkit-font-smoothing: antialiased;">

    <table border="0" cellpadding="0" cellspacing="0" width="100%"
        style="background-color: #f4f6f9; padding: 40px 10px;">
        <tr>
            <td align="center">

                <table border="0" cellpadding="0" cellspacing="0" width="100%"
                    style="max-width: 550px; background-color: #ffffff; border-radius: 12px; box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05); overflow: hidden;">

                    <tr>
                        <td style="background-color: #f50dfd; padding: 35px 40px; text-align: center;">
                            <h2
                                style="color: #ffffff; margin: 0; font-size: 24px; font-weight: 600; letter-spacing: 0.5px;">
                                Password Reset Request
                            </h2>
                        </td>
                    </tr>

                    <tr>
                        <td style="padding: 40px 40px 30px 40px;">
                            <p
                                style="font-size: 16px; line-height: 24px; color: #333333; margin: 0 0 16px 0; font-weight: 600;">
                                Hello,
                            </p>
                            <p style="font-size: 15px; line-height: 24px; color: #555555; margin: 0 0 30px 0;">
                                We received a request to reset the password for your account. You can reset your
                                password by clicking the secure button below:
                            </p>

                            <table border="0" cellpadding="0" cellspacing="0" width="100%">
                                <tr>
                                    <td align="center" style="padding-bottom: 30px;">
                                        <a href="{{ route('password.reset', ['token' => $token, 'email' => $email]) }}"
                                            style="display: inline-block; background-color: #d317ba; color: #ffffff; font-size: 16px; font-weight: 600; text-decoration: none; padding: 14px 35px; border-radius: 6px; box-shadow: 0 4px 10px rgba(13, 110, 253, 0.25); transition: background-color 0.2s ease-in-out;">
                                            Reset Password
                                        </a>
                                    </td>
                                </tr>
                            </table>

                            <p
                                style="font-size: 14px; line-height: 22px; color: #6c757d; margin: 0 0 20px 0; border-left: 3px solid #dee2e6; padding-left: 12px; font-style: italic;">
                                If you did not request a password reset, no further action is required. Your current
                                password will remain secure and unchanged.
                            </p>

                            <hr style="border: 0; border-top: 1px solid #eeeeee; margin: 30px 0 20px 0;">

                            <p style="font-size: 12px; line-height: 18px; color: #6c757d; margin: 0;">
                                If you are having trouble clicking the button, copy and paste the URL below into your
                                web browser:<br>
                                <a href="{{ route('password.reset', ['token' => $token, 'email' => $email]) }}"
                                    style="color: #b61dae; word-break: break-all; text-decoration: none;">
                                    {{ route('password.reset', ['token' => $token, 'email' => $email]) }}
                                </a>
                            </p>
                        </td>
                    </tr>

                    <tr>
                        <td
                            style="background-color: #f8f9fa; padding: 25px 40px; text-align: center; border-top: 1px solid #efefef;">
                            <p style="font-size: 13px; color: #6c757d; margin: 0 0 5px 0; font-weight: 500;">
                                Thank you for using our LMS Platform.
                            </p>
                            <p style="font-size: 12px; color: #adb5bd; margin: 0;">
                                © {{ date('Y') }} {{ config('app.name') }}. All rights reserved.
                            </p>
                        </td>
                    </tr>

                </table>

            </td>
        </tr>
    </table>

</body>

</html>
