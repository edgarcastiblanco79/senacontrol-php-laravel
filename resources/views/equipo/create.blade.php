<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Crear Equipo</h2>
            <a href="{{ route('equipos.index') }}" class="px-3 py-2 bg-gray-600 text-white rounded hover:bg-gray-700">Volver</a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto">
            <div class="bg-white shadow sm:rounded-lg p-8">
                <h1 class="text-2xl font-bold mb-6 text-center">Nuevo Equipo</h1>

                @if ($errors->any())
                    <div class="mb-6 bg-red-100 border border-red-300 text-red-700 px-4 py-3 rounded">
                        <ul class="list-disc ml-6">
                            @foreach ($errors->all() as $error) <li>{{ $error }}</li> @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('equipos.store') }}" method="POST" class="max-w-xl mx-auto">
                    @csrf

                    <div class="mb-4">
                        <label class="block text-gray-700">Número de serie *</label>
                        <input type="text" name="numero_serie" value="{{ old('numero_serie') }}"
                               class="w-full border-gray-300 rounded-md shadow-sm focus:ring focus:ring-blue-200" required>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-gray-700">Marca</label>
                            <input type="text" name="marca" value="{{ old('marca') }}"
                                   class="w-full border-gray-300 rounded-md shadow-sm focus:ring focus:ring-blue-200">
                        </div>
                        <div>
                            <label class="block text-gray-700">Referencia</label>
                            <input type="text" name="referencia" value="{{ old('referencia') }}"
                                   class="w-full border-gray-300 rounded-md shadow-sm focus:ring focus:ring-blue-200">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mt-4">
                        <div>
                            <label class="block text-gray-700">Tipo</label>
                            <input type="text" name="tipo" value="{{ old('tipo') }}"
                                   class="w-full border-gray-300 rounded-md shadow-sm focus:ring focus:ring-blue-200"
                                   placeholder="PC, Laptop, Tablet...">
                        </div>
                        <div>
                            <label class="block text-gray-700">Color</label>
                            <input type="text" name="color" value="{{ old('color') }}"
                                   class="w-full border-gray-300 rounded-md shadow-sm focus:ring focus:ring-blue-200">
                        </div>
                    </div>

                    {{-- Propietario: búsqueda por documento --}}
                    <div class="mt-6">
                        <label for="doc_prop" class="block text-gray-700">Propietario (buscar por número de documento)</label>
                        <div class="flex gap-2">
                            <input type="text" id="doc_prop" placeholder="Ej: 1001001001"
                                   class="w-full border-gray-300 rounded-md shadow-sm focus:ring focus:ring-blue-200"
                                   value="{{ old('numero_documento_prop') }}">
                            <button type="button" id="btnBuscar"
                                    class="px-4 py-2 text-white bg-blue-600 hover:bg-blue-700 rounded">
                                Buscar
                            </button>
                        </div>
                        <div id="resultado" class="mt-2 text-sm text-gray-700"></div>
                        <input type="hidden" name="id_usuario" id="id_usuario" value="{{ old('id_usuario') }}">
                    </div>

                    <div class="mt-8 flex justify-between">
                        <a href="{{ route('equipos.index') }}"
                           class="px-5 py-2.5 text-white bg-red-600 hover:bg-red-700 rounded-lg text-sm">Cancelar</a>
                        <button type="submit"
                                class="px-5 py-2.5 text-white bg-blue-600 hover:bg-blue-700 rounded-lg text-sm">Guardar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- JS de búsqueda --}}
    <script>
    (function () {
        const inputDoc = document.getElementById('doc_prop');
        const btnBuscar = document.getElementById('btnBuscar');
        const salida = document.getElementById('resultado');
        const inputIdUsuario = document.getElementById('id_usuario');

        async function buscar() {
            const doc = (inputDoc.value || '').trim();
            salida.textContent = 'Buscando...';
            inputIdUsuario.value = '';

            if (!doc) { salida.textContent = 'Ingresa un número de documento.'; return; }

            try {
                const url = `{{ route('usuarios.buscarDocumento') }}?numero_documento=${encodeURIComponent(doc)}`;
                const res = await fetch(url, { headers: { 'Accept': 'application/json' }});
                const data = await res.json();

                if (data.found && data.usuario) {
                    inputIdUsuario.value = data.usuario.id_usuario;
                    salida.innerHTML = `<span class="text-emerald-700 font-medium">Encontrado:</span>
                        ${data.usuario.nombre} ${data.usuario.apellido}
                        <span class="text-gray-500">(${data.usuario.email})</span>`;
                } else {
                    salida.innerHTML = `<span class="text-red-700">No se encontró un usuario con ese documento.</span>`;
                }
            } catch (e) {
                console.error(e);
                salida.innerHTML = `<span class="text-red-700">Error buscando el usuario.</span>`;
            }
        }

        btnBuscar.addEventListener('click', buscar);
        inputDoc.addEventListener('keydown', (e) => { if (e.key === 'Enter') { e.preventDefault(); buscar(); }});
    })();
    </script>
</x-app-layout>
