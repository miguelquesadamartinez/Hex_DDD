<?php

declare(strict_types=1);

namespace Infrastructure\Persistence\Eloquent\Model;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

/**
 * Modelo Eloquent - User
 * 
 * Este es un Adaptador de Infraestructura. Se utiliza para mapear
 * la entidad de dominio a la base de datos usando Eloquent ORM.
 * 
 * Nota: Este modelo NO es la entidad de dominio, es solo un mecanismo
 * de persistencia.
 */
class UserModel extends Model
{
    use HasUuids;

    protected $table = 'users';
    
    protected $keyType = 'string';
    
    public $incrementing = false;

    protected $fillable = [
        'id',
        'name',
        'email',
        'created_at',
        'updated_at',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];
}
