<?php

namespace App\Http\Controllers\Usuario;

use App\Http\Controllers\Controller;
use App\Models\Usuario;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UsuarioController extends Controller
{
    public function index()
    {
        $usuario = Usuario::all();
        return view('usuario.index', compact('usuario'));
    }

    public function show(Usuario $usuario)
    {
        return view('usuario.show', compact('usuario'));
    }

    public function create()
    {
        return view('usuario.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre'           => 'required|string|max:100',
            'apellido'         => 'nullable|string|max:100',
            'email'            => 'required|email|unique:usuario,email|unique:users,email',
            'contrasena'       => 'required|string|min:6',
            'tipo_documento'   => 'nullable|string|max:50',
            'numero_documento' => 'nullable|string|max:50',
            'genero'           => 'nullable|string|max:20',
            'fecha_nacimiento' => 'required|date',
            'id_rol'           => 'required|in:1,2,3', // 1=Admin,2=Instructor,3=Estudiante
        ]);

        DB::transaction(function () use ($request) {
            // 1) Crear en Jetstream (users)
            $user = User::create([
                'name'     => trim($request->nombre.' '.$request->apellido),
                'email'    => $request->email,
                'password' => Hash::make($request->contrasena),
                // 'email_verified_at' => now(), // si quieres marcar como verificado
            ]);

            // 2) Crear en tu tabla usuario y enlazar user_id
            Usuario::create([
                'nombre'           => $request->nombre,
                'apellido'         => $request->apellido,
                'contrasena'       => Hash::make($request->contrasena),
                'tipo_documento'   => $request->tipo_documento,
                'numero_documento' => $request->numero_documento,
                'email'            => $request->email,
                'genero'           => $request->genero,
                'fecha_nacimiento' => $request->fecha_nacimiento,
                'estatus'          => 'ACTIVO',
                'id_rol'           => $request->id_rol,
                'user_id'          => $user->id,
            ]);
        });

        return redirect()->route('usuario.index')->with('success', 'Usuario creado correctamente.');
    }

    public function edit(Usuario $usuario)
    {
        return view('usuario.edit', compact('usuario'));
    }

    public function update(Request $request, Usuario $usuario)
    {
        $request->validate([
            'nombre'           => 'required|string|max:100',
            'apellido'         => 'nullable|string|max:100',
            'email'            => [
                'required','email','max:255',
                Rule::unique('usuario','email')->ignore($usuario->id_usuario, 'id_usuario'),
                Rule::unique('users','email')->ignore($usuario->user_id, 'id'),
            ],
            'contrasena'       => 'nullable|string|min:6',
            'tipo_documento'   => 'nullable|string|max:50',
            'numero_documento' => 'nullable|string|max:50',
            'genero'           => 'nullable|string|max:20',
            'fecha_nacimiento' => 'required|date',
            'id_rol'           => 'required|in:1,2,3',
            'estatus'          => 'nullable|string|max:20',
        ]);

        DB::transaction(function () use ($request, $usuario) {
            // 1) Actualizar tu tabla usuario
            $usuario->fill([
                'nombre'           => $request->nombre,
                'apellido'         => $request->apellido,
                'email'            => $request->email,
                'tipo_documento'   => $request->tipo_documento,
                'numero_documento' => $request->numero_documento,
                'genero'           => $request->genero,
                'fecha_nacimiento' => $request->fecha_nacimiento,
                'id_rol'           => $request->id_rol,
                'estatus'          => $request->estatus ?? $usuario->estatus,
            ]);
            if (!empty($request->contrasena)) {
                $usuario->contrasena = Hash::make($request->contrasena);
            }
            $usuario->save();

            // 2) Actualizar users
            if ($usuario->user_id) {
                $user = User::findOrFail($usuario->user_id);
                $user->name  = trim($request->nombre.' '.$request->apellido);
                $user->email = $request->email;
                if (!empty($request->contrasena)) {
                    $user->password = Hash::make($request->contrasena);
                }
                $user->save();
            } else {
                // Si por alguna razón no está enlazado, lo recreamos y amarramos
                $user = User::create([
                    'name'     => trim($request->nombre.' '.$request->apellido),
                    'email'    => $request->email,
                    'password' => !empty($request->contrasena)
                                    ? Hash::make($request->contrasena)
                                    : Hash::make(str()->random(12)),
                ]);
                $usuario->update(['user_id' => $user->id]);
            }
        });

        return redirect()->route('usuario.index')->with('success', 'Usuario actualizado correctamente.');
    }

    public function destroy(Usuario $usuario)
    {
        DB::transaction(function () use ($usuario) {
            // 1) Borrar en users (si existe)
            if ($usuario->user_id) {
                User::where('id', $usuario->user_id)->delete();
            }
            // 2) Borrar en tu tabla
            $usuario->delete();
        });

        return redirect()->route('usuario.index')->with('success', 'Usuario eliminado correctamente.');
    }

    public function buscarDocumento(Request $request)
    {
        $doc = trim((string) $request->query('numero_documento', ''));

        if ($doc === '') {
            return response()->json(['found' => false, 'message' => 'Documento vacío'], 400);
        }

        // Ajusta columnas según tu esquema (ya usas estos nombres en tu modelo)
        $usuario = Usuario::query()
            ->select('id_usuario','nombre','apellido','email','numero_documento','estatus','id_rol')
            ->where('numero_documento', $doc)
            // ->where('estatus', 'ACTIVO') // opcional si solo quieres activos
            ->first();

        if (!$usuario) {
            return response()->json(['found' => false]);
        }

        return response()->json([
            'found'   => true,
            'usuario' => $usuario,
        ]);
    }

}
