<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Teacher;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Http\Client\ConnectionException;

class AcademicHistoryController extends Controller
{
    /**
     * Consultar la historia académica.
     */
    public function index(Request $request)
    {
        $rol = auth()->user()->role->nombre ?? '';

        // Validar el año seleccionado.
        $request->validate([
            'anio' => 'nullable|integer|min:1867|max:' . now()->year
        ]);

        $anio = (int) $request->query('anio', now()->year);

        // Años disponibles desde la fundación de la Universidad.
        $anios = array_reverse(range(1867, now()->year));

        // Consultar los dos semestres del año seleccionado.
        $periodos = [
            $anio . '_1',
            $anio . '_2'
        ];

        // Definir los documentos permitidos según el rol.
        $documentosPermitidos = null;

        if ($rol === 'Dirección') {

            // Dirección puede consultar todos los estudiantes.
            $documentosPermitidos = null;

        } elseif ($rol === 'Estudiante') {

            // El estudiante solamente puede consultar su información.
            $estudiante = Student::where(
                'id_usuario',
                auth()->id()
            )->firstOrFail();

            $documentosPermitidos = [
                (string) $estudiante->documento
            ];

        } elseif ($rol === 'Profesor') {

            // Buscar el profesor asociado al usuario.
            $profesor = Teacher::where(
                'id_usuario',
                auth()->id()
            )->first();

            if ($profesor) {

                // Obtener estudiantes dirigidos o codirigidos.
                $documentosPermitidos = Student::whereHas(
                    'thesis',
                    function ($consulta) use ($profesor) {

                        $consulta->where('director_id', $profesor->id)
                            ->orWhere('co_director_id', $profesor->id);

                    }
                )->pluck('documento')
                    ->map(fn ($documento) => (string) $documento)
                    ->toArray();

            } else {

                $documentosPermitidos = [];

            }

        } else {

            abort(
                403,
                'No tienes permiso para consultar la historia académica.'
            );

        }

        // Consultar la API y clasificar el resultado.
        $resultado = $this->consultarPeriodos(
            $periodos,
            $documentosPermitidos
        );

        $historial = $resultado['historial'];
        $estadoApi = $resultado['estado'];
        $errorApi = $resultado['mensaje'];

        // Enviar los datos y el estado a la vista.
        return view('academic_history', compact(
            'historial',
            'rol',
            'anio',
            'anios',
            'estadoApi',
            'errorApi'
        ));
    }


