
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Kedai Karo New</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            min-height: 100vh;
            background: #f7f6f4;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .page-frame {
            width: calc(100% - 40px);
            min-height: calc(100vh - 50px);
            background: #988276;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 40px;
        }

        .login-container {
            width: 86%;
            max-width: 1100px;
            min-height: 73vh;
            background: #ffffff;
            border-radius: 5px;
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 55px;
            padding: 50px;
        }

        /* Logo */
        .login-left {
            width: 42%;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .login-left img {
            width: 100%;
            max-width: 300px;
            height: auto;
            object-fit: contain;
        }

        /* Form login */
        .login-right {
            width: 42%;
            max-width: 320px;
        }

        .login-right h2 {
            text-align: center;
            color: #42230f;
            font-size: 25px;
            margin-bottom: 12px;
            font-weight: bold;
        }

        .login-form {
            width: 100%;
            min-height: 240px;
            background: #faf9f8;
            padding: 18px 15px;
            border-radius: 5px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.20);
        }

        .form-group {
            margin-bottom: 17px;
        }

        .form-group label {
            display: block;
            color: #333333;
            font-size: 12px;
            margin-bottom: 7px;
        }

        .form-group input {
            width: 100%;
            height: 37px;
            padding: 8px 10px;
            border: 1px solid #dddddd;
            border-radius: 5px;
            background: #ffffff;
            outline: none;
            font-size: 13px;
        }

        .form-group input:focus {
            border-color: #4a2309;
        }

        .login-button {
            width: 100%;
            height: 37px;
            background: #452006;
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 12px;
            cursor: pointer;
            margin-top: 0;
        }

        .login-button:hover {
            background: #60300e;
        }

        .login-button:disabled {
            opacity: 0.7;
            cursor: not-allowed;
        }

        .forgot-password {
            display: inline-block;
            margin-top: 14px;
            color: #333333;
            font-size: 11px;
            text-decoration: underline;
        }

        .error-message {
            color: #c62828;
            background: #ffebee;
            border: 1px solid #ffcdd2;
            border-radius: 5px;
            padding: 9px;
            font-size: 12px;
            margin-bottom: 15px;
        }

        .form-group input.is-invalid {
            border-color: #c62828;
        }

        /* Responsive HP */
        @media (max-width: 768px) {
            body {
                padding: 10px 0;
            }

            .page-frame {
                width: calc(100% - 20px);
                min-height: calc(100vh - 20px);
                padding: 20px;
            }

            .login-container {
                width: 100%;
                min-height: auto;
                flex-direction: column;
                gap: 25px;
                padding: 35px 20px;
            }

            .login-left,
            .login-right {
                width: 100%;
            }

            .login-left img {
                max-width: 200px;
            }

            .login-right {
                max-width: 350px;
            }
        }
    </style>
</head>

<body>

    <div class="page-frame">

        <div class="login-container">

            <!-- Logo Kedai Karo -->
            <div class="login-left">
                <img
                    src="{{ asset('images/logo kedai karo.png') }}"
                    alt="Logo Kedai Karo"
                >
            </div>

            <!-- Form Login -->
            <div class="login-right">

                <h2>Login</h2>

                <div class="login-form">

                    <form action="{{ route('login.process') }}" method="POST">

                        @csrf

                        <!-- Pesan error -->
                        @if ($errors->any())
                            <div class="error-message">
                                {{ $errors->first() }}
                            </div>
                        @endif

                        <!-- Email -->
                        <div class="form-group">
                            <label for="email">Email</label>

                            <input
                                type="email"
                                id="email"
                                name="email"
                                value="{{ old('email') }}"
                                class="@error('email') is-invalid @enderror"
                                placeholder="Masukkan email"
                                autocomplete="username"
                                required
                                autofocus
                            >

                            @error('email')
                                <small style="color: #c62828; font-size: 11px;">
                                    {{ $message }}
                                </small>
                            @enderror
                        </div>

                        <!-- Password -->
                        <div class="form-group">
                            <label for="password">Password</label>

                            <input
                                type="password"
                                id="password"
                                name="password"
                                placeholder="Masukkan password"
                                autocomplete="current-password"
                                required
                            >
                        </div>

                        <!-- Tombol Sign In -->
                        <button
                            type="submit"
                            class="login-button"
                        >
                            Sign In
                        </button>

                        <!-- Forgot Password -->
                        <a href="#" class="forgot-password">
                            Forgot password?
                        </a>

                    </form>

                </div>

            </div>

        </div>

    </div>

</body>
</html>
