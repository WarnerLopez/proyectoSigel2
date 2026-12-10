<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Proveedor extends Model
{
    use SoftDeletes;

    protected $table = 'proveedores';

    const DELETED_AT = 'eliminado_en';

    protected $fillable = [
        'nombre',
        'telefono',
        'correo',
        'direccion',
        'informacion_general'
    ];
}
