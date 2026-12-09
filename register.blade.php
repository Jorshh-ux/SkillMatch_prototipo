<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro - CBTis 286</title>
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
        select { width: 100%; padding: 10px 14px; border-radius: 10px; border: 1px solid var(--border); background: var(--bg); font-family: inherit; font-size: 14px; }
        .row { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }
        .btn-vino { width: 100%; background: var(--vino); color: #fff; border: none; padding: 12px; border-radius: 10px; font-family: inherit; font-weight: 700; font-size: 14px; cursor: pointer; margin-top: 8px; }
        .error { background: #f8d7da; color: #721c24; padding: 10px; border-radius: 8px; font-size: 13px; margin-bottom: 16px; }
    </style>
</head>
<body>
    <div class="card">
        <div style="text-align: center; margin-bottom: 20px;">
            <span style="color: var(--dorado); font-weight: 700; font-size: 12px;">EDU CONNECT</span>
            <h2>Crear Cuenta</h2>
            <p style="font-size: 13px; color: #666;">Selecciona tu perfil para comenzar</p>
        </div>

        @if($errors->any())
            <div class="error">
                @foreach($errors->all() as $err) <div>• {{ $err }}</div> @endforeach
            </div>
        @endif

        <form action="{{ route('register') }}" method="POST">
            @csrf
            <div class="form-group">
                <label>Tipo de cuenta</label>
                <select name="role" id="roleSelect" required onchange="toggleFields()">
                    <option value="alumno" {{ old('role', request('role')) == 'alumno' ? 'selected' : '' }}>Alumno Activo</option>
                    <option value="egresado" {{ old('role', request('role')) == 'egresado' ? 'selected' : '' }}>Egresado</option>
                    <option value="empresa" {{ old('role', request('role')) == 'empresa' ? 'selected' : '' }}>Empresa / Institución</option>
                </select>
            </div>

            <!-- CAMPOS ALUMNO / EGRESADO -->
            <div id="fieldsEstudiante">
                <div class="row">
                    <div class="form-group"><label>Nombre(s)</label><input type="text" name="nombre" value="{{ old('nombre') }}"></div>
                    <div class="form-group"><label>Apellidos</label><input type="text" name="apellidos" value="{{ old('apellidos') }}"></div>
                </div>
                <div class="row">
                    <div class="form-group"><label>Matrícula / No. Control</label><input type="text" name="matricula" value="{{ old('matricula') }}"></div>
                    <div class="form-group" id="campoSemestre"><label>Semestre</label><input type="number" name="semestre" min="1" max="12" value="{{ old('semestre', 5) }}"></div>
                </div>
                <div class="form-group">
                    <label>Especialidad / Carrera</label>
                    <select name="carrera_id">
                        @foreach($carreras as $c)
                            <option value="{{ $c->id }}">{{ $c->nombre }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <!-- CAMPOS EMPRESA -->
            <div id="fieldsEmpresa" style="display: none;">
                <div class="form-group"><label>Nombre Comercial</label><input type="text" name="nombre_comercial" value="{{ old('nombre_comercial') }}"></div>
                <div class="row">
                    <div class="form-group"><label>Razón Social</label><input type="text" name="razon_social" value="{{ old('razon_social') }}"></div>
                    <div class="form-group"><label>RFC</label><input type="text" name="rfc" maxlength="13" value="{{ old('rfc') }}"></div>
                </div>
            </div>

            <!-- DATOS DE ACCESO COMUNES -->
            <div class="form-group"><label>Correo electrónico</label><input type="email" name="email" value="{{ old('email') }}" required></div>
            <div class="row">
                <div class="form-group"><label>Contraseña</label><input type="password" name="password" required></div>
                <div class="form-group"><label>Confirmar contraseña</label><input type="password" name="password_confirmation" required></div>
            </div>

            <button type="submit" class="btn-vino">Registrarme</button>
        </form>

        <div style="text-align: center; margin-top: 18px; font-size: 13px; color: #666;">
            ¿Ya tienes cuenta? <a href="{{ route('login') }}" style="color: var(--vino); font-weight: 700;">Inicia sesión</a>
        </div>
    </div>

    <script>
        function toggleFields() {
            const role = document.getElementById('roleSelect').value;
            document.getElementById('fieldsEstudiante').style.display = (role === 'empresa') ? 'none' : 'block';
            document.getElementById('fieldsEmpresa').style.display = (role === 'empresa') ? 'block' : 'none';
            document.getElementById('campoSemestre').style.display = (role === 'alumno') ? 'block' : 'none';
        }
        toggleFields();
    </script>
</body>
</html>
