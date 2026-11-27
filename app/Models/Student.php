<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\InterdisciplinaryInteraction;
use App\Models\Intervention;
use App\Models\Request;
use App\Models\Practice;
use App\Models\Admission;
use App\Models\Thesis;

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
        return $this->hasMany(Intervention::class, 'student_id', 'id');
    }

    // Relación con las solicitudes
    public function requests()
    {
        return $this->hasMany(Request::class, 'student_id', 'id');
    }

    // Relación con las prácticas
    public function practices()
    {
        return $this->hasMany(Practice::class, 'student_id', 'id');
    }

    // Relación con el perfil de ingreso
    public function admission()
    {
        return $this->hasOne(Admission::class, 'student_id', 'id');
    }

    // Relación con los trabajos de grado
    public function thesis()
    {
        return $this->hasOne(Thesis::class, 'student_id', 'id');
    }
}
