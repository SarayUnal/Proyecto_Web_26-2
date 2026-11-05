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
        'fecha_nacimiento',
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

    // Relación con el usuario
    public function user()
    {
        return $this->belongsTo(User::class, 'id_usuario', 'id');
    }

    // Relación con las interacciones interdisciplinarias
    public function interdisciplinaryInteractions()
    {
        return $this->hasMany(
            InterdisciplinaryInteraction::class,
            'student_id'
        );
    }

    // Relación con las experiencias
    public function experiences()
    {
        return $this->belongsToMany(
            InterdisciplinaryInteraction::class,
            'participation_experience',
            'student_id',
            'interdisciplinary_interaction_id'
        );
    }

    // Relación con las intervenciones
    public function interventions()
    {
        return $this->hasMany(Intervention::class, 'id_estudiante');
    }
}
