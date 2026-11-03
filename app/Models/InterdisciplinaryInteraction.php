<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Student;

class InterdisciplinaryInteraction extends Model
{
    use HasFactory;

    protected $table = 'interdisciplinary_interactions';

    protected $fillable = [
        'student_id',
        'tipo_seccion',
        'tipo',
        'nombre',
        'descripcion',
        'alcance',
        'institucion',
        'objeto',
        'convenio_apoyo',
        'fecha_inicio',
        'fecha_fin',
        'docente_relacionado',
        'participacion',
        'modalidad',
        'ciudad'
    ];

    // Cada registro pertenece a un estudiante
    public function student()
    {
        return $this->belongsTo(Student::class, 'student_id');
    }

    public function students()
{
    return $this->belongsToMany(
        Student::class,
        'participation_experience',
        'interdisciplinary_interaction_id',
        'student_id'
    );
}
}
