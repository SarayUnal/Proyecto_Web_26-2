<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Support extends Model
{
    use HasFactory;

    protected $table = 'supports';

    protected $fillable = [
        'nombre',
        'tipo_archivo',
        'fecha_carga',
    ];

    public function requests()
{
    return $this->belongsToMany(Request::class, 'request_support');
}
}
