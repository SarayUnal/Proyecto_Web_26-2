<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Request extends Model
{
    use HasFactory;

    protected $table = 'requests';

    protected $fillable = [
        'student_id',
        'direction_id',
        'tipo',
        'descripcion',
        'soportes',
        'decision',
        'acta',
        'observaciones',
    ];

    // Estudiante que realiza la solicitud
    public function student()
    {
        return $this->belongsTo(Student::class, 'student_id');
    }

    // Dirección que gestiona la solicitud
    public function direction()
    {
        return $this->belongsTo(Direction::class, 'direction_id');
    }

    // Archivos adjuntos de la solicitud
    public function supports()
    {
        return $this->belongsToMany(
            Support::class,
            'request_support',
            'request_id',
            'support_id'
        );
    }
}
