<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\InterdisciplinaryInteraction;

class Student extends Model
{
    use HasFactory;

    protected $fillable = [
    'id_usuario',
    'documento',
    'nombre',
    'primer_apellido',
    'segundo_apellido',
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

    public function interdisciplinaryInteractions()
{
    return $this->hasMany(InterdisciplinaryInteraction::class, 'student_id');
}

public function experiences()
{
    return $this->belongsToMany(
        InterdisciplinaryInteraction::class,
        'participation_experience',
        'student_id',
        'interdisciplinary_interaction_id'
    );
}

public function interventions()
{
    return $this->hasMany(Intervention::class, 'id_estudiante');
}
}
