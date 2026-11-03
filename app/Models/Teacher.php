<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Teacher extends Model
{
    protected $table = 'teachers';

    protected $fillable = [
        'id_user',
        'first_name',
        'last_name',
        'second_name',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user');
    }

    public function interventions()
    {
        return $this->hasMany(Intervention::class, 'teacher_id', 'id');
    }
}

