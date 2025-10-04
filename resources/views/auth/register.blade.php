<x-guest-layout>
    <style>
    body 
    {
            background-image: url('{{ asset('images/fondo-sena.png') }}');
            background-size: cover;
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100vh;
            margin: 0;
    }

    .register-card {
        background-color: rgba(255, 255, 255, 0.88);
        backdrop-filter: blur(6px);
        border-radius: 12px;
        padding: 2rem 2.5rem;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
        width: 100%;
        max-width: 600px;
    }
    .register-logo img {
        width: 90px;
        display: block;
        margin: 0 auto 1rem auto;
    }
    .register-card label {
        display: block;
        font-weight: 500;
        margin-bottom: 6px;
        color: #333;
    }
    .register-card input,
    .register-card select {
        margin-bottom: 1rem;
    }
    .btn-volver {
        background-color: #6c757d;
        color: white;
        border: none;
        border-radius: 6px;
        padding: 8px 16px;
        font-weight: 600;
        transition: background 0.3s;
    }
    .btn-volver:hover {
        background-color: #5a6268;
    }
</style>

    <div class="register-card mt-6">
        {{-- logo pequeño (opcional). Si tu layout ya pone un logo, quítalo. --}}
            <div class="flex justify-center mb-4">
                <img src="{{ asset('images/logo-sena.png') }}" alt="SENA" class="w-12 h-12">
            </div>

        <p class="text-sm text-center mb-4">
            Al registrarte tu cuenta quedará <strong class="text-yellow-600">INACTIVA</strong>.
            Un administrador deberá activarla antes de que puedas iniciar sesión.
        </p>

        {{-- Errores de validación --}}
        @if ($errors->any())
        <div class="mb-4 rounded-lg bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-700">
            <ul class="list-disc ms-5">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
            </ul>
        </div>
        @endif

        <form method="POST" action="{{ route('register') }}">
            @csrf

            <div class="grid grid-cols-2 gap-4">
                <!-- Nombre -->
                <div>
                    <label for="nombre">Nombre</label>
                    <input id="nombre" class="block w-full border-gray-300 rounded-md" type="text" name="nombre" value="{{ old('nombre') }}" required autofocus />
                </div>

                <!-- Apellido -->
                <div>
                    <label for="apellido">Apellido</label>
                    <input id="apellido" class="block w-full border-gray-300 rounded-md" type="text" name="apellido" value="{{ old('apellido') }}" required />
                </div>
            </div>

            <!-- Email -->
            <div>
                <label for="email">Email</label>
                <input id="email" class="block w-full border-gray-300 rounded-md" type="email" name="email" value="{{ old('email') }}" required />
            </div>

            <div class="grid grid-cols-2 gap-4">
                <!-- Tipo de documento -->
                <div>
                    <label for="tipo_documento">Tipo de Documento</label>
                    <select id="tipo_documento" name="tipo_documento" class="block w-full border-gray-300 rounded-md" required>
                        <option value="" disabled selected>-- Seleccione --</option>
                        <option value="CC">CC</option>
                        <option value="TI">TI</option>
                        <option value="PAS">PAS</option>
                        <option value="CCE">CCE</option>
                    </select>
                </div>

                <!-- Número de documento -->
                <div>
                    <label for="numero_documento">Número de Documento</label>
                    <input id="numero_documento" class="block w-full border-gray-300 rounded-md" type="text" name="numero_documento" value="{{ old('numero_documento') }}" required />
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <!-- Género -->
                <div>
                    <label for="genero">Género</label>
                    <select id="genero" name="genero" class="block w-full border-gray-300 rounded-md" required>
                        <option value="" disabled selected>-- Seleccione --</option>
                        <option value="Masculino">Masculino</option>
                        <option value="Femenino">Femenino</option>
                        <option value="Otro">Otro</option>
                    </select>
                </div>

                <!-- Fecha nacimiento -->
                <div>
                    <label for="fecha_nacimiento">Fecha de Nacimiento</label>
                    <input id="fecha_nacimiento" class="block w-full border-gray-300 rounded-md" type="date" name="fecha_nacimiento" value="{{ old('fecha_nacimiento') }}" required />
                </div>
            </div>

            <!-- Rol -->
            <div>
                <label for="id_rol">Rol</label>
                <select id="id_rol" name="id_rol" class="block w-full border-gray-300 rounded-md" required>
                    <option value="" disabled selected>-- Seleccione --</option>
                    <option value="1">Administrador</option>
                    <option value="2">Instructor</option>
                    <option value="3">Estudiante</option>
                    <option value="4">Otros</option>
                </select>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <!-- Contraseña -->
                <div>
                    <label for="password">Password</label>
                    <input id="password" class="block w-full border-gray-300 rounded-md" type="password" name="password" required />
                </div>

                <!-- Confirmar -->
                <div>
                    <label for="password_confirmation">Confirm Password</label>
                    <input id="password_confirmation" class="block w-full border-gray-300 rounded-md" type="password" name="password_confirmation" required />
                </div>
            </div>

            <div class="flex justify-between mt-4">
                <a href="{{ route('login') }}" class="btn-volver">Volver</a>

                <x-primary-button class="ml-4">
                    {{ __('CREAR CUENTA') }}
                </x-primary-button>
            </div>
        </form>
    </div>
</x-guest-layout>
