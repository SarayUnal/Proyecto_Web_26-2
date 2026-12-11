<?php

namespace App\Imports;

use App\Models\Student;
use App\Models\User;
use App\Models\Role;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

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

        foreach ($rows as $indice => $row) { //Collection $rows: contiene las filas del archivo.
        //$row: contiene los datos de esa fila

            $numeroFila = $indice + 2;

            // Ignorar filas completamente vacías.
            if ($this->filaVacia($row)) {
                continue;
            }

            try {

                // Leer columnas sin depender de cómo fueron normalizados los encabezados.
                $documento = $this->leer($row, [
                    'documento'
                ]);

                if ($documento !== null) {
                    $documento = preg_replace('/\.0$/', '', (string) $documento);
                }

                $datos = [
                    'documento' => $documento,
                    'nombre' => $this->leer($row, [
                        'nombre_legal', 'nombre'
                    ]),
                    'primer_apellido' => $this->leer($row, [
                        'apellido1_legal', 'primer_apellido', 'apellido1'
                    ]),
                    'segundo_apellido' => $this->leer($row, [
                        'apellido2_legal', 'segundo_apellido', 'apellido2'
                    ]),
                    'fecha_nacimiento' => null,

                    'edad' => $this->normalizarEdad(
                        $this->leer($row, ['edad'])
                    ),

                    'sexo' => $this->normalizarOpcion(
                        $this->leer($row, ['sexo_legal', 'sexo']),
                        $this->sexos
                    ),

              'genero' => $this->normalizarGenero(
    $this->leer($row, ['genero'])
),

                    'acceso' => $this->normalizarAcceso(
                        $this->leer($row, ['acceso'])
                    ),

'subacceso' => $this->normalizarSubacceso(
    $this->leer($row, ['subacceso'])
),

                    'estrato' => $this->leer($row, ['estrato']),
                    'PBM' => $this->leer($row, ['pbm']),
                    'matriculas' => $this->leer($row, ['matriculas']),

                    'tipo_colegio' => $this->normalizarColegio(
                        $this->leer($row, [
                            'tipcolegio', 'tipo_colegio', 'tipo_colegio'
                        ])
                    ),

                    'ano_terminacion_colegio' => $this->leer($row, [
                        'ano_terminacion_colegio',
                        'ano_terminacion',
                        'anio_terminacion_colegio'
                    ]),

                    'login' => $this->leer($row, ['login']),

                    'email' => $this->leer($row, [
                        'correo', 'email', 'correo_electronico'
                    ]),
                ];

                // Validación de la fila.
                $validador = Validator::make($datos, [
                    'documento' => 'required|string|min:5|max:30',
                    'nombre' => 'required|string|min:2|max:255',
                    'primer_apellido' => 'required|string|min:2|max:255',
                    'segundo_apellido' => 'nullable|string|max:255',

                    'edad' => 'required|integer|min:15|max:100',

                    'sexo' => [
                        'required',
                        'in:' . implode(',', $this->sexos)
                    ],

                    'genero' => [
                        'nullable',
                        'in:' . implode(',', $this->generos)
                    ],

                    'acceso' => [
                        'required',
                        'in:Examen de Admisión,Traslado'
                    ],

                    'subacceso' => [
                        'nullable',
                        'in:' . implode(',', $this->subaccesos)
                    ],

                    'estrato' => 'nullable|integer|min:1|max:6',
                    'PBM' => 'nullable|numeric|min:0|max:100',
                    'matriculas' => 'nullable|integer|min:0',
                    'tipo_colegio' => 'nullable|in:OFI,PRV',

                    'ano_terminacion_colegio' =>
                        'nullable|integer|min:1900|max:' . date('Y'),

                    'login' => 'required|string|min:3|max:100',
                    'email' => 'required|email|max:255',
                ]);

if ($validador->fails()) {

    $diagnostico = [
        'errores' => implode(' ', $validador->errors()->all()),
        'genero_leido' => $datos['genero'],
        'subacceso_leido' => $datos['subacceso'],
        'tipo_colegio_leido' => $datos['tipo_colegio'],
        'documento_leido' => $datos['documento'],
        'nombre_leido' => $datos['nombre'],
        'apellido_leido' => $datos['primer_apellido'],
        'edad_leida' => $datos['edad'],
        'sexo_leido' => $datos['sexo'],
        'acceso_leido' => $datos['acceso'],
        'login_leido' => $datos['login'],
        'email_leido' => $datos['email'],
    ];

    $this->rechazar(
        $numeroFila,
        json_encode($diagnostico, JSON_UNESCAPED_UNICODE)
    );

    continue;
}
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
                                'El estudiante existe, pero no tiene un usuario asociado.'
                            );
                        }

                        // Se conservan login, correo y contraseña existentes.

                    } else {

                        if (User::where('login', $datos['login'])->exists()) {
                            throw new \Exception(
                                'El LOGIN ' . $datos['login'] .
                                ' ya está registrado.'
                            );
                        }

                        if (User::where('email', $datos['email'])->exists()) {
                            throw new \Exception(
                                'El CORREO ' . $datos['email'] .
                                ' ya está registrado.'
                            );
                        }

                        $user = User::create([
                            'id_rol' => $rol->id,
                            'login' => $datos['login'],
                            'email' => $datos['email'],
                            'password' => Hash::make($datos['documento']),
                        ]);

                        $student = new Student();
                        $student->id_usuario = $user->id;
                        $student->documento = $datos['documento'];
                        $student->estado = 'Activo';
                        $student->fecha_nacimiento = null;
                    }

                    $student->nombre = $datos['nombre'];
                    $student->primer_apellido = $datos['primer_apellido'];

                    $camposOpcionales = [
                        'segundo_apellido',
                        'edad',
                        'sexo',
                        'genero',
                        'acceso',
                        'subacceso',
                        'estrato',
                        'PBM',
                        'matriculas',
                        'tipo_colegio',
                        'ano_terminacion_colegio'
                    ];

                    foreach ($camposOpcionales as $campo) {

                        if (
                            isset($datos[$campo]) &&
                            $datos[$campo] !== ''
                        ) {
                            $student->{$campo} = $datos[$campo];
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

            } catch (\Throwable $e) {

                $this->rechazar($numeroFila, $e->getMessage());
            }
        }
    }

    // =====================================================
    // LEER UNA COLUMNA DEL EXCEL
    // =====================================================

    private function leer($row, array $alias)
    {
        foreach ($row as $clave => $valor) {

            $claveNormalizada = $this->normalizarTexto($clave);

            foreach ($alias as $nombre) {

                if (
                    $claveNormalizada ===
                    $this->normalizarTexto($nombre)
                ) {
                    return $this->valor($valor);
                }
            }
        }

        return null;
    }

    // =====================================================
    // NORMALIZAR TEXTO
    // =====================================================

    private function normalizarTexto($texto)
    {
        $texto = mb_strtolower(trim((string) $texto), 'UTF-8');

        $texto = str_replace(
            ['á', 'é', 'í', 'ó', 'ú', 'ü', 'ñ'],
            ['a', 'e', 'i', 'o', 'u', 'u', 'n'],
            $texto
        );

        // Elimina espacios, guiones, underscores y otros símbolos.
        return preg_replace('/[^a-z0-9]/', '', $texto);
    }

    // =====================================================
    // NORMALIZAR OPCIONES
    // =====================================================

    private function normalizarOpcion($valor, array $opciones)
    {
        if ($valor === null) {
            return null;
        }

        foreach ($opciones as $opcion) {

            if (
                $this->normalizarTexto($valor) ===
                $this->normalizarTexto($opcion)
            ) {
                return $opcion;
            }
        }

        return trim((string) $valor);
    }
