<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Editar Equipo') }}
            </h2>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto">
            <div class="bg-white shadow sm:rounded-lg p-8">
                <h1 class="text-2xl font-bold mb-6 text-center">Editar Equipo</h1>

                {{-- Errores --}}
                @if ($errors->any())
                    <div class="mb-6 bg-red-100 border border-red-300 text-red-700 px-4 py-3 rounded">
                        <ul class="list-disc ml-6">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('equipos.update', $equipo) }}" method="POST" class="max-w-xl mx-auto">
                    @csrf
                    @method('PUT')

                    {{-- Número de serie --}}
                    <div class="mb-4">
                        <label class="block text-gray-700">Número de serie *</label>
                        <input type="text" name="numero_serie"
                               value="{{ old('numero_serie', $equipo->numero_serie) }}"
                               class="w-full border-gray-300 rounded-md shadow-sm focus:ring focus:ring-blue-200" required>
                    </div>

                    {{-- Marca / Referencia --}}
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-gray-700">Marca</label>
                            <input type="text" name="marca"
                                   value="{{ old('marca', $equipo->marca) }}"
                                   class="w-full border-gray-300 rounded-md shadow-sm focus:ring focus:ring-blue-200">
                        </div>
                        <div>
                            <label class="block text-gray-700">Referencia</label>
                            <input type="text" name="referencia"
                                   value="{{ old('referencia', $equipo->referencia) }}"
                                   class="w-full border-gray-300 rounded-md shadow-sm focus:ring focus:ring-blue-200">
                        </div>
                    </div>

                    {{-- Tipo / Color --}}
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mt-4">
                        <div>
                            <label class="block text-gray-700">Tipo</label>
                            <input type="text" name="tipo"
                                   value="{{ old('tipo', $equipo->tipo) }}"
                                   class="w-full border-gray-300 rounded-md shadow-sm focus:ring focus:ring-blue-200"
                                   placeholder="Laptop, PC, Tablet...">
                        </div>
                        <div>
                            <label class="block text-gray-700">Color</label>
                            <input type="text" name="color"
                                   value="{{ old('color', $equipo->color) }}"
                                   class="w-full border-gray-300 rounded-md shadow-sm focus:ring focus:ring-blue-200">
                        </div>
                    </div>

                    {{-- Propietario actual --}}
                    <div class="mt-6">
                        <h3 class="text-sm font-semibold text-gray-700 mb-1">Propietario actual</h3>
                        @if($equipo->usuario)
                            <input type="text" readonly
                                   class="w-full border-gray-300 rounded-md shadow-sm bg-gray-50 text-gray-700"
                                   value="{{ $equipo->usuario->nombre }} {{ $equipo->usuario->apellido }} ({{ $equipo->usuario->email }})">
                        @else
                            <div class="text-sm text-gray-500 italic">Sin propietario asignado.</div>
                        @endif
                    </div>

                    {{-- Buscar / cambiar propietario --}}
                    <div class="mt-4">
                        <label for="doc_prop" class="block text-gray-700">
                            Cambiar propietario (opcional) — Buscar por número de documento
                        </label>

                        <div class="flex gap-2">
                            <input type="text" id="doc_prop" placeholder="Ej: 1001001001"
                                   class="w-full border-gray-300 rounded-md shadow-sm focus:ring focus:ring-blue-200">
                            <button type="button" id="btnBuscar"
                                    class="px-4 py-2 text-white bg-blue-600 hover:bg-blue-700 rounded">
                                Buscar
                            </button>
                            <button type="button" id="btnQuitar"
                                     class="px-4 py-2 text-gray-700 bg-gray-200 hover:bg-gray-300 rounded">
                                Quitar
                            </button>
                        </div>

                        <div id="resultado" class="mt-2 text-sm text-gray-700"></div>

                        {{-- hidden con el propietario --}}
                        <input type="hidden" name="id_usuario" id="id_usuario"
                               value="{{ old('id_usuario', $equipo->id_usuario) }}">

                        <p class="text-xs text-gray-500 mt-1">
                            Si dejas el documento vacío y no presionas “Buscar”, el propietario se mantiene igual.
                            Si presionas “Quitar”, se eliminará la asignación.
                        </p>
                    </div>

                    {{-- Acciones --}}
                    <div class="flex justify-between mt-6">
                        <a href="{{ route('equipos.index') }}"
                           class="px-5 py-2.5 text-white bg-red-600 hover:bg-red-700 rounded-lg text-sm">
                            Cancelar
                        </a>
                        <button type="submit"
                                class="px-5 py-2.5 text-white bg-green-600 hover:bg-green-700 rounded-lg text-sm">
                            Actualizar
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- JS --}}
    <script>
        (function () {
            const inputDoc = document.getElementById('doc_prop');
            const btnBuscar = document.getElementById('btnBuscar');
            const btnQuitar = document.getElementById('btnQuitar');
            const salida = document.getElementById('resultado');
            const inputIdUsuario = document.getElementById('id_usuario');

            async function buscar() {
                const doc = (inputDoc.value || '').trim();
                salida.textContent = 'Buscando...';

                if (!doc) {
                    salida.textContent = 'Ingresa un número de documento.';
                    return;
                }

                try {
                    const url = `{{ route('usuarios.buscarDocumento') }}?numero_documento=${encodeURIComponent(doc)}`;
                    const res = await fetch(url, { headers: { 'Accept': 'application/json' } });
                    const data = await res.json();

                    if (data.found && data.usuario) {
                        inputIdUsuario.value = data.usuario.id_usuario;
                        salida.innerHTML = `
                            <span class="text-emerald-700 font-medium">Encontrado:</span>
                            ${data.usuario.nombre} ${data.usuario.apellido}
                            <span class="text-gray-500">(${data.usuario.email})</span>
                        `;
                    } else {
                        inputIdUsuario.value = '';
                        salida.innerHTML = `<span class="text-red-700">No se encontró un usuario con ese documento.</span>`;
                    }
                } catch (e) {
                    console.error(e);
                    salida.innerHTML = `<span class="text-red-700">Error buscando el usuario.</span>`;
                }
            }

            function quitar() {
                inputDoc.value = '';
                inputIdUsuario.value = '';
                salida.innerHTML = `<span class="text-amber-700">Se eliminará el propietario al guardar.</span>`;
            }

            btnBuscar.addEventListener('click', buscar);
            btnQuitar.addEventListener('click', quitar);
            inputDoc.addEventListener('keydown', (e) => {
                if (e.key === 'Enter') { e.preventDefault(); buscar(); }
            });
        })();
    </script>
</x-app-layout>
