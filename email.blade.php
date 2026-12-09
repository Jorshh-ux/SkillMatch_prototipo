<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recuperar contraseña - CBTis 286</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
    <style>
        *{box-sizing:border-box;margin:0;padding:0}body{font-family:Inter,sans-serif;background:#f2f0eb;color:#1a1a1a;min-height:100vh;display:flex;align-items:center;justify-content:center;padding:20px}.card{background:#fff;border:1px solid #e0ddd5;border-radius:18px;padding:32px;width:100%;max-width:440px}h1{font:700 24px 'Plus Jakarta Sans',sans-serif;color:#5B0F2E;margin-bottom:8px}p{font-size:13px;color:#666;line-height:1.5;margin-bottom:18px}label{display:block;font-size:13px;font-weight:600;margin-bottom:6px}input{width:100%;padding:10px 14px;border-radius:10px;border:1px solid #e0ddd5;background:#f2f0eb;font:14px Inter,sans-serif;margin-bottom:14px}.button{width:100%;background:#5B0F2E;color:#fff;border:0;padding:12px;border-radius:10px;font-weight:700;cursor:pointer}.error{background:#f8d7da;color:#721c24;padding:10px;border-radius:8px;font-size:13px;margin-bottom:14px}.status{background:#d1f0e0;color:#155724;padding:10px;border-radius:8px;font-size:13px;margin-bottom:14px}a{display:block;text-align:center;color:#5B0F2E;font-size:13px;margin-top:16px}
    </style>
</head>
<body>
    <main class="card">
        <h1>Recuperar contraseña</h1>
        <p>Escribe el correo de tu cuenta y te enviaremos instrucciones para crear una contraseña nueva.</p>
        @if($errors->any())<div class="error">{{ $errors->first() }}</div>@endif
        @if(session('status'))<div class="status">{{ session('status') }}</div>@endif
        <form action="{{ route('password.email') }}" method="POST">
            @csrf
            <label for="email">Correo electrónico</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="email">
            <button class="button" type="submit">Enviar instrucciones</button>
        </form>
        <a href="{{ route('login') }}">Volver al inicio de sesión</a>
    </main>
</body>
</html>
