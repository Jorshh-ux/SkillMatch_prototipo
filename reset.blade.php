<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crear contraseña nueva - CBTis 286</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
    <style>
        *{box-sizing:border-box;margin:0;padding:0}body{font-family:Inter,sans-serif;background:#f2f0eb;color:#1a1a1a;min-height:100vh;display:flex;align-items:center;justify-content:center;padding:20px}.card{background:#fff;border:1px solid #e0ddd5;border-radius:18px;padding:32px;width:100%;max-width:440px}h1{font:700 24px 'Plus Jakarta Sans',sans-serif;color:#5B0F2E;margin-bottom:8px}p{font-size:13px;color:#666;line-height:1.5;margin-bottom:18px}label{display:block;font-size:13px;font-weight:600;margin-bottom:6px}input{width:100%;padding:10px 14px;border-radius:10px;border:1px solid #e0ddd5;background:#f2f0eb;font:14px Inter,sans-serif;margin-bottom:14px}.button{width:100%;background:#5B0F2E;color:#fff;border:0;padding:12px;border-radius:10px;font-weight:700;cursor:pointer}.error{background:#f8d7da;color:#721c24;padding:10px;border-radius:8px;font-size:13px;margin-bottom:14px}
    </style>
</head>
<body>
    <main class="card">
        <h1>Crear contraseña nueva</h1>
        <p>Elige una contraseña de al menos 8 caracteres.</p>
        @if($errors->any())<div class="error">{{ $errors->first() }}</div>@endif
        <form action="{{ route('password.update') }}" method="POST">
            @csrf
            <input type="hidden" name="token" value="{{ $token }}">
            <label for="email">Correo electrónico</label>
            <input id="email" type="email" name="email" value="{{ old('email', $email) }}" required autocomplete="email">
            <label for="password">Contraseña nueva</label>
            <input id="password" type="password" name="password" required minlength="8" autocomplete="new-password">
            <label for="password_confirmation">Confirmar contraseña</label>
            <input id="password_confirmation" type="password" name="password_confirmation" required minlength="8" autocomplete="new-password">
            <button class="button" type="submit">Actualizar contraseña</button>
        </form>
    </main>
</body>
</html>
