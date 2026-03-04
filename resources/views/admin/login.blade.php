<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login - Rama Olshop</title>

    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #ee4d2d, #ff7337);
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .login-box {
            background: white;
            padding: 40px;
            width: 350px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            text-align: center;
        }

        .login-box h2 {
            margin-bottom: 20px;
            color: #ee4d2d;
        }

        .input-group {
            text-align: left;
            margin-bottom: 15px;
        }

        .input-group label {
            font-size: 14px;
            font-weight: bold;
        }

        .input-group input {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            border-radius: 6px;
            border: 1px solid #ddd;
        }

        .input-group input:focus {
            border-color: #ee4d2d;
            outline: none;
        }

        .btn-login {
            width: 100%;
            padding: 12px;
            margin-top: 15px;
            background: #ee4d2d;
            color: white;
            border: none;
            border-radius: 8px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
        }

        .btn-login:hover {
            background: #d8431f;
        }

        .back-link {
            margin-top: 15px;
            display: block;
            text-decoration: none;
            color: #ee4d2d;
            font-size: 14px;
        }

        .error {
            background: #ffe5e0;
            color: red;
            padding: 8px;
            border-radius: 6px;
            margin-bottom: 15px;
            font-size: 13px;
        }
    </style>
</head>
<body>

<div class="login-box">
    <h2>🔐 Login Rama Olshop</h2>

    @if($errors->any())
        <div class="error">
            {{ $errors->first() }}
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div class="input-group">
            <label>Email</label>
            <input type="email" name="email" required value="{{ old('email') }}">
        </div>

        <div class="input-group">
            <label>Password</label>
            <input type="password" name="password" required>
        </div>

        <button type="submit" class="btn-login">
            Login
        </button>
    </form>

    <a href="{{ route('shop.index') }}" class="back-link">
        ← Kembali ke Shop
    </a>
</div>

</body>
</html>
