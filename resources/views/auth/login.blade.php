<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - SENA CONTROL</title>

    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,600&display=swap" rel="stylesheet" />

    <style>
        body { font-family: 'Figtree', ui-sans-serif, system-ui, sans-serif; margin:0; padding:0; overflow:hidden; }
        .login-container {
            position: relative; min-height: 100vh; display:flex; justify-content:center; align-items:center;
            background-image: url('https://las2orillas.co/wp-content/uploads/2023/11/sena-cursos-convocatoria.jpg');
            background-size: cover; background-position: center; background-repeat: no-repeat; color:#fff;
            text-shadow: 1px 1px 3px rgba(0,0,0,0.5);
        }
        .login-card {
            background-color: rgba(255,255,255,0.85); padding: 2.5rem; border-radius: 0.75rem;
            box-shadow: 0 10px 15px -3px rgba(0,0,0,0.1), 0 4px 6px -2px rgba(0,0,0,0.05);
            width: 100%; max-width: 400px; text-align: center; color:#333;
        }
        .input-group { display:flex; align-items:center; background:#f9fafb; border-radius:0.375rem; margin-bottom:1rem; padding:0.5rem 0.75rem; border:1px solid #d1d5db; }
        .input-group i { margin-right:0.75rem; color:#6b7280; }
        .input-group input { flex-grow:1; background:transparent; border:none; outline:none; padding:0.5rem 0; font-size:1rem; color:#333; }
        .btn-primary, .btn-secondary {
            background:#000; color:#fff; padding:0.75rem 1.5rem; border-radius:0.375rem; font-weight:600;
            text-transform:uppercase; width:100%; border:none; cursor:pointer; transition:background-color .3s ease;
        }
        .btn-primary:hover, .btn-secondary:hover { background:#333; }
        .btn-secondary { margin-top:1rem; }
        .whatsapp-button {
            position: fixed; bottom:1.5rem; right:1.5rem; background:#25D366; color:white; border-radius:50%;
            width:60px; height:60px; display:flex; justify-content:center; align-items:center; font-size:2rem;
            box-shadow:0 4px 8px rgba(0,0,0,0.2); z-index:1000; transition: transform .3s ease;
        }
        .whatsapp-button:hover { transform: scale(1.1); }
        .help-text { font-size: .875rem; color:#6b7280; margin-top:.5rem; text-align:right; width:100%; }
        .help-link { color:#4f46e5; text-decoration:none; transition: color .3s ease; }
        .help-link:hover { color:#4338ca; text-decoration:underline; }
        .sena-control-header { position:absolute; top:2rem; font-size:2.5rem; font-weight:bold; color:white; text-shadow:2px 2px 4px rgba(0,0,0,0.7); z-index:20; }

        /* Botón flotante para ir al inicio */
        .home-btn {
            position: absolute; top:1rem; left:1rem; z-index:30;
            background: rgba(255,255,255,.9); color:#111; border:1px solid rgba(0,0,0,.1);
            padding:.5rem .9rem; border-radius:.5rem; font-weight:600; display:flex; align-items:center; gap:.5rem;
            box-shadow: 0 4px 10px rgba(0,0,0,.1);
        }
        .home-btn:hover { background:#fff; }
    </style>
</head>
<body>
    <div class="login-container">

        <!-- Botón flotante para ir al inicio (welcome / raíz) -->
        <a href="{{ url('/') }}" class="home-btn">
            <i class="fas fa-home"></i> Ir al inicio
        </a>

        <h1 class="sena-control-header">SENA CONTROL</h1>

        <div class="login-card">
            <h2 class="text-xl font-semibold mb-6">INGRESO USUARIOS ACTIVADOS</h2>

            @if ($errors->any())
                <div class="mb-4 font-medium text-sm text-red-600">
                    {{ __('Whoops! Something went wrong.') }}
                </div>
                <ul class="mt-3 list-disc list-inside text-sm text-red-600">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            @endif

            @session('status')
                <div class="mb-4 font-medium text-sm text-green-600">
                    {{ $value }}
                </div>
            @endsession

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <div class="input-group">
                    <i class="fas fa-user"></i>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" placeholder="USUARIO" required autofocus autocomplete="username">
                </div>

                <div class="input-group">
                    <i class="fas fa-lock"></i>
                    <input id="password" type="password" name="password" placeholder="CONTRASEÑA" required autocomplete="current-password">
                </div>

                <div class="help-text">
                    ¿Tienes problemas? <a href="#" class="help-link">Solicita ayuda aquí</a>
                </div>

                <button type="submit" class="btn-primary mt-6">
                    VALIDAR DATOS
                </button>
            </form>

            <button type="button" class="btn-secondary" onclick="window.location='{{ route('register') }}'">
                ACTIVAR USUARIO
            </button>

            <!-- Enlace alternativo dentro de la tarjeta -->
            <div class="mt-4 text-sm">
                <a href="{{ url('/') }}" class="text-gray-700 hover:underline">← Ir al inicio</a>
            </div>
        </div>

        <a href="https://wa.me/XXXXXXXXXXX" target="_blank" class="whatsapp-button" aria-label="Contactar por WhatsApp">
            <i class="fab fa-whatsapp"></i>
        </a>
    </div>
</body>
</html>
