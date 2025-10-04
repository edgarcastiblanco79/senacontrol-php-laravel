<?php

namespace App\Actions\Fortify;

use App\Models\User;
use App\Models\Usuario;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Laravel\Fortify\Contracts\CreatesNewUsers;
use Carbon\Carbon;

class CreateNewUser implements CreatesNewUsers
{
    /**
     * Validate and create a newly registered user.
     *
     * @param  array<string, string>  $input
     */
    public function create(array $input)
    {
        Validator::make($input, [
            'nombre'            => ['required', 'string', 'max:100'],
            'apellido'          => ['nullable', 'string', 'max:100'],
            'email'             => ['required', 'email', 'max:255', 'unique:users,email', 'unique:usuario,email'],
            'password'          => ['required', 'string', 'min:6'],

            'tipo_documento'    => ['required', Rule::in(['CC', 'CE', 'TI', 'PAS'])],
            'numero_documento'  => ['required', 'string', 'max:50', 'unique:usuario,numero_documento'],
            'genero'            => ['required', Rule::in(['Masculino', 'Femenino', 'Otro'])],
            'fecha_nacimiento'  => ['required', 'date'],
            'id_rol'            => ['required', Rule::in([1, 2, 3])], // ajusta IDs reales
        ])->validate();

        return DB::transaction(function () use ($input) {
            // 1) Crear usuario de autenticación (tabla users)
            $user = User::create([
                'name'     => trim(($input['nombre'] ?? '').' '.($input['apellido'] ?? '')),
                'email'    => $input['email'],
                'password' => Hash::make($input['password']),
            ]);

            // 2) Crear registro en tu tabla "usuario" enlazado al users.id
            Usuario::create([
                'nombre'            => $input['nombre'],
                'apellido'          => $input['apellido'] ?? null,
                'contrasena'       => Hash::make($input['password']),
                'tipo_documento'    => $input['tipo_documento'],
                'numero_documento'  => $input['numero_documento'],
                'email'             => $input['email'],
                'genero'            => $input['genero'],
                'fecha_nacimiento'  => Carbon::parse($input['fecha_nacimiento'])->format('Y-m-d'),
                'estatus'           => 'Inactivo',   // o 'INACTIVO', según cómo lo manejas
                'id_rol'            => (int) $input['id_rol'],
                'user_id'           => $user->id,    // FK hacia users.id
            ]);

            return $user;
        });
    }
}
