<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register Pelamar</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
        }
        .container-box {
            display: flex;
            width: 900px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            background-color: #fff;
        }
        .left, .right {
            flex: 1;
            padding: 40px;
        }
        .left {
            text-align: center;
            display: flex;
            flex-direction: column;
            justify-content: center;
            border-right: 1px solid #eee;
        }
        .logo {
            width: 100px;
            margin: 0 auto 20px;
        }
        .form-control {
            margin-bottom: 15px;
        }
        .btn-primary {
            background-color: #007bff;
            border: none;
        }
    </style>
</head>
<body>

<div class="container-box">
    <div class="left">
        <img src="{{ asset('logo.png') }}" class="logo" alt="Logo">
        <h3 class="mb-2">Register</h3>
        <p>Sudah Punya Akun?<br><a href="/login">Klik Disini Untuk Login</a></p>
    </div>

    <div class="right">
        {{-- ✅ Tampilkan pesan error validasi --}}
        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- ✅ Tampilkan pesan error dari session --}}
        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <form method="POST" action="/register">
            @csrf

            <label>Email</label>
            <input type="email" name="email" class="form-control" placeholder="Enter your email" required>

            <label>Username</label>
            <input type="text" name="name" class="form-control" placeholder="Enter your username" required>

            <label>Password</label>
            <input type="password" name="password" class="form-control" placeholder="Enter your password" required>

            <label>Konfirmasi Password</label>
            <input type="password" name="password_confirmation" class="form-control" placeholder="Ulangi password" required>

            <button type="submit" class="btn btn-primary w-100">Register</button>
        </form>
    </div>
</div>

</body>
</html>
