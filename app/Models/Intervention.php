<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Intervention extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id',
        'teacher_id',
        'fecha',
        'observacion_profesor',
        'observacion_estudiante',
    ];

public function teacher()
{
    return $this->belongsTo(Teacher::class, 'teacher_id', 'id');
}

public function student()
{
    return $this->belongsTo(Student::class, 'student_id', 'id');
}
}
