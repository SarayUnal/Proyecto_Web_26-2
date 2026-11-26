<?php

namespace App\Imports;

use App\Models\Student;
use App\Models\User;
use App\Models\Role;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use PhpOffice\PhpSpreadsheet\Shared\Date;
use Carbon\Carbon;
use Throwable;

class StudentImport implements ToCollection, WithHeadingRow
{
    public $creados = 0;
    public $actualizados = 0;
    public $rechazados = 0;

    public $errores = [];

    private $sexos = [
        'Masculino',
        'Femenino',
        'Intersexual',
        'Otro',
        'Prefiero no decirlo'
    ];

    private $generos = [
        'Mujer',
        'Hombre',
        'Mujer trans',
        'Hombre trans',
        'Persona no binaria',
        'Otro',
        'Prefiero no decirlo'
    ];

    private $subaccesos = [
        'PAES – INDÍGENA',
        'PAES - MEJOR BACHILLER',
        'PAES – MUNICIPIO',
        'PAES - POBLACIÓN NEGRA, AFROCOLOMBIANA, PALENQUERA Y RAIZAL',
        'PAET – MANIZALES',
        'PEAMA – AMAZONÍA',
        'PEAMA – ORINOQUÍA',
        'PEAMA - TUMACO',
        'REGULAR DE PREGRADO',
        'VÍCTIMAS DEL CONFLICTO ARMADO',
        'No aplica'
    ];

