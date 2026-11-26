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

            DB::transaction(function () use ($row, $documento, $rol) {

                // Buscar estudiante existente
                $student = Student::where('documento', $documento)->first();

                // Obtener nombre y apellidos
                $nombre = trim((string) ($row['nombre_legal'] ?? ''));
                $apellido = trim((string) ($row['apellido1_legal'] ?? ''));
                $segundoApellido = trim((string) ($row['apellido2_legal'] ?? ''));

                // Convertir fecha de nacimiento desde Excel
                $fecha = $row['fecha_nacimiento'] ?? null;

                if (!empty($fecha)) {

                    if (is_numeric($fecha)) {
                        $fecha = Date::excelToDateTimeObject($fecha)->format('Y-m-d');
                    } else {
                        $fecha = Carbon::createFromFormat('d/m/Y', $fecha)->format('Y-m-d');
                    }
                }

                // Si el estudiante ya existe, conservar su usuario
                if ($student) {

                    $user = $student->user;

                    if (!$user) {
                        throw new \Exception(
                            "El estudiante con documento {$documento} no tiene un usuario asociado."
                        );
                    }

                } else {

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

                    // Crear estudiante
                    $student = new Student();
                    $student->id_usuario = $user->id;
                    $student->documento = $documento;
                    $student->estado = 'Activo';
                }

                // Actualizar información del estudiante
                $student->nombre = $nombre;
                $student->primer_apellido = $apellido;
                $student->segundo_apellido = $segundoApellido;

                if (!empty($fecha)) {
                    $student->fecha_nacimiento = $fecha;
                }

                $student->acceso = $row['acceso'] ?? $student->acceso;
                $student->subacceso = $row['subacceso'] ?? $student->subacceso;
                $student->sexo = $row['sexo_legal'] ?? $student->sexo;
                $student->genero = $row['genero'] ?? $student->genero;
                $student->estrato = $row['estrato'] ?? $student->estrato;

                // Actualizar PBM si viene informado en el Excel
                if (isset($row['pbm']) && $row['pbm'] !== '') {
                    $student->PBM = $row['pbm'];
                }

                $student->matriculas = $row['matriculas'] ?? $student->matriculas;
                $student->tipo_colegio = $row['tipcolegio'] ?? $student->tipo_colegio;
                $student->ano_terminacion_colegio =
                    $row['ano_terminacion_colegio'] ?? $student->ano_terminacion_colegio;

                $student->save();
            });
        }
    }
}
