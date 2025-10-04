<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Equipo
 * 
 * @property int $id_dispositivo
 * @property string $numero_serie
 * @property string|null $marca
 * @property string|null $referencia
 * @property string|null $color
 * @property string|null $tipo
 * @property int|null $id_usuario
 * 
 * @property Usuario|null $usuario
 * @property Collection|Movimiento[] $movimientos
 *
 * @package App\Models
 */
class Equipo extends Model
{
	protected $table = 'equipos';
	protected $primaryKey = 'id_dispositivo';
	public $timestamps = false;

	protected $casts = [
		'id_usuario' => 'int'
	];

	protected $fillable = [
		'numero_serie',
		'marca',
		'referencia',
		'color',
		'tipo',
		'id_usuario'
	];

	public function usuario()
	{
		return $this->belongsTo(Usuario::class, 'id_usuario');
	}

	public function movimientos()
	{
		return $this->hasMany(Movimiento::class, 'id_equipo');
	}
}
