<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Prestamo extends Model
{
    protected $table = 'prestamos';

    public $timestamps = false;

    protected $fillable = [
        'usuario_id',
        'fecha_inicio',
        'fecha_fin_prevista',
        'observaciones'
    ];

    public function detalles()
    {
        return $this->hasMany(PrestamoEquipo::class, 'prestamo_id');
    }

    public function usuario()
    {
        return $this->belongsTo(Usuario::class, 'usuario_id');
    }
}
