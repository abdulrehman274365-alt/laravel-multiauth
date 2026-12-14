<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Email Verification OTP</title>
</head>

<body style="margin:0; padding:0; background-color:#f3f6fb;
             font-family:Arial, Helvetica, sans-serif;">

<table width="100%" cellpadding="0" cellspacing="0" border="0"
       style="background-color:#f3f6fb; padding:40px 15px;">
    <tr>
        <td align="center">

            <table width="600" cellpadding="0" cellspacing="0" border="0"
                   style="max-width:600px; width:100%; background:#ffffff;
                          border-radius:12px; overflow:hidden;">

                <!-- Header -->
                <tr>
                    <td align="center"
                        style="background:#2563eb; padding:25px;">
                        <h2 style="color:#ffffff; margin:0; font-size:24px;">
                            Your Company
                        </h2>
                    </td>
                </tr>

                <!-- Main Content -->
                <tr>
                    <td align="center" style="padding:40px 35px 20px;">

                        <div style="width:65px; height:65px;
                                    line-height:65px; border-radius:50%;
                                    background:#e8f0ff; color:#2563eb;
                                    font-size:32px; font-weight:bold;">
                            &#128274;
                        </div>

                        <h1 style="color:#172b4d; font-size:27px;
                                   margin:25px 0 12px;">
                            Verify Your Email
                        </h1>

                        <p style="color:#64748b; font-size:15px;
                                  line-height:25px; margin:0;">
                            Hello {{ $name ?: 'there' }},
                        </p>

                        <p style="color:#64748b; font-size:15px;
                                  line-height:25px; margin:15px 0 25px;">
                            We received a request to verify your email address.
                            Please use the verification code below to continue.
                        </p>

                        <p style="color:#334155; font-size:14px;
                                  font-weight:bold; margin-bottom:15px;">
                            YOUR VERIFICATION CODE
                        </p>

                        <!-- OTP Box -->
                        <table width="100%" cellpadding="0" cellspacing="0"
                               style="background:#f1f5f9; border-radius:10px;">
                            <tr>
                                <td align="center" style="padding:25px 15px;">
                                    <h1 style="color:#2563eb; font-size:36px;
                                               letter-spacing:10px; margin:0;
                                               font-weight:bold;">
                                        {{ $otp }}
                                    </h1>

                                    <p style="color:#64748b; font-size:12px;
                                              margin:12px 0 0;">
                                        Enter this code to verify your account
                                    </p>
                                </td>
                            </tr>
                        </table>

                        <!-- Expiry -->
                        <p style="color:#b45309; font-size:13px;
                                  margin:25px 0;">
                            &#9200; This code expires in
                            <strong>1 minute.</strong>
                        </p>

                    </td>
                </tr>

                <!-- Security Notice -->
                <tr>
                    <td style="padding:0 35px 30px;">
                        <table width="100%" cellpadding="0" cellspacing="0"
                               style="background:#fff7ed; border-radius:8px;">
                            <tr>
                                <td style="padding:18px;">
                                    <p style="color:#9a3412; font-size:14px;
                                              font-weight:bold; margin:0 0 8px;">
                                        &#128737; Security Notice
                                    </p>

                                    <p style="color:#9a3412; font-size:13px;
                                              line-height:21px; margin:0;">
                                        Never share this verification code
                                        with anyone. Our team will never ask
                                        you for your OTP.
                                    </p>
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>

                <!-- Footer -->
                <tr>
                    <td align="center"
                        style="background:#f8fafc; padding:25px 20px;">

                        <p style="color:#64748b; font-size:13px;
                                  line-height:21px; margin:0 0 10px;">
                            If you didn't request this code, you can safely
                            ignore this email.
                        </p>

                        <p style="color:#94a3b8; font-size:12px; margin:0;">
                            &copy; {{ date('Y') }} Your Company.
                            All rights reserved.
                        </p>

                        <p style="color:#94a3b8; font-size:11px;
                                  margin:10px 0 0;">
                            This is an automated email. Please do not reply.
                        </p>

                    </td>
                </tr>

            </table>

        </td>
    </tr>
</table>

</body>
</html>
