<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EquipoImagen extends Model
{
    protected $table = 'equipo_imagenes';

    protected $fillable = [
        'equipo_id',
        'nombre_archivo'
    ];

    public function equipo()
    {
        return $this->belongsTo(Equipo::class, 'equipo_id');
    }
}
