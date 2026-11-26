<?php

namespace App\Imports;

use App\Models\Admission;
use App\Models\Student;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\SkipsEmptyRows;
use PhpOffice\PhpSpreadsheet\Shared\Date as ExcelDate;
use Carbon\Carbon;

class AdmissionImport implements ToCollection, WithHeadingRow, SkipsEmptyRows
{
    public $importados = 0;
    public $actualizados = 0;
    public $omitidos = 0;

    public function collection(Collection $rows)
    {
        foreach ($rows as $fila) {

            // Obtener y normalizar el documento.
            $documento = $this->obtener($fila, [
                'documento'
            ]);

            if ($documento === null) {
                $this->omitidos++;
                continue;
            }

            $documento = trim((string) $documento);
            $documento = preg_replace('/\.0$/', '', $documento);

            // Buscar el estudiante existente.
            $student = Student::where('documento', $documento)->first();

            if (!$student) {
                $this->omitidos++;
                continue;
            }

            // Buscar si ya tiene un perfil de ingreso y egreso.
            $admission = Admission::where('student_id', $student->id)->first();

            // Relacionar las columnas del Excel con la tabla.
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

                'admission_rank' => $this->obtener($fila, [
                    'puestoun',
                    'puesto_un',
                    'admission_rank'
                ]),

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

            if ($admission) {

                // No reemplazar información existente con celdas vacías.
                $datosActualizar = array_filter(
                    $datos,
                    function ($valor, $campo) {
                        return $campo !== 'student_id'
                            && $valor !== null
                            && $valor !== '';
                    },
                    ARRAY_FILTER_USE_BOTH
                );

                $admission->update($datosActualizar);
                $this->actualizados++;

            } else {

                // Crear el perfil con los datos disponibles.
                Admission::create($datos);
                $this->importados++;
            }
        }
    }

    /**
     * Obtener un valor usando diferentes nombres de encabezado.
     */
    private function obtener($fila, array $nombres)
    {
        foreach ($nombres as $nombre) {
            $valor = $fila->get($nombre);

            if ($valor !== null && trim((string) $valor) !== '') {
                return is_string($valor) ? trim($valor) : $valor;
            }
        }

        return null;
    }

    /**
     * Convertir fechas de Excel a formato Y-m-d.
     */
    private function convertirFecha($valor)
    {
        if ($valor === null || $valor === '') {
            return null;
        }

        try {
            if (is_numeric($valor)) {
                return ExcelDate::excelToDateTimeObject((float) $valor)
                    ->format('Y-m-d');
            }

            return Carbon::parse($valor)->format('Y-m-d');

        } catch (\Exception $e) {
            return null;
        }
    }
}
