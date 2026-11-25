<?php

namespace App\Exports;

use App\Models\Student;
use Maatwebsite\Excel\Concerns\FromArray;

class StudentExport implements FromArray
{
    protected $student;

    public function __construct(Student $student)
    {
        $this->student = $student;
    }

    public function array(): array
    {
        return [
            ['Campo', 'Información'],
            ['Nombre', $this->student->nombre],
            ['Primer apellido', $this->student->primer_apellido],
            ['Segundo apellido', $this->student->segundo_apellido],
            ['Documento', $this->student->documento],
            ['Correo', $this->student->user->email ?? ''],
            ['Fecha de nacimiento', $this->student->fecha_nacimiento],
            ['Sexo', $this->student->sexo],
            ['Género', $this->student->genero],
            ['Acceso', $this->student->acceso],
            ['Subacceso', $this->student->subacceso],
            ['Estrato', $this->student->estrato],
            ['PBM', $this->student->PBM],
            ['Matrículas', $this->student->matriculas],
            ['Tipo de colegio', $this->student->tipo_colegio],
            ['Año de terminación del colegio', $this->student->ano_terminacion_colegio],
            ['Estado', $this->student->estado],
        ];
    }
}
