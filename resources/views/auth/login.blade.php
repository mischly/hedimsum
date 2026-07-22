<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - He Dimsum</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            max-width: 480px;
            margin: 0 auto;
            background: #fff;
            padding: 40px 24px;
        }
        .back-btn {
            color: #333;
            font-size: 20px;
            text-decoration: none;
            display: inline-block;
            margin-bottom: 10px;
        }
        .logo-wrapper {
            text-align: center;
            margin-bottom: 10px;
        }
        .logo-wrapper img {
            width: 130px;
        }
        .tagline {
            text-align: center;
            color: #F5A623;
            font-weight: 700;
            font-size: 16px;
            margin-bottom: 28px;
        }
        .form-control-custom {
            border: 1px solid #D0021B;
            border-radius: 8px;
            padding: 12px 14px;
            font-size: 14px;
        }
        .form-control-custom:focus {
            box-shadow: none;
            border-color: #D0021B;
        }
        .toggle-password {
            border: 1px solid #D0021B;
            border-left: none;
            background: #f5f5f5;
            color: #666;
        }
        .forgot-link {
            text-align: right;
            font-size: 12.5px;
            color: #D0021B;
            font-weight: 600;
            text-decoration: none;
            display: block;
            margin: 6px 0 20px;
        }
        .btn-login {
            background: #D0021B;
            color: #fff;
            border: none;
            border-radius: 30px;
            padding: 12px;
            font-weight: 700;
            width: 100%;
        }
        .register-text {
            text-align: center;
            font-size: 13px;
            margin: 16px 0;
        }
        .register-text a {
            color: #D0021B;
            font-weight: 700;
            text-decoration: none;
        }
        .divider {
            display: flex;
            align-items: center;
            text-align: center;
            font-size: 12.5px;
            color: #555;
            margin: 20px 0;
        }
        .divider::before,
        .divider::after {
            content: "";
            flex: 1;
            border-bottom: 1px solid #ccc;
        }
        .divider:not(:empty)::before { margin-right: 10px; }
        .divider:not(:empty)::after { margin-left: 10px; }
        .social-login {
            display: flex;
            justify-content: center;
            gap: 20px;
            margin-bottom: 20px;
        }
        .social-login a {
            width: 46px;
            height: 46px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            text-decoration: none;
        }
        .fb-btn { background: #1877F2; color: #fff; }
        .google-btn { background: #f1f1f1; color: #444; }
        .bottom-links {
            display: flex;
            justify-content: space-between;
            font-size: 11px;
        }
        .bottom-links a {
            color: #D0021B;
            text-decoration: underline;
        }
        .text-danger-custom {
            font-size: 12px;
            color: #D0021B;
        }
    </style>
</head>
<body>
    <a href="{{ url('/') }}" class="back-btn"><i class="bi bi-arrow-left"></i></a>

    <div class="logo-wrapper">
        <img src="{{ asset('images/logo.png') }}" alt="He Dimsum">
    </div>
    <div class="tagline">Enaknya Nyapa Duluan!</div>

    @if ($errors->any())
        <div class="text-danger-custom mb-3">
            {{ $errors->first() }}
        </div>
    @endif

    <form method="POST" action="{{ route('login.submit') }}">
        @csrf
        <div class="mb-3">
            <input type="email" name="email" class="form-control form-control-custom" placeholder="Email" value="{{ old('email') }}" required>
        </div>

        <div class="mb-1 input-group">
            <input type="password" name="password" id="password" class="form-control form-control-custom" placeholder="Password" required>
            <button type="button" class="btn toggle-password" onclick="togglePassword()">
                <i class="bi bi-eye" id="toggleIcon"></i>
            </button>
        </div>

        <a href="{{ route('password.request') }}" class="forgot-link">Lupa Password?</a>

        <button type="submit" class="btn-login">Login</button>
    </form>

    <div class="register-text">
        Don't have account? <a href="{{ route('register') }}">Register Now</a>
    </div>

    <div class="divider">Atau Login Dengan</div>

    <div class="social-login">
        <a href="#" class="fb-btn"><i class="bi bi-facebook"></i></a>
        <a href="#" class="google-btn"><i class="bi bi-google"></i></a>
    </div>

    <div class="bottom-links">
        <a href="#">Ketentuan layanan</a>
        <a href="#">Kebijakan Privasi</a>
    </div>

    <script>
        function togglePassword() {
            const input = document.getElementById('password');
            const icon = document.getElementById('toggleIcon');
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.replace('bi-eye', 'bi-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.replace('bi-eye-slash', 'bi-eye');
            }
        }
    </script>
</body>
</html>