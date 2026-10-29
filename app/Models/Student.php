<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    use HasFactory;

    protected $fillable = [
        'id_usuario',
        'nombre',
        'apellidos',
        'fecha_nacimiento',
        'sexo',
        'genero',
        'correo',
        'login',
        'acceso',
        'subacceso',
        'estado',
        'estrato',
        'PBM',
        'matriculas',
        'tipo_colegio',
        'ano_terminacion_colegio',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'id_usuario', 'id');
    }
}
