<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Equipo extends Model
{
    use SoftDeletes;

    protected $table = 'equipos';

    const DELETED_AT = 'eliminado_en';

    protected $fillable = [
        'categoria_id',
        'codigo',
        'nombre',
        'estado',
        'version'
    ];

    public function imagenes()
    {
        return $this->hasMany(EquipoImagen::class, 'equipo_id');
    }
    public function categoria()
    {
        return $this->belongsTo(Categoria::class, 'categoria_id');
    }
}
