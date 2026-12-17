<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Main Admin Login Verification</title>
</head>

<body style="margin:0; padding:30px; background:#FFF5F5; font-family:Arial,sans-serif;">

    <div
        style="max-width:520px; margin:auto; background:#FFFFFF;
                border-radius:16px; padding:35px; text-align:center;">

        <h2 style="color:#991B1B;">Blood Shield</h2>

        <h3 style="color:#333333;">Main Admin Login Verification</h3>

        <p style="color:#666666; line-height:1.6;">
            A login attempt was made using the Main Administrator account.
            Use the verification code below to confirm your identity and
            authorize access.
        </p>

        <div style="background:#FFF1F2; padding:22px; margin:25px 0;
                    border-radius:12px;">

            <h1 style="color:#991B1B; letter-spacing:8px; margin:0;">
                {{ $code }}
            </h1>

        </div>

        <p style="color:#777777;">
            This code expires in <strong>5 minutes</strong>.
        </p>

        <p style="color:#999999; font-size:12px; margin-top:30px;">
            If you did not attempt to log in, please ignore this email
            and secure your account.
        </p>

    </div>

</body>

</html>
