<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar sesión · SkillSync</title>
    <link rel="stylesheet" href="{{ asset('css/candidates.css') }}">
    <style>
        body { background: var(--page-bg); }
        .login-wrap { min-height: 100vh; display: grid; place-items: center; padding: 24px; }
        .login-card {
            width: 100%;
            max-width: 380px;
            padding: 34px 32px 30px;
            background: var(--panel);
            border: 1px solid var(--line);
            border-radius: 14px;
            box-shadow: var(--shadow);
        }
        .login-card .brand { font-size: 22px; font-weight: 800; margin-bottom: 4px; }
        .login-card .brand span { color: var(--primary); }
        .login-card h1 { margin: 0 0 4px; font-size: 17px; font-weight: 700; }
        .login-card p.sub { margin: 0 0 22px; color: var(--muted); font-size: 12px; }
        .login-card form { display: flex; flex-direction: column; gap: 16px; }
        .login-remember { display: flex; align-items: center; gap: 8px; font-size: 12px; color: #667085; }
        .login-remember input { width: 14px; height: 14px; min-height: 0; }
        .login-card .primary-btn { width: 100%; justify-content: center; min-height: 40px; border: 0; }
    </style>
</head>
<body>
<div class="login-wrap">
    <div class="login-card">
        <div class="brand">SkillSync<span>.</span></div>
        <h1>Iniciar sesión</h1>
        <p class="sub">Ingresa con tu cuenta para gestionar candidatos y postulaciones.</p>

        <form method="POST" action="{{ route('login.store') }}">
            @csrf

            <div class="field">
                <label for="email">Correo electrónico <span>*</span></label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" autocomplete="username" autofocus required>
                @error('email') <div class="field-error">{{ $message }}</div> @enderror
            </div>

            <div class="field">
                <label for="password">Contraseña <span>*</span></label>
                <input id="password" type="password" name="password" autocomplete="current-password" required>
                @error('password') <div class="field-error">{{ $message }}</div> @enderror
            </div>

            <label class="login-remember">
                <input type="checkbox" name="remember" value="1"> Mantener sesión iniciada
            </label>

            <button type="submit" class="primary-btn">Ingresar</button>
        </form>
    </div>
</div>
</body>
</html>
