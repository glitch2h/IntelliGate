
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>IntelliGate | Login OTS</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        :root {
            --navy: #19283e;
            --gold: #b49360;
            --paper: #f6f4ef;
            --white: #fffefa;
            --border: #eae6dd;
            --muted: #85878b;
            --red: #b86b68;
        }

        * {
            box-sizing: border-box;
        }

        html,
        body {
            width: 100%;
            min-height: 100%;
            margin: 0;
        }

        body {
            min-height: 100vh;
            min-height: 100dvh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
            overflow-x: hidden;
            background: var(--paper);
            color: var(--navy);
            font-family: "Segoe UI", Arial, sans-serif;
        }

        .login-container {
            width: 100%;
            max-width: 430px;
        }

        .brand {
            margin-bottom: 27px;
            text-align: center;
        }

        .brand-mark {
            width: 62px;
            height: 62px;
            display: grid;
            place-items: center;
            margin: 0 auto 14px;
            border-radius: 19px;
            background: var(--navy);
            color: var(--gold);
            font-size: 29px;
            font-weight: 900;
        }

        .brand-name {
            font-size: 25px;
            font-weight: 900;
            letter-spacing: -.05em;
        }

        .eyebrow {
            color: var(--gold);
            font-size: 9px;
            font-weight: 900;
            letter-spacing: .2em;
        }

        .brand-description {
            margin-top: 7px;
            color: var(--muted);
            font-size: 12px;
        }

        .login-card {
            padding: 32px;
            border: 1px solid var(--border);
            border-radius: 23px;
            background: var(--white);
            box-shadow: 0 15px 45px rgba(25, 40, 62, .07);
        }

        .login-title {
            margin: 0;
            font-size: 22px;
            font-weight: 900;
            letter-spacing: -.04em;
        }

        .login-description {
            margin: 7px 0 25px;
            color: var(--muted);
            font-size: 12px;
            line-height: 1.7;
        }

        .form-group {
            margin-bottom: 19px;
        }

        .form-label {
            display: block;
            margin-bottom: 8px;
            color: var(--navy);
            font-size: 11px;
            font-weight: 800;
        }

        .form-input {
            width: 100%;
            min-height: 49px;
            padding: 12px 15px;
            border: 1px solid var(--border);
            border-radius: 12px;
            outline: none;
            background: #fff;
            color: var(--navy);
            font: inherit;
            font-size: 13px;
            transition: border-color .2s, box-shadow .2s;
        }

        .form-input:focus {
            border-color: var(--gold);
            box-shadow: 0 0 0 3px rgba(180, 147, 96, .13);
        }

        .form-input::placeholder {
            color: #b1b0ac;
        }

        .error-message {
            margin-bottom: 19px;
            padding: 12px 14px;
            border: 1px solid #efd8d6;
            border-radius: 11px;
            background: #fbf0ef;
            color: var(--red);
            font-size: 11px;
            line-height: 1.6;
        }

        .login-button {
            width: 100%;
            min-height: 49px;
            margin-top: 5px;
            border: 0;
            border-radius: 12px;
            background: var(--navy);
            color: white;
            font: inherit;
            font-size: 12px;
            font-weight: 900;
            letter-spacing: .04em;
            cursor: pointer;
            transition: background .2s, transform .2s;
        }

        .login-button:hover {
            background: #263d5d;
        }

        .login-button:active {
            transform: scale(.985);
        }

        .security-note {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            margin-top: 19px;
            color: var(--muted);
            font-size: 10px;
        }

        .security-dot {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: #438365;
        }

        .footer {
            margin-top: 24px;
            color: var(--muted);
            text-align: center;
            font-size: 9px;
            font-weight: 800;
            letter-spacing: .13em;
        }

        @media (max-width: 600px) and (orientation: portrait) {
            body {
                padding: 18px;
            }

            .login-container {
                max-width: 390px;
            }

            .brand {
                margin-bottom: 22px;
            }

            .brand-mark {
                width: 55px;
                height: 55px;
                margin-bottom: 11px;
                border-radius: 16px;
                font-size: 25px;
            }

            .brand-name {
                font-size: 22px;
            }

            .login-card {
                padding: 25px 21px;
                border-radius: 19px;
            }

            .login-title {
                font-size: 20px;
            }

            .form-input,
            .login-button {
                min-height: 51px;
            }

            .footer {
                margin-top: 19px;
            }
        }

        @media (max-height: 650px) {
            body {
                padding-top: 10px;
                padding-bottom: 10px;
            }

            .brand {
                margin-bottom: 12px;
            }

            .brand-mark {
                width: 43px;
                height: 43px;
                margin-bottom: 7px;
                border-radius: 13px;
                font-size: 21px;
            }

            .brand-name {
                font-size: 19px;
            }

            .brand-description {
                margin-top: 3px;
            }

            .login-card {
                padding: 20px;
            }

            .login-description {
                margin-bottom: 15px;
            }

            .form-group {
                margin-bottom: 12px;
            }

            .footer {
                margin-top: 12px;
            }
        }
    </style>
</head>

<body>
    <main class="login-container">

        <header class="brand">
            <div class="brand-mark">⌑</div>

            <div class="brand-name">IntelliGate</div>

            <div class="eyebrow">OPERATIONAL TOUCHSCREEN</div>

            <p class="brand-description">
                IntelliGate Parking Management System
            </p>
        </header>

        <section class="login-card">
            <div class="eyebrow">SYSTEM ACCESS</div>

            <h1 class="login-title">Login OTS</h1>

            <p class="login-description">
                Masukkan akun yang memiliki akses untuk membuka
                Operational Touchscreen System.
            </p>

            @if ($errors->any())
                <div class="error-message" role="alert">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('ots.login.submit') }}">
                @csrf

                <div class="form-group">
                    <label for="username" class="form-label">
                        USERNAME
                    </label>

                    <input
                        type="text"
                        id="username"
                        name="username"
                        value="{{ old('username') }}"
                        required
                        autofocus
                        autocomplete="username"
                        class="form-input"
                        placeholder="Masukkan username"
                    >
                </div>

                <div class="form-group">
                    <label for="password" class="form-label">
                        PASSWORD
                    </label>

                    <input
                        type="password"
                        id="password"
                        name="password"
                        required
                        autocomplete="current-password"
                        class="form-input"
                        placeholder="Masukkan password"
                    >
                </div>

                <button type="submit" class="login-button">
                    MASUK KE OTS
                </button>
            </form>

            <div class="security-note">
                <span class="security-dot"></span>
                Protected Operational Access
            </div>
        </section>

        <footer class="footer">
            IntelliGate &nbsp;·&nbsp; SECURE. SIMPLE. SEAMLESS.
            <div style="margin-top:8px;font-weight:500;letter-spacing:0">
                &copy; {{ date('Y') }} IntelliGate System
            </div>
        </footer>

    </main>
</body>
</html>
