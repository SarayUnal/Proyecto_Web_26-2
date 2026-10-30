<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Admission extends Model
{
    use HasFactory;

    protected $table = 'admission_profiles';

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
        'saberpro_date'
    ];

    public function student()
{
    return $this->belongsTo(Student::class, 'student_id');
}
}