    /**
     * Consultar los periodos de la API y clasificar los errores.
     *
     * $documentosPermitidos:
     * null = todos los documentos.
     * [] = ningún documento permitido.
     * array = documentos específicos.
     */
    private function consultarPeriodos(
        array $periodos,
        ?array $documentosPermitidos = null
    ) {
        $historial = [];

        $huboRespuestaHttp = false;
        $huboErrorHttp = false;
        $huboErrorComunicacion = false;
        $huboRespuestaVacia = false;
        $huboRegistrosApi = false;

        foreach ($periodos as $periodo) {

            try {

                $response = Http::acceptJson()
                    ->timeout(20)
                    ->get(
                        'https://gaia.manizales.unal.edu.co/api_web/api/historia_academica/' . $periodo
                    );

                // Verificar si la API respondió correctamente.
                if (!$response->successful()) {

                    $huboErrorHttp = true;

                    continue;
                }

                $huboRespuestaHttp = true;

                // Obtener los registros de la respuesta.
                $registros = $response->json('data');

                // Verificar si la respuesta está vacía o es inválida.
                if (!is_array($registros) || empty($registros)) {

                    $huboRespuestaVacia = true;

                    continue;
                }

                $huboRegistrosApi = true;

                foreach ($registros as $registro) {

                    // Ignorar elementos que no sean registros válidos.
                    if (!is_array($registro)) {
                        continue;
                    }

                    $documento = (string) ($registro['DOCUMENTO'] ?? '');

                    // Aplicar restricciones según el rol.
                    if (
                        $documentosPermitidos !== null &&
                        !in_array(
                            $documento,
                            $documentosPermitidos,
                            true
                        )
                    ) {
                        continue;
                    }

                    // Guardar el periodo consultado.
                    $registro['PERIODO_CONSULTADO'] = str_replace(
                        '_',
                        '-',
                        $periodo
                    );

                    $historial[] = $registro;
                }

            } catch (ConnectionException $e) { //$e: contiene información sobre el error ocurrido.

                // Problemas de conexión o tiempo de espera.
                $huboErrorComunicacion = true;

                report($e);

            } catch (\Throwable $e) {

                // Otros errores durante el consumo de la API.
                $huboErrorComunicacion = true;

                report($e);

            }
        }

        // Ordenar los registros del más reciente al más antiguo.
        usort($historial, function ($a, $b) {

            return strcmp(
                $b['PERIODO_CONSULTADO'],
                $a['PERIODO_CONSULTADO']
            );

        });

        /*
         * CLASIFICACIÓN DE ERRORES
         */

        // 1. Error de comunicación.
        if (
            !$huboRespuestaHttp &&
            $huboErrorComunicacion
        ) {

            return [
                'historial' => [],
                'estado' => 'error_comunicacion',
                'mensaje' => 'No fue posible establecer comunicación con el servicio de historia académica. Verifica tu conexión o intenta nuevamente más tarde.'
            ];
        }

        // 2. API no disponible.
        if (
            !$huboRespuestaHttp &&
            $huboErrorHttp
        ) {

            return [
                'historial' => [],
                'estado' => 'api_no_disponible',
                'mensaje' => 'El servicio de historia académica no está disponible en este momento. La API respondió con un error.'
            ];
        }

        // Si no hubo ninguna respuesta exitosa ni un error HTTP identificable.
        if (!$huboRespuestaHttp) {

            return [
                'historial' => [],
                'estado' => 'api_no_disponible',
                'mensaje' => 'No fue posible obtener una respuesta válida del servicio de historia académica.'
            ];
        }

        // 3. Estudiante no encontrado.
        if (
            empty($historial) &&
            $huboRegistrosApi &&
            $documentosPermitidos !== null
        ) {

            return [
                'historial' => [],
                'estado' => 'estudiante_no_encontrado',
                'mensaje' => 'La API devolvió registros, pero no se encontró información asociada al documento del estudiante consultado.'
            ];
        }

        // 4. Respuesta vacía.
        if (
            empty($historial) &&
            (
                $huboRespuestaVacia ||
                !$huboRegistrosApi
            )
        ) {

            return [
                'historial' => [],
                'estado' => 'respuesta_vacia',
                'mensaje' => 'La API respondió correctamente, pero no devolvió registros de historia académica para los periodos consultados.'
            ];
        }

        // 5. Verificar si existen datos incompletos.
        $camposRequeridos = [
            'PAPA',
            'PROMEDIO_ACTUAL',
            'CUPO_CREDITOS',
            'PORCENTAJE_AVANCE',
            'CANTIDAD_MATRICULAS',
        ];

        $hayDatosIncompletos = false;

        foreach ($historial as $registro) {

            foreach ($camposRequeridos as $campo) {

                if (
                    !array_key_exists($campo, $registro) ||
                    $registro[$campo] === null ||
                    $registro[$campo] === ''
                ) {

                    $hayDatosIncompletos = true;

                    break 2;
                }
            }
        }

        if ($hayDatosIncompletos) {

            return [
                'historial' => $historial,
                'estado' => 'datos_incompletos',
                'mensaje' => 'Se encontraron registros académicos, pero algunos campos no fueron proporcionados por la API.'
            ];
        }

        // Consulta exitosa.
        return [
            'historial' => $historial,
            'estado' => 'correcto',
            'mensaje' => 'La información académica se consultó correctamente.'
        ];
    }


    /**
     * Obtener el registro académico más reciente de un estudiante.
     *
     * Este método se utiliza desde el resumen del estudiante.
     */
    public function obtenerHistorialEstudiante($documento, $anio = null)
    {
        $anio = $anio ?? now()->year;

        $periodos = [
            $anio . '_1',
            $anio . '_2'
        ];

        // Consultar únicamente el documento solicitado.
        $resultado = $this->consultarPeriodos(
            $periodos,
            [(string) $documento]
        );

        $historial = $resultado['historial'];

        // Si no hay registros, devolver el estado del error.
        if (empty($historial)) {

            return [
                'estado' => $resultado['estado'],
                'mensaje' => $resultado['mensaje'],
                'datos' => null,
                'campos_faltantes' => []
            ];
        }

        // Obtener el registro más reciente.
        $datos = $historial[0];

        // Identificar los campos faltantes.
        $camposRequeridos = [
            'PAPA',
            'PROMEDIO_ACTUAL',
            'CUPO_CREDITOS',
            'PORCENTAJE_AVANCE',
            'CANTIDAD_MATRICULAS',
        ];

        $camposFaltantes = [];

        foreach ($camposRequeridos as $campo) {

            if (
                !array_key_exists($campo, $datos) ||
                $datos[$campo] === null ||
                $datos[$campo] === ''
            ) {

                $camposFaltantes[] = $campo;
            }
        }

        if (!empty($camposFaltantes)) {

            return [
                'estado' => 'datos_incompletos',
                'mensaje' => 'Se encontró información académica del estudiante, pero algunos datos no fueron proporcionados por la API.',
                'datos' => $datos,
                'campos_faltantes' => $camposFaltantes
            ];
        }

        return [
            'estado' => 'correcto',
            'mensaje' => 'La información académica se consultó correctamente.',
            'datos' => $datos,
            'campos_faltantes' => []
        ];
    }
}
