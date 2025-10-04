<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('movimientos', function (Blueprint $table) {
            // Borrar la FK por su nombre real (visto en el error: movimientos_ibfk_2)
            DB::statement('ALTER TABLE movimientos DROP FOREIGN KEY movimientos_ibfk_2');

            // Asegúrate de que el tipo de columna coincide con la PK referenciada
            // $table->unsignedBigInteger('id_equipo')->change(); // <-- solo si no es unsignedBigInteger

            // Crear nuevamente con ON DELETE CASCADE
            $table->foreign('id_equipo')
                  ->references('id_dispositivo')->on('equipos')
                  ->onDelete('cascade'); // o ->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('movimientos', function (Blueprint $table) {
            // Eliminar la que acabamos de crear
            $table->dropForeign(['id_equipo']);

            // Volver a crear sin cascade (comportamiento anterior)
            $table->foreign('id_equipo')
                  ->references('id_dispositivo')->on('equipos');
        });
    }
};
