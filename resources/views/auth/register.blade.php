
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TaskFlow - Hesap Oluştur</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 25px;
            background: #0b1120;
            color: #fff;
        }

        .background {
            position: fixed;
            width: 500px;
            height: 500px;
            background: #4f46e5;
            filter: blur(180px);
            opacity: 0.18;
            top: -180px;
            right: -100px;
            pointer-events: none;
        }

        .background-two {
            position: fixed;
            width: 400px;
            height: 400px;
            background: #2563eb;
            filter: blur(180px);
            opacity: 0.15;
            bottom: -180px;
            left: -100px;
            pointer-events: none;
        }

        .auth-container {
            width: 100%;
            max-width: 440px;
            position: relative;
            z-index: 1;
        }

        .logo {
            text-align: center;
            margin-bottom: 30px;
        }

        .logo-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 52px;
            height: 52px;
            border-radius: 16px;
            background: linear-gradient(135deg, #6366f1, #3b82f6);
            font-size: 25px;
            font-weight: 800;
            margin-bottom: 12px;
            box-shadow: 0 8px 30px rgba(79, 70, 229, 0.3);
        }

        .logo h1 {
            font-size: 27px;
            font-weight: 800;
            letter-spacing: -1px;
        }

        .logo h1 span {
            color: #818cf8;
        }

        .auth-card {
            background: rgba(21, 30, 50, 0.88);
            border: 1px solid rgba(255,255,255,0.08);
            border-radius: 20px;
            padding: 38px;
            box-shadow: 0 25px 70px rgba(0,0,0,0.3);
        }

        .auth-card h2 {
            font-size: 25px;
            margin-bottom: 9px;
            font-weight: 700;
        }

        .subtitle {
            color: #94a3b8;
            font-size: 14px;
            margin-bottom: 27px;
            line-height: 1.6;
        }

        .form-group {
            margin-bottom: 17px;
        }

        label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: #cbd5e1;
            margin-bottom: 9px;
        }

        input {
            width: 100%;
            padding: 14px 15px;
            border: 1px solid #334155;
            border-radius: 10px;
            background: #0f172a;
            color: #fff;
            font-size: 14px;
            font-family: inherit;
            outline: none;
            transition: 0.2s;
        }

        input::placeholder {
            color: #64748b;
        }

        input:focus {
            border-color: #6366f1;
            box-shadow: 0 0 0 3px rgba(99,102,241,0.15);
        }

        .field-error {
            display: block;
            color: #fca5a5;
            font-size: 12px;
            margin-top: 7px;
        }

        .submit-button {
            width: 100%;
            padding: 15px;
            border: none;
            border-radius: 10px;
            background: linear-gradient(135deg, #6366f1, #3b82f6);
            color: white;
            font-size: 15px;
            font-weight: 700;
            cursor: pointer;
            transition: 0.2s;
            font-family: inherit;
            margin-top: 7px;
        }

        .submit-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(79,70,229,0.35);
        }

        .auth-footer {
            text-align: center;
            color: #94a3b8;
            font-size: 13px;
            margin-top: 25px;
        }

        .auth-footer a {
            color: #818cf8;
            text-decoration: none;
            font-weight: 700;
            margin-left: 4px;
        }

        .auth-footer a:hover {
            color: #a5b4fc;
        }

        @media (max-width: 480px) {
            .auth-card {
                padding: 28px 22px;
            }

            .auth-card h2 {
                font-size: 23px;
            }
        }
    </style>
</head>
<body>

    <div class="background"></div>
    <div class="background-two"></div>

    <div class="auth-container">

        <div class="logo">
            <div class="logo-icon">T</div>
            <h1>Task<span>Flow</span></h1>
        </div>

        <div class="auth-card">

            <h2>Hesabını oluştur</h2>
            <p class="subtitle">TaskFlow ile projelerini ve görevlerini tek bir yerden yönet.</p>

            <form action="{{ route('register') }}" method="POST">
                @csrf

                <div class="form-group">
                    <label for="name">Ad Soyad</label>
                    <input
                        type="text"
                        id="name"
                        name="name"
                        placeholder="Adınız ve soyadınız"
                        value="{{ old('name') }}"
                        required
                        autocomplete="name"
                    >
                    @error('name')
                        <span class="field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="email">E-posta adresi</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        placeholder="ornek@email.com"
                        value="{{ old('email') }}"
                        required
                        autocomplete="email"
                    >
                    @error('email')
                        <span class="field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="password">Şifre</label>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="En az 8 karakter"
                        required
                        autocomplete="new-password"
                    >
                    @error('password')
                        <span class="field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="password_confirmation">Şifre Tekrar</label>
                    <input
                        type="password"
                        id="password_confirmation"
                        name="password_confirmation"
                        placeholder="Şifrenizi tekrar girin"
                        required
                        autocomplete="new-password"
                    >
                </div>

                <button type="submit" class="submit-button">
                    Hesap Oluştur →
                </button>
            </form>

            <div class="auth-footer">
                Zaten hesabın var mı?
                <a href="{{ route('login') }}">Giriş yap</a>
            </div>

        </div>
    </div>

</body>
</html>
