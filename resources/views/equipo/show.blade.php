<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Detalle del Equipo</h2>
    </x-slot>

    <div class="py-12 bg-gray-50">
        <div class="max-w-3xl mx-auto">
            <div class="bg-white shadow-lg rounded-lg p-8 border border-gray-200">
                <h1 class="text-2xl font-bold text-gray-800 mb-6 border-b pb-3">Información del Equipo</h1>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-gray-700 text-sm">
                    <p><span class="font-semibold text-gray-900">Serie:</span> {{ $equipo->numero_serie }}</p>
                    <p><span class="font-semibold text-gray-900">Marca:</span> {{ $equipo->marca ?? '—' }}</p>
                    <p><span class="font-semibold text-gray-900">Referencia:</span> {{ $equipo->referencia ?? '—' }}</p>
                    <p><span class="font-semibold text-gray-900">Tipo:</span> {{ $equipo->tipo ?? '—' }}</p>
                    <p><span class="font-semibold text-gray-900">Color:</span> {{ $equipo->color ?? '—' }}</p>
                </div>

                <div class="mt-8">
                    <h2 class="text-lg font-semibold text-gray-800 mb-2 border-b pb-2">Propietario</h2>
                    @if($equipo->usuario)
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-gray-700 text-sm">
                            <p><span class="font-semibold text-gray-900">Nombre:</span> {{ $equipo->usuario->nombre }} {{ $equipo->usuario->apellido }}</p>
                            <p><span class="font-semibold text-gray-900">Email:</span> {{ $equipo->usuario->email }}</p>
                            <p><span class="font-semibold text-gray-900">Documento:</span> {{ $equipo->usuario->numero_documento }}</p>
                        </div>
                    @else
                        <p class="text-gray-500 italic mt-2">Sin propietario asignado.</p>
                    @endif
                </div>

                <div class="mt-10 flex gap-3">
                    <a href="{{ route('equipos.index') }}"
                       class="px-5 py-2.5 bg-red-600 hover:bg-red-700 text-white rounded-lg shadow text-sm font-medium">
                        Volver
                    </a>
                    <a href="{{ route('equipos.edit', $equipo) }}"
                       class="px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white rounded-lg shadow text-sm font-medium">
                        Editar
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
