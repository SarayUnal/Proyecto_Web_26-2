<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\InterdisciplinaryInteraction;
use App\Models\Intervention;

class Student extends Model
{
    use HasFactory;

    protected $fillable = [
        'id_usuario',
        'documento',
        'nombre',
        'primer_apellido',
        'segundo_apellido',
        'edad',
        'sexo',
        'genero',
        'acceso',
        'subacceso',
        'estrato',
        'PBM',
        'matriculas',
        'tipo_colegio',
        'ano_terminacion_colegio',
        'estado',
    ];

    // Un estudiante pertenece a un usuario
    public function user()
    {
        return $this->belongsTo(User::class, 'id_usuario', 'id');
    }

    // Un estudiante puede tener varias interacciones interdisciplinares
    public function interdisciplinaryInteractions()
    {
        return $this->hasMany(
            InterdisciplinaryInteraction::class,
            'student_id'
        );
    }

    // Un estudiante puede participar en varias experiencias
    public function experiences()
    {
        return $this->belongsToMany(
            InterdisciplinaryInteraction::class,
            'participation_experience',
            'student_id',
            'interdisciplinary_interaction_id'
        );
    }

    // Un estudiante puede tener varias intervenciones
    public function interventions()
    {
        return $this->hasMany(Intervention::class, 'id_estudiante');
    }
}
