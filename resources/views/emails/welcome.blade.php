<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Successful</title>
</head>
<body style="margin:0; padding:0; background-color:#f3f6fb; font-family:Arial, Helvetica, sans-serif;">

<table width="100%" cellpadding="0" cellspacing="0" border="0"
       style="background-color:#f3f6fb; padding:40px 15px;">
    <tr>
        <td align="center">

            <table width="600" cellpadding="0" cellspacing="0" border="0"
                   style="max-width:600px; width:100%; background:#ffffff; border-radius:12px; overflow:hidden;">

                <!-- Header -->
                <tr>
                    <td align="center" style="padding:30px 20px; background:#2563eb;">
                        <h2 style="margin:0; color:#ffffff; font-size:24px;">
                            Your Company
                        </h2>
                    </td>
                </tr>

                <!-- Content -->
                <tr>
                    <td align="center" style="padding:40px 35px 20px;">

                        <div style="width:65px; height:65px; line-height:65px;
                                    border-radius:50%; background:#e7f8ef;
                                    color:#16a34a; font-size:35px; font-weight:bold;">
                            &#10003;
                        </div>

                        <h1 style="color:#172b4d; font-size:28px; margin:25px 0 10px;">
                            Welcome Aboard!
                        </h1>

                        <h2 style="color:#16a34a; font-size:19px; margin:0 0 20px;">
                            Registration Successful
                        </h2>

                        <p style="color:#64748b; font-size:15px; line-height:25px; margin:0;">
                            Hello <strong>{{ $user->name }}</strong>,
                        </p>

                        <p style="color:#64748b; font-size:15px; line-height:25px; margin:15px 0;">
                            Congratulations! Your account has been successfully
                            created. We're excited to have you as part of our
                            community.
                        </p>

                    </td>
                </tr>

                <!-- Account Info -->
                <tr>
                    <td style="padding:10px 35px 25px;">
                        <table width="100%" cellpadding="0" cellspacing="0"
                               style="background:#f8fafc; border-radius:8px; padding:20px;">
                            <tr>
                                <td>
                                    <p style="color:#64748b; font-size:12px;
                                              font-weight:bold; margin:0 0 12px;">
                                        ACCOUNT DETAILS
                                    </p>

                                    <p style="color:#334155; font-size:14px; margin:8px 0;">
                                        <strong>Name:</strong> {{ $user->name }}
                                    </p>

                                    <p style="color:#334155; font-size:14px; margin:8px 0;">
                                        <strong>Email:</strong> {{ $user->email }}
                                    </p>

                                    <p style="color:#334155; font-size:14px; margin:8px 0;">
                                        <strong>Status:</strong>
                                        <span style="color:#16a34a; font-weight:bold;">
                                            Active
                                        </span>
                                    </p>
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>

                <!-- CTA Button -->
                <tr>
                    <td align="center" style="padding:10px 35px 35px;">
                        <a href="{{ url('/login') }}"
                           style="display:inline-block; background:#2563eb;
                                  color:#ffffff; text-decoration:none;
                                  padding:15px 35px; border-radius:6px;
                                  font-size:15px; font-weight:bold;">
                            Go to Your Dashboard &rarr;
                        </a>

                        <p style="color:#94a3b8; font-size:13px; line-height:22px;
                                  margin-top:25px;">
                            You can now log in using your registered email
                            address and password.
                        </p>
                    </td>
                </tr>

                <!-- Footer -->
                <tr>
                    <td align="center"
                        style="background:#f8fafc; padding:25px 20px;">

                        <p style="color:#64748b; font-size:13px; margin:0 0 10px;">
                            Thank you for joining us!
                        </p>

                        <p style="color:#94a3b8; font-size:12px; margin:0;">
                            &copy; {{ date('Y') }} Your Company.
                            All rights reserved.
                        </p>

                        <p style="color:#94a3b8; font-size:11px; margin:10px 0 0;">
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
