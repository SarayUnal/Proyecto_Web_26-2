<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\Intervention;

class Teacher extends Model
{
    use HasFactory;

    protected $table = 'teachers';

    protected $fillable = [
        'id_usuario',
        'first_name',
        'last_name',
        'second_name',
    ];

    // Un profesor pertenece a un usuario
    public function user()
    {
        return $this->belongsTo(User::class, 'id_usuario', 'id');
    }

    // Un profesor puede tener varias intervenciones
    public function interventions()
    {
        return $this->hasMany(Intervention::class, 'teacher_id', 'id');
    }
}
