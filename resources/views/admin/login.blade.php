<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - ALECYA</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #20211e;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .login-card {
            width: 100%;
            max-width: 420px;
            background: white;
            padding: 40px;
            border-radius: 14px;
        }

        .login-logo {
            color: #20211e;
            font-size: 30px;
            font-weight: bold;
        }

        .login-label {
            color: #6ab5e0;
            font-size: 11px;
            letter-spacing: 3px;
            margin: 7px 0 30px;
        }

        h2 {
            margin-bottom: 8px;
        }

        .description {
            color: #777;
            font-size: 14px;
            margin-bottom: 25px;
        }

        label {
            display: block;
            margin: 17px 0 8px;
            font-size: 13px;
            font-weight: bold;
        }

        input {
            width: 100%;
            padding: 13px;
            border: 1px solid #ddd;
            border-radius: 6px;
            outline: none;
        }

        input:focus {
            border-color: #6ab5e0;
        }

        button {
            width: 100%;
            margin-top: 25px;
            padding: 14px;
            background: #6ab5e0;
            border: none;
            border-radius: 6px;
            font-weight: bold;
            cursor: pointer;
        }

        .error {
            color: #c0392b;
            font-size: 13px;
            margin-top: 15px;
        }
    </style>
</head>

<body>

<div class="login-card">

    <div class="login-logo">ALECYA</div>
    <div class="login-label">ADMIN PANEL</div>

    <h2>Selamat Datang</h2>
    <p class="description">Silakan login untuk mengelola pesanan customer.</p>

    <form action="{{ route('admin.login.process') }}" method="POST">
        @csrf

        <label>Email Admin</label>
        <input type="email" name="email"
               value="{{ old('email') }}"
               placeholder="Masukkan email admin" required>

        <label>Password</label>
        <input type="password" name="password"
               placeholder="Masukkan password" required>

        @if($errors->any())
            <div class="error">
                {{ $errors->first() }}
            </div>
        @endif

        <button type="submit">Login Admin</button>
    </form>

</div>

</body>
</html>
