<x-app-layout>
    {{-- HEADER --}}
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-2xl text-gray-900">¡Bienvend@ {{ Auth::user()->name }}!</h2>

            <div class="flex gap-2">
                {{-- + Usuario --}}
                <a href="{{ route('usuario.create') }}"
                   class="inline-flex items-center gap-2 rounded-lg px-6 py-3 px-3.5 py-2 text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 shadow-sm">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    Usuario
                </a>

                {{-- + Vehículo --}}
                <a href="{{ route('vehiculos.create') }}"
                   class="inline-flex items-center gap-2 rounded-lg px-6 py-3 px-3.5 py-2 text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 shadow-sm">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    Vehículo
                </a>

                {{-- + Tecnología (Equipo) --}}
                <a href="{{ route('equipos.create') }}"
                   class="inline-flex items-center gap-2 rounded-lg px-6 py-3 px-3.5 py-2 text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 shadow-sm">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    Tecnología
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto space-y-8">
            {{-- FILA DE TARJETAS --}}
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

                {{-- USUARIOS --}}
                <div class="rounded-2xl border border-gray-200 bg-white shadow-sm flex flex-col">
                    <div class="px-5 py-4 border-b flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 rounded-lg bg-blue-600/10 text-blue-700 flex items-center justify-center">
                                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="currentColor"><path d="M12 12a5 5 0 1 0-5-5 5 5 0 0 0 5 5Zm-7 8v-1a7 7 0 0 1 14 0v1Z"/></svg>
                            </div>
                            <div>
                                <p class="text-[11px] font-bold tracking-widest text-gray-500">USUARIOS</p>
                                <p class="text-xl font-semibold text-gray-900 leading-tight">{{ $totales['usuarios'] }}</p>
                            </div>
                        </div>
                        <a href="{{ route('usuario.index') }}" class="text-xs text-blue-700 hover:underline">Ver todos</a>
                    </div>

                    <div class="px-5 py-3 border-b bg-gray-50/60">
                        <h3 class="font-semibold text-gray-900">Últimos usuarios</h3>
                    </div>

                    <ul class="divide-y grow">
                        @forelse($ultimosUsuarios as $u)
                            <li class="px-5 py-4 flex items-center justify-between hover:bg-gray-50 transition">
                                <div class="flex items-center gap-3 min-w-0">
                                    <div class="w-9 h-9 rounded-full bg-blue-600/10 text-blue-700 flex items-center justify-center text-xs font-semibold">
                                        {{ strtoupper(Str::substr($u->nombre,0,1).Str::substr($u->apellido,0,1)) }}
                                    </div>
                                    <div class="min-w-0">
                                        <div class="text-sm font-medium text-gray-900 truncate">
                                            {{ Str::title($u->nombre.' '.$u->apellido) }}
                                        </div>
                                        <div class="text-xs text-gray-500 truncate">{{ $u->email }}</div>
                                    </div>
                                </div>
                                <div class="shrink-0 flex gap-2">
                                    <a href="{{ route('usuario.show', $u->id_usuario) }}"
                                       class="inline-flex items-center rounded-md px-2.5 py-1 text-xs font-medium bg-gray-100 text-gray-800 hover:bg-gray-200">
                                        Ver
                                    </a>
                                    <a href="{{ route('usuario.edit', $u->id_usuario) }}"
                                       class="inline-flex items-center rounded-md px-2.5 py-1 text-xs font-medium bg-blue-50 text-blue-700 hover:bg-blue-100">
                                        Editar
                                    </a>
                                </div>
                            </li>
                        @empty
                            <li class="px-5 py-6 text-sm text-gray-500">No hay usuarios.</li>
                        @endforelse
                    </ul>
                </div>

                {{-- VEHÍCULOS --}}
                <div class="rounded-2xl border border-gray-200 bg-white shadow-sm flex flex-col">
                    <div class="px-5 py-4 border-b flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 rounded-lg bg-emerald-600/10 text-emerald-700 flex items-center justify-center">
                                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="currentColor"><path d="M5 11h14l-1.5-4.5A2 2 0 0 0 15.65 5H8.35a2 2 0 0 0-1.85 1.5L5 11Zm14 2H5l-1 4v2h2a2 2 0 0 0 4 0h4a2 2 0 0 0 4 0h2v-2l-1-4Z"/></svg>
                            </div>
                            <div>
                                <p class="text-[11px] font-bold tracking-widest text-gray-500">VEHÍCULOS</p>
                                <p class="text-xl font-semibold text-gray-900 leading-tight">{{ $totales['vehiculos'] }}</p>
                            </div>
                        </div>
                        <a href="{{ route('vehiculos.index') }}" class="text-xs text-emerald-700 hover:underline">Ver todos</a>
                    </div>

                    <div class="px-5 py-3 border-b bg-gray-50/60">
                        <h3 class="font-semibold text-gray-900">Últimos vehículos</h3>
                    </div>

                    <ul class="divide-y grow">
                        @forelse($ultimosVehiculos as $v)
                            <li class="px-5 py-4 flex items-center justify-between hover:bg-gray-50 transition">
                                <div class="min-w-0">
                                    <div class="text-sm font-medium text-gray-900 truncate">
                                        {{ $v->placa }} — {{ $v->marca ?? '—' }} {{ $v->modelo ?? '' }}
                                    </div>
                                    <div class="text-xs text-gray-500 truncate">
                                        {{ $v->usuario ? $v->usuario->nombre.' '.$v->usuario->apellido : 'Sin propietario' }}
                                    </div>
                                </div>
                                <div class="shrink-0 flex gap-2">
                                    <a href="{{ route('vehiculos.show', $v) }}"
                                       class="inline-flex items-center rounded-md px-2.5 py-1 text-xs font-medium bg-gray-100 text-gray-800 hover:bg-gray-200">Ver</a>
                                    <a href="{{ route('vehiculos.edit', $v) }}"
                                       class="inline-flex items-center rounded-md px-2.5 py-1 text-xs font-medium bg-blue-50 text-blue-700 hover:bg-blue-100">Editar</a>
                                </div>
                            </li>
                        @empty
                            <li class="px-5 py-6 text-sm text-gray-500">No hay vehículos.</li>
                        @endforelse
                    </ul>
                </div>

                {{-- EQUIPOS / TECNOLOGÍA --}}
                <div class="rounded-2xl border border-gray-200 bg-white shadow-sm flex flex-col">
                    <div class="px-5 py-4 border-b flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 rounded-lg bg-indigo-600/10 text-indigo-700 flex items-center justify-center">
                                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="currentColor"><path d="M4 7a3 3 0 0 1 3-3h10a3 3 0 0 1 3 3v7a3 3 0 0 1-3 3h-3l-2 3-2-3H7a3 3 0 0 1-3-3V7Z"/></svg>
                            </div>
                            <div>
                                <p class="text-[11px] font-bold tracking-widest text-gray-500">EQUIPOS</p>
                                <p class="text-xl font-semibold text-gray-900 leading-tight">{{ $totales['equipos'] }}</p>
                            </div>
                        </div>
                        <a href="{{ route('equipos.index') }}" class="text-xs text-indigo-700 hover:underline">Ver todos</a>
                    </div>

                    <div class="px-5 py-3 border-b bg-gray-50/60">
                        <h3 class="font-semibold text-gray-900">Últimos equipos</h3>
                    </div>

                    <ul class="divide-y grow">
                        @forelse($ultimosEquipos as $e)
                            <li class="px-5 py-4 flex items-center justify-between hover:bg-gray-50 transition">
                                <div class="min-w-0">
                                    <div class="text-sm font-medium text-gray-900 truncate">
                                        {{ $e->numero_serie }} — {{ $e->marca ?? '—' }} {{ $e->referencia ?? '' }}
                                    </div>
                                    <div class="text-xs text-gray-500 truncate">
                                        {{ $e->usuario ? $e->usuario->nombre.' '.$e->usuario->apellido : 'Sin propietario' }}
                                    </div>
                                </div>
                                <div class="shrink-0 flex gap-2">
                                    <a href="{{ route('equipos.show', $e) }}"
                                       class="inline-flex items-center rounded-md px-2.5 py-1 text-xs font-medium bg-gray-100 text-gray-800 hover:bg-gray-200">Ver</a>
                                    <a href="{{ route('equipos.edit', $e) }}"
                                       class="inline-flex items-center rounded-md px-2.5 py-1 text-xs font-medium bg-blue-50 text-blue-700 hover:bg-blue-100">Editar</a>
                                </div>
                            </li>
                        @empty
                            <li class="px-5 py-6 text-sm text-gray-500">No hay equipos.</li>
                        @endforelse
                    </ul>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
