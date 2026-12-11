<?php

namespace App\Imports;

use App\Models\Admission;
use App\Models\Student;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\SkipsEmptyRows;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;
use PhpOffice\PhpSpreadsheet\Shared\Date as ExcelDate;
use Carbon\Carbon;
use Throwable;

class AdmissionImport implements
    ToCollection,
    WithHeadingRow,
    SkipsEmptyRows,
    WithMultipleSheets
{
    public $importados = 0;
    public $actualizados = 0;
    public $omitidos = 0;
    public $errores = [];

    /*
    |--------------------------------------------------------------------------
    | Seleccionar exclusivamente la hoja Admitidos
    |--------------------------------------------------------------------------
    */

    public function sheets(): array
    {
        return [
            'Admitidos' => $this,
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Procesar las filas
    |--------------------------------------------------------------------------
    */

    public function collection(Collection $rows)
    {
        $numeroFila = 2;

        foreach ($rows as $fila) {

            // Obtener documento
            $documento = $this->obtener($fila, [
                'documento'
            ]);

            // Documento obligatorio
            if ($documento === null) {

                $this->registrarError(
                    $numeroFila,
                    'No identificado',
                    'El documento es obligatorio.'
                );

                $numeroFila++;
                continue;
            }

            $documento = trim((string) $documento);
            $documento = preg_replace('/\.0$/', '', $documento);

            // Buscar estudiante en INTEGRA
            $student = Student::where('documento', $documento)->first();

            if (!$student) {

                $this->registrarError(
                    $numeroFila,
                    $documento,
                    'No existe un estudiante registrado en INTEGRA con este documento.'
                );

                $numeroFila++;
                continue;
            }

            // Buscar perfil de admisión existente
            $admission = Admission::where('student_id', $student->id)->first();

            // Obtener puesto de admisión
            $puesto = $this->obtener($fila, [
                'puestoun',
                'puesto_un',
                'admission_rank'
            ]);

            // Normalizar puesto cuando viene como decimal desde Excel
            if (is_numeric($puesto)) {
                $puesto = (int) $puesto;
            }

            // Preparar datos
            $datos = [

                'student_id' => $student->id,

                'school' => $this->obtener($fila, [
                    'nombre_colegio',
                    'school'
                ]),

                'saber11_score' => $this->obtener($fila, [
                    'puntaje_saber11',
                    'saber11_score'
                ]),

                'admission_score' => $this->obtener($fila, [
                    'hsttotal',
                    'hst_total',
                    'admission_score'
                ]),

                'admission_rank' => $puesto,

                'origin_city' => $this->obtener($fila, [
                    'ciu_nombre',
                    'origin_city'
                ]),

                'origin_department' => $this->obtener($fila, [
                    'dep_nombre',
                    'origin_department'
                ]),

                'oso_results' => $this->obtener($fila, [
                    'resultados_oso',
                    'oso_results'
                ]),

                'mental_health' => $this->obtener($fila, [
                    'resultados_salud_mental',
                    'mental_health'
                ]),

                'physical_health' => $this->obtener($fila, [
                    'resultados_salud_fisica',
                    'physical_health'
                ]),

                'disability' => $this->obtener($fila, [
                    'discapacidad',
                    'disability'
                ]),

                'pathologies' => $this->obtener($fila, [
                    'patologias_enfermedades_base',
                    'pathologies'
                ]),

                'pathologies_registration_date' => $this->convertirFecha(
                    $this->obtener($fila, [
                        'fecha_registro_patologias',
                        'pathologies_registration_date'
                    ])
                ),

                'formal_hobby' => $this->obtener($fila, [
                    'hobby_formal',
                    'formal_hobby'
                ]),

                'saberpro_date' => $this->convertirFecha(
                    $this->obtener($fila, [
                        'fecha_presentacion_saber_pro',
                        'saberpro_date'
                    ])
                ),

                'saberpro_results' => $this->obtener($fila, [
                    'resultados_saber_pro',
                    'saberpro_results'
                ]),
            ];

            /*
            |--------------------------------------------------------------------------
            | Validaciones
            |--------------------------------------------------------------------------
            */

            $validator = Validator::make($datos, [

                'school' => 'nullable|string|max:255',

                'saber11_score' => 'nullable|numeric|min:0|max:500',

                'admission_score' => 'nullable|numeric|min:0',

                'admission_rank' => 'nullable|integer|min:1',

                'origin_city' => 'nullable|string|max:255',

                'origin_department' => 'nullable|string|max:255',

                'oso_results' => 'nullable|string|max:5000',

                'mental_health' => 'nullable|string|max:5000',

                'physical_health' => 'nullable|string|max:5000',

                'disability' => [
                    'nullable',
                    'string',
                    Rule::in([
                        'Física',
                        'Visual',
                        'Auditiva',
                        'Intelectual',
                        'Psicosocial (mental)',
                        'Sordoceguera',
                        'Múltiple',
                        'No aplica',
                    ]),
                ],

                'pathologies' => 'nullable|string|max:5000',

                'pathologies_registration_date' => 'nullable|date|before_or_equal:today',

                'formal_hobby' => 'nullable|string|max:5000',

                'saberpro_date' => 'nullable|date|before_or_equal:today',

                'saberpro_results' => 'nullable|string|max:5000',

            ], [

                'school.max' => 'El nombre del colegio supera los 255 caracteres.',

                'saber11_score.numeric' => 'El puntaje Saber 11 debe ser numérico.',
                'saber11_score.min' => 'El puntaje Saber 11 no puede ser negativo.',
                'saber11_score.max' => 'El puntaje Saber 11 no puede superar 500.',

                'admission_score.numeric' => 'El puntaje de admisión debe ser numérico.',
                'admission_score.min' => 'El puntaje de admisión no puede ser negativo.',

                'admission_rank.integer' => 'El puesto de admisión debe ser un número entero.',
                'admission_rank.min' => 'El puesto de admisión debe ser mayor que cero.',

                'origin_city.max' => 'La ciudad supera los 255 caracteres.',
                'origin_department.max' => 'El departamento supera los 255 caracteres.',

                'disability.in' => 'La discapacidad contiene un valor no permitido.',

                'pathologies_registration_date.date' => 'La fecha de registro de patologías no es válida.',
                'pathologies_registration_date.before_or_equal' => 'La fecha de registro de patologías no puede ser futura.',

                'saberpro_date.date' => 'La fecha de Saber Pro no es válida.',
                'saberpro_date.before_or_equal' => 'La fecha de Saber Pro no puede ser futura.',

            ]);

            if ($validator->fails()) {

                $this->registrarError(
                    $numeroFila,
                    $documento,
                    implode(' ', $validator->errors()->all())
                );

                $numeroFila++;
                continue;
            }

            /*
            |--------------------------------------------------------------------------
            | Guardar o actualizar
            |--------------------------------------------------------------------------
            */

            try {

                // Filtrar información vacía, excluyendo student_id
                $datosConInformacion = array_filter(
                    $datos,
                    function ($valor, $campo) {
                        return $campo !== 'student_id'
                            && $valor !== null
                            && $valor !== '';
                    },
                    ARRAY_FILTER_USE_BOTH
                );

                // No crear perfiles vacíos
                if (empty($datosConInformacion)) {

                    $this->registrarError(
                        $numeroFila,
                        $documento,
                        'La fila no contiene información para el perfil de admisión.'
                    );

                    $numeroFila++;
                    continue;
                }

                if ($admission) {

                    // Actualizar sin sobrescribir con datos vacíos
                    $admission->update($datosConInformacion);

                    $this->actualizados++;

                } else {

                    // Crear nuevo perfil
                    Admission::create($datos);

                    $this->importados++;
                }

            } catch (Throwable $e) {

                $this->registrarError(
                    $numeroFila,
                    $documento,
                    'No fue posible guardar los datos del perfil de admisión.'
                );
            }

            $numeroFila++;
        }
    }

    /*
    |--------------------------------------------------------------------------
    | Obtener valor de columna
    |--------------------------------------------------------------------------
    */

    private function obtener($fila, array $nombres)
    {
        foreach ($nombres as $nombre) {

            $valor = $fila->get($nombre);

            if ($valor !== null && trim((string) $valor) !== '') {

                return is_string($valor)
                    ? trim($valor)
                    : $valor;
            }
        }

        return null;
    }

    /*
    |--------------------------------------------------------------------------
    | Convertir fechas
    |--------------------------------------------------------------------------
    */

    private function convertirFecha($valor)
    {
        if ($valor === null || $valor === '') {
            return null;
        }

        try {

            if (is_numeric($valor)) {

                $fecha = ExcelDate::excelToDateTimeObject(
                    (float) $valor
                );

                $fecha = Carbon::instance($fecha);

            } else {

                $fecha = Carbon::parse($valor);
            }

            // No aceptar fechas futuras
            if ($fecha->isFuture()) {
                return null;
            }

            return $fecha->format('Y-m-d');

        } catch (Throwable $e) {

            return null;
        }
    }

    /*
    |--------------------------------------------------------------------------
    | Registrar errores de importación
    |--------------------------------------------------------------------------
    */

    private function registrarError($fila, $documento, $motivo)
    {
        $this->omitidos++;

        $this->errores[] = [
            'fila' => $fila,
            'documento' => $documento,
            'motivo' => $motivo,
        ];
    }
}
