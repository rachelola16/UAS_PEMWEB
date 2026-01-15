<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Reset Password OTP</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #1a1a2e;
            color: #ffffff;
            padding: 20px;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
            background-color: #16213e;
            border-radius: 10px;
            padding: 30px;
        }
        .logo {
            text-align: center;
            margin-bottom: 20px;
        }
        .logo h1 {
            color: #4cc9f0;
        }
        .otp-box {
            background-color: #0f3460;
            border-radius: 8px;
            padding: 20px;
            text-align: center;
            margin: 20px 0;
        }
        .otp-code {
            font-size: 32px;
            font-weight: bold;
            letter-spacing: 8px;
            color: #4cc9f0;
        }
        .message {
            text-align: center;
            color: #a8a8a8;
        }
        .footer {
            text-align: center;
            margin-top: 30px;
            font-size: 12px;
            color: #666;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="logo">
            <h1>
                <svg width="40" height="40" viewBox="0 0 100 100" fill="none" xmlns="http://www.w3.org/2000/svg" style="vertical-align: middle; margin-right: 10px;">
                    <!-- Zzz symbols -->
                    <text x="65" y="20" fill="#333" font-size="14" font-weight="bold">z</text>
                    <text x="72" y="12" fill="#333" font-size="12" font-weight="bold">z</text>
                    <text x="78" y="6" fill="#333" font-size="10" font-weight="bold">z</text>
                    <!-- Panda body -->
                    <ellipse cx="50" cy="70" rx="35" ry="25" fill="#f0f0f0"/>
                    <!-- Panda head -->
                    <circle cx="50" cy="50" r="28" fill="#f0f0f0"/>
                    <!-- Left ear -->
                    <circle cx="28" cy="28" r="12" fill="#2d3748"/>
                    <circle cx="28" cy="28" r="6" fill="#f0f0f0"/>
                    <!-- Right ear -->
                    <circle cx="72" cy="28" r="12" fill="#2d3748"/>
                    <circle cx="72" cy="28" r="6" fill="#f0f0f0"/>
                    <!-- Left eye patch -->
                    <ellipse cx="38" cy="48" rx="10" ry="8" fill="#2d3748"/>
                    <!-- Right eye patch -->
                    <ellipse cx="62" cy="48" rx="10" ry="8" fill="#2d3748"/>
                    <!-- Closed eyes (sleeping) -->
                    <path d="M33 48 Q38 52 43 48" stroke="#f0f0f0" stroke-width="2" fill="none"/>
                    <path d="M57 48 Q62 52 67 48" stroke="#f0f0f0" stroke-width="2" fill="none"/>
                    <!-- Nose -->
                    <ellipse cx="50" cy="58" rx="4" ry="3" fill="#2d3748"/>
                    <!-- Blush -->
                    <circle cx="32" cy="56" r="4" fill="#ffb6c1" opacity="0.6"/>
                    <circle cx="68" cy="56" r="4" fill="#ffb6c1" opacity="0.6"/>
                </svg>
                Sleepy Panda
            </h1>
        </div>
        
        <p>Halo {{ $userName }},</p>
        
        <p>Kami menerima permintaan untuk reset password akun Sleepy Panda Anda.</p>
        
        <div class="otp-box">
            <p>Kode OTP Anda:</p>
            <div class="otp-code">{{ $otp }}</div>
        </div>
        
        <p class="message">
            Kode ini akan kadaluarsa dalam 15 menit.<br>
            Jika Anda tidak meminta reset password, abaikan email ini.
        </p>
        
        <div class="footer">
            <p>&copy; {{ date('Y') }} Sleepy Panda. All rights reserved.</p>
        </div>
    </div>
</body>
</html>