private function normalizarSubacceso($valor)
{
    if ($valor === null) {
        return null;
    }

    $normalizado = $this->normalizarTexto($valor);

    $equivalencias = [
        'regular' => 'REGULAR DE PREGRADO',
        'regulardepregrado' => 'REGULAR DE PREGRADO',
        'noaplica' => 'No aplica',
    ];

    if (isset($equivalencias[$normalizado])) {
        return $equivalencias[$normalizado];
    }

    foreach ($this->subaccesos as $opcion) {
        if ($this->normalizarTexto($opcion) === $normalizado) {
            return $opcion;
        }
    }

    return trim((string) $valor);
}
    // =====================================================
    // NORMALIZAR ACCESO
    // =====================================================

private function normalizarAcceso($valor)
{
    if ($valor === null) {
        return null;
    }

    $normalizado = $this->normalizarTexto($valor);

    if ($normalizado === 'examen de admision' || $normalizado === 'examenadmision') {
        return 'Examen de Admisión';
    }

    if ($normalizado === 'traslado') {
        return 'Traslado';
    }

    return trim((string) $valor);
}

    // =====================================================
    // NORMALIZAR TIPO DE COLEGIO
    // =====================================================

    private function normalizarColegio($valor)
    {
        if ($valor === null) {
            return null;
        }

        $normalizado = $this->normalizarTexto($valor);

        if (in_array($normalizado, ['ofi', 'oficial', 'publico'], true)) {
            return 'OFI';
        }

        if (in_array($normalizado, ['prv', 'privado', 'privada'], true)) {
            return 'PRV';
        }

        return trim((string) $valor);
    }

    // =====================================================
    // NORMALIZAR EDAD
    // =====================================================

    private function normalizarEdad($valor)
    {
        if ($valor === null) {
            return null;
        }

        if (is_numeric($valor)) {
            return (int) $valor;
        }

        return $valor;
    }
    private function normalizarGenero($valor)
{
    if ($valor === null) {
        return null;
    }

    $normalizado = $this->normalizarTexto($valor);

    $equivalencias = [
        'femenino' => 'Mujer',
        'masculino' => 'Hombre',
        'mujer' => 'Mujer',
        'hombre' => 'Hombre',
        'mujertrans' => 'Mujer trans',
        'hombretrans' => 'Hombre trans',
        'personanobinaria' => 'Persona no binaria',
        'otro' => 'Otro',
        'prefieronodecirlo' => 'Prefiero no decirlo',
    ];

    return $equivalencias[$normalizado] ?? trim((string) $valor);
}

    // =====================================================
    // VALOR VACÍO
    // =====================================================

    private function valor($valor)
    {
        if ($valor === null) {
            return null;
        }

        if (is_string($valor)) {
            $valor = trim($valor);

            if ($valor === '') {
                return null;
            }
        }

        return $valor;
    }

    // =====================================================
    // VERIFICAR FILA VACÍA
    // =====================================================

    private function filaVacia($row)
    {
        foreach ($row as $valor) {

            if (
                $valor !== null &&
                trim((string) $valor) !== ''
            ) {
                return false;
            }
        }

        return true;
    }

    // =====================================================
    // REGISTRAR RECHAZO
    // =====================================================

    private function rechazar($fila, $mensaje)
    {
        $this->rechazados++;

        $this->errores[] = [
            'fila' => $fila,
            'mensaje' => $mensaje,
        ];
    }
}
