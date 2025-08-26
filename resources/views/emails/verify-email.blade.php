<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifikasi Email</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Poppins', sans-serif;
            line-height: 1.5;
            color: #374151;
            background-color: #f8fafc;
        }
        
        .email-container {
            max-width: 480px;
            margin: 16px auto;
            background: #ffffff;
            border-radius: 6px;
            box-shadow: 0 2px 10px rgba(59, 130, 246, 0.08);
            border: 1px solid #e5e7eb;
            overflow: hidden;
        }
        
        .email-header {
            background-color: #3b82f6;
            color: white;
            text-align: center;
            padding: 20px 16px;
        }
        
        .email-header h1 {
            font-size: 18px;
            font-weight: 600;
            margin-bottom: 4px;
        }
        
        .email-header p {
            font-size: 13px;
            font-weight: 400;
            opacity: 0.9;
        }
        
        .email-body {
            padding: 24px 20px;
        }
        
        .greeting {
            font-size: 15px;
            font-weight: 500;
            margin-bottom: 16px;
            color: #1e40af;
        }
        
        .message {
            font-size: 14px;
            margin-bottom: 16px;
            color: #64748b;
            line-height: 1.5;
        }
        
        .verify-button {
            display: inline-block;
            background-color: #3b82f6;
            color: white !important;
            padding: 10px 20px;
            text-decoration: none;
            border-radius: 4px;
            font-weight: 500;
            font-size: 14px;
            text-align: center;
            margin: 16px 0;
            transition: background-color 0.2s;
        }
        
        .verify-button:hover {
            background-color: #2563eb;
        }
        
        .button-container {
            text-align: center;
            margin: 20px 0;
        }
        
        .alternative-link {
            background-color: #f8fafc;
            border-left: 3px solid #3b82f6;
            padding: 12px;
            margin: 16px 0;
            border-radius: 4px;
        }
        
        .alternative-link p {
            font-size: 12px;
            color: #64748b;
            margin-bottom: 8px;
        }
        
        .alternative-link a {
            word-break: break-all;
            color: #3b82f6;
            text-decoration: none;
            font-size: 12px;
        }
        
        .alternative-link a:hover {
            text-decoration: underline;
        }
        
        .notes {
            background-color: #eff6ff;
            border-left: 3px solid #3b82f6;
            padding: 12px;
            margin: 16px 0;
            border-radius: 4px;
        }
        
        .notes strong {
            font-size: 13px;
            color: #1e40af;
            font-weight: 500;
        }
        
        .notes ul {
            margin: 8px 0 0 16px;
            padding: 0;
        }
        
        .notes li {
            font-size: 12px;
            color: #64748b;
            margin-bottom: 4px;
        }
        
        .email-footer {
            background-color: #f8fafc;
            border-top: 1px solid #e5e7eb;
            text-align: center;
            padding: 16px;
        }
        
        .email-footer p {
            font-size: 13px;
            color: #1e40af;
            font-weight: 500;
            margin-bottom: 4px;
        }
        
        .email-footer .subtitle {
            font-size: 12px;
            color: #64748b;
            font-weight: 400;
        }
        
        .footer-note {
            margin-top: 12px;
            font-size: 11px;
            color: #9ca3af;
            line-height: 1.4;
        }
        
        @media (max-width: 500px) {
            .email-container {
                margin: 12px;
                border-radius: 4px;
            }
            
            .email-body {
                padding: 20px 16px;
            }
            
            .email-header {
                padding: 16px 12px;
            }
            
            .verify-button {
                padding: 12px 24px;
                font-size: 14px;
            }
        }
    </style>
</head>
<body>
    <div class="email-container">
        <div class="email-header">
            <h1>{{ $companyName }}</h1>
            <p>Sistem Rekrutmen Online</p>
        </div>
        
        <div class="email-body">
            <div class="greeting">
                Halo {{ $user->name }},
            </div>
            
            <div class="message">
                Terima kasih telah mendaftar di sistem rekrutmen <strong>{{ $companyName }}</strong>!
            </div>
            
            <div class="message">
                Untuk mengaktifkan akun Anda dan mulai menggunakan semua fitur yang tersedia, 
                silakan klik tombol aktivasi di bawah ini. <strong>Akun Anda akan langsung aktif</strong> 
                setelah mengklik tombol tersebut.
            </div>
            
            <div class="button-container">
                <a href="{{ $verificationUrl }}" class="verify-button">
                    Aktivasi Akun Sekarang
                </a>
            </div>
        
            
            <div class="notes">
                <strong>Catatan Penting:</strong>
                <ul>
                    <li>Klik tombol di atas untuk <strong>langsung mengaktifkan akun</strong> Anda</li>
                    <li>Setelah aktivasi, Anda dapat login menggunakan email dan password</li>
                    <li>Link ini akan kadaluarsa dalam 48 jam</li>
                    <li>Jika Anda tidak mendaftar, abaikan email ini</li>
                    <li>Jangan bagikan link ini kepada orang lain</li>
                </ul>
            </div>
        </div>
        
        <div class="email-footer">
            <p>{{ $companyName }}</p>
            <p class="subtitle">Tim Rekrutmen</p>
            
            <div class="footer-note">
                Email ini dikirim secara otomatis, mohon jangan membalas email ini.
                <br>
                © {{ date('Y') }} {{ $companyName }}. All rights reserved.
            </div>
        </div>
    </div>
</body>
</html>