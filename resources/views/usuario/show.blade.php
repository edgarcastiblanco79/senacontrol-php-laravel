<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Detalle del Usuario') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-6">
                <h3 class="text-lg font-bold mb-4 text-gray-800">Información del Usuario</h3>

                <ul class="divide-y divide-gray-200 text-gray-700">
                    <li class="py-2"><strong>ID:</strong> {{ $usuario->id_usuario }}</li>
                    <li class="py-2"><strong>Nombre:</strong> {{ $usuario->nombre }} {{ $usuario->apellido }}</li>
                    <li class="py-2"><strong>Email:</strong> {{ $usuario->email }}</li>
                    <li class="py-2"><strong>Tipo Documento:</strong> {{ $usuario->tipo_documento }}</li>
                    <li class="py-2"><strong>Número Documento:</strong> {{ $usuario->numero_documento }}</li>
                    <li class="py-2"><strong>Género:</strong> {{ $usuario->genero }}</li>
                    <li class="py-2"><strong>Fecha Nacimiento:</strong> {{ optional($usuario->fecha_nacimiento)->format('d/m/Y') }}</li>
                    <li class="py-2"><strong>Estatus:</strong> {{ $usuario->estatus }}</li>
                    <li class="py-2"><strong>Rol:</strong>
                        @if($usuario->id_rol == 1)
                            Administrador
                        @elseif($usuario->id_rol == 2)
                            Instructor
                        @elseif($usuario->id_rol == 3)
                            Estudiante
                        @endif
                    </li>
                </ul>

                <div class="mt-6 flex space-x-2">
                    <a href="{{ route('usuario.index') }}" 
                       class="px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700">
                        Volver
                    </a>

                    <a href="{{ route('usuario.edit', $usuario->id_usuario) }}" 
                       class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                        Editar
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
