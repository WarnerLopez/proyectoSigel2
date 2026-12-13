<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Categoria extends Model
{
    protected $table = 'categorias';

    protected $fillable = [
        'nombre',
        'dias_max_prestamo'
    ];

    const CREATED_AT = 'creado_en';
    const UPDATED_AT = 'actualizado_en';

    protected $casts = [
        'dias_max_prestamo' => 'integer',
        'eliminado' => 'boolean'
    ];

    public function usuarios()
    {
        return $this->hasMany(Usuario::class, 'categoria_id');
    }

    public function equipos()
    {
        return $this->hasMany(Equipo::class, 'categoria_id');
    }
    
}
