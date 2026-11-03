<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Direction extends Model
{
    use HasFactory;

    protected $table = 'directions';

    protected $fillable = [
        'id_usuario',
        'nombre',
        'correo',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'id_usuario', 'id');
    }
    
    public function interventions()
{
    return $this->hasMany(Intervention::class, 'id_direccion');
}
}

