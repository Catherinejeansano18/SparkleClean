<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Account - SparkleClean</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
        }

        body {
            background-color: #f0f2f5;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            color: #333;
            padding: 20px;
        }

        .wrapper {
            width: 100%;
            max-width: 440px;
            padding: 20px;
            text-align: center;
        }

        .logo {
            margin-bottom: 25px;
        }
        .logo svg {
            width: 60px;
            height: auto;
        }

        .register-card {
            background: #ffffff;
            padding: 40px 30px;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
            border: 1px solid #e1e4e8;
        }

        h1 {
            color: #1b8153;
            font-size: 26px;
            margin-bottom: 30px;
            font-weight: 600;
        }

        .form-group {
            text-align: left;
            margin-bottom: 18px;
        }

        label {
            display: block;
            font-size: 14px;
            color: #555;
            margin-bottom: 6px;
            font-weight: 500;
        }

        input {
            width: 100%;
            padding: 12px;
            border: 1px solid #d1d9e6;
            border-radius: 8px;
            background-color: #ebf2ff;
            font-size: 14px;
            color: #333;
            outline: none;
            transition: all 0.2s ease;
        }

        input:focus {
            border-color: #1b8153;
            background-color: #fff;
            box-shadow: 0 0 0 3px rgba(27, 129, 83, 0.1);
        }

        .btn-submit {
            width: 100%;
            padding: 14px;
            background-color: #1b8153;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            margin-top: 10px;
            transition: background 0.3s ease;
        }

        .btn-submit:hover {
            background-color: #156541;
        }

        .login-footer {
            margin-top: 25px;
            font-size: 14px;
            color: #777;
        }

        .login-footer a {
            color: #3b82f6;
            text-decoration: none;
            font-weight: 500;
        }

        .login-footer a:hover {
            text-decoration: underline;
        }

        .alert {
            padding: 12px;
            margin-bottom: 18px;
            border-radius: 8px;
            text-align: left;
        }

        .alert-danger {
            background-color: #fee;
            color: #c33;
            border: 1px solid #fcc;
        }

        .alert-danger ul {
            margin: 0;
            padding-left: 20px;
        }

        .alert-danger li {
            margin: 5px 0;
        }

        .error-text {
            color: #d32f2f;
            font-size: 12px;
            margin-top: 4px;
        }
    </style>
</head>
<body>
    <div class="wrapper">
        <div class="logo">
            <svg viewBox="0 0 62 65" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M61.3 15.1c0-.1 0-.1 0 0-.1-.3-.2-.5-.3-.7 0 0 0-.1-.1-.1l-10-10C50.6 4 50.3 3.9 50 3.9c-.3 0-.6.1-.8.3l-10 10c-.1.1-.1.1-.1.2-.2.2-.3.4-.3.7v10.1c0 .3.1.6.3.8l10 10c.2.2.5.3.8.3.3 0 .6-.1.8-.3l10-10c.1-.1.1-.1.1-.2.2-.2.3-.4.3-.7V15.1zM50 7.3l7.9 7.9-7.9 7.9-7.9-7.9 7.9-7.9zM58.4 24.3l-7.6 7.6-7.6-7.6v-7.6l7.6 7.6 7.6-7.6v7.6z" fill="#1b8153"/>
                <path d="M31.3 30.1c0-.1 0-.1 0 0-.1-.3-.2-.5-.3-.7 0 0 0-.1-.1-.1l-10-10c-.2-.2-.5-.3-.8-.3-.3 0-.6.1-.8.3l-10 10c-.1.1-.1.1-.1.2-.2.2-.3.4-.3.7v30.1c0 .3.1.6.3.8l10 10c.2.2.5.3.8.3.3 0 .6-.1.8-.3l10-10c.1-.1.1-.1.1-.2.2-.2.3-.4.3-.7V30.1zM20 22.3l7.9 7.9-7.9 7.9-7.9-7.9 7.9-7.9zM28.4 59.3l-7.6 7.6-7.6-7.6V32.6l7.6 7.6 7.6-7.6v26.7z" fill="#1b8153"/>
            </svg>
        </div>

        <div class="register-card">
            <h1>Create Account</h1>

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('register') }}" method="POST">
                @csrf
                
                <div class="form-group">
                    <label for="name">Full Name</label>
                    <input type="text" id="name" name="name" value="{{ old('name') }}" required>
                    @error('name')
                        <div class="error-text">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" required>
                    @error('email')
                        <div class="error-text">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" required>
                    @error('password')
                        <div class="error-text">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="password_confirmation">Confirm Password</label>
                    <input type="password" id="password_confirmation" name="password_confirmation" required>
                </div>

                <button type="submit" class="btn-submit">Create Account</button>
            </form>

            <div class="login-footer">
                Already have an account? <a href="{{ route('login') }}">Log in</a>
            </div>
        </div>
    </div>
</body>
</html>
