<?php

namespace App\Http\Controllers\Equipo;

use App\Http\Controllers\Controller;
use App\Models\Equipo;
use App\Models\Usuario;
use Illuminate\Http\Request;

class EquipoController extends Controller
{
    public function index()
    {
        $equipos = Equipo::with('usuario')->orderByDesc('id_dispositivo')->get();
        return view('equipo.index', compact('equipos'));
    }

    public function create()
    {
        return view('equipo.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'numero_serie' => 'required|string|max:100|unique:equipos,numero_serie',
            'marca'        => 'nullable|string|max:100',
            'referencia'   => 'nullable|string|max:100',
            'color'        => 'nullable|string|max:50',
            'tipo'         => 'nullable|string|max:50',
            'id_usuario'   => 'nullable|integer|exists:usuario,id_usuario',
        ]);

        Equipo::create($request->only(
            'numero_serie','marca','referencia','color','tipo','id_usuario'
        ));

        return redirect()->route('equipos.index')->with('success', 'Equipo creado correctamente.');
    }

    public function show(Equipo $equipo)
    {
        $equipo->load('usuario');
        return view('equipo.show', compact('equipo'));
    }

    public function edit(Equipo $equipo)
    {
        $equipo->load('usuario');
        return view('equipo.edit', compact('equipo'));
    }

    public function update(Request $request, Equipo $equipo)
    {
        // normaliza: si viene vacío, pásalo a null
        $request->merge([
            'id_usuario' => $request->filled('id_usuario') ? $request->id_usuario : null
        ]);

        $request->validate([
            'numero_serie' => 'required|string|max:100|unique:equipos,numero_serie,' . $equipo->id_dispositivo . ',id_dispositivo',
            'marca'        => 'nullable|string|max:100',
            'referencia'   => 'nullable|string|max:100',
            'color'        => 'nullable|string|max:50',
            'tipo'         => 'nullable|string|max:50',
            'id_usuario'   => 'nullable|integer|exists:usuario,id_usuario',
        ]);

        $equipo->update($request->only(
            'numero_serie','marca','referencia','color','tipo','id_usuario'
        ));

        return redirect()->route('equipos.index')
            ->with('success', 'Equipo actualizado correctamente.');
    }

    public function destroy(Equipo $equipo)
    {
        $equipo->delete();

        return redirect()->route('equipos.index')
            ->with('success', 'Equipo eliminado correctamente.');
    }
}
