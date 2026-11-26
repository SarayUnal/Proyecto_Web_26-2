<?php

namespace App\Imports;

use App\Models\Student;
use App\Models\User;
use App\Models\Role;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Illuminate\Support\Collection;
use PhpOffice\PhpSpreadsheet\Shared\Date;
use Carbon\Carbon;

class StudentImport implements ToCollection, WithHeadingRow
{
    public function collection(Collection $rows)
    {
        $rol = Role::where('nombre', 'Estudiante')->firstOrFail();

        foreach ($rows as $row) {

            $documento = trim((string) ($row['documento'] ?? ''));

            // Omitir filas sin documento
            if ($documento === '') {
                continue;
            }

            // Verificar si el estudiante ya existe
            $studentExistente = Student::where('documento', $documento)->first();

            if ($studentExistente) {
                continue;
            }

            DB::transaction(function () use ($row, $documento, $rol) {

                // Obtener nombre y primer apellido
                $nombre = trim((string) ($row['nombre_legal'] ?? ''));
                $apellido = trim((string) ($row['apellido1_legal'] ?? ''));

                // Generar login: inicial del nombre + primer apellido
                $login = strtolower(substr($nombre, 0, 1) . $apellido);

                // Eliminar tildes y caracteres especiales
                $login = iconv('UTF-8', 'ASCII//TRANSLIT', $login);
                $login = preg_replace('/[^a-z]/', '', $login);

                // Correo institucional generado
                $email = $login . '@unal.edu.co';

                // Crear usuario
                $user = User::firstOrCreate(
                    ['login' => $login],
                    [
                        'id_rol' => $rol->id,
                        'email' => $email,
                        'password' => Hash::make($documento),
                    ]
                );

                // Convertir fecha de nacimiento desde Excel
                $fecha = $row['fecha_nacimiento'] ?? null;

                if (!empty($fecha)) {

                    if (is_numeric($fecha)) {
                        // Fecha almacenada como número serial de Excel
                        $fecha = Date::excelToDateTimeObject($fecha)->format('Y-m-d');
                    } else {
                        // Fecha almacenada como texto día/mes/año
                        $fecha = Carbon::createFromFormat('d/m/Y', $fecha)->format('Y-m-d');
                    }
                }

                // Crear estudiante asociado al usuario
                $student = new Student();

                $student->id_usuario = $user->id;
                $student->documento = $documento;
                $student->nombre = $nombre;
                $student->primer_apellido = $apellido;
                $student->segundo_apellido = trim((string) ($row['apellido2_legal'] ?? ''));
                $student->fecha_nacimiento = $fecha;
                $student->acceso = $row['acceso'] ?? null;
                $student->subacceso = $row['subacceso'] ?? null;
                $student->sexo = $row['sexo_legal'] ?? null;
                $student->genero = $row['genero'] ?? null;
                $student->estrato = $row['estrato'] ?? null;
                $student->PBM = $row['pbm'] ?? null;
                $student->matriculas = $row['matriculas'] ?? null;
                $student->tipo_colegio = $row['tipcolegio'] ?? null;
                $student->ano_terminacion_colegio = $row['ano_terminacion_colegio'] ?? null;
                $student->estado = 'Activo';

                $student->save();
            });
        }
    }
}
