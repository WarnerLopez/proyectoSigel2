<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PrestamoEquipo extends Model
{
    protected $table = 'prestamo_equipos';

    public $timestamps = false;

    protected $fillable = [
        'prestamo_id',
        'equipo_id'
    ];

    public function prestamo()
    {
        return $this->belongsTo(Prestamo::class, 'prestamo_id');
    }

    public function equipo()
    {
        return $this->belongsTo(Equipo::class, 'equipo_id');
    }
}
