<?php

namespace App\Http\Controllers;

use App\Models\Usuario;
use App\Models\Vehiculo;
use App\Models\Equipo;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // Métricas
        $totales = [
            'usuarios'  => Usuario::count(),
            'vehiculos' => Vehiculo::count(),
            'equipos'   => Equipo::count(),
        ];

        // Últimos registros
        $ultimosUsuarios  = Usuario::latest('id_usuario')->limit(5)->get();
        $ultimosVehiculos = Vehiculo::with('usuario')->latest('id_vehiculo')->limit(5)->get();
        $ultimosEquipos   = Equipo::with('usuario')->latest('id_dispositivo')->limit(5)->get();

        return view('dashboard', compact('totales', 'ultimosUsuarios', 'ultimosVehiculos', 'ultimosEquipos'));
    }
}
