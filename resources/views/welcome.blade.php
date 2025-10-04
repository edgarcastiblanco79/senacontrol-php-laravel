<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>SENA Control — Inicio</title>

  {{-- Tailwind vía CDN (rápido para una landing) --}}
  <script src="https://cdn.tailwindcss.com"></script>

  <style>
    /* fondo suave con círculos/gradiantes al estilo Laravel */
    .bg-radial {
      position: fixed;
      inset: 0;
      pointer-events: none;
      z-index: -1;
    }
    .bg-radial::before,
    .bg-radial::after {
      content: "";
      position: absolute;
      border-radius: 9999px;
      filter: blur(70px);
      opacity: .25;
    }
    .bg-radial::before {
      width: 48rem; height: 48rem;
      left: -12rem; top: -10rem;
      background: radial-gradient(closest-side, #ef4444, transparent 65%);
    }
    .bg-radial::after {
      width: 42rem; height: 42rem;
      right: -10rem; bottom: -12rem;
      background: radial-gradient(closest-side, #fb7185, transparent 65%);
    }
  </style>
</head>
<body class="antialiased bg-slate-50 text-slate-900">
  <div class="bg-radial"></div>

  {{-- NAVBAR --}}
  <header class="relative">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="flex items-center justify-between h-20">
        <a href="{{ url('/') }}" class="flex items-center gap-3">
          <img
            src="{{ asset('images/logo-sena.png') }}"
            alt="SENA"
            class="h-9 w-auto"
          />
          <span class="sr-only">Inicio</span>
        </a>

        <nav class="flex items-center gap-3">
          <a href="{{ route('login') }}"
             class="hidden sm:inline-flex items-center rounded-full px-4 py-2 text-sm font-semibold bg-slate-900 text-white hover:bg-slate-800 transition">
            Iniciar sesión
          </a>
        </nav>
      </div>
    </div>
  </header>

  {{-- HERO / TARJETA PRINCIPAL --}}
  <main class="relative py-8 sm:py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <section class="bg-white/90 backdrop-blur rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="grid lg:grid-cols-2">
          {{-- Lado izquierdo: texto + ctas --}}
          <div class="p-6 sm:p-10 lg:p-12">
            <span class="inline-flex items-center gap-2 text-xs font-semibold uppercase tracking-widest text-slate-600">
              <svg class="h-3.5 w-3.5 text-rose-500" viewBox="0 0 24 24" fill="currentColor">
                <circle cx="12" cy="12" r="12"/>
              </svg>
              Página de inicio
            </span>

            <h1 class="mt-5 text-3xl sm:text-4xl lg:text-5xl font-extrabold leading-tight text-slate-900">
              ¡Bienvenidos al sistema de registro y control de&nbsp;computadores!
            </h1>

            <p class="mt-5 text-slate-600 text-base sm:text-lg max-w-prose">
              Administra usuarios, vehículos y equipos de manera simple.
              Empieza iniciando sesión o crea una cuenta para solicitar activación.
            </p>

            <div class="mt-8 flex flex-wrap gap-3">
                <a href="https://www.sena.edu.co/es-co/Paginas/default.aspx"
                    target="_blank"
                    class="inline-flex items-center justify-center rounded-xl px-5 py-3 text-sm font-semibold bg-slate-900 text-white hover:bg-slate-800 shadow-sm">
                    Ir al SENA
                </a>
            </div>
          </div>

          {{-- Lado derecho: imagen --}}
          <div class="relative bg-slate-100 flex justify-center items-center h-[500px] md:h-[600px]">
            <img src="{{ asset('images/fondo-walpapper-dos.jpg') }}" alt="SENA Control" class="rounded-xl shadow-lg object-cover h-full w-auto">
          </div>
        </div>
      </section>

      {{-- Bloques rápidos (opcionales) --}}
      <div class="mt-8 grid md:grid-cols-3 gap-4">
        <div class="rounded-xl border border-slate-200 bg-white p-5">
          <div class="text-slate-900 font-semibold">Usuarios</div>
          <p class="text-sm text-slate-600 mt-1">Gestiona el registro y estado de los usuarios.</p>
        </div>
        <div class="rounded-xl border border-slate-200 bg-white p-5">
          <div class="text-slate-900 font-semibold">Vehículos</div>
          <p class="text-sm text-slate-600 mt-1">Control de vehículos asignados a usuarios.</p>
        </div>
        <div class="rounded-xl border border-slate-200 bg-white p-5">
          <div class="text-slate-900 font-semibold">Equipos</div>
          <p class="text-sm text-slate-600 mt-1">Inventario de equipos y dispositivos.</p>
        </div>
      </div>
    </div>
  </main>

  {{-- FOOTER --}}
  <footer class="py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center text-sm text-slate-500">
      © {{ date('Y') }} SENA Control. Todos los derechos reservados.
    </div>
  </footer>
</body>
</html>
