<!DOCTYPE html>
<html>
<head>
    <title>Email Verification</title>
</head>
<body>
    <h2>Verify your email address</h2>
    <p>Hello {{ $user->firstname }},</p>
    <p>Please click the following link to verify your email address:</p>
    <p><a href="{{ url('/api/verify-email/' . $verificationCode) }}">Verify Email</a></p>
    <p>If you did not create an account, no further action is required.</p>
</body>
</html>
