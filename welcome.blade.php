<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EDU CONNECT - Vinculación y Talento</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
    <style>
        :root { 
            --vino: #5B0F2E; 
            --vino-dark: #3b091e; 
            --dorado: #C9A227; 
            --dorado-light: #fdf6e3; 
            --bg: #f2f0eb; 
            --text: #1a1a1a; 
            --muted: #666666; 
            --border: #e0ddd5; 
            --white: #ffffff;
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Inter', sans-serif; background: var(--bg); color: var(--text); }
        h1, h2, h3, .serif { font-family: 'Plus Jakarta Sans', sans-serif; font-weight: 700; letter-spacing: -0.02em; }

        /* NAVBAR */
        .navbar { background: var(--vino); color: var(--white); padding: 18px 40px; display: flex; justify-content: space-between; align-items: center; width: 100%; }
        .brand-title { font-size: 22px; font-family: 'Plus Jakarta Sans', sans-serif; }
        .brand-sub { font-size: 12px; opacity: 0.8; margin-left: 8px; font-family: 'Inter', sans-serif; }

        /* BOTONES */
        .btn { display: inline-flex; align-items: center; justify-content: center; padding: 10px 20px; border-radius: 10px; font-weight: 600; font-size: 14px; text-decoration: none; transition: 0.2s; font-family: 'Inter', sans-serif; cursor: pointer; }
        .btn-dorado { background: var(--dorado); color: var(--white); }
        .btn-dorado:hover { opacity: 0.9; }
        .btn-outline-light { border: 1.5px solid rgba(255,255,255,0.4); color: var(--white); background: transparent; }
        .btn-outline-light:hover { background: rgba(255,255,255,0.1); }
        .btn-white { background: var(--white); color: var(--vino); }
        .btn-white:hover { background: #f8f7f5; }

        /* HERO */
        .hero { background: linear-gradient(135deg, var(--vino-dark), var(--vino)); color: var(--white); padding: 80px 24px; text-align: center; width: 100%; }
        .hero-badge { background: rgba(201,162,39,0.2); color: var(--dorado); padding: 6px 14px; border-radius: 50px; font-size: 12px; font-weight: 700; display: inline-block; margin-bottom: 16px; }
        .hero h1 { font-size: 42px; max-width: 780px; margin: 0 auto 16px; line-height: 1.2; }
        .hero p { font-size: 16px; max-width: 650px; margin: 0 auto 32px; opacity: 0.85; line-height: 1.6; }

        /* CONTENEDOR SECCIÓN */
        .container { max-width: 1150px; margin: 60px auto; padding: 0 24px; }
        .section-header { text-align: center; margin-bottom: 40px; }
        .section-header h2 { font-size: 32px; color: var(--vino); }
        .section-header p { color: var(--muted); margin-top: 6px; font-size: 15px; }

        /* GRID DE MODALIDADES */
        .grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 24px; }
        .card { background: var(--white); border-radius: 16px; border: 1px solid var(--border); padding: 26px; display: flex; flex-direction: column; justify-content: space-between; box-shadow: 0 4px 15px rgba(0,0,0,0.02); }
        .card h3 { color: var(--vino); font-size: 20px; margin-bottom: 12px; }
        .card p { font-size: 14px; color: var(--muted); line-height: 1.6; margin-bottom: 20px; }
        .badge-horas { background: var(--dorado-light); color: var(--dorado); font-size: 12px; font-weight: 700; padding: 6px 12px; border-radius: 8px; width: fit-content; }
    </style>
</head>
<body>

    <!-- NAVBAR -->
    <nav class="navbar">
        <div>
            <span class="brand-title">EDU CONNECT</span>
            <span class="brand-sub">Plataforma de Vinculación</span>
        </div>
        <div style="display: flex; gap: 12px;">
            @auth
                <a href="{{ url('/' . (auth()->user()->role->nombre === 'egresado' ? 'estudiante' : auth()->user()->role->nombre) . '/dashboard') }}" class="btn btn-dorado">Ir a mi Panel</a>
            @else
                <a href="{{ route('login') }}" class="btn btn-outline-light">Iniciar Sesión</a>
                <a href="{{ route('register') }}" class="btn btn-dorado">Registrarse</a>
            @endauth
        </div>
    </nav>

    <!-- HERO PRINCIPAL -->
    <section class="hero">
        <span class="hero-badge">Vinculación Escolar y Bolsa de Trabajo</span>
        <h1>Impulsamos el futuro profesional de nuestros estudiantes y egresados</h1>
        <p>Conecta con empresas verificadas para realizar tu Servicio Social, Prácticas Profesionales, Educación Dual o dar el salto a tu primer empleo técnico.</p>
        <div style="display: flex; justify-content: center; gap: 14px; flex-wrap: wrap;">
            <a href="{{ route('register') }}?role=alumno" class="btn btn-dorado"> Soy Alumno / Egresado</a>
            <a href="{{ route('register') }}?role=empresa" class="btn btn-white"> Soy Empresa / Institución</a>
        </div>
    </section>

    <!-- MODALIDADES -->
    <section class="container">
        <div class="section-header">
            <h2>Modalidades de Participación</h2>
            <p>Conoce las opciones de vinculación según tu etapa académica</p>
        </div>

        <div class="grid">
            @foreach($modalidades as $mod)
                <div class="card">
                    <div>
                        <h3>{{ $mod->nombre }}</h3>
                        <p>{{ $mod->descripcion }}</p>
                    </div>
                    @if($mod->horas_requeridas)
                        <span class="badge-horas">{{ $mod->horas_requeridas }} horas requeridas</span>
                    @else
                        <span class="badge-horas"> Vinculación directa</span>
                    @endif
                </div>
            @endforeach
        </div>
    </section>

</body>
</html>