    public function collection(Collection $rows)
    {
        $rol = Role::where('nombre', 'Estudiante')->first();

        if (!$rol) {
            throw new \Exception('No existe el rol Estudiante en el sistema.');
        }

        foreach ($rows as $indice => $row) {

            // Número real de fila en el Excel.
            $numeroFila = $indice + 2;

            try {
                $documento = trim((string) ($row['documento'] ?? ''));

                // Normalizar documentos que Excel interpreta como números.
                $documento = preg_replace('/\.0$/', '', $documento);

                $nombre = trim((string) ($row['nombre_legal'] ?? ''));
                $apellido = trim((string) ($row['apellido1_legal'] ?? ''));
                $segundoApellido = trim((string) ($row['apellido2_legal'] ?? ''));

                // Convertir la fecha antes de validarla.
                $fecha = $this->convertirFecha(
                    $row['fecha_nacimiento'] ?? null
                );

                $datos = [
                    'documento' => $documento,
                    'nombre' => $nombre,
                    'primer_apellido' => $apellido,
                    'segundo_apellido' => $segundoApellido,
                    'fecha_nacimiento' => $fecha,
                    'acceso' => $this->valor($row['acceso'] ?? null),
                    'subacceso' => $this->valor($row['subacceso'] ?? null),
                    'sexo' => $this->valor($row['sexo_legal'] ?? null),
                    'genero' => $this->valor($row['genero'] ?? null),
                    'estrato' => $this->valor($row['estrato'] ?? null),
                    'PBM' => $this->valor($row['pbm'] ?? null),
                    'matriculas' => $this->valor($row['matriculas'] ?? null),
                    'tipo_colegio' => $this->valor($row['tipcolegio'] ?? null),
                    'ano_terminacion_colegio' => $this->valor(
                        $row['ano_terminacion_colegio'] ?? null
                    ),
                ];

                // Validar los datos de la fila.
                $validador = Validator::make($datos, [
                    'documento' => 'required|string|min:5|max:30',
                    'nombre' => 'required|string|min:2|max:255',
                    'primer_apellido' => 'required|string|min:2|max:255',
                    'segundo_apellido' => 'nullable|string|max:255',
                    'fecha_nacimiento' => [
                        'nullable',
                        'date',
                        'before_or_equal:' . now()->subYears(15)->format('Y-m-d')
                    ],
                    'acceso' => 'nullable|in:Examen de Admisión,Traslado',
                    'subacceso' => ['nullable', 'in:' . implode(',', $this->subaccesos)],
                    'sexo' => ['nullable', 'in:' . implode(',', $this->sexos)],
                    'genero' => ['nullable', 'in:' . implode(',', $this->generos)],
                    'estrato' => 'nullable|integer|min:1|max:6',
                    'PBM' => 'nullable|numeric|min:0|max:100',
                    'matriculas' => 'nullable|integer|min:0',
                    'tipo_colegio' => 'nullable|in:OFI,PRV',
                    'ano_terminacion_colegio' => 'nullable|integer|min:1900|max:' . date('Y'),
                ]);

                if ($validador->fails()) {
                    $this->rechazar(
                        $numeroFila,
                        implode(' ', $validador->errors()->all())
                    );

                    continue;
                }

                // Crear o actualizar dentro de una transacción.
                $resultado = DB::transaction(function () use ($datos, $rol) {

                    $student = Student::where(
                        'documento',
                        $datos['documento']
                    )->first();

                    $esNuevo = !$student;

                    if ($student) {

                        $user = $student->user;

                        if (!$user) {
                            throw new \Exception(
                                'El estudiante ya existe, pero no tiene un usuario asociado.'
                            );
                        }

                    } else {

                        // Generar login a partir del nombre y apellido.
                        $baseLogin = Str::ascii(
                            Str::lower(
                                Str::substr($datos['nombre'], 0, 1)
                                . $datos['primer_apellido']
                            )
                        );

                        $baseLogin = preg_replace('/[^a-z]/', '', $baseLogin);

                        if ($baseLogin === '') {
                            throw new \Exception(
                                'No fue posible generar el login del estudiante.'
                            );
                        }

                        $login = $baseLogin;
                        $contador = 1;

                        // Evitar repetir login o correo.
                        while (
                            User::where('login', $login)->exists()
                            || User::where('email', $login . '@unal.edu.co')->exists()
                        ) {
                            $login = $baseLogin . $contador;
                            $contador++;
                        }

                        $user = User::create([
                            'id_rol' => $rol->id,
                            'login' => $login,
                            'email' => $login . '@unal.edu.co',
                            'password' => Hash::make($datos['documento']),
                        ]);

                        $student = new Student();
                        $student->id_usuario = $user->id;
                        $student->documento = $datos['documento'];
                        $student->estado = 'Activo';
                    }

                    // Los campos obligatorios se actualizan.
                    $student->nombre = $datos['nombre'];
                    $student->primer_apellido = $datos['primer_apellido'];

                    // Los campos opcionales solo se actualizan si vienen informados.
                    $camposOpcionales = [
                        'segundo_apellido' => 'segundo_apellido',
                        'fecha_nacimiento' => 'fecha_nacimiento',
                        'acceso' => 'acceso',
                        'subacceso' => 'subacceso',
                        'sexo' => 'sexo',
                        'genero' => 'genero',
                        'estrato' => 'estrato',
                        'PBM' => 'PBM',
                        'matriculas' => 'matriculas',
                        'tipo_colegio' => 'tipo_colegio',
                        'ano_terminacion_colegio' => 'ano_terminacion_colegio',
                    ];

                    foreach ($camposOpcionales as $campoDatos => $campoEstudiante) {
                        if (
                            array_key_exists($campoDatos, $datos)
                            && $datos[$campoDatos] !== null
                            && $datos[$campoDatos] !== ''
                        ) {
                            $student->{$campoEstudiante} = $datos[$campoDatos];
                        }
                    }

                    $student->save();

                    return $esNuevo ? 'creado' : 'actualizado';
                });

                if ($resultado === 'creado') {
                    $this->creados++;
                } else {
                    $this->actualizados++;
                }

            } catch (Throwable $e) {
                $this->rechazar($numeroFila, $e->getMessage());
            }
        }
    }

    private function valor($valor)
    {
        if ($valor === null || trim((string) $valor) === '') {
            return null;
        }

        return is_string($valor) ? trim($valor) : $valor;
    }

    private function convertirFecha($valor)
    {
        if ($valor === null || $valor === '') {
            return null;
        }

        try {
            if (is_numeric($valor) && $valor > 0 && $valor < 80000) {
                return Date::excelToDateTimeObject((float) $valor)
                    ->format('Y-m-d');
            }

            $valor = trim((string) $valor);

            $fecha = Carbon::createFromFormat('d/m/Y', $valor);

            if ($fecha !== false) {
                return $fecha->format('Y-m-d');
            }

            return Carbon::parse($valor)->format('Y-m-d');

        } catch (Throwable $e) {
            // Se devuelve el valor para que la validación lo rechace.
            return $valor;
        }
    }

    private function rechazar($fila, $mensaje)
    {
        $this->rechazados++;

        $this->errores[] = [
            'fila' => $fila,
            'mensaje' => $mensaje,
        ];
    }
}
