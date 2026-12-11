<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'id_rol',
        'login',
        'email',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    // Un usuario pertenece a un rol
    public function role()
    {
        return $this->belongsTo(Role::class, 'id_rol', 'id');
    }

    // Un usuario puede tener un registro de Dirección
    public function direction()
    {
        return $this->hasOne(Direction::class, 'id_usuario', 'id');
    }

    // Un usuario puede tener un perfil estudiantil
    public function student()
    {
        return $this->hasOne(Student::class, 'id_usuario', 'id');
    }

    public function teacher()
    {
        return $this->hasOne(Teacher::class, 'id_usuario', 'id');
    }
}
