<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
</head>

<body style="font-family: Arial, sans-serif; background:#f5f5f5; padding:40px;">

<div style="max-width:600px;margin:auto;background:white;border-radius:12px;padding:40px;">

    <h2 style="margin-top:0;">
        Verify Your Email
    </h2>

    <p>
        Hello <strong>{{ $registration->name }}</strong>,
    </p>

    <p>
        Thank you for registering for the Smart Integrated Library System.
    </p>

    <p>
        Please use the verification code below:
    </p>

    <div style="
        font-size:36px;
        letter-spacing:8px;
        text-align:center;
        font-weight:bold;
        padding:20px;
        background:#f3f4f6;
        border-radius:10px;
        margin:30px 0;
    ">

        {{ $otp }}

    </div>

    <p>
        This code will expire in <strong>10 minutes</strong>.
    </p>

    <p>
        If you did not request this registration, please ignore this email.
    </p>

    <br>

    <small>
        Smart Integrated Library System
    </small>

</div>

</body>
</html>