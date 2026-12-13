<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class Usuario extends Authenticatable
{
    protected $table = 'usuarios';

    protected $fillable = [
    'nombre',
    'correo',
    'password_hash',
    'rol_id',
    'categoria_id'

    ];

    const CREATED_AT = 'creado_en';
    const UPDATED_AT = null;

    protected $hidden = [
    'password_hash'
    ];

    protected $casts = [
    'activo' => 'boolean',
    'eliminado' => 'boolean',
    'intentos_fallidos' => 'integer',
    'password_hash' => 'hashed'
    
    ];

    public function getAuthPasswordName()
    {
        return 'password_hash';
    }
    public function getRememberTokenName()
    {
        return null;
    }
    public function rol()
    {
        return $this->belongsTo(Rol::class, 'rol_id');
    }

    public function categoria()
    {
        return $this->belongsTo(Categoria::class, 'categoria_id');
    }
    
    public function prestamos()
    {
        return $this->hasMany(Prestamo::class, 'usuario_id');
    }


    

}


