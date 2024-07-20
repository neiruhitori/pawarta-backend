<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Email Verification</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
        }
    </style>
</head>
<body style="background-color: #f4f4f4; padding: 20px;">
    <div style="max-width: 600px; margin: 50px auto; background-color: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);">
        <div style="text-align: center; padding: 10px 0; border-bottom: 1px solid #ddd;">
            <h1 style="margin: 0; font-size: 24px; color: #333;">Pawarta</h1>
        </div>
        <div style="padding: 20px;">
            <h2 style="font-size: 20px; color: #333;">Verifikasi Email Anda</h2>
            <p style="font-size: 16px; color: #555;">Hai {{ $user->firstname }}, terima kasih telah mendaftar di Pawarta. Klik tombol dibawah untuk memverifikasi User Anda.</p>
            <div style="text-align: center; margin-top: 20px;">
                <a href="{{ url('/api/verify-email/' . $verificationCode) }}" style="display: inline-block; padding: 10px 20px; font-size: 16px; color: #fff; background-color: #333; text-decoration: none; border-radius: 5px;">Verifikasi Email</a>
            </div>
            <p style="font-size: 16px; color: #555;">Terimakasih,<br>Pawarta</p>
        </div>
        <div style="text-align: center; padding: 10px 0; border-top: 1px solid #ddd; margin-top: 20px; font-size: 12px; color: #aaa;">
            © 2024 Pawarta. All rights reserved.
        </div>
    </div>
</body>
</html>
