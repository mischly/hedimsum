<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - He Dimsum</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            max-width: 480px;
            margin: 0 auto;
            background: #fff;
            padding: 30px 24px;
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
            margin-bottom: 20px;
        }
        .logo-wrapper img {
            width: 110px;
        }
        .register-box {
            border: 1px solid #D0021B;
            border-radius: 12px;
            padding: 20px;
        }
        .form-control-custom {
            border: 1px solid #D0021B;
            border-radius: 8px;
            padding: 10px 12px;
            font-size: 13.5px;
            margin-bottom: 12px;
        }
        .form-control-custom:focus {
            box-shadow: none;
            border-color: #D0021B;
        }
        .name-row {
            display: flex;
            gap: 10px;
        }
        .name-row .form-control-custom {
            flex: 1;
        }
        .toggle-password {
            border: 1px solid #D0021B;
            border-left: none;
            background: #f5f5f5;
            color: #666;
        }
        .form-check-label {
            font-size: 11px;
            color: #444;
        }
        .btn-register {
            background: #D0021B;
            color: #fff;
            border: none;
            border-radius: 30px;
            padding: 12px;
            font-weight: 700;
            width: 100%;
            margin-top: 16px;
        }
        .text-danger-custom {
            font-size: 12px;
            color: #D0021B;
        }
    </style>
</head>
<body>

    <a href="{{ url()->previous() }}" class="back-btn"><i class="bi bi-arrow-left"></i></a>

    <div class="logo-wrapper">
        <img src="{{ asset('images/logo.png') }}" alt="He Dimsum">
    </div>

    @if ($errors->any())
        <div class="text-danger-custom mb-3">
            {{ $errors->first() }}
        </div>
    @endif

    <form method="POST" action="{{ route('register.submit') }}">
        @csrf
        <div class="register-box">
            <div class="name-row">
                <input type="text" name="first_name" class="form-control form-control-custom" placeholder="Nama Depan" value="{{ old('first_name') }}" required>
                <input type="text" name="last_name" class="form-control form-control-custom" placeholder="Nama Belakang" value="{{ old('last_name') }}" required>
            </div>

            <input type="text" name="name" class="form-control form-control-custom" placeholder="Nama Lengkap" value="{{ old('name') }}" required>

            <input type="email" name="email" class="form-control form-control-custom" placeholder="Email" value="{{ old('email') }}" required>

            <div class="input-group mb-3">
                <input type="password" name="password" id="password" class="form-control form-control-custom mb-0" placeholder="Password" required>
                <button type="button" class="btn toggle-password" onclick="togglePassword('password','icon1')">
                    <i class="bi bi-eye" id="icon1"></i>
                </button>
            </div>

            <div class="input-group mb-2">
                <input type="password" name="password_confirmation" id="password_confirmation" class="form-control form-control-custom mb-0" placeholder="Konfirmasi Password" required>
                <button type="button" class="btn toggle-password" onclick="togglePassword('password_confirmation','icon2')">
                    <i class="bi bi-eye" id="icon2"></i>
                </button>
            </div>

            <div class="form-check">
                <input class="form-check-input" type="checkbox" name="agree" id="agree" required>
                <label class="form-check-label" for="agree">
                    Dengan mendaftar, anda setuju dengan ketentuan layanan dan kebijakan privasi
                </label>
            </div>
        </div>

        <button type="submit" class="btn-register">Register</button>
    </form>

    <script>
        function togglePassword(inputId, iconId) {
            const input = document.getElementById(inputId);
            const icon = document.getElementById(iconId);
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