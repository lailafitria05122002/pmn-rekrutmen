<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Sistem Rekrutmen</title>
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

        .register-wrapper {
            background: white;
            border-radius: 6px;
            /* box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08); */
            overflow: hidden;
            width: 100%;
            max-width: 750px;
            min-height: 450px;
            display: flex;
        }

        .register-left {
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

        .register-left h2 {
            color: #2c3e50;
            font-size: 22px;
            font-weight: 600;
            margin-bottom: 12px;
        }

        .register-left p {
            color: #7f8c8d;
            font-size: 13px;
            margin-bottom: 4px;
        }

        .register-left a {
            color: #0077B6;
            text-decoration: underline;
            font-weight: 500;
        }

        .register-left a:hover {
            color: #2980b9;
        }

        .register-right {
            flex: 1;
            padding: 28px 28px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .form-group {
            margin-bottom: 14px;
        }

        .form-label {
            display: block;
            margin-bottom: 4px;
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

        .btn-register {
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

        .btn-register:hover {
            background-color: #2980b9;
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

        .alert-danger ul {
            margin: 6px 0 0 12px;
            padding: 0;
        }

        .alert-danger li {
            margin-bottom: 3px;
        }

        .password-strength {
            font-size: 10px;
            margin-top: 3px;
            color: #64748b;
        }

        .strength-indicator {
            height: 2px;
            background: #e5e7eb;
            border-radius: 1px;
            margin-top: 2px;
            overflow: hidden;
        }

        .strength-bar {
            height: 100%;
            background: #dc2626;
            width: 0%;
            transition: all 0.3s ease;
            border-radius: 1px;
        }

        .strength-weak { background: #dc2626; width: 25%; }
        .strength-fair { background: #f59e0b; width: 50%; }
        .strength-good { background: #10b981; width: 75%; }
        .strength-strong { background: #059669; width: 100%; }

        .password-match {
            font-size: 10px;
            margin-top: 3px;
        }

        .match-success { color: #059669; }
        .match-error { color: #dc2626; }

        @media (max-width: 768px) {
            body {
                padding: 12px;
            }

            .register-wrapper {
                flex-direction: column;
                max-width: 350px;
                min-height: auto;
            }

            .register-left {
                padding: 24px 20px;
            }

            .logo {
                width: 60px;
                height: 60px;
                margin-bottom: 16px;
            }

            .register-left h2 {
                font-size: 20px;
                margin-bottom: 8px;
            }

            .register-right {
                padding: 24px 20px;
            }

            .form-group {
                margin-bottom: 12px;
            }
        }
    </style>
</head>
<body>
    <div class="register-wrapper">
        <div class="register-left">
            <img src="{{ asset('logo.jpg') }}" alt="Logo" class="logo">
            <h2>Register</h2>
            <p>Sudah Punya Akun?</p>
            <p>Klik <a href="/login">Disini</a> Untuk Login</p>
        </div>

        <div class="register-right">
            {{-- Alert Messages --}}
            @if($errors->any())
                <div class="alert alert-danger">
                    <strong>Terjadi kesalahan:</strong>
                    <ul>
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger">
                    {{ session('error') }}
                </div>
            @endif

            <form method="POST" action="/register">
                @csrf

                <div class="form-group">
                    <label class="form-label">Email</label>
                    <input type="email" 
                           name="email" 
                           class="form-control" 
                           placeholder="Masukkan Email Anda"
                           value="{{ old('email') }}"
                           required>
                </div>

                <div class="form-group">
                    <label class="form-label">Username</label>
                    <input type="text" 
                           name="name" 
                           class="form-control" 
                           placeholder="Masukkan Username Anda"
                           value="{{ old('name') }}"
                           required>
                </div>

                <div class="form-group">
                    <label class="form-label">Password</label>
                    <input type="password" 
                           name="password" 
                           id="password"
                           class="form-control" 
                           placeholder="Masukkan Password Anda"
                           required>
                    <div class="password-strength">
                        <div class="strength-indicator">
                            <div class="strength-bar" id="strengthBar"></div>
                        </div>
                        <small id="strengthText">Masukkan password Anda</small>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Konfirmasi Password</label>
                    <input type="password" 
                           name="password_confirmation" 
                           id="password_confirmation"
                           class="form-control" 
                           placeholder="Ulangi Password Anda"
                           required>
                    <small id="confirmText" class="password-match"></small>
                </div>

                <button type="submit" class="btn-register">
                    Register
                </button>
            </form>
        </div>
    </div>

    <script>
        // Password strength checker
        document.getElementById('password').addEventListener('input', function() {
            const password = this.value;
            const strengthBar = document.getElementById('strengthBar');
            const strengthText = document.getElementById('strengthText');
            
            let strength = 0;
            let feedback = '';
            
            if (password.length >= 6) strength += 1;
            if (password.match(/[a-z]/) && password.match(/[A-Z]/)) strength += 1;
            if (password.match(/\d/)) strength += 1;
            if (password.match(/[^a-zA-Z\d]/)) strength += 1;
            
            strengthBar.className = 'strength-bar';
            
            switch(strength) {
                case 0:
                case 1:
                    strengthBar.classList.add('strength-weak');
                    feedback = 'Password lemah';
                    break;
                case 2:
                    strengthBar.classList.add('strength-fair');
                    feedback = 'Password cukup';
                    break;
                case 3:
                    strengthBar.classList.add('strength-good');
                    feedback = 'Password baik';
                    break;
                case 4:
                    strengthBar.classList.add('strength-strong');
                    feedback = 'Password kuat';
                    break;
            }
            
            strengthText.textContent = password.length === 0 ? 'Masukkan password Anda' : feedback;
        });
        
        // Password confirmation checker
        document.getElementById('password_confirmation').addEventListener('input', function() {
            const password = document.getElementById('password').value;
            const confirmation = this.value;
            const confirmText = document.getElementById('confirmText');
            
            if (confirmation.length === 0) {
                confirmText.textContent = '';
                confirmText.className = 'password-match';
            } else if (password === confirmation) {
                confirmText.textContent = '✓ Password cocok';
                confirmText.className = 'password-match match-success';
            } else {
                confirmText.textContent = '✗ Password tidak cocok';
                confirmText.className = 'password-match match-error';
            }
        });
    </script>
</body>
</html>