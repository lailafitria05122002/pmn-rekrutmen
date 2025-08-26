<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sistem Rekrutmen</title>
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
            background-color: white;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 16px;
        }

        .login-wrapper {
            background: white;
            border-radius: 6px;
            /* box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08); */
            overflow: hidden;
            width: 100%;
            max-width: 750px;
            min-height: 420px;
            display: flex;
        }

        .login-left {
            flex: 1;
            background-color: white;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 24px;
            text-align: center;
        }

        .logo {
            width: 80px;
            height: 80px;
            margin-bottom: 20px;
            object-fit: contain;
        }

        .login-left h2 {
            color: #2c3e50;
            font-size: 22px;
            font-weight: 600;
            margin-bottom: 12px;
        }

        .login-left p {
            color: #7f8c8d;
            font-size: 13px;
            margin-bottom: 4px;
        }

        .login-left a {
            color: #0077B6;
            text-decoration: underline;
            font-weight: 500;
        }

        .login-left a:hover {
            color: #2980b9;
        }

        .login-right {
            flex: 1;
            padding: 32px 28px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .form-group {
            margin-bottom: 16px;
        }

        .form-label {
            display: block;
            margin-bottom: 5px;
            color: #2c3e50;
            font-size: 13px;
            font-weight: 500;
        }

        .form-control {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 13px;
            font-family: 'Poppins', sans-serif;
            transition: border-color 0.3s ease;
            background-color: #f8f9fa;
        }

        .form-control:focus {
            outline: none;
            border-color: #0077B6;
            background-color: white;
            box-shadow: 0 0 0 2px rgba(52, 152, 219, 0.1);
        }

        .form-control::placeholder {
            color: #95a5a6;
            font-size: 13px;
        }

        .btn-login {
            width: 100%;
            padding: 10px;
            background-color: #0077B6;
            border: none;
            border-radius: 4px;
            color: white;
            font-size: 14px;
            font-weight: 500;
            font-family: 'Poppins', sans-serif;
            cursor: pointer;
            transition: background-color 0.3s ease;
            margin-top: 8px;
        }

        .btn-login:hover {
            background-color: #2980b9;
        }

        .forgot-password {
            text-align: center;
            margin-top: 12px;
        }

        .forgot-password a {
            color: #0077B6;
            text-decoration: underline;
            font-size: 12px;
        }

        .forgot-password a:hover {
            color: #2980b9;
        }

        .alert {
            border-radius: 4px;
            border: none;
            margin-bottom: 16px;
            padding: 10px 12px;
            font-size: 12px;
        }

        .alert-danger {
            background-color: #fdf2f2;
            color: #e53e3e;
            border-left: 3px solid #e53e3e;
        }

        .alert-success {
            background-color: #f0fff4;
            color: #38a169;
            border-left: 3px solid #38a169;
        }

        .alert-info {
            background-color: #ebf8ff;
            color: #3182ce;
            border-left: 3px solid #3182ce;
        }

        .resend-verification {
            margin-top: 12px;
            padding: 10px;
            background-color: #ebf8ff;
            border-radius: 4px;
            border-left: 3px solid #3182ce;
        }

        .resend-verification p {
            margin: 0 0 6px 0;
            color: #3182ce;
            font-size: 11px;
        }

        .btn-resend {
            background-color: #3182ce;
            border: none;
            border-radius: 3px;
            padding: 5px 10px;
            color: white;
            font-size: 11px;
            font-family: 'Poppins', sans-serif;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        .btn-resend:hover {
            background-color: #2c5aa0;
        }

        @media (max-width: 768px) {
            body {
                padding: 12px;
            }

            .login-wrapper {
                flex-direction: column;
                max-width: 350px;
                min-height: auto;
            }

            .login-left {
                padding: 24px 20px;
            }

            .logo {
                width: 60px;
                height: 60px;
                margin-bottom: 16px;
            }

            .login-left h2 {
                font-size: 20px;
                margin-bottom: 8px;
            }

            .login-right {
                padding: 24px 20px;
            }
        }
    </style>
</head>
<body>
    <div class="login-wrapper">
        <div class="login-left">
            <img src="{{ asset('logo.jpg') }}" alt="Logo" class="logo">
            <h2>Login</h2>
            <p>Belum Punya Akun?</p>
            <p>Klik <a href="/register">Disini</a> Untuk Register</p>
        </div>

        <div class="login-right">
            {{-- Alert Messages --}}
            @if(session('error'))
                <div class="alert alert-danger">
                    {{ session('error') }}
                </div>

                @if(Str::contains(session('error'), 'Email belum diverifikasi'))
                    <div class="resend-verification">
                        <p>Belum menerima email verifikasi?</p>
                        <form method="POST" action="{{ route('auth.resend-verification') }}" class="d-inline">
                            @csrf
                            <input type="hidden" name="email" value="{{ old('email') }}">
                            <button type="submit" class="btn-resend">
                                Kirim Ulang
                            </button>
                        </form>
                    </div>
                @endif
            @endif

            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('info'))
                <div class="alert alert-info">
                    {{ session('info') }}
                </div>
            @endif

            <form method="POST" action="/login">
                @csrf

                <div class="form-group">
                    <label class="form-label">Username</label>
                    <input type="email" 
                           name="email" 
                           class="form-control" 
                           placeholder="Masukkan Username Anda"
                           value="{{ old('email') }}"
                           required>
                </div>

                <div class="form-group">
                    <label class="form-label">Password</label>
                    <input type="password" 
                           name="password" 
                           class="form-control" 
                           placeholder="Masukkan Password Anda"
                           required>
                </div>

                <button type="submit" class="btn-login">
                    Login
                </button>
            </form>

            <div class="forgot-password">
                <a href="#">Lupa Password?</a>
            </div>
        </div>
    </div>
</body>
</html>