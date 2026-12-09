<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesión - CBTis 286</title>
   <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
    <style>
        :root { --vino: #5B0F2E; --dorado: #C9A227; --bg: #f2f0eb; --text: #1a1a1a; --border: #e0ddd5; }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Inter', sans-serif; background: var(--bg); color: var(--text); min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 20px; }
        .card { background: #fff; border-radius: 18px; border: 1px solid var(--border); padding: 32px; width: 100%; max-width: 420px; }
        h1, h2, h3, .serif, .topbar-brand, .page-title { font-family: 'Plus Jakarta Sans', sans-serif; font-weight: 700; letter-spacing: -0.02em; }
        .form-group { margin-bottom: 16px; }
        label { display: block; font-size: 13px; font-weight: 600; margin-bottom: 6px; }
        input { width: 100%; padding: 10px 14px; border-radius: 10px; border: 1px solid var(--border); background: var(--bg); font-family: inherit; font-size: 14px; }
        .btn-vino { width: 100%; background: var(--vino); color: #fff; border: none; padding: 12px; border-radius: 10px; font-family: inherit; font-weight: 700; font-size: 14px; cursor: pointer; margin-top: 8px; }
        .error { background: #f8d7da; color: #721c24; padding: 10px; border-radius: 8px; font-size: 13px; margin-bottom: 16px; }
    </style>
</head>
<body>
    <div class="card">
        <div style="text-align: center; margin-bottom: 24px;">
            <span style="color: var(--dorado); font-weight: 700; font-size: 12px; letter-spacing: 0.08em;">EDU CONNECT</span>
            <h2>Iniciar Sesión</h2>
            <p style="font-size: 13px; color: #666;">Accede como Alumno, Egresado, Empresa o Admin</p>
        </div>

        @if($errors->any())
            <div class="error">{{ $errors->first() }}</div>
        @endif
        @if(session('status'))
            <div style="background:#d1f0e0;color:#155724;padding:10px;border-radius:8px;font-size:13px;margin-bottom:16px;">{{ session('status') }}</div>
        @endif

        <form action="{{ route('login') }}" method="POST">
            @csrf
            <div class="form-group">
                <label>Correo electrónico</label>
                <input type="email" name="email" value="{{ old('email') }}" required placeholder="usuario@escuela.edu.mx">
            </div>
            <div class="form-group">
                <label>Contraseña</label>
                <input type="password" name="password" required placeholder="••••••••">
                <a href="{{ route('password.request') }}" style="display:inline-block;margin-top:8px;color:var(--vino);font-size:12px;">¿Olvidaste tu contraseña?</a>
            </div>
            <button type="submit" class="btn-vino">Entrar a la plataforma</button>
        </form>

        <div style="text-align: center; margin-top: 20px; font-size: 13px; color: #666;">
            ¿No tienes cuenta? <a href="{{ route('register') }}" style="color: var(--vino); font-weight: 700;">Regístrate aquí</a><br>
            <a href="{{ route('home') }}" style="color: #888; font-size: 12px; display: inline-block; margin-top: 10px;">← Volver al inicio</a>
        </div>
    </div>
</body>
</html>
