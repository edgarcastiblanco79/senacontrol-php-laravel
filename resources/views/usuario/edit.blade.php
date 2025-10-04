<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Editar Usuario') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-6">

                <form method="POST" action="{{ route('usuario.update', $usuario->id_usuario) }}">
                    @csrf
                    @method('PUT')

                    {{-- Nombre --}}
                    <div class="mb-4">
                        <label for="nombre" class="block text-sm font-medium text-gray-700">Nombre</label>
                        <input type="text" name="nombre" id="nombre"
                            value="{{ old('nombre', $usuario->nombre) }}"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                    </div>

                    {{-- Apellido --}}
                    <div class="mb-4">
                        <label for="apellido" class="block text-sm font-medium text-gray-700">Apellido</label>
                        <input type="text" name="apellido" id="apellido"
                            value="{{ old('apellido', $usuario->apellido) }}"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                    </div>

                    {{-- Email --}}
                    <div class="mb-4">
                        <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
                        <input type="email" name="email" id="email"
                            value="{{ old('email', $usuario->email) }}"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                    </div>

                    {{-- Contraseña --}}
                    <div class="mb-4">
                        <label for="contrasena" class="block text-sm font-medium text-gray-700">
                            Contraseña (déjala en blanco si no deseas cambiarla)
                        </label>
                        <input type="password" name="contrasena" id="contrasena"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                    </div>

                    {{-- Tipo de Documento (un solo select) --}}
                    <div class="mb-4">
                        <label for="tipo_documento" class="block text-sm font-medium text-gray-700">Tipo de Documento</label>
                        <select name="tipo_documento" id="tipo_documento"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                            <option value="">-- Seleccione --</option>
                            <option value="CC"  {{ old('tipo_documento', $usuario->tipo_documento) == 'CC'  ? 'selected' : '' }}>Cédula de Ciudadanía</option>
                            <option value="CCE" {{ old('tipo_documento', $usuario->tipo_documento) == 'CCE' ? 'selected' : '' }}>Cédula de Extranjería</option>
                            <option value="TI"  {{ old('tipo_documento', $usuario->tipo_documento) == 'TI'  ? 'selected' : '' }}>Tarjeta de Identidad</option>
                            <option value="PAS" {{ old('tipo_documento', $usuario->tipo_documento) == 'PAS' ? 'selected' : '' }}>Pasaporte</option>
                            <option value="NIT" {{ old('tipo_documento', $usuario->tipo_documento) == 'NIT' ? 'selected' : '' }}>NIT</option>
                        </select>
                    </div>

                    {{-- Número de Documento (muestra el actual) --}}
                    <div class="mb-4">
                        <label for="numero_documento" class="block text-sm font-medium text-gray-700">Número de Documento</label>
                        <input type="text" name="numero_documento" id="numero_documento"
                            value="{{ old('numero_documento', $usuario->numero_documento) }}"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                    </div>

                    {{-- Género --}}
                    <div class="mb-4">
                        <label for="genero" class="block text-sm font-medium text-gray-700">Género</label>
                        <select name="genero" id="genero" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                            <option value="">-- Seleccione --</option>
                            <option value="Masculino" {{ old('genero', $usuario->genero) == 'Masculino' ? 'selected' : '' }}>Masculino</option>
                            <option value="Femenino" {{ old('genero', $usuario->genero) == 'Femenino' ? 'selected' : '' }}>Femenino</option>
                            <option value="Otro" {{ old('genero', $usuario->genero) == 'Otro' ? 'selected' : '' }}>Otro</option>
                        </select>
                    </div>

                    {{-- Fecha de Nacimiento --}}
                    <div class="mb-4">
                        <label for="fecha_nacimiento" class="block text-sm font-medium text-gray-700">Fecha de Nacimiento</label>
                        <input type="date" name="fecha_nacimiento" id="fecha_nacimiento"
                            value="{{ old('fecha_nacimiento', optional($usuario->fecha_nacimiento)->format('Y-m-d')) }}"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                    </div>

                    {{-- Estatus --}}
                    <div class="mb-4">
                        <label for="estatus" class="block text-sm font-medium text-gray-700">Estatus</label>
                        <select name="estatus" id="estatus" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                            <option value="Activo" {{ old('estatus', $usuario->estatus) == 'Activo' ? 'selected' : '' }}>Activo</option>
                            <option value="Inactivo" {{ old('estatus', $usuario->estatus) == 'Inactivo' ? 'selected' : '' }}>Inactivo</option>
                        </select>
                    </div>

                    {{-- Rol --}}
                    <div class="mb-4">
                        <label for="id_rol" class="block text-sm font-medium text-gray-700">Rol</label>
                        <select name="id_rol" id="id_rol" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                            <option value="">-- Seleccione un Rol --</option>
                            <option value="1" {{ old('id_rol', $usuario->id_rol) == 1 ? 'selected' : '' }}>Administrador</option>
                            <option value="2" {{ old('id_rol', $usuario->id_rol) == 2 ? 'selected' : '' }}>Instructor</option>
                            <option value="3" {{ old('id_rol', $usuario->id_rol) == 3 ? 'selected' : '' }}>Estudiante</option>
                        </select>
                    </div>

                    {{-- Botón --}}
                    <div class="mt-6 flex space-x-2">
                        {{-- Botón Actualizar --}}
                        <button type="submit"
                            class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700">
                            Actualizar
                        </button>

                        {{-- Botón Cancelar (rojo) --}}
                        <a href="{{ route('usuario.index') }}"
                            class="px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700">
                            Cancelar
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
