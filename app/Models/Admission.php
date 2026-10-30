<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Admission extends Model
{
    use HasFactory;

    // Indica el nombre de la tabla en la base de datos
    protected $table = 'admission_profiles';

    // Indica los campos que se pueden registrar o actualizar
    protected $fillable = [
        'student_id',
        'school',
        'saber11_score',
        'admission_score',
        'admission_rank',
        'origin_city',
        'origin_department',
        'oso_results',
        'mental_health',
        'physical_health',
        'disability',
        'pathologies',
        'pathologies_registration_date',
        'saberpro_date',
        'formal_hobby',
        'saberpro_results'
    ];

    // Relación: un perfil de ingreso pertenece a un estudiante
    public function student()
    {
        return $this->belongsTo(Student::class, 'student_id');
    }
}
