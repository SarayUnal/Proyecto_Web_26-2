<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Thesis extends Model
{
    use HasFactory;

    protected $table = 'theses';

    protected $fillable = [
        'student_id',
        'director_id',
        'co_director_id',
        'modalidad',
        'titulo',
        'fecha_aprobacion',
        'estado',
        'periodo',
        'repositorio',
        'posgrado',
        'periodo_admision',
        'creditos_cursados',
    ];

    // Relación con el estudiante
    public function student()
    {
        return $this->belongsTo(Student::class, 'student_id');
    }

    // Relación con el profesor director
    public function director()
    {
        return $this->belongsTo(Teacher::class, 'director_id');
    }

    // Relación con el profesor codirector
    public function coDirector()
    {
        return $this->belongsTo(Teacher::class, 'co_director_id');
    }
}
