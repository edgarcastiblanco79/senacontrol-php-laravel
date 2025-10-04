<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Detalle del Vehículo') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-gray-50">
        <div class="max-w-3xl mx-auto">
            <div class="bg-white shadow-lg rounded-lg p-8 border border-gray-200">
                <h1 class="text-2xl font-bold text-gray-800 mb-6 border-b pb-3">
                    Información del Vehículo
                </h1>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-gray-700 text-sm leading-relaxed">
                    <p><span class="font-semibold text-gray-900">Placa:</span> {{ $vehiculo->placa }}</p>
                    <p><span class="font-semibold text-gray-900">Tipo:</span> {{ $vehiculo->tipo ?? '—' }}</p>
                    <p><span class="font-semibold text-gray-900">Marca:</span> {{ $vehiculo->marca ?? '—' }}</p>
                    <p><span class="font-semibold text-gray-900">Modelo:</span> {{ $vehiculo->modelo ?? '—' }}</p>
                    <p><span class="font-semibold text-gray-900">Color:</span> {{ $vehiculo->color ?? '—' }}</p>
                    <p><span class="font-semibold text-gray-900">Número de Chasis:</span> {{ $vehiculo->numero_chasis ?? '—' }}</p>
                </div>

                <div class="mt-8">
                    <h2 class="text-lg font-semibold text-gray-800 mb-3 border-b pb-2">Propietario</h2>

                    @if($vehiculo->usuario)
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-gray-700 text-sm leading-relaxed">
                            <p><span class="font-semibold text-gray-900">Nombre:</span> {{ $vehiculo->usuario->nombre }} {{ $vehiculo->usuario->apellido }}</p>
                            <p><span class="font-semibold text-gray-900">Email:</span> {{ $vehiculo->usuario->email }}</p>
                            <p><span class="font-semibold text-gray-900">Documento:</span> {{ $vehiculo->usuario->numero_documento }}</p>
                        </div>
                    @else
                        <p class="text-gray-500 italic mt-2">Sin propietario asignado.</p>
                    @endif
                </div>

                <div class="mt-6 flex space-x-2">
                    <a href="{{ route('vehiculos.index') }}"
                       class="px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700">
                        Volver
                    </a>

                    <a href="{{ route('vehiculos.edit', $vehiculo) }}"
                       class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                        Editar
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